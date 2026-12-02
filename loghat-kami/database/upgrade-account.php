<?php
if(PHP_SAPI!=='cli'){http_response_code(404);exit;}
require_once dirname(__DIR__).'/includes/bootstrap.php';
$mysql=database()->getAttribute(PDO::ATTR_DRIVER_NAME)==='mysql';
$columns=array_column(query($mysql?'SHOW COLUMNS FROM USER_ACCOUNT':'PRAGMA table_info(USER_ACCOUNT)')->fetchAll(),$mysql?'Field':'name');
foreach(['username'=>'VARCHAR(30) NULL','avatar_file'=>'VARCHAR(80) NULL','auth_version'=>'INTEGER NOT NULL DEFAULT 1'] as $name=>$definition)
    if(!in_array($name,$columns,true))query("ALTER TABLE USER_ACCOUNT ADD COLUMN $name $definition");
foreach(query("SELECT user_id FROM USER_ACCOUNT WHERE username IS NULL OR username='' ")->fetchAll() as $row)
    query('UPDATE USER_ACCOUNT SET username=? WHERE user_id=?',['member_'.$row['user_id'],$row['user_id']]);
$indexes=query($mysql?'SHOW INDEX FROM USER_ACCOUNT':"PRAGMA index_list('USER_ACCOUNT')")->fetchAll();
if(!in_array('user_account_username_unique',array_column($indexes,$mysql?'Key_name':'name'),true))
    query('CREATE UNIQUE INDEX user_account_username_unique ON USER_ACCOUNT(username)');
echo "Account usernames, profile photos and password session versions are ready.\n";

require __DIR__.'/upgrade-profile-photos.php';
