<?php
declare(strict_types=1);

ini_set('display_errors','0');
require __DIR__.'/includes/bootstrap.php';
require __DIR__.'/includes/User.php';
require __DIR__.'/includes/DialectEntry.php';

function limitAccountRequests(string $route): void {
    // Reopening the browser must not reset the limit on repeated sign-in attempts.
    $key = hash('sha256', __DIR__.$route.($_SERVER['REMOTE_ADDR'] ?? 'local'));
    $file = fopen(sys_get_temp_dir().'/loghat-rate-'.$key,'c+');
    if (!$file || !flock($file,LOCK_EX)) throw new RuntimeException('Rate limiter unavailable.');
    try {
        $attempts = array_filter(json_decode(stream_get_contents($file),true) ?: [], fn($time)=>$time>time()-60);
        if (count($attempts)>=10) {
            header('Retry-After: 60');
            reject('Too many attempts. Please try again shortly.',429);
        }
        $attempts[]=time();
        rewind($file);
        ftruncate($file,0);
        fwrite($file,json_encode(array_values($attempts)));
    } finally { fclose($file); }
}

header('Content-Type: application/json; charset=utf-8');
try {
    $route = $_GET['route'] ?? '';
    $method = $_SERVER['REQUEST_METHOD'];
    $data = [];
    if ($method !== 'GET') {
        if (!hash_equals($_SESSION['csrf'], $_SERVER['HTTP_X_CSRF_TOKEN'] ?? ''))
            reject('Your session expired. Reload the page and try again.',419);
        if (str_starts_with($_SERVER['CONTENT_TYPE'] ?? '', 'application/json')) {
            try { $data=json_decode(file_get_contents('php://input'),true,32,JSON_THROW_ON_ERROR); }
            catch (JsonException $e) { reject('Please check the details you entered.',400); }
        } else { $data=$_POST; }
        if (!is_array($data)) reject('Please check the details you entered.',400);
        if (in_array($route,['/register','/login'],true)) limitAccountRequests($route);
    }
    switch ($method.' '.$route) {
        case 'GET /me': $result=['user'=>User::current(),'csrf_token'=>$_SESSION['csrf']]; break;
        case 'POST /register':
            $result=['user'=>User::registerAccount($data),'csrf_token'=>$_SESSION['csrf']];
            http_response_code(201); break;
        case 'POST /login': $result=['user'=>User::login($data),'csrf_token'=>$_SESSION['csrf']]; break;
        case 'PUT /profile': $result=['user'=>User::updateProfile($data)]; break;
        case 'POST /logout':
            $_SESSION=[];
            session_regenerate_id(true);
            $_SESSION['csrf']=bin2hex(random_bytes(32));
            $result=['csrf_token'=>$_SESSION['csrf']]; break;
        case 'GET /geography': $result=DialectEntry::geography(); break;
        case 'GET /corpus': $result=DialectEntry::corpus($_GET); break;
        case 'GET /submissions': $result=DialectEntry::submissions(); break;
        case 'POST /entries': $result=DialectEntry::submitDialectEntry($data); http_response_code(201); break;
        case 'GET /expert/entries': $result=DialectEntry::submissions(true); break;
        default:
            if ($method==='GET' && preg_match('~^/entries/(\d+)$~D',$route,$id)) $result=DialectEntry::show((int)$id[1]);
            elseif ($method==='POST' && preg_match('~^/expert/entries/(\d+)/review$~D',$route,$id)) $result=LanguageExpert::reviewSubmission((int)$id[1],$data);
            elseif ($method==='GET' && preg_match('~^/audio/(\d+)$~D',$route,$id)) { AudioRecording::play((int)$id[1]); exit; }
            else reject('Entry unavailable.',404);
    }
    echo json_encode($result, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    $expected = $e instanceof RequestError;
    if (!$expected) error_log('Loghat Kami: '.get_class($e).' code '.$e->getCode());
    http_response_code($expected ? $e->getCode() : 503);
    echo json_encode(['message'=>translate($expected ? $e->getMessage() : 'The service is unavailable. Please try again shortly.')]);
}
