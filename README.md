````md
# Task Manager API

A professional RESTful API built with Laravel for efficient task and user management.  
This project demonstrates clean backend architecture, authentication, database relationships, middleware protection, and scalable backend development practices.

---

## Overview

Task Manager API allows users to manage tasks, categories, profiles, and favorites through secure authenticated endpoints.  
Built using Laravel best practices with clean structure and maintainable code.

---

## Features

### Authentication & Security
- User Registration
- User Login / Logout
- Token Authentication using Laravel Sanctum
- Protected Routes
- Role-Based Access Control

### Task Management
- Create Tasks
- Update Tasks
- Delete Tasks
- View All Tasks
- Favorite Tasks System

### Categories
- Create Categories
- Assign Categories to Tasks
- Many-to-Many Relationships

### User Profiles
- Create Profile
- Update Profile
- Manage User Information

### Notifications
- Welcome Email After Registration

### Backend Best Practices
- Form Request Validation
- API Resources
- Middleware Protection
- Database Seeders
- Clean MVC Architecture

---

## Tech Stack

- PHP
- Laravel
- MySQL
- Laravel Sanctum
- REST API

---

## Project Structure

```bash
app/
 ├── Http/
 │   ├── Controllers
 │   ├── Middleware
 │   ├── Requests
 │   └── Resources
 ├── Mail
 └── Models

database/
 ├── migrations
 └── seeders

routes/
 └── api.php
````

---

## Requirements

Before running the project, make sure you have:

* PHP >= 8.x
* Composer
* MySQL
* Laravel CLI (optional)

---

## Installation

### 1. Clone the repository

```bash
git clone https://github.com/obihamza/Task-manager-PHP.git
```

### 2. Enter project folder

```bash
cd Task-manager-PHP
```

### 3. Install dependencies

```bash
composer install
```

### 4. Create environment file

```bash
cp .env.example .env
```

### 5. Generate application key

```bash
php artisan key:generate
```

### 6. Configure database

Open `.env` and update:

```env
DB_DATABASE=task_manager
DB_USERNAME=root
DB_PASSWORD=
```

### 7. Run migrations and seeders

```bash
php artisan migrate --seed
```

### 8. Start local server

```bash
php artisan serve
```

Server will run on:

```text
http://127.0.0.1:8000
```

---

## API Sample Endpoints

### Authentication

* POST `/api/register`
* POST `/api/login`
* POST `/api/logout`

### Tasks

* GET `/api/tasks`
* POST `/api/tasks`
* PUT `/api/tasks/{id}`
* DELETE `/api/tasks/{id}`

### Profiles

* GET `/api/profile`
* POST `/api/profile`

### Categories

* GET `/api/categories`
* POST `/api/categories`

---

## Example API Response

```json
{
  "id": 1,
  "title": "Finish Laravel Project",
  "description": "Complete task manager API",
  "status": "pending"
}
```

---

## Future Improvements

* Search & Filtering
* Pagination
* Task Status System
* Due Dates & Reminders
* Unit Testing
* Swagger Documentation
* Deployment

---

## Author

**Hamza Obi**
Backend Developer | Laravel Developer

---

## License

This project is open-source and available for learning purposes.

```
```
