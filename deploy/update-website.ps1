# TKND Final Website – Update per SCP auf Strato
# config.crm.php und config.mail.php werden NICHT ueberschrieben (bleiben auf dem Server)
param(
    [string]$SshHost = "strato",
    [string]$RemotePath = "/var/www/html"
)

$ErrorActionPreference = "Stop"
$ScriptDir = Split-Path $MyInvocation.MyCommand.Path -Parent
$ProjectRoot = Split-Path $ScriptDir -Parent
$ZipName = "tknd-website-update.zip"
$ZipPath = Join-Path $env:TEMP $ZipName

$exclude = @("node_modules", ".git", ".cursor", "deploy", "php-error.log", "*.log")
$tempDir = Join-Path $env:TEMP "tknd-website-update-temp"
if (Test-Path $tempDir) { Remove-Item $tempDir -Recurse -Force }
New-Item -ItemType Directory -Path $tempDir -Force | Out-Null

Write-Host "=== TKND Website Update ===" -ForegroundColor Cyan
Write-Host "Ziel: $SshHost : $RemotePath"

Get-ChildItem -Path $ProjectRoot -Force | Where-Object {
    $n = $_.Name
    $n -ne "deploy" -and $n -ne ".git" -and $n -ne ".cursor" -and $n -ne "node_modules"
} | ForEach-Object {
    $dest = Join-Path $tempDir $_.Name
    if ($_.PSIsContainer) {
        Copy-Item -Path $_.FullName -Destination $dest -Recurse -Force
    } else {
        Copy-Item -Path $_.FullName -Destination $dest -Force
    }
}
# config.crm.php und config.mail.php nicht mitliefern (Server behaelt seine)
foreach ($f in @("config.crm.php", "config.mail.php")) {
    $pf = Join-Path $tempDir $f
    if (Test-Path $pf) { Remove-Item $pf -Force }
}

Add-Type -AssemblyName System.IO.Compression.FileSystem
if (Test-Path $ZipPath) { Remove-Item $ZipPath -Force }
$zip = [System.IO.Compression.ZipFile]::Open($ZipPath, 'Create')
$tempDirFull = (Resolve-Path $tempDir).Path
Get-ChildItem -Path $tempDir -Recurse -Force | ForEach-Object {
    $rel = $_.FullName.Substring($tempDirFull.Length).TrimStart('\').Replace('\', '/')
    if ($rel -eq "") { return }
    if ($_.PSIsContainer) {
        $zip.CreateEntry($rel + "/") | Out-Null
    } else {
        [System.IO.Compression.ZipFileExtensions]::CreateEntryFromFile($zip, $_.FullName, $rel, 'Optimal') | Out-Null
    }
}
$zip.Dispose()
Remove-Item $tempDir -Recurse -Force
$zipSize = [math]::Round((Get-Item $ZipPath).Length / 1MB, 2)
Write-Host "ZIP: $zipSize MB" -ForegroundColor Green

Write-Host "Upload..." -ForegroundColor Yellow
& scp -o StrictHostKeyChecking=accept-new $ZipPath "${SshHost}:${RemotePath}/$ZipName"
if ($LASTEXITCODE -ne 0) { Write-Host "SCP fehlgeschlagen." -ForegroundColor Red; exit 1 }

$runner = @"
cd $RemotePath && unzip -o -q $ZipName && rm -f $ZipName && echo 'Website-Update fertig'
"@
$runnerFile = Join-Path $env:TEMP "run-website-update.sh"
[System.IO.File]::WriteAllText($runnerFile, $runner.Replace("`r", "") + "`n", [System.Text.UTF8Encoding]::new($false))
& scp -o StrictHostKeyChecking=accept-new $runnerFile "${SshHost}:${RemotePath}/run-website-update.sh"
if ($LASTEXITCODE -ne 0) { Remove-Item $runnerFile -Force -ErrorAction SilentlyContinue; exit 1 }
& ssh $SshHost "bash ${RemotePath}/run-website-update.sh"
& ssh $SshHost "rm -f ${RemotePath}/run-website-update.sh" 2>$null
Remove-Item $runnerFile -Force -ErrorAction SilentlyContinue
Remove-Item $ZipPath -Force -ErrorAction SilentlyContinue
Write-Host "Website-Update abgeschlossen." -ForegroundColor Green
