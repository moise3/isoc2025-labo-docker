#!/bin/bash
# ISOC2025 Labo WebApp - Test Script for Linux/Mac

echo "================================================"
echo "ISOC2025 Labo WebApp - Test Script"
echo "================================================"
echo ""

# Check if Docker is running
if ! docker ps > /dev/null 2>&1; then
    echo "[ERROR] Docker is not running or not installed!"
    exit 1
fi

echo "[OK] Docker is running"
echo ""

# Check if docker-compose is available
if ! command -v docker-compose &> /dev/null; then
    echo "[ERROR] Docker Compose is not installed!"
    exit 1
fi

echo "[OK] Docker Compose is available"
echo ""

# Start containers
echo "Starting containers..."
docker-compose up -d

if [ $? -ne 0 ]; then
    echo "[ERROR] Failed to start containers!"
    exit 1
fi

echo ""
echo "[SUCCESS] Containers started successfully!"
echo ""
echo "Please wait 10 seconds for services to initialize..."
sleep 10

echo ""
echo "================================================"
echo "Services are running!"
echo "================================================"
echo ""
echo "Web Application: http://localhost"
echo "PHP Info: http://localhost/phpinfo.php"
echo "DB Test: http://localhost/db-test.php"
echo ""
echo "To view logs: docker-compose logs -f"
echo "To stop: docker-compose down"
echo ""

