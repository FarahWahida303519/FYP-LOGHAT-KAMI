<?php
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
require dirname(__DIR__).'/includes/bootstrap.php';
require dirname(__DIR__).'/includes/User.php';
if ($argc !== 4) { fwrite(STDERR,"Usage: php expert.php name email age\nRun only after confirming the speaker has used the dialect since childhood. Supply the password on standard input.\n"); exit(1); }
[, $name,$email,$age]=$argv;
$password=rtrim((string)fgets(STDIN),"\r\n");
$db=database();
try {
    if (!ctype_digit($age) || (int)$age<50 || (int)$age>60) throw new RuntimeException('Check the approved eligibility range.');
    $db->beginTransaction();
    $user=User::registerAccount(['full_name'=>$name,'email'=>$email,'password'=>$password,'password_confirmation'=>$password]);
    query("UPDATE USER_ACCOUNT SET role='expert' WHERE user_id=?",[$user['user_id']]);
    query('INSERT INTO LANGUAGE_EXPERT (user_id,age,spoken_dialect_since_childhood,eligibility_verified) VALUES (?,?,1,1)',[$user['user_id'],$age]);
    $db->commit();
    echo "Expert account created.\n";
} catch(Throwable $e) { if ($db->inTransaction()) $db->rollBack(); fwrite(STDERR,"Could not create expert account. Check the email, password and eligibility.\n"); exit(1); }
