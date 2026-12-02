<?php
declare(strict_types=1);

// Community accounts always get the contributor role. Expert accounts are assigned separately.
final class User {
    public static function current(): ?array {
        if (empty($_SESSION['user_id'])) return null;
        $user=query('SELECT u.user_id,u.full_name,u.username,u.email,u.role,u.avatar_file,p.version AS photo_version FROM USER_ACCOUNT u LEFT JOIN USER_PROFILE_PHOTO p ON p.user_id=u.user_id WHERE u.user_id=?', [$_SESSION['user_id']])->fetch();
        if(!$user)return null;
        $user['avatar_url']=$user['photo_version'] ? 'avatar.php?v='.$user['photo_version'] : ($user['avatar_file'] ? 'avatar.php?v='.substr(hash('sha256',$user['avatar_file']),0,16) : null);
        unset($user['avatar_file'],$user['photo_version']);
        return $user;
    }

    private static function email(array $data): string {
        $email = strtolower(textField($data,'email',255));
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) reject('Please enter a valid email address.');
        return $email;
    }

    private static function startSession(int $id): array {
        session_regenerate_id(true);
        $_SESSION = ['user_id'=>$id,'csrf'=>bin2hex(random_bytes(32)),'auth_version'=>(int)query('SELECT auth_version FROM USER_ACCOUNT WHERE user_id=?',[$id])->fetchColumn()];
        $user = self::current();
        if ($user['role'] === 'expert') $_SESSION['expert_id'] = expertId();
        return $user;
    }

    public static function registerAccount(array $data): array {
        if (self::current()) reject('You are already logged in.', 409);
        $name = textField($data,'full_name',255);
        $email = self::email($data);
        $password = $data['password'] ?? '';
        if (!is_string($password) || strlen($password)>72 || str_contains($password,"\0") || mb_strlen($password)<12 || !preg_match('/\p{L}/u',$password) || !preg_match('/[0-9]/',$password))
            reject('Use at least 12 characters with a letter and a number, up to 72 bytes.');
        if ($password !== ($data['password_confirmation'] ?? null)) reject('Your passwords do not match. Please type them again.');
        try {
            query("INSERT INTO USER_ACCOUNT (speaker_id,full_name,username,email,password_hash,role,date)
                VALUES (?,?,?,?,?,'contributor',CURRENT_DATE)", [bin2hex(random_bytes(16)), $name, 'member_'.bin2hex(random_bytes(5)), $email, password_hash($password,PASSWORD_DEFAULT)]);
        } catch (PDOException $e) {
            if (in_array($e->errorInfo[1] ?? 0, [1062,19], true)) reject('This email is already registered. Try logging in.', 409);
            throw $e;
        }
        return self::startSession((int) database()->lastInsertId());
    }

    public static function login(array $data): array {
        $email = self::email($data);
        $row = query('SELECT user_id,password_hash FROM USER_ACCOUNT WHERE email=?', [$email])->fetch();
        $password = $data['password'] ?? '';
        if (!is_string($password) || strlen($password)>72 || !$row || !password_verify($password,$row['password_hash']))
            reject('The email or password is incorrect.');
        return self::startSession((int) $row['user_id']);
    }

    public static function updateProfile(array $data): array {
        $id = member();
        $hash = query('SELECT password_hash FROM USER_ACCOUNT WHERE user_id=?',[$id])->fetchColumn();
        $password = $data['current_password'] ?? '';
        if (!is_string($password) || !password_verify($password, $hash)) reject('The current password is incorrect.');
        $username=array_key_exists('username',$data) ? strtolower(textField($data,'username',30)) : (string)self::current()['username'];
        if(!preg_match('/^[A-Za-z0-9][A-Za-z0-9_.-]{2,29}$/D',$username))reject('Use 3–30 characters for your username: letters, numbers, dots, underscores or hyphens.');
        if(query('SELECT user_id FROM USER_ACCOUNT WHERE LOWER(username)=LOWER(?) AND user_id<>?',[$username,$id])->fetchColumn())reject('This username is already taken. Please choose another.');
        try {
            query('UPDATE USER_ACCOUNT SET full_name=?,username=?,email=? WHERE user_id=?',[textField($data,'full_name',255),$username,self::email($data),$id]);
        } catch (PDOException $e) {
            if (in_array($e->errorInfo[1] ?? 0, [1062,19], true)) reject('This email is already registered. Try logging in.',409);
            throw $e;
        }
        return self::current();
    }

    public static function changePassword(array $data): void {
        $id=member();$password=$data['current_password'] ?? '';
        if(!is_string($password) || !password_verify($password,query('SELECT password_hash FROM USER_ACCOUNT WHERE user_id=?',[$id])->fetchColumn()))reject('The current password is incorrect.');
        $next=$data['new_password'] ?? '';
        if(!is_string($next) || strlen($next)>72 || str_contains($next,"\0") || mb_strlen($next)<12 || !preg_match('/\p{L}/u',$next) || !preg_match('/[0-9]/',$next))reject('Use at least 12 characters with a letter and a number, up to 72 bytes.');
        if($next!==($data['password_confirmation'] ?? null))reject('Your passwords do not match. Please type them again.');
        if(hash_equals($password,$next))reject('Choose a new password different from your current password.');
        query('UPDATE USER_ACCOUNT SET password_hash=?,auth_version=auth_version+1 WHERE user_id=?',[password_hash($next,PASSWORD_DEFAULT),$id]);
        $_SESSION['auth_version']=(int)query('SELECT auth_version FROM USER_ACCOUNT WHERE user_id=?',[$id])->fetchColumn();
        session_regenerate_id(true);
    }

    public static function avatarDirectory(): string {
        $config=require __DIR__.'/database.local.php';
        return ($config['storage'] ?? dirname(__DIR__).'/includes').'/avatars';
    }

    public static function updateAvatar(?array $file,bool $remove=false): void {
        $id=member();$bytes=null;$mime=null;
        if(!$remove){
            if(!$file || $file['error']!==UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name']))reject('Choose a JPG, PNG or WebP image.');
            $mime=(new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);$size=@getimagesize($file['tmp_name']);
            if(!in_array($mime,['image/jpeg','image/png','image/webp'],true) || !$size || $size[0]<16 || $size[1]<16 || $size[0]>4096 || $size[1]>4096 || ($size['mime'] ?? '')!==$mime)reject('Choose a valid JPG, PNG or WebP image between 16 and 4096 pixels per side.');
            $bytes=file_get_contents($file['tmp_name']);if($bytes===false)throw new RuntimeException('Could not read profile image.');
        }
        $db=database();$ownsTransaction=!$db->inTransaction();if($ownsTransaction)$db->beginTransaction();
        try{
            query('UPDATE USER_ACCOUNT SET user_id=user_id WHERE user_id=?',[$id]);
            $old=query('SELECT avatar_file FROM USER_ACCOUNT WHERE user_id=?',[$id])->fetchColumn();
            query('DELETE FROM USER_PROFILE_PHOTO WHERE user_id=?',[$id]);
            if(!$remove){
                $stmt=$db->prepare('INSERT INTO USER_PROFILE_PHOTO (user_id,mime,image_data,version,updated_at) VALUES (?,?,?,?,CURRENT_TIMESTAMP)');
                $stmt->bindValue(1,$id,PDO::PARAM_INT);$stmt->bindValue(2,$mime);$stmt->bindValue(3,$bytes,PDO::PARAM_LOB);$stmt->bindValue(4,bin2hex(random_bytes(16)));$stmt->execute();
            }
            query('UPDATE USER_ACCOUNT SET avatar_file=NULL WHERE user_id=?',[$id]);
            if($ownsTransaction)$db->commit();
        }catch(Throwable $e){if($ownsTransaction && $db->inTransaction())$db->rollBack();throw $e;}
        if($old && preg_match('/^[a-f0-9]{48}$/D',$old) && is_file(self::avatarDirectory().'/'.$old))unlink(self::avatarDirectory().'/'.$old);
    }
}
