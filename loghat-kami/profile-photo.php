<?php
require __DIR__.'/includes/bootstrap.php';
require __DIR__.'/includes/User.php';
header('Content-Type: application/json; charset=utf-8');
try{
    if($_SERVER['REQUEST_METHOD']!=='POST')reject('Unknown action.',405);
    member();
    if(!hash_equals($_SESSION['csrf'],$_POST['csrf'] ?? ''))reject('Your session expired. Reload the page and try again.',419);
    User::updateAvatar($_FILES['photo'] ?? null);
    echo json_encode(['user'=>User::current(),'message'=>translate('Your profile picture has been updated.')],JSON_THROW_ON_ERROR);
}catch(Throwable $e){
    if(!$e instanceof RequestError)error_log('Profile photo: '.$e->getMessage());
    http_response_code($e instanceof RequestError?$e->getCode():503);
    echo json_encode(['message'=>translate($e instanceof RequestError?$e->getMessage():'The change could not be saved. Please try again.')]);
}
