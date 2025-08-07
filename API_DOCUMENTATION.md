# Product API Documentation

This document describes the REST API endpoints for the Product controller.

## Base URL
All endpoints are prefixed with `/api/products`

## Endpoints

### 1. Get Product by ID
**GET** `/api/products/{id}`

Retrieves a product by its database ID.

**Parameters:**
- `id` (integer, required): The product ID

**Response:**
- `200 OK`: Product found and returned
- `404 Not Found`: Product not found
- `500 Internal Server Error`: Server error

**Example:**
```bash
GET /api/products/1
```

### 2. Get Product by Identifier
**GET** `/api/products/identifier/{type}/{value}`

Retrieves a product by its identifier type and value.

**Parameters:**
- `type` (string, required): The identifier type (e.g., "ean", "sku", "upc")
- `value` (string, required): The identifier value

**Response:**
- `200 OK`: Product found and returned
- `400 Bad Request`: Invalid identifier type
- `404 Not Found`: Product not found
- `500 Internal Server Error`: Server error

**Example:**
```bash
GET /api/products/identifier/ean/1234567890123
```

### 3. Search Products
**GET** `/api/products/search`

Searches for products by identifier value, optionally filtering by type.

**Query Parameters:**
- `identifier` (string, required): The identifier value to search for
- `type` (string, optional): The identifier type to filter by

**Response:**
- `200 OK`: Product found and returned
- `400 Bad Request`: Missing identifier or invalid type
- `404 Not Found`: Product not found
- `500 Internal Server Error`: Server error

**Examples:**
```bash
# Search by any identifier value
GET /api/products/search?identifier=1234567890123

# Search by specific identifier type
GET /api/products/search?identifier=1234567890123&type=ean
```

### 4. List All Products
**GET** `/api/products/list`

Retrieves all products with their identifiers.

**Response:**
- `200 OK`: List of products returned
- `500 Internal Server Error`: Server error

**Example:**
```bash
GET /api/products/list
```

## Response Format

All successful responses return JSON with the following structure:

```json
{
  "id": 1,
  "createdAt": "2024-01-01 12:00:00",
  "updatedAt": "2024-01-01 12:00:00",
  "productInfos": [
    {
      "id": 1,
      "name": "Product Name",
      "description": "Product Description",
      "language": "en",
      "createdAt": "2024-01-01 12:00:00",
      "updatedAt": "2024-01-01 12:00:00"
    }
  ],
  "productIdentifiers": [
    {
      "id": 1,
      "value": "1234567890123",
      "type": "ean",
      "createdAt": "2024-01-01 12:00:00",
      "updatedAt": "2024-01-01 12:00:00"
    }
  ],
  "productResources": [
    {
      "id": 1,
      "url": "https://example.com/image.jpg",
      "type": "image",
      "locationType": "external",
      "createdAt": "2024-01-01 12:00:00",
      "updatedAt": "2024-01-01 12:00:00"
    }
  ]
}
```

## Error Response Format

Error responses return JSON with the following structure:

```json
{
  "error": "Error message description"
}
```

## Testing the API

You can test the API endpoints using curl or any HTTP client:

```bash
# Test the list endpoint
curl -X GET http://localhost:8080/api/products/list

# Test getting a product by ID
curl -X GET http://localhost:8080/api/products/1

# Test searching by identifier
curl -X GET "http://localhost:8080/api/products/search?identifier=1234567890123"
```

## Running Tests

To run the controller tests:

```bash
docker compose exec app php bin/phpunit tests/Integration/Controller/ProductControllerTest.php
``` 