param(
    [Parameter(Mandatory = $false)]
    [string]$RegistrationNumber = "YOUR_REG_NUMBER"
)

$ErrorActionPreference = "Stop"
$root = Split-Path -Parent $MyInvocation.MyCommand.Path
$stagingDir = Join-Path $root "LMS_Dropbox1_Staging\$RegistrationNumber"
$destAppDir = Join-Path $stagingDir "real-estate-app"
$zipOutput  = Join-Path $root "$RegistrationNumber.zip"

if (Test-Path (Join-Path $root "LMS_Dropbox1_Staging")) {
    Remove-Item -Recurse -Force (Join-Path $root "LMS_Dropbox1_Staging")
}
if (Test-Path $zipOutput) {
    Remove-Item -Force $zipOutput
}

New-Item -ItemType Directory -Force -Path $destAppDir | Out-Null

Write-Host "1. Exporting latest MySQL database (re_management_db.sql)..."
$sqlPath = Join-Path $root "re_management_db.sql"
& "C:\xampp\mysql\bin\mysqldump.exe" -u root -P 3307 -h 127.0.0.1 --databases re_management_db --add-drop-database --default-character-set=utf8mb4 --result-file="$sqlPath"
Copy-Item -Force $sqlPath (Join-Path $stagingDir "re_management_db.sql")

Write-Host "2. Copying Laravel source files (excluding vendor and node_modules)..."
$null = robocopy (Join-Path $root "real-estate-app") $destAppDir /E /XD vendor node_modules .git "public\storage" /XF "*.log" /NFL /NDL /NJH /NJS

Write-Host "3. Creating LMS Dropbox 1 ZIP archive: $zipOutput"
Compress-Archive -Path "$stagingDir\*" -DestinationPath $zipOutput -Force

Remove-Item -Recurse -Force (Join-Path $root "LMS_Dropbox1_Staging")
Write-Host "Done! Ready for Dropbox 1 upload: $zipOutput" -ForegroundColor Green
