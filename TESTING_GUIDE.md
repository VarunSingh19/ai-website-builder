# AI Website Builder - Testing Guide

## Setup for Testing

### 1. Install Dependencies

```bash
composer install
```

### 2. Setup Environment

```bash
cp .env.example .env
```

### 3. Generate App Key

```bash
php artisan key:generate
```

### 4. Create SQLite Database

```bash
touch database/database.sqlite
```

### 5. Run Migrations

```bash
php artisan migrate
```

### 6. Start Development Server

```bash
php artisan serve --port=8000
```

The API will be available at: **http://localhost:8000/api**

---

## Using Postman for Testing

### 1. Import the Collection

1. Open Postman
2. Click **Import** → **Paste Raw Text**
3. Copy the Postman Collection JSON below and paste it
4. Click **Import**

### 2. Set Environment Variables

In Postman, create an environment with:
- `base_url`: `http://localhost:8000/api`
- `token`: (will be auto-populated after login)

---

## Test Scenarios

### Scenario 1: User Registration & Login

#### Step 1: Register New User

**Endpoint**: `POST /auth/register`

```bash
curl -X POST http://localhost:8000/api/auth/register \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Test User",
    "email": "testuser@example.com",
    "password": "testpassword123",
    "password_confirmation": "testpassword123"
  }'
```

**Expected Response (201)**:
```json
{
  "success": true,
  "message": "User registered successfully",
  "data": {
    "user": {
      "id": 1,
      "name": "Test User",
      "email": "testuser@example.com"
    },
    "token": "1|abcdef..."
  }
}
```

**Save the token for next requests!**

---

#### Step 2: Login

**Endpoint**: `POST /auth/login`

```bash
curl -X POST http://localhost:8000/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "testuser@example.com",
    "password": "testpassword123"
  }'
```

**Expected Response (200)**:
```json
{
  "success": true,
  "message": "Login successful",
  "data": {
    "user": {...},
    "token": "2|abcdef..."
  }
}
```

---

### Scenario 2: Website Generation

#### Step 1: Generate Website Content

**Endpoint**: `POST /websites`

```bash
curl -X POST http://localhost:8000/api/websites \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "business_name": "Tech Startup",
    "business_type": "Software Development",
    "description": "A cutting-edge tech startup focusing on AI solutions and cloud infrastructure for enterprises worldwide."
  }'
```

**Expected Response (201)**:
```json
{
  "success": true,
  "message": "Website generated successfully",
  "data": {
    "id": 1,
    "user_id": 1,
    "business_name": "Tech Startup",
    "business_type": "Software Development",
    "website_title": "Welcome to Tech Startup",
    "tagline": "Innovation Delivered Daily",
    "about_section": "We are a leading...",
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

#### Step 2: Verify Rate Limiting (Test with remaining generations)

**Endpoint**: `GET /generation-limit/status`

```bash
curl -X GET http://localhost:8000/api/generation-limit/status \
  -H "Authorization: Bearer YOUR_TOKEN"
```

**Expected Response (200)**:
```json
{
  "success": true,
  "data": {
    "daily_limit": 5,
    "generations_today": 1,
    "remaining": 4,
    "can_generate": true,
    "limit_reset_date": "2024-05-18",
    "time_until_reset": "in 5 hours",
    "last_generation_at": "2024-05-18T10:00:00Z"
  }
}
```

#### Step 3: Test Cache (Generate same website again)

Make the same POST request to `/websites` with identical data.

**Expected Response**: Should show `"cached": true` and instant response.

---

### Scenario 3: Website CRUD Operations

#### Step 1: Get All Websites (Paginated)

**Endpoint**: `GET /websites?page=1&per_page=10`

```bash
curl -X GET "http://localhost:8000/api/websites?page=1&per_page=10" \
  -H "Authorization: Bearer YOUR_TOKEN"
```

**Expected Response (200)**: Array of websites with pagination info.

#### Step 2: Get Specific Website

**Endpoint**: `GET /websites/{id}`

```bash
curl -X GET http://localhost:8000/api/websites/1 \
  -H "Authorization: Bearer YOUR_TOKEN"
