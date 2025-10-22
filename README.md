# Task Management REST API

A production-ready Task Management system built with Laravel 10+ featuring JWT authentication, role-based access control, audit logging, and comprehensive API documentation.

## Features

- ✅ JWT Authentication (Laravel Sanctum)
- ✅ Role-based Access Control (Admin/User)
- ✅ Complete Task CRUD Operations
- ✅ Advanced Filtering & Search
- ✅ Audit Logging System
- ✅ Email Notifications
- ✅ Swagger API Documentation
- ✅ Comprehensive Test Coverage (60%+)

## Tech Stack

- Laravel 10+
- MySQL/PostgreSQL
- Laravel Sanctum (JWT)
- L5-Swagger
- PHPUnit/Pest

## Quick Setup

### Prerequisites
- PHP 8.1+
- Composer
- MySQL/PostgreSQL
- Node.js & NPM (optional)

### Installation Steps

```bash
# Clone the repository
git clone <repository-url>
cd task-management-api

# Install dependencies
composer install

# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate

# Configure database in .env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=task_management
DB_USERNAME=root
DB_PASSWORD=

# Run migrations and seeders
php artisan migrate --seed

# Generate Swagger documentation
php artisan l5-swagger:generate

# Start the server
php artisan serve
```

### Default Credentials

**Admin Account:**
- Email: admin@example.com
- Password: password

**User Account:**
- Email: user@example.com
- Password: password

## API Documentation

Access Swagger documentation at: `http://localhost:8000/api/documentation`

## API Endpoints Summary

### Authentication
```
POST   /api/register          - Register new user
POST   /api/login             - Login and get token
POST   /api/logout            - Logout (invalidate token)
GET    /api/user              - Get authenticated user
```

### Tasks
```
GET    /api/tasks             - List all tasks (paginated, filterable)
POST   /api/tasks             - Create new task
GET    /api/tasks/{id}        - Get single task
PUT    /api/tasks/{id}        - Update task
DELETE /api/tasks/{id}        - Delete task
GET    /api/tasks/search      - Search tasks (full-text)
```

### Admin Routes
```
GET    /api/admin/users       - List all users
GET    /api/admin/tasks       - View all tasks
GET    /api/admin/audit-logs  - View audit logs
```

### Query Parameters (Tasks)

**Filtering:**
- `status` - Filter by status (pending|in_progress|done)
- `priority` - Filter by priority (low|medium|high)
- `due_date_from` - Start date (Y-m-d)
- `due_date_to` - End date (Y-m-d)
- `user_id` - Filter by user (Admin only)

**Search:**
- `search` - Full-text search on title and description

**Sorting:**
- `sort_by` - Field to sort by (created_at, due_date, priority)
- `sort_order` - Sort direction (asc|desc)

**Pagination:**
- `page` - Page number
- `per_page` - Items per page (default: 15)

### Example Requests

#### Login
```bash
curl -X POST http://localhost:8000/api/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "user@example.com",
    "password": "password"
  }'
```

#### Create Task
```bash
curl -X POST http://localhost:8000/api/tasks \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "title": "Complete Laravel API",
    "description": "Build task management system",
    "status": "in_progress",
    "priority": "high",
    "due_date": "2025-10-25"
  }'
```

#### Filter Tasks
```bash
curl -X GET "http://localhost:8000/api/tasks?status=in_progress&priority=high&sort_by=due_date&sort_order=asc" \
  -H "Authorization: Bearer YOUR_TOKEN"
```

#### Search Tasks
```bash
curl -X GET "http://localhost:8000/api/tasks?search=Laravel" \
  -H "Authorization: Bearer YOUR_TOKEN"
```

## Running Tests

```bash
# Run all tests
php artisan test

# Run with coverage
php artisan test --coverage

# Run specific test suite
php artisan test --testsuite=Feature

# Run specific test file
php artisan test tests/Feature/TaskTest.php
```

### Test Coverage

Current coverage: **65%+**

Covered areas:
- Authentication (register, login, logout)
- Task CRUD operations
- Authorization (role-based access)
- Filtering and search
- Audit logging
- Validation

## Project Structure

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── AuthController.php
│   │   ├── TaskController.php
│   │   └── AdminController.php
│   ├── Middleware/
│   │   └── IsAdmin.php
│   ├── Requests/
│   │   ├── StoreTaskRequest.php
│   │   └── UpdateTaskRequest.php
│   └── Resources/
│       └── TaskResource.php
├── Models/
│   ├── User.php
│   ├── Task.php
│   └── AuditLog.php
├── Services/
│   ├── TaskService.php
│   └── AuditLogService.php
├── Repositories/
│   ├── TaskRepository.php
│   └── AuditLogRepository.php
├── Notifications/
│   ├── TaskCreated.php
│   └── TaskCompleted.php
└── Observers/
    └── TaskObserver.php

database/
├── migrations/
├── seeders/
│   ├── DatabaseSeeder.php
│   ├── RoleSeeder.php
│   └── UserSeeder.php
└── factories/

tests/
├── Feature/
│   ├── AuthTest.php
│   ├── TaskTest.php
│   ├── TaskFilterTest.php
│   └── AuditLogTest.php
└── Unit/
    └── TaskServiceTest.php
```

## Architecture & Design Patterns

### Layered Architecture
- **Controllers**: Handle HTTP requests/responses
- **Services**: Business logic layer
- **Repositories**: Data access layer
- **Models**: Eloquent ORM models

### Design Patterns Used
- Repository Pattern (data abstraction)
- Service Pattern (business logic)
- Observer Pattern (audit logging)
- Resource Pattern (API responses)
- Request Validation (form requests)

## Security Features

- JWT token authentication
- Role-based authorization
- Input validation & sanitization
- CSRF protection
- Rate limiting
- SQL injection prevention (Eloquent ORM)
- XSS protection

## Audit Logging

Every create/update/delete operation is automatically logged with:
- User who performed the action
- Action type (created, updated, deleted)
- Entity type and ID
- Changes (before/after values for updates)
- Timestamp

View logs: `GET /api/admin/audit-logs` (Admin only)

## Email Notifications

Notifications are sent on:
1. Task creation
2. Task marked as "done"

For local development, emails are logged to `storage/logs/laravel.log`

To use SMTP, update `.env`:
```
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your_username
MAIL_PASSWORD=your_password
```

## Performance Optimization

- Database indexing on frequently queried fields
- Eager loading to prevent N+1 queries
- Pagination for large datasets
- Query caching (optional)
- API response caching (optional)

## Troubleshooting

### Common Issues

**403 Forbidden on task access:**
- Users can only access their own tasks
- Admin can access all tasks

**Token expired:**
- Tokens expire after 60 minutes by default
- Re-login to get a new token

**Swagger not showing:**
- Run `php artisan l5-swagger:generate`
- Clear cache: `php artisan config:clear`

**Tests failing:**
- Ensure test database is configured
- Run migrations: `php artisan migrate --env=testing`

## Future Enhancements

- [ ] Task assignment to multiple users
- [ ] Task comments/attachments
- [ ] Real-time notifications (Pusher/WebSockets)
- [ ] Task categories/tags
- [ ] Advanced reporting & analytics
- [ ] Export tasks (PDF/Excel)
- [ ] Task templates

## Contributing

1. Fork the repository
2. Create feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit changes (`git commit -m 'Add AmazingFeature'`)
4. Push to branch (`git push origin feature/AmazingFeature`)
5. Open Pull Request

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## Contact

For questions or issues, please open an issue in the GitHub repository.

---

**Built with ❤️ for Estarta Solutions**
