<?php
// SQLite setup for a single-computer XAMPP installation.
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
$config = dirname(__DIR__).'/includes/database.local.php';
if (file_exists($config)) { fwrite(STDERR, "A database is already configured.\n"); exit(1); }
try {
    $dir = getenv('LK_DATA_DIR') ?: (getenv('LOCALAPPDATA') ?: dirname(__DIR__).'/includes').'/LoghatKami';
    if (!is_dir($dir) && !mkdir($dir,0700,true)) throw new RuntimeException('Cannot create private data directory.');
    $path = $dir.'/community.sqlite';
    $db = new PDO('sqlite:'.$path,null,null,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
    $db->exec('PRAGMA foreign_keys=ON');
    $db->beginTransaction();
    $db->exec(file_get_contents(__DIR__.'/schema.sqlite.sql'));
    $settings = ['dsn'=>'sqlite:'.$path,'user'=>null,'password'=>null,'storage'=>$dir];
    $db->commit();
    if (!file_put_contents($config,"<?php\nreturn ".var_export($settings,true).";\n",LOCK_EX)) throw new RuntimeException('Cannot write local configuration.');
    require __DIR__.'/upgrade-expert.php';
    require __DIR__.'/upgrade-contributor.php';
    require __DIR__.'/upgrade-account.php';
    echo "Plain PHP database ready.\n";
} catch (Throwable $e) {
    fwrite(STDERR, "SQLite setup stopped: ".$e->getMessage()."\n"); exit(1);
}
