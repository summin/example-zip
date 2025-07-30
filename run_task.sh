#!/bin/bash

echo "Starting CSV upload and processing workflow..."

cp .env.example .env

echo "Building Docker containers..."
docker compose build --no-cache

docker compose up -d

echo "Running composer update"
docker compose exec app composer install

echo "Running database migrations..."
docker compose exec app php bin/console doctrine:migrations:migrate --no-interaction

echo "Uploading and processing CSV file..."
docker compose exec app php bin/console app:upload-csv-file task_examplecompany_csv_file/feed.csv "Test Product Import with Persistence"

echo ""
echo "Checking results..."
echo ""

echo "Files in database:"
docker compose exec app php bin/console doctrine:query:sql "SELECT * FROM file"

echo "Tasks in database:"
docker compose exec app php bin/console doctrine:query:sql "SELECT * FROM task"

echo "Task messages:"
docker compose exec app php bin/console doctrine:query:sql "SELECT * FROM task_message"

echo "Products in database:"
docker compose exec app php bin/console doctrine:query:sql "SELECT * FROM product"
echo "Products Resources in database:"
docker compose exec app php bin/console doctrine:query:sql "SELECT * FROM product_resource"
echo "Products Infos in database:"
docker compose exec app php bin/console doctrine:query:sql "SELECT * FROM product_info"
echo "Products Identifiers in database:"
docker compose exec app php bin/console doctrine:query:sql "SELECT * FROM product_identifier"

echo "Products Inventory in database:"
docker compose exec app php bin/console doctrine:query:sql "SELECT * FROM product_inventory"

echo "Workflow completed!"
