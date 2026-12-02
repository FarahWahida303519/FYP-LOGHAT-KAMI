<?php
$_GET['view'] = isset($_GET['entry']) ? 'review' : 'submissions';
require __DIR__.'/expert.php';
