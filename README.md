# File Uploader PHP

## Mission

### Objective
Develop a command-line application in PHP to process a local CSV file (feed.csv) and import its data into a database of your choice (e.g., MySQL, MongoDB). You are free to use any PHP library or framework you are comfortable with, as long as the solution is implemented in PHP.
The program should be designed with scalability and extensibility in mind. Additionally, ensure the application is thoroughly tested.
### Important Note
For legal reasons, please refrain from using the name "Kaufland" in your code or as part of the solution's name.
### Submission
Once the task is completed, package the project into a ZIP file and submit it to us.

## Implementation

### steps

- basic infrastructure and README.MD
- add symfony, doctrine and basic entities

### base commands

```
docker compose build
docker compose run app php bin/console doctrine:migrations:migrate --no-interaction
docker compose exec app php bin/console app:upload-csv-file task_examplecompany_csv_file/feed.csv "Test Product Import with Persistence"

docker compose exec app php bin/console doctrine:query:sql "SELECT * FROM file"
docker compose exec app php bin/console doctrine:query:sql "SELECT * FROM task"
docker compose exec app php bin/console doctrine:query:sql "SELECT * FROM task_message"
docker compose exec app php bin/console doctrine:query:sql "SELECT * FROM product"

docker compose exec app php bin/console app:upload-csv-file tests/Integration/Infrastructure/Repository/sample_products.csv "Test Product Import"
docker compose exec app php bin/console list 
docker compose exec app php bin/console app:upload-csv-file --help




```

