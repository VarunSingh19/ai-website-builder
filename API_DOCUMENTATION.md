# AI Website Builder - API Documentation

## Overview

The AI Website Builder API provides RESTful endpoints for user authentication, website generation, and AI prompt management using NVIDIA NIM API.

## Base URL

```
http://localhost:8000/api
```

## Authentication

All endpoints (except `/auth/register` and `/auth/login`) require Bearer token authentication using Laravel Sanctum.

### Headers

```
Authorization: Bearer YOUR_API_TOKEN
Content-Type: application/json
```

---

## Authentication Endpoints

### 1. Register User

**POST** `/auth/register`

Create a new user account.

**Request Body:**
```json
{
  "name": "John Doe",
  "email": "john@example.com",
  "password": "password123",
  "password_confirmation": "password123"
}
```

**Response (201):**
```json
{
  "success": true,
  "message": "User registered successfully",
  "data": {
    "user": {
      "id": 1,
      "name": "John Doe",
      "email": "john@example.com",
      "created_at": "2024-05-18T10:00:00Z",
      "updated_at": "2024-05-18T10:00:00Z"
    },
    "token": "1|abcdefghijklmnopqrstuvwxyz123456"
  }
}
```

**Validation Errors (422):**
```json
{
  "success": false,
  "message": "Registration failed",
  "errors": {
    "email": ["The email has already been taken."],
    "password": ["The password confirmation does not match."]
  }
}
```

---

### 2. Login User

**POST** `/auth/login`

Authenticate user and get API token.

**Request Body:**
```json
{
  "email": "john@example.com",
  "password": "password123"
}
```

**Response (200):**
```json
{
  "success": true,
  "message": "Login successful",
  "data": {
    "user": {
      "id": 1,
      "name": "John Doe",
      "email": "john@example.com"
    },
    "token": "1|abcdefghijklmnopqrstuvwxyz123456"
  }
}
```

---

### 3. Logout User

**POST** `/auth/logout` (Protected)

Revoke the current API token.

**Response (200):**
```json
{
  "success": true,
  "message": "Logout successful"
}
```

---

### 4. Get Current User

**GET** `/auth/me` (Protected)

Get authenticated user information.

**Response (200):**
```json
{
  "id": 1,
  "name": "John Doe",
  "email": "john@example.com",
  "email_verified_at": null,
  "created_at": "2024-05-18T10:00:00Z",
  "updated_at": "2024-05-18T10:00:00Z"
}
```

---

## Website Endpoints (CRUD)

### 1. Get All Websites (Paginated)

**GET** `/websites` (Protected)

List all websites belonging to authenticated user.

**Query Parameters:**
- `page` (int): Page number (default: 1)
- `per_page` (int): Items per page (default: 15, max: 100)

**Example:**
```
GET /api/websites?page=1&per_page=10
```

