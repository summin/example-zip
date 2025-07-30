#!/bin/bash

# Fix Symfony 7.3 test configuration issue
# This script copies test.php to tests.php to fix the framework bundle bug

FRAMEWORK_CONFIG_DIR="vendor/symfony/framework-bundle/Resources/config"
SOURCE_FILE="$FRAMEWORK_CONFIG_DIR/test.php"
TARGET_FILE="$FRAMEWORK_CONFIG_DIR/tests.php"

if [ -f "$SOURCE_FILE" ] && [ ! -f "$TARGET_FILE" ]; then
    echo "Fixing Symfony test configuration..."
    cp "$SOURCE_FILE" "$TARGET_FILE"
    echo "Created $TARGET_FILE"
else
    echo "Test configuration already fixed or source file not found"
fi 