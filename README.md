# File Uploader PHP

## Implementation

### Architecture Overview

This solution implements a robust CSV file processing system using **Domain-Driven Design (DDD)** principles with a lean towards **Command Query Responsibility Segregation (CQRS)** patterns. The architecture emphasizes:

- **Domain Layer**: Pure business logic with aggregates, entities, and value objects
- **Application Layer**: Use cases and orchestration services
- **Infrastructure Layer**: External concerns like databases and file systems
- **Separation of Commands and Queries**: Clear distinction between write operations and read operations


### How to run
- you need to have docker installed (tested on osx)
- generally running ./run_task will do everything, including loading the feed.csv file
- tests can be run voluntary. it is not scripted, but they have to pass. I must admit that I would add more tests

### Docker Services
The application runs with the following Docker services:
- **nginx**: Web server (port 8080)
- **app**: PHP-FPM application server
- **db**: MySQL database (port 3306)

To start all services:
```bash
docker compose up -d
```

To check service health:
```bash
./.container/health-check.sh
```

### What is Implemented

#### 1. **Domain Layer (Core Business Logic)**
- **Aggregates**: `Product` (root aggregate), `Task`, `File`
- **Entities**: `ProductInfo`, `ProductIdentifier`, `ProductResource`, `ProductInventory`, `TaskMessage`
- **Value Objects**: Enums for `Language`, `TaskStatus`, `TaskMessageType`, `ProductIdentifierType`, `ProductResourceType`, `FileDataType`, `FileStorageType`
- **Commands**: `ProductCreateCommand`, `ProductInventoryPriceUpdateCommand`, `ProductInventoryQuantityUpdateCommand`
- **Repositories**: Interfaces and implementations following DDD repository pattern

#### 2. **Application Layer (Use Cases)**
- **File Upload Service**: Handles file uploads and local storage
- **Task Processing Service**: Orchestrates CSV processing workflow
- **CSV Product Parser**: Parses CSV data into domain objects
- **Console Commands**: `UploadCsvFileCommand` for CLI interface

#### 3. **Infrastructure Layer (External Concerns)**
- **Repositories**: Doctrine ORM implementations
- **File Storage**: Local file system storage
- **Database**: MySQL with Doctrine migrations
- **Docker**: Containerized development environment

#### 4. **CQRS Implementation**
- **Commands**: File upload, task creation, product creation
- **Queries**: Repository methods for finding products by identifiers
- **Event Sourcing Ready**: Task messages track processing events
- **Read/Write Separation**: Different repositories for different concerns

### Key Features Implemented

#### **CSV Processing Pipeline**
1. **File Upload**: Copies CSV to local storage and creates `File` entity
2. **Task Creation**: Creates `Task` entity to track processing status
3. **CSV Parsing**: Parses CSV into domain objects (Product, ProductInfo, ProductIdentifier, ProductResource, ProductInventory)
4. **Data Persistence**: Two-phase persistence (products first, then inventories)
5. **Status Tracking**: Task messages record processing events and errors
6. **Error Handling**: Comprehensive error handling with task status updates

#### **Domain Model Highlights**
- **Product Aggregate**: Root entity managing related entities (ProductInfo, ProductIdentifier, ProductResource)
- **Task Aggregate**: Tracks processing status with TaskMessage entities
- **File Entity**: Represents uploaded files with metadata
- **ProductInventory**: Separate entity for inventory data (price, quantity)

#### **Scalability & Extensibility**
- **Repository Pattern**: Easy to swap implementations
- **Service Layer**: Business logic isolated from infrastructure
- **Event-Driven**: Task messages enable audit trails
- **Modular Design**: Easy to add new file types, parsers, or storage backends

### Testing Strategy
- **Unit Tests**: Domain logic and services
- **Integration Tests**: Repository implementations and CSV processing
- **End-to-End Tests**: Complete workflow testing
- **Test Isolation**: Database cleanup between tests

### DDD Principles Applied
- **Ubiquitous Language**: Clear domain terminology throughout codebase
- **Bounded Contexts**: Clear separation between different domain areas
- **Aggregates**: Product and Task as consistency boundaries
- **Domain Events**: Task messages as event tracking
- **Repository Pattern**: Clean data access abstraction

### CQRS Patterns Implementation attempt(not complete, more work needed)
- **Command Side**: File upload, task creation, product persistence
- **Query Side**: Repository finder methods, database queries
- **Read/Write Models**: Separate concerns for different operations

### project evolution steps

- basic infrastructure and README.MD
- add Docker containerization
- add symfony, doctrine and basic entities
- implement DDD architecture with aggregates and entities
- create application layer with services and use cases
- implement CSV parsing with domain object mapping
- add task processing with status tracking
- implement product inventory handling
- create comprehensive test suite


### base commands

```bash
# Build and start all services
docker compose build
docker compose up -d

# Database operations
docker compose run app php bin/console doctrine:migrations:diff
docker compose run app php bin/console doctrine:migrations:migrate --no-interaction

# Application commands
docker compose exec app php bin/console app:upload-csv-file task_examplecompany_csv_file/feed.csv "Test Product Import with Persistence"
docker compose exec app php bin/console app:upload-csv-file tests/Integration/Infrastructure/Repository/sample_products.csv "Test Product Import"
docker compose exec app php bin/console list 
docker compose exec app php bin/console app:upload-csv-file --help

# Health checks
./.container/health-check.sh

# View logs
docker compose logs nginx
docker compose logs app
```

### API Endpoints

The application now includes a REST API for accessing Product data:

- **GET** `/api/products/{id}` - Get product by ID
- **GET** `/api/products/identifier/{type}/{value}` - Get product by identifier
- **GET** `/api/products/search?identifier={value}&type={type}` - Search products
- **GET** `/api/products/list` - List all products

For detailed API documentation, see [API_DOCUMENTATION.md](API_DOCUMENTATION.md).

