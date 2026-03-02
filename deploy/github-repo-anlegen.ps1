# TKND Final Website – GitHub-Repo anlegen und ersten Push ausführen
# Voraussetzung: Git installiert, du bist auf GitHub eingeloggt

$ErrorActionPreference = "Stop"
$ProjectRoot = Split-Path (Split-Path $MyInvocation.MyCommand.Path -Parent) -Parent
$git = "C:\Program Files\Git\cmd\git.exe"

Set-Location $ProjectRoot

# 1) GitHub-Seite zum Anlegen eines neuen Repos öffnen (Name/Description vorausgefüllt)
$newRepoUrl = "https://github.com/new?name=tknd-unity-website&description=TKND+Unity+GbR+Website+%E2%80%93+IT-Rollouts%2C+IT-Support%2C+Projektbesetzung"
Write-Host "Öffne GitHub: Neues Repository anlegen..." -ForegroundColor Cyan
Start-Process $newRepoUrl

Write-Host ""
Write-Host "Schritte:" -ForegroundColor Yellow
Write-Host "  1. Auf der geöffneten Seite auf 'Create repository' klicken (ggf. vorher einloggen)."
Write-Host "  2. Repository-URL kopieren (z.B. https://github.com/DEIN-USER/tknd-unity-website.git)"
Write-Host ""

$repoUrl = Read-Host "Repository-URL einfügen (z.B. https://github.com/username/tknd-unity-website.git)"

if ([string]::IsNullOrWhiteSpace($repoUrl)) {
    Write-Host "Keine URL eingegeben. Abbruch." -ForegroundColor Red
    exit 1
}

$repoUrl = $repoUrl.Trim()
if (-not $repoUrl.EndsWith(".git")) { $repoUrl = $repoUrl + ".git" }

Write-Host "Remote 'origin' wird hinzugefügt und gepusht..." -ForegroundColor Cyan
& $git remote add origin $repoUrl 2>&1
if ($LASTEXITCODE -ne 0) {
    # Vielleicht existiert origin schon
    & $git remote set-url origin $repoUrl 2>&1
}

& $git branch -M main 2>&1
& $git push -u origin main 2>&1

if ($LASTEXITCODE -eq 0) {
    Write-Host "Push abgeschlossen. Repo: $repoUrl" -ForegroundColor Green
} else {
    Write-Host "Push fehlgeschlagen. Bitte prüfen: eingeloggt? Repo auf GitHub angelegt?" -ForegroundColor Red
    exit 1
}
