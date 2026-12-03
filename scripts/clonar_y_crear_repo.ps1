param(
    [string]$NewRepoName = "",
    [ValidateSet("public", "private")]
    [string]$Visibility = "public",
    [string]$SourceRepo = "https://github.com/allanperezro123-beep/pethome-lina.git",
    [string]$TargetDir = ""
)

$ErrorActionPreference = "Stop"

Write-Host "====================================================" -ForegroundColor Cyan
Write-Host "  PetHome - Clonar proyecto y crear nuevo repo" -ForegroundColor Cyan
Write-Host "====================================================" -ForegroundColor Cyan

if (-not (Get-Command git -ErrorAction SilentlyContinue)) {
    Write-Error "Necesitas tener Git instalado."
}
if (-not (Get-Command gh -ErrorAction SilentlyContinue)) {
    Write-Error "Necesitas tener GitHub CLI (gh) instalado: https://cli.github.com/"
}

# Verificar sesion en GitHub CLI
$authCheck = gh auth status 2>&1
if ($LASTEXITCODE -ne 0) {
    Write-Host "No has iniciado sesion en GitHub CLI. Abriendo gh auth login..." -ForegroundColor Yellow
    gh auth login
    if ($LASTEXITCODE -ne 0) { throw "No se pudo autenticar en GitHub." }
}

if ([string]::IsNullOrWhiteSpace($NewRepoName)) {
    $NewRepoName = Read-Host "Nombre para tu nuevo repositorio en GitHub (ej. mi-pethome)"
}
if ([string]::IsNullOrWhiteSpace($NewRepoName)) {
    throw "Debes escribir un nombre de repositorio."
}

$visInput = Read-Host "Visibilidad [public/private] (Enter = $Visibility)"
if (-not [string]::IsNullOrWhiteSpace($visInput)) {
    $Visibility = $visInput.Trim().ToLower()
}

if ([string]::IsNullOrWhiteSpace($TargetDir)) {
    $TargetDir = Join-Path (Get-Location) $NewRepoName
}

if (Test-Path $TargetDir) {
    throw "La carpeta destino ya existe: $TargetDir"
}

Write-Host "`n[1/3] Clonando repositorio completo con todo el historial de commits..." -ForegroundColor Green
git clone $SourceRepo $TargetDir
if ($LASTEXITCODE -ne 0) { throw "Fallo al clonar $SourceRepo" }

Push-Location $TargetDir
try {
    Write-Host "`n[2/3] Creando repositorio '$NewRepoName' ($Visibility) en tu GitHub..." -ForegroundColor Green
    $flag = if ($Visibility -eq "private") { "--private" } else { "--public" }
    gh repo create $NewRepoName $flag --confirm 2>$null
    if ($LASTEXITCODE -ne 0) {
        gh repo create $NewRepoName $flag
        if ($LASTEXITCODE -ne 0) { throw "No se pudo crear el repositorio en GitHub." }
    }

    $ghUser = (gh api user --jq ".login").Trim()
    $newRemoteUrl = "https://github.com/$ghUser/$NewRepoName.git"

    Write-Host "`n[3/3] Conectando nuevo origin y subiendo todos los commits y tags..." -ForegroundColor Green
    git remote set-url origin $newRemoteUrl
    git push -u origin --all
    git push origin --tags

    Write-Host "`n====================================================" -ForegroundColor Green
    Write-Host "  Listo! Repositorio creado con los mismos commits:" -ForegroundColor Green
    Write-Host "  URL:     https://github.com/$ghUser/$NewRepoName" -ForegroundColor White
    Write-Host "  Carpeta: $TargetDir" -ForegroundColor White
    Write-Host "====================================================" -ForegroundColor Green
    git log -n 10 --oneline
}
finally {
    Pop-Location
}
