Admin API usage (token-based)

1) Login
POST http://127.0.0.1:8000/api/admin/login
Content-Type: application/json

{
  "email": "admin@example.com",
  "password": "secret"
}

Response:
{
  "token": "...",
  "admin": { ... }
}

2) Call protected endpoints
Authorization: Bearer <token>

GET  /api/admin/categories
POST /api/admin/categories
PUT  /api/admin/categories/{id}
DELETE /api/admin/categories/{id}