```

#### Step 3: Update Website

**Endpoint**: `PUT /websites/{id}`

```bash
curl -X PUT http://localhost:8000/api/websites/1 \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "business_name": "Updated Tech Startup",
    "website_title": "Updated Title",
    "tagline": "New Tagline"
  }'
```

#### Step 4: Publish Website

**Endpoint**: `POST /websites/{id}/publish`

```bash
curl -X POST http://localhost:8000/api/websites/1/publish \
  -H "Authorization: Bearer YOUR_TOKEN"
```

**Expected Response (200)**:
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

#### Step 5: Delete Website

**Endpoint**: `DELETE /websites/{id}`

```bash
curl -X DELETE http://localhost:8000/api/websites/1 \
  -H "Authorization: Bearer YOUR_TOKEN"
```

---

### Scenario 4: Prompt History

#### Step 1: Get All Prompt Histories

**Endpoint**: `GET /prompt-histories?page=1&per_page=25`

```bash
curl -X GET "http://localhost:8000/api/prompt-histories?page=1&per_page=25" \
  -H "Authorization: Bearer YOUR_TOKEN"
```

#### Step 2: Get Prompt Statistics

**Endpoint**: `GET /prompt-histories/statistics`

```bash
curl -X GET http://localhost:8000/api/prompt-histories/statistics \
  -H "Authorization: Bearer YOUR_TOKEN"
```

**Expected Response (200)**:
```json
{
  "success": true,
  "data": {
    "total_prompts": 3,
    "successful_prompts": 3,
    "failed_prompts": 0,
    "success_rate": 100,
    "average_response_time_ms": 2500,
    "total_websites_generated": 2
  }
}
```

#### Step 3: Get Website-Specific Histories

**Endpoint**: `GET /prompt-histories/website/{website_id}`

```bash
curl -X GET http://localhost:8000/api/prompt-histories/website/1 \
  -H "Authorization: Bearer YOUR_TOKEN"
```

---

### Scenario 5: Error Handling

#### Test Validation Errors

**Request**: Missing required fields

```bash
curl -X POST http://localhost:8000/api/websites \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "business_name": "Test"
  }'
```

**Expected Response (422)**:
```json
{
  "success": false,
  "message": "Validation failed",
  "errors": {
    "business_type": ["The business type field is required."],
    "description": ["The description field is required."]
  }
}
```

#### Test Rate Limiting

Generate 5 websites, then try a 6th.

**Expected Response (429)**:
```json
{
  "success": false,
  "message": "Daily generation limit reached (5 per day)",
  "remaining": 0,
  "reset_in": "in 5 hours"
}
```

#### Test Unauthorized Access

```bash
curl -X POST http://localhost:8000/api/websites \
  -H "Content-Type: application/json" \
  -d '{...}'
