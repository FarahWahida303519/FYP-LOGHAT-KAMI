<?php
if(PHP_SAPI!=='cli'){http_response_code(404);exit;}
require_once dirname(__DIR__).'/includes/bootstrap.php';
$mysql=database()->getAttribute(PDO::ATTR_DRIVER_NAME)==='mysql';
$ref=$mysql?'INT UNSIGNED':'INTEGER';$blob=$mysql?'LONGBLOB':'BLOB';
query("CREATE TABLE IF NOT EXISTS USER_PROFILE_PHOTO (user_id $ref NOT NULL PRIMARY KEY,mime VARCHAR(40) NOT NULL,image_data $blob NOT NULL,version VARCHAR(32) NOT NULL,updated_at DATETIME NOT NULL,FOREIGN KEY (user_id) REFERENCES USER_ACCOUNT(user_id))");
if($mysql){$column=query("SHOW COLUMNS FROM USER_PROFILE_PHOTO LIKE 'image_data'")->fetch();if(strtolower($column['Type'])!=='longblob')query('ALTER TABLE USER_PROFILE_PHOTO MODIFY image_data LONGBLOB NOT NULL');}
$config=require dirname(__DIR__).'/includes/database.local.php';$dir=($config['storage'] ?? dirname(__DIR__).'/includes').'/avatars';$imported=0;
foreach(query('SELECT user_id,avatar_file FROM USER_ACCOUNT WHERE avatar_file IS NOT NULL')->fetchAll() as $row){
    if(query('SELECT 1 FROM USER_PROFILE_PHOTO WHERE user_id=?',[$row['user_id']])->fetchColumn())continue;
    if(!preg_match('/^[a-f0-9]{48}$/D',$row['avatar_file']))continue;
    $file=$dir.'/'.$row['avatar_file'];if(!is_file($file))continue;
    $mime=(new finfo(FILEINFO_MIME_TYPE))->file($file);
    if(!in_array($mime,['image/jpeg','image/png','image/webp'],true))continue;
    $stmt=database()->prepare('INSERT INTO USER_PROFILE_PHOTO (user_id,mime,image_data,version,updated_at) VALUES (?,?,?,?,CURRENT_TIMESTAMP)');
    $stmt->bindValue(1,(int)$row['user_id'],PDO::PARAM_INT);$stmt->bindValue(2,$mime);$stmt->bindValue(3,file_get_contents($file),PDO::PARAM_LOB);$stmt->bindValue(4,bin2hex(random_bytes(16)));$stmt->execute();$imported++;
}
echo "Per-user database photo storage ready; imported $imported existing photos.\n";
