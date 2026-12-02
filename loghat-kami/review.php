<?php
require __DIR__.'/includes/bootstrap.php';
requireMember(true);
header('Location: expert.php?'.http_build_query(['view'=>isset($_GET['entry'])?'review':'submissions']+(isset($_GET['entry'])?['entry'=>(int)$_GET['entry']]:[])));
exit;
