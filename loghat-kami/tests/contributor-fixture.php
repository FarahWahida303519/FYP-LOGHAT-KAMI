<?php
if(PHP_SAPI!=='cli')exit;
require dirname(__DIR__).'/includes/bootstrap.php';
require dirname(__DIR__).'/includes/User.php';
require dirname(__DIR__).'/includes/DialectEntry.php';
$other=User::registerAccount(['full_name'=>'Other Contributor','email'=>'other@test.invalid','password'=>getenv('LK_TEST_PASSWORD'),'password_confirmation'=>getenv('LK_TEST_PASSWORD')]);
DialectEntry::submitDialectEntry(['district_id'=>'1','area_id'=>'1','word'=>'Private fixture','contextual_meaning'=>'Private pending meaning','example_sentence'=>'Private fixture test sentence.','word_category'=>'Verb']);
$_SESSION=[];
User::login(['email'=>'expert@test.invalid','password'=>getenv('LK_TEST_PASSWORD')]);
for($i=1;$i<=11;$i++){
 $entry=DialectEntry::show($i);
 $entry['decision']=$i===10?'rejected':($i===11?'clarification':'approved');
 $entry['expected_review_id']=0;$entry['reason']='Fixture expert decision '.$i;
 if($i===1)$entry['contextual_meaning']='Corrected published meaning.';
 LanguageExpert::reviewSubmission($i,$entry);
}
// A genuine small WAV fixture lets the browser exercise authenticated audio delivery.
$config=require dirname(__DIR__).'/includes/database.local.php';$dir=$config['storage'].'/recordings';if(!is_dir($dir))mkdir($dir,0700,true);
$name=bin2hex(random_bytes(24));$samples=str_repeat("\0",1600);
$wave='RIFF'.pack('V',36+strlen($samples)).'WAVEfmt '.pack('VvvVVvv',16,1,1,8000,16000,2,16).'data'.pack('V',strlen($samples)).$samples;
file_put_contents($dir.'/'.$name,$wave);query("INSERT INTO AUDIO_RECORDING (entry_id,audio_type,file_path,uploaded_at) VALUES (1,'WORD',?,CURRENT_TIMESTAMP)",[$name]);
echo "Contributor workflow fixtures ready.\n";
