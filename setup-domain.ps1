# Script para configurar el dominio virtual biomont.test en Windows
# Debe ejecutarse como Administrador

$hostsPath = "$env:SystemRoot\System32\drivers\etc\hosts"
$domain = "biomont.test"
$ipAddress = "127.0.0.1"
$entry = "$ipAddress    $domain"

Write-Host "Configurando dominio virtual: $domain" -ForegroundColor Cyan

# Verificar si el script se ejecuta como administrador
$isAdmin = ([Security.Principal.WindowsPrincipal] [Security.Principal.WindowsIdentity]::GetCurrent()).IsInRole([Security.Principal.WindowsBuiltInRole]::Administrator)

if (-not $isAdmin) {
    Write-Host "ERROR: Este script debe ejecutarse como Administrador" -ForegroundColor Red
    Write-Host "Por favor, ejecuta PowerShell como Administrador y vuelve a intentar." -ForegroundColor Yellow
    exit 1
}

# Verificar si la entrada ya existe
$hostsContent = Get-Content $hostsPath -ErrorAction SilentlyContinue
$entryExists = $hostsContent | Select-String -Pattern $domain -Quiet

if ($entryExists) {
    Write-Host "La entrada para $domain ya existe en el archivo hosts." -ForegroundColor Yellow
    Write-Host "No se realizarán cambios." -ForegroundColor Yellow
} else {
    try {
        # Agregar la entrada al archivo hosts
        Add-Content -Path $hostsPath -Value $entry -ErrorAction Stop
        Write-Host "Entrada agregada exitosamente: $entry" -ForegroundColor Green
    } catch {
        Write-Host "ERROR al agregar la entrada: $_" -ForegroundColor Red
        exit 1
    }
}

# Limpiar caché DNS
Write-Host "`nLimpiando caché DNS..." -ForegroundColor Cyan
try {
    ipconfig /flushdns | Out-Null
    Write-Host "Caché DNS limpiado exitosamente." -ForegroundColor Green
} catch {
    Write-Host "ADVERTENCIA: No se pudo limpiar el caché DNS: $_" -ForegroundColor Yellow
}

Write-Host "`nConfiguración completada!" -ForegroundColor Green
Write-Host "Ahora puedes acceder a tu sitio en: http://$domain" -ForegroundColor Cyan
Write-Host "Si Laragon no está ejecutándose, inícialo y reinicia los servicios." -ForegroundColor Yellow

