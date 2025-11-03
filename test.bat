@echo off
REM ISOC2025 Labo WebApp - Test Script for Windows
echo ================================================
echo ISOC2025 Labo WebApp - Test Script
echo ================================================
echo.

REM Check if Docker is running
docker ps >nul 2>&1
if %errorlevel% neq 0 (
    echo [ERROR] Docker is not running or not installed!
    echo Please start Docker Desktop and try again.
    pause
    exit /b 1
)

echo [OK] Docker is running
echo.

REM Check if docker-compose is available
docker-compose --version >nul 2>&1
if %errorlevel% neq 0 (
    echo [ERROR] Docker Compose is not installed!
    pause
    exit /b 1
)

echo [OK] Docker Compose is available
echo.

REM Start containers
echo Starting containers...
docker-compose up -d

if %errorlevel% neq 0 (
    echo [ERROR] Failed to start containers!
    pause
    exit /b 1
)

echo.
echo [SUCCESS] Containers started successfully!
echo.
echo Please wait 10 seconds for services to initialize...
timeout /t 10 /nobreak >nul

echo.
echo ================================================
echo Services are running!
echo ================================================
echo.
echo Web Application: http://localhost
echo PHP Info: http://localhost/phpinfo.php
echo DB Test: http://localhost/db-test.php
echo.
echo To view logs: docker-compose logs -f
echo To stop: docker-compose down
echo.
pause

