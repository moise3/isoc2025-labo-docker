# ISOC2025 Labo WebApp - Test Script for Windows PowerShell
Write-Host "================================================" -ForegroundColor Cyan
Write-Host "ISOC2025 Labo WebApp - Test Script" -ForegroundColor Cyan
Write-Host "================================================" -ForegroundColor Cyan
Write-Host ""

# Check if Docker is running
try {
    docker ps | Out-Null
    Write-Host "[OK] Docker is running" -ForegroundColor Green
} catch {
    Write-Host "[ERROR] Docker is not running or not installed!" -ForegroundColor Red
    Write-Host "Please start Docker Desktop and try again." -ForegroundColor Yellow
    Read-Host "Press Enter to exit"
    exit 1
}

Write-Host ""

# Check if docker-compose is available
try {
    $version = docker-compose --version
    Write-Host "[OK] Docker Compose is available: $version" -ForegroundColor Green
} catch {
    Write-Host "[ERROR] Docker Compose is not installed!" -ForegroundColor Red
    Read-Host "Press Enter to exit"
    exit 1
}

Write-Host ""

# Start containers
Write-Host "Starting containers..." -ForegroundColor Yellow
docker-compose up -d

if ($LASTEXITCODE -ne 0) {
    Write-Host "[ERROR] Failed to start containers!" -ForegroundColor Red
    Read-Host "Press Enter to exit"
    exit 1
}

Write-Host ""
Write-Host "[SUCCESS] Containers started successfully!" -ForegroundColor Green
Write-Host ""
Write-Host "Please wait 10 seconds for services to initialize..." -ForegroundColor Yellow
Start-Sleep -Seconds 10

Write-Host ""
Write-Host "================================================" -ForegroundColor Cyan
Write-Host "Services are running!" -ForegroundColor Green
Write-Host "================================================" -ForegroundColor Cyan
Write-Host ""
Write-Host "Web Application: " -NoNewline -ForegroundColor White
Write-Host "http://localhost" -ForegroundColor Cyan
Write-Host "PHP Info: " -NoNewline -ForegroundColor White
Write-Host "http://localhost/phpinfo.php" -ForegroundColor Cyan
Write-Host "DB Test: " -NoNewline -ForegroundColor White
Write-Host "http://localhost/db-test.php" -ForegroundColor Cyan
Write-Host ""
Write-Host "To view logs: " -NoNewline -ForegroundColor White
Write-Host "docker-compose logs -f" -ForegroundColor Yellow
Write-Host "To stop: " -NoNewline -ForegroundColor White
Write-Host "docker-compose down" -ForegroundColor Yellow
Write-Host ""
Read-Host "Press Enter to exit"

