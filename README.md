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
docker compose run app php bin/console doctrine:migrations:diff
docker compose run app php bin/console doctrine:migrations:migrate --no-interaction
```