```

**Expected Response (401)**:
```json
{
  "success": false,
  "message": "Unauthenticated"
}
```

---

## Postman Collection JSON

```json
{
  "info": {
    "name": "AI Website Builder API",
    "description": "Test collection for AI Website Builder API",
    "schema": "https://schema.getpostman.com/json/collection/v2.1.0/collection.json"
  },
  "item": [
    {
      "name": "Authentication",
      "item": [
        {
          "name": "Register",
          "request": {
            "method": "POST",
            "header": [
              {
                "key": "Content-Type",
                "value": "application/json"
              }
            ],
            "body": {
              "mode": "raw",
              "raw": "{\"name\": \"Test User\", \"email\": \"test@example.com\", \"password\": \"password123\", \"password_confirmation\": \"password123\"}"
            },
            "url": {
              "raw": "{{base_url}}/auth/register",
              "host": ["{{base_url}}"],
              "path": ["auth", "register"]
            }
          }
        },
        {
          "name": "Login",
          "request": {
            "method": "POST",
            "header": [
              {
                "key": "Content-Type",
                "value": "application/json"
              }
            ],
            "body": {
              "mode": "raw",
              "raw": "{\"email\": \"test@example.com\", \"password\": \"password123\"}"
            },
            "url": {
              "raw": "{{base_url}}/auth/login",
              "host": ["{{base_url}}"],
              "path": ["auth", "login"]
            }
          }
        },
        {
          "name": "Get Current User",
          "request": {
            "method": "GET",
            "header": [
              {
                "key": "Authorization",
                "value": "Bearer {{token}}"
              }
            ],
            "url": {
              "raw": "{{base_url}}/auth/me",
              "host": ["{{base_url}}"],
              "path": ["auth", "me"]
            }
          }
        },
        {
          "name": "Logout",
          "request": {
            "method": "POST",
            "header": [
              {
                "key": "Authorization",
                "value": "Bearer {{token}}"
              }
            ],
            "url": {
              "raw": "{{base_url}}/auth/logout",
              "host": ["{{base_url}}"],
              "path": ["auth", "logout"]
            }
          }
        }
      ]
    },
    {
      "name": "Websites",
      "item": [
        {
          "name": "Create Website",
          "request": {
            "method": "POST",
            "header": [
              {
                "key": "Authorization",
                "value": "Bearer {{token}}"
              },
              {
                "key": "Content-Type",
                "value": "application/json"
              }
            ],
            "body": {
              "mode": "raw",
              "raw": "{\"business_name\": \"Tech Startup\", \"business_type\": \"Software Development\", \"description\": \"A cutting-edge tech startup focusing on AI solutions.\"}"
            },
            "url": {
              "raw": "{{base_url}}/websites",
              "host": ["{{base_url}}"],
              "path": ["websites"]
            }
          }
        },
        {
          "name": "Get All Websites",
          "request": {
            "method": "GET",
            "header": [
              {
                "key": "Authorization",
                "value": "Bearer {{token}}"
              }
            ],
            "url": {
              "raw": "{{base_url}}/websites?page=1&per_page=10",
              "host": ["{{base_url}}"],
              "path": ["websites"],
              "query": [
                {
                  "key": "page",
                  "value": "1"
                },
                {
                  "key": "per_page",
                  "value": "10"
                }
              ]
            }
          }
        },
        {
          "name": "Get Website",
          "request": {
            "method": "GET",
            "header": [
              {
                "key": "Authorization",
                "value": "Bearer {{token}}"
              }
            ],
            "url": {
              "raw": "{{base_url}}/websites/1",
              "host": ["{{base_url}}"],
              "path": ["websites", "1"]
            }
          }
        },
        {
          "name": "Update Website",
          "request": {
            "method": "PUT",
            "header": [
              {
                "key": "Authorization",
                "value": "Bearer {{token}}"
              },
              {
                "key": "Content-Type",
                "value": "application/json"
              }
            ],
            "body": {
              "mode": "raw",
              "raw": "{\"website_title\": \"Updated Title\", \"tagline\": \"New Tagline\"}"
            },
            "url": {
              "raw": "{{base_url}}/websites/1",
              "host": ["{{base_url}}"],
              "path": ["websites", "1"]
            }
          }
        },
        {
          "name": "Publish Website",
          "request": {
            "method": "POST",
            "header": [
              {
                "key": "Authorization",
                "value": "Bearer {{token}}"
              }
            ],
            "url": {
              "raw": "{{base_url}}/websites/1/publish",
              "host": ["{{base_url}}"],
              "path": ["websites", "1", "publish"]
            }
          }
        },
        {
          "name": "Delete Website",
          "request": {
            "method": "DELETE",
            "header": [
              {
                "key": "Authorization",
                "value": "Bearer {{token}}"
              }
            ],
            "url": {
              "raw": "{{base_url}}/websites/1",
              "host": ["{{base_url}}"],
              "path": ["websites", "1"]
            }
          }
        }
      ]
    },
    {
      "name": "Prompt History",
      "item": [
        {
          "name": "Get All Histories",
          "request": {
            "method": "GET",
            "header": [
              {
                "key": "Authorization",
                "value": "Bearer {{token}}"
              }
            ],
            "url": {
              "raw": "{{base_url}}/prompt-histories?page=1&per_page=25",
              "host": ["{{base_url}}"],
              "path": ["prompt-histories"],
              "query": [
                {
                  "key": "page",
                  "value": "1"
                },
                {
                  "key": "per_page",
                  "value": "25"
                }
              ]
            }
          }
        },
        {
          "name": "Get Statistics",
          "request": {
            "method": "GET",
            "header": [
              {
                "key": "Authorization",
                "value": "Bearer {{token}}"
              }
            ],
            "url": {
              "raw": "{{base_url}}/prompt-histories/statistics",
              "host": ["{{base_url}}"],
              "path": ["prompt-histories", "statistics"]
            }
          }
        },
        {
          "name": "Get Website Histories",
          "request": {
            "method": "GET",
            "header": [
              {
                "key": "Authorization",
                "value": "Bearer {{token}}"
              }
            ],
            "url": {
              "raw": "{{base_url}}/prompt-histories/website/1",
              "host": ["{{base_url}}"],
              "path": ["prompt-histories", "website", "1"]
            }
          }
        }
      ]
    },
    {
      "name": "Generation Limits",
      "item": [
        {
          "name": "Get Limit Status",
          "request": {
            "method": "GET",
            "header": [
              {
                "key": "Authorization",
                "value": "Bearer {{token}}"
              }
            ],
            "url": {
              "raw": "{{base_url}}/generation-limit/status",
              "host": ["{{base_url}}"],
              "path": ["generation-limit", "status"]
            }
          }
        },
        {
          "name": "Get Generation History",
          "request": {
            "method": "GET",
            "header": [
              {
                "key": "Authorization",
                "value": "Bearer {{token}}"
              }
            ],
            "url": {
              "raw": "{{base_url}}/generation-limit/history",
              "host": ["{{base_url}}"],
              "path": ["generation-limit", "history"]
            }
          }
        }
      ]
    }
  ]
}
```

---

## Common Issues & Solutions

### Issue: "NVIDIA_NIM_API_KEY is not configured"

**Solution**: Add your NVIDIA NIM API key to `.env`:
```env
NVIDIA_NIM_API_KEY=your_actual_key_here
```

Get a free API key: https://build.nvidia.com/

### Issue: "No such file or directory" for database.sqlite

**Solution**: Create the database file manually:
```bash
touch database/database.sqlite
```

### Issue: "SQLSTATE[HY000]: General error: 1 no such table"

**Solution**: Run migrations:
```bash
php artisan migrate
```

### Issue: Token expires/becomes invalid

**Solution**: Register a new user and get a new token. Tokens in development are set to expire after some time for security.

---

## Performance Testing

### Load Test Endpoint

```bash
# Test with 100 concurrent requests
ab -n 100 -c 10 -H "Authorization: Bearer YOUR_TOKEN" \
  http://localhost:8000/api/websites
```

### Expected Results

- **Response Time**: < 500ms per request
- **Success Rate**: 100%
- **Server Load**: Monitor with `php artisan tinker`

---

## Database Inspection

### Connect to SQLite

```bash
sqlite3 database/database.sqlite
```

### Useful Commands

```sql
-- View tables
.tables

-- View users
SELECT * FROM users;

-- View websites
SELECT * FROM websites;

-- View prompt histories
SELECT * FROM prompt_histories;

-- View generation limits
SELECT * FROM generation_limits;

-- Count generations by user
SELECT user_id, COUNT(*) as generations FROM websites GROUP BY user_id;
```

---

## References

- **API Documentation**: See `/API_DOCUMENTATION.md`
- **Implementation Guide**: See `/IMPLEMENTATION_GUIDE.md`
- **Laravel Docs**: https://laravel.com/docs/11.x
- **NVIDIA NIM**: https://build.nvidia.com/
