# API Reference

This document provides an overview of the API endpoints available in the Foodie platform.

## Overview

The Foodie platform exposes RESTful APIs for integration with mobile applications and third-party services.

## Base URL

```
https://your-domain.com/api
```

## Authentication

Most API endpoints require authentication using Bearer tokens.

### Login
```
POST /api/login
```

**Request Body:**
```json
{
    "email": "user@example.com",
    "password": "password123"
}
```

**Response:**
```json
{
    "success": true,
    "token": "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9...",
    "user": {
        "id": 1,
        "name": "John Doe",
        "email": "user@example.com"
    }
}
```

### Register
```
POST /api/register
```

**Request Body:**
```json
{
    "name": "John Doe",
    "email": "user@example.com",
    "password": "password123",
    "password_confirmation": "password123",
    "phone": "+1234567890"
}
```

## Restaurant Endpoints

### List Restaurants
```
GET /api/restaurants
```

**Query Parameters:**
- `page` - Page number for pagination
- `limit` - Items per page
- `category` - Filter by category ID
- `search` - Search term

**Response:**
```json
{
    "success": true,
    "data": [
        {
            "id": 1,
            "name": "Restaurant Name",
            "description": "Description",
            "rating": 4.5,
            "delivery_time": "30-45 min",
            "image": "https://..."
        }
    ],
    "pagination": {
        "current_page": 1,
        "total_pages": 10,
        "total_items": 100
    }
}
```

### Get Restaurant Details
```
GET /api/restaurants/{id}
```

### Get Restaurant Menu
```
GET /api/restaurants/{id}/menu
```

## Menu Endpoints

### List Categories
```
GET /api/categories
```

### Get Menu Items
```
GET /api/menu-items
```

**Query Parameters:**
- `restaurant_id` - Filter by restaurant
- `category_id` - Filter by category

## Order Endpoints

### Create Order
```
POST /api/orders
```

**Headers:**
```
Authorization: Bearer {token}
```

**Request Body:**
```json
{
    "restaurant_id": 1,
    "items": [
        {
            "menu_item_id": 1,
            "quantity": 2,
            "variations": [],
            "special_instructions": "No onions"
        }
    ],
    "delivery_address_id": 1,
    "payment_method": "cod",
    "coupon_code": "SAVE10"
}
```

### Get Order Details
```
GET /api/orders/{id}
```

### List User Orders
```
GET /api/orders
```

### Track Order
```
GET /api/orders/{id}/track
```

## User Endpoints

### Get Profile
```
GET /api/profile
```

### Update Profile
```
PUT /api/profile
```

### Get Addresses
```
GET /api/addresses
```

### Add Address
```
POST /api/addresses
```

### Update Address
```
PUT /api/addresses/{id}
```

### Delete Address
```
DELETE /api/addresses/{id}
```

## Cart Endpoints

### Get Cart
```
GET /api/cart
```

### Add to Cart
```
POST /api/cart
```

### Update Cart Item
```
PUT /api/cart/{item_id}
```

### Remove from Cart
```
DELETE /api/cart/{item_id}
```

### Clear Cart
```
DELETE /api/cart
```

## Payment Endpoints

### Get Payment Methods
```
GET /api/payment-methods
```

### Process Payment
```
POST /api/payments
```

### Verify Payment
```
POST /api/payments/verify
```

## Review Endpoints

### Submit Review
```
POST /api/reviews
```

**Request Body:**
```json
{
    "order_id": 1,
    "rating": 5,
    "comment": "Great food and fast delivery!"
}
```

### Get Restaurant Reviews
```
GET /api/restaurants/{id}/reviews
```

## Coupon Endpoints

### Validate Coupon
```
POST /api/coupons/validate
```

**Request Body:**
```json
{
    "code": "SAVE10",
    "order_total": 500
}
```

## Error Responses

All API errors follow this format:

```json
{
    "success": false,
    "message": "Error description",
    "errors": {
        "field_name": ["Validation error message"]
    }
}
```

### HTTP Status Codes

- `200` - Success
- `201` - Created
- `400` - Bad Request
- `401` - Unauthorized
- `403` - Forbidden
- `404` - Not Found
- `422` - Validation Error
- `500` - Server Error

## Rate Limiting

API requests are rate-limited to prevent abuse:
- 60 requests per minute for authenticated users
- 30 requests per minute for unauthenticated users

## Webhooks

The platform supports webhooks for order status updates. Configure webhook URLs in the Admin Panel.

### Order Status Webhook
```json
{
    "event": "order.status_changed",
    "order_id": 123,
    "status": "delivered",
    "timestamp": "2024-01-01T12:00:00Z"
}
```

## SDK and Libraries

For mobile app development, consider using the official SDKs (if available) or standard HTTP libraries to interact with these APIs.
