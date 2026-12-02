<?php
if(PHP_SAPI!=='cli')exit;
require dirname(__DIR__).'/includes/bootstrap.php';
require dirname(__DIR__).'/includes/User.php';
require dirname(__DIR__).'/includes/DialectEntry.php';
$user=User::registerAccount(['full_name'=>'Test Contributor','email'=>'contributor@test.invalid','password'=>getenv('LK_TEST_PASSWORD'),'password_confirmation'=>getenv('LK_TEST_PASSWORD')]);
for($i=1;$i<=14;$i++) DialectEntry::submitDialectEntry(['district_id'=>'1','area_id'=>'1','word'=>'Fixture word '.$i,'contextual_meaning'=>'Test meaning '.$i,'example_sentence'=>'Fixture word '.$i.' in a test sentence.','word_category'=>'Noun']);
echo "Isolated fixtures ready.\n";