**Response (200):**
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "user_id": 1,
      "business_name": "Tech Startup",
      "business_type": "Software Development",
      "description": "A cutting-edge tech startup...",
      "website_title": "Welcome to Tech Startup",
      "tagline": "Innovation Delivered Daily",
      "about_section": "We are a leading software development company...",
      "services": [
        "Web Development",
        "Mobile Apps",
        "Cloud Solutions",
        "AI Integration",
        "Technical Support"
      ],
      "slug": "tech-startup-abc123",
      "is_published": false,
      "published_at": null,
      "service_count": 5,
      "created_at": "2024-05-18T10:00:00Z",
      "updated_at": "2024-05-18T10:00:00Z"
    }
  ],
  "pagination": {
    "total": 25,
    "per_page": 10,
    "current_page": 1,
    "last_page": 3,
    "from": 1,
    "to": 10
  }
}
```

---

### 2. Create Website (Generate with AI)

**POST** `/websites` (Protected)

Create a new website and generate content using NVIDIA NIM API.

**Request Body:**
```json
{
  "business_name": "Tech Startup",
  "business_type": "Software Development",
  "description": "A cutting-edge tech startup focusing on AI solutions and cloud infrastructure for enterprises."
}
```

**Response (201):**
```json
{
  "success": true,
  "message": "Website generated successfully",
  "data": {
    "id": 1,
    "user_id": 1,
    "business_name": "Tech Startup",
    "business_type": "Software Development",
    "description": "A cutting-edge tech startup...",
    "website_title": "Welcome to Tech Startup",
    "tagline": "Innovation Delivered Daily",
    "about_section": "We are a leading software development company...",
    "services": [
      "Web Development",
      "Mobile Apps",
      "Cloud Solutions",
      "AI Integration",
      "Technical Support"
    ],
    "slug": "tech-startup-abc123",
    "is_published": false,
    "service_count": 5,
    "created_at": "2024-05-18T10:00:00Z"
  },
  "cached": false,
  "remaining_generations": 4
}
```

**Rate Limit Exceeded (429):**
```json
{
  "success": false,
  "message": "Daily generation limit reached (5 per day)",
  "remaining": 0,
  "reset_in": "in 5 hours"
}
```

---

### 3. Get Specific Website

**GET** `/websites/{website_id}` (Protected)

Get details of a specific website.

**Response (200):**
```json
{
  "success": true,
  "data": {
    "id": 1,
    "user_id": 1,
    "business_name": "Tech Startup",
    "business_type": "Software Development",
    "website_title": "Welcome to Tech Startup",
    "tagline": "Innovation Delivered Daily",
    "about_section": "...",
    "services": [...],
    "slug": "tech-startup-abc123",
    "is_published": false,
    "service_count": 5,
    "created_at": "2024-05-18T10:00:00Z"
  }
}
```

---

### 4. Update Website

**PUT** `/websites/{website_id}` (Protected)

Update website details.

**Request Body (all fields optional):**
```json
{
  "business_name": "Updated Tech Startup",
  "website_title": "Updated Title",
  "tagline": "New Tagline",
  "services": ["New Service 1", "New Service 2"]
}
```

**Response (200):**
```json
{
  "success": true,
  "message": "Website updated successfully",
  "data": {
    "id": 1,
    "business_name": "Updated Tech Startup",
    "website_title": "Updated Title",
    "tagline": "New Tagline",
    "services": ["New Service 1", "New Service 2"],
    "updated_at": "2024-05-18T11:00:00Z"
  }
}
```

---

### 5. Delete Website

**DELETE** `/websites/{website_id}` (Protected)

Soft delete a website (can be restored from soft-deleted status).

**Response (200):**
```json
{
  "success": true,
  "message": "Website deleted successfully"
}
```

---

### 6. Publish Website

**POST** `/websites/{website_id}/publish` (Protected)

Mark a website as published.

**Response (200):**
```json
{
  "success": true,
  "message": "Website published successfully",
  "data": {
    "id": 1,
    "is_published": true,
    "published_at": "2024-05-18T11:00:00Z"
  }
}
```

---

## Prompt History Endpoints

### 1. Get All Prompt Histories (Paginated)

**GET** `/prompt-histories` (Protected)

Get all prompt histories for authenticated user.

**Query Parameters:**
- `page` (int): Page number (default: 1)
- `per_page` (int): Items per page (default: 25)
- `status` (string): Filter by status - `success` or `failed` (optional)

**Response (200):**
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "user_id": 1,
      "website_id": 1,
      "prompt": "Generate website content for: Tech Startup (Software Development)...",
      "response_data": {
        "website_title": "Welcome to Tech Startup",
        "tagline": "Innovation Delivered Daily",
        "about_section": "...",
        "services": [...]
      },
      "status": "success",
      "response_time_ms": 2341,
      "model_used": "meta/llama-2-7b-chat",
      "created_at": "2024-05-18T10:00:00Z"
    }
  ],
  "pagination": {
    "total": 10,
    "per_page": 25,
    "current_page": 1,
    "last_page": 1,
    "from": 1,
    "to": 10
  }
}
```

---

### 2. Get Specific Prompt History

**GET** `/prompt-histories/{history_id}` (Protected)

Get details of a specific prompt history.

**Response (200):**
```json
{
  "success": true,
  "data": {
    "id": 1,
    "user_id": 1,
    "website_id": 1,
    "prompt": "...",
    "response_data": {...},
    "status": "success",
    "response_time_ms": 2341,
    "model_used": "meta/llama-2-7b-chat",
    "created_at": "2024-05-18T10:00:00Z"
  }
}
```

---

### 3. Get Website Prompt Histories

**GET** `/prompt-histories/website/{website_id}` (Protected)

Get all prompts associated with a specific website.

