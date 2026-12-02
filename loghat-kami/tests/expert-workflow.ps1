param([string]$BrowserTest='expert-workflow.cjs')
$ErrorActionPreference='Stop'
$testRoot=Join-Path $env:TEMP ('loghat-expert-qa-'+[guid]::NewGuid())
$source=Join-Path $PSScriptRoot '..'
$site=Join-Path $testRoot 'site'
New-Item -ItemType Directory -Path $site -Force | Out-Null
Get-ChildItem -LiteralPath $source | Where-Object Name -ne 'includes' | Copy-Item -Destination $site -Recurse
New-Item -ItemType Directory -Path (Join-Path $site 'includes') | Out-Null
Get-ChildItem (Join-Path $source 'includes') -Exclude 'database.local.php' | Copy-Item -Destination (Join-Path $site 'includes')
$env:LK_DATA_DIR=Join-Path $testRoot 'data'
$env:LK_TEST_PASSWORD='Test-'+[guid]::NewGuid()+'a1'
if(!$env:LK_PLAYWRIGHT){$env:LK_PLAYWRIGHT='C:/Program Files/WindowsApps/OpenAI.CodexPrimaryRuntime.v26-1201-1055-0_26.1201.1055.0_x64__3k8sg7r9htsxt/dependencies/node/node_modules/playwright'}
& C:/xampp/php/php.exe "$site/database/setup-sqlite.php"
if($LASTEXITCODE -ne 0){throw 'Database setup failed'}
$env:LK_TEST_PASSWORD | & C:/xampp/php/php.exe "$site/database/expert.php" 'Test Expert' 'expert@test.invalid' 55
if($LASTEXITCODE -ne 0){throw 'Expert setup failed'}
& C:/xampp/php/php.exe "$site/tests/expert-fixture.php"
if($LASTEXITCODE -ne 0){throw 'Fixture setup failed'}
if($BrowserTest -in @('contributor-workflow.cjs','homepage-public.cjs')){
 & C:/xampp/php/php.exe "$site/tests/contributor-fixture.php"
 if($LASTEXITCODE -ne 0){throw 'Contributor fixture setup failed'}
}
$server=Start-Process C:/xampp/php/php.exe -ArgumentList '-S','127.0.0.1:8017' -WorkingDirectory $site -WindowStyle Hidden -PassThru -RedirectStandardOutput (Join-Path $testRoot 'server.out') -RedirectStandardError (Join-Path $testRoot 'server.err')
try {
 Start-Sleep -Seconds 1
 $env:LK_QA_OUTPUT=$testRoot
 node "$PSScriptRoot/$BrowserTest"
 if($LASTEXITCODE -ne 0){throw "Expert browser tests failed. Logs: $testRoot"}
 Write-Output "Screenshots and server logs: $testRoot"
} finally { Stop-Process -Id $server.Id -ErrorAction SilentlyContinue }
