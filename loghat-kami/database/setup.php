<?php
// Run once from the terminal with XAMPP MySQL running. Web requests cannot run setup.
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
$config = dirname(__DIR__).'/includes/database.local.php';
if (is_file($config)) { echo "Database already configured.\n"; exit; }
try {
    $db = new PDO('mysql:host=127.0.0.1;charset=utf8mb4',getenv('LK_SETUP_USER') ?: 'root',getenv('LK_SETUP_PASSWORD') ?: '',[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
    // CREATE without IF NOT EXISTS deliberately protects existing project databases.
    $db->exec('CREATE DATABASE loghat_kami_php CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
    $db->exec('USE loghat_kami_php');
    $db->exec(file_get_contents(__DIR__.'/schema.sql'));
    $password = bin2hex(random_bytes(24));
    $user = 'lk_'.bin2hex(random_bytes(5));
    $db->exec("CREATE USER '$user'@'localhost' IDENTIFIED BY '$password'");
    $db->exec("GRANT SELECT, INSERT, UPDATE, DELETE ON loghat_kami_php.* TO '$user'@'localhost'");
    $settings = ['dsn'=>'mysql:host=localhost;dbname=loghat_kami_php;charset=utf8mb4','user'=>$user,'password'=>$password];
    if (file_put_contents($config,"<?php\nreturn ".var_export($settings,true).";\n",LOCK_EX) === false) throw new RuntimeException('Cannot save database configuration.');
    echo "Loghat Kami is ready. Core and expert workspace tables created.\n";
} catch (Throwable $e) {
    fwrite(STDERR,"Setup stopped: ".$e->getMessage()."\n"); exit(1);
}