**Response (200):**
```json
{
  "success": true,
  "data": [...],
  "pagination": {...}
}
```

---

### 4. Get Prompt Statistics

**GET** `/prompt-histories/statistics` (Protected)

Get aggregated statistics about prompt usage.

**Response (200):**
```json
{
  "success": true,
  "data": {
    "total_prompts": 10,
    "successful_prompts": 9,
    "failed_prompts": 1,
    "success_rate": 90,
    "average_response_time_ms": 2200,
    "total_websites_generated": 5
  }
}
```

---

## Generation Limit Endpoints

### 1. Get Generation Limit Status

**GET** `/generation-limit/status` (Protected)

Get current daily generation limit status.

**Response (200):**
```json
{
  "success": true,
  "data": {
    "daily_limit": 5,
    "generations_today": 2,
    "remaining": 3,
    "can_generate": true,
    "limit_reset_date": "2024-05-18",
    "time_until_reset": "in 5 hours",
    "last_generation_at": "2024-05-18T11:00:00Z"
  }
}
```

---

### 2. Get Generation History

**GET** `/generation-limit/history` (Protected)

Get generation activity history for today.

**Response (200):**
```json
{
  "success": true,
  "data": {
    "generation_history": [
      "2024-05-18T10:15:30Z",
      "2024-05-18T10:45:20Z"
    ],
    "count": 2,
    "recent_generations": [
      "2024-05-18T10:15:30Z",
      "2024-05-18T10:45:20Z"
    ]
  }
}
```

---

## Error Responses

### Validation Error (422)

```json
{
  "success": false,
  "message": "Validation failed",
  "errors": {
    "business_name": [
      "The business name field is required."
    ],
    "description": [
      "The description must be at least 10 characters."
    ]
  }
}
```

### Unauthorized (401)

```json
{
  "success": false,
  "message": "Unauthenticated",
  "error": "Token not provided"
}
```

### Forbidden (403)

```json
{
  "success": false,
  "message": "Unauthorized",
  "error": "You do not have permission to access this resource"
}
```

### Not Found (404)

```json
{
  "success": false,
  "message": "Resource not found",
  "error": "The requested resource does not exist"
}
```

### Server Error (500)

```json
{
  "success": false,
  "message": "An error occurred",
  "error": "Internal server error"
}
```

---

## Rate Limiting

- **Generation Limit**: 5 websites per user per day
- **API Rate Limit**: Configurable (see `/generation-limit/status`)

---

## Caching

- Generated website content is cached for **24 hours**
- Duplicate requests with identical business information return cached results
- Cache key includes: business name + type + description

---

## Example Usage

### Complete Workflow

```bash
# 1. Register
curl -X POST http://localhost:8000/api/auth/register \
  -H "Content-Type: application/json" \
  -d '{
    "name": "John Doe",
    "email": "john@example.com",
    "password": "password123",
    "password_confirmation": "password123"
  }'

# Store the returned token

# 2. Create Website (Generate with AI)
curl -X POST http://localhost:8000/api/websites \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "business_name": "Tech Startup",
    "business_type": "Software Development",
    "description": "A cutting-edge tech startup..."
  }'

# 3. Get All Websites
curl -X GET "http://localhost:8000/api/websites?page=1&per_page=10" \
  -H "Authorization: Bearer YOUR_TOKEN"

# 4. Check Generation Limit
curl -X GET http://localhost:8000/api/generation-limit/status \
  -H "Authorization: Bearer YOUR_TOKEN"

# 5. Logout
curl -X POST http://localhost:8000/api/auth/logout \
  -H "Authorization: Bearer YOUR_TOKEN"
```

---

## Response Format

All responses follow this consistent format:

```json
{
  "success": true/false,
  "message": "Human readable message",
  "data": {},
  "errors": {} // Only in case of validation errors
}
```

---

## Technologies Used

- **Framework**: Laravel 11
- **Authentication**: Laravel Sanctum
- **AI Service**: NVIDIA NIM API
- **Caching**: Laravel Cache (File-based for development)
- **Database**: SQLite (development), PostgreSQL (production)

---

## Support

For issues or questions, refer to:
- `/implementation_guide.md` - Full implementation details
- `/README.md` - Project overview
- NVIDIA NIM docs: https://build.nvidia.com/
