<?php
require __DIR__.'/includes/bootstrap.php';
require __DIR__.'/includes/User.php';
if(empty($_SESSION['user_id'])){http_response_code(404);exit;}
$photo=query('SELECT mime,image_data FROM USER_PROFILE_PHOTO WHERE user_id=?',[$_SESSION['user_id']])->fetch();
if(!$photo || !in_array($photo['mime'],['image/jpeg','image/png','image/webp'],true)){http_response_code(404);exit;}
$bytes=is_resource($photo['image_data'])?stream_get_contents($photo['image_data']):$photo['image_data'];
header('Content-Type: '.$photo['mime']);
header('Content-Length: '.strlen($bytes));
header('Content-Disposition: inline');
session_write_close();
echo $bytes;
