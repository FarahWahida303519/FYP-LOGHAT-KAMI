<?php
require __DIR__.'/includes/bootstrap.php';
if($_SERVER['REQUEST_METHOD']!=='POST'){http_response_code(405);header('Allow: POST');exit;}
if(!hash_equals($_SESSION['csrf'],$_POST['csrf'] ?? '')){http_response_code(419);echo tr('Your session expired. Reload the page and try again.');exit;}
$_SESSION=[];
session_regenerate_id(true);
$_SESSION['csrf']=bin2hex(random_bytes(32));
header('Location: account.php#login');
exit;
