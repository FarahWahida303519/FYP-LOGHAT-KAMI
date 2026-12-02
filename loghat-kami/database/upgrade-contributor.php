<?php
if(PHP_SAPI!=='cli'){http_response_code(404);exit;}
require_once dirname(__DIR__).'/includes/bootstrap.php';
require_once dirname(__DIR__).'/includes/ContributorWorkspace.php';
ContributorWorkspace::install();
echo "Contributor saved-word storage is ready.\n";
