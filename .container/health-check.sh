#!/bin/bash

# Health check script for nginx and PHP-FPM

echo "Checking nginx container..."
if curl -f http://localhost:8080/health > /dev/null 2>&1; then
    echo "✅ Nginx is running and responding"
else
    echo "❌ Nginx is not responding"
    exit 1
fi

echo "Checking PHP-FPM..."
if curl -f http://localhost:8080/ > /dev/null 2>&1; then
    echo "✅ PHP-FPM is working with nginx"
else
    echo "❌ PHP-FPM is not working properly"
    exit 1
fi

echo "✅ All services are healthy!" 