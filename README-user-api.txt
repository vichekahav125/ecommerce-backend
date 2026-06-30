User API (token-based for now)

Public endpoints
- POST /api/user/register
  body: { name, email, password }
  success: { token, user }

- POST /api/user/login
  body: { email, password }
  success: { token, user }

Protected endpoints
- GET /api/user/me
  Authorization: Bearer <token>

Notes
- If you see "The email has already been taken", the user already exists in table `users`.
- If you need a fresh test, delete rows from `users` (or run migrations fresh in development).

