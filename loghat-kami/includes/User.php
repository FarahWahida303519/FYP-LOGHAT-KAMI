<?php
declare(strict_types=1);

// Community accounts always get the contributor role. Expert accounts are assigned separately.
final class User {
    public static function current(): ?array {
        if (empty($_SESSION['user_id'])) return null;
        return query('SELECT user_id,full_name,email,role FROM USER_ACCOUNT WHERE user_id=?', [$_SESSION['user_id']])->fetch() ?: null;
    }

    private static function email(array $data): string {
        $email = strtolower(textField($data,'email',255));
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) reject('Please enter a valid email address.');
        return $email;
    }

    private static function startSession(int $id): array {
        session_regenerate_id(true);
        $_SESSION = ['user_id'=>$id,'csrf'=>bin2hex(random_bytes(32))];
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
            query("INSERT INTO USER_ACCOUNT (speaker_id,full_name,email,password_hash,role,date)
                VALUES (?,?,?,?,'contributor',CURRENT_DATE)", [bin2hex(random_bytes(16)), $name, $email, password_hash($password,PASSWORD_DEFAULT)]);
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
        try {
            query('UPDATE USER_ACCOUNT SET full_name=?,email=? WHERE user_id=?',[textField($data,'full_name',255),self::email($data),$id]);
        } catch (PDOException $e) {
            if (in_array($e->errorInfo[1] ?? 0, [1062,19], true)) reject('This email is already registered. Try logging in.',409);
            throw $e;
        }
        return self::current();
    }
}
