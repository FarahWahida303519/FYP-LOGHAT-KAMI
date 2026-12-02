<?php
if (PHP_SAPI !== 'cli') {http_response_code(404);exit;}
require dirname(__DIR__).'/includes/bootstrap.php';
require dirname(__DIR__).'/includes/ExpertWorkspace.php';
ExpertWorkspace::install();
echo "Expert categories and draft storage are ready.\n";
