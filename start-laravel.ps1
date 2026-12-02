param([int]$Port = 8000)
$ErrorActionPreference = 'Stop'
$projectRoot = $PSScriptRoot
$phpRuntime = Join-Path $projectRoot '.tools\php\php.exe'
if (-not (Test-Path -LiteralPath $phpRuntime)) { throw 'Workspace PHP is missing. Install PHP 8.3+ and run php artisan serve from laravel/.' }
Push-Location (Join-Path $projectRoot 'laravel')
try {
    & $phpRuntime artisan serve --host=127.0.0.1 --port=$Port
} finally { Pop-Location }
