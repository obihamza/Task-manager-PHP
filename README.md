# Task Manager API

A professional RESTful API built with Laravel for efficient task and user management.  
This project demonstrates clean backend architecture, authentication, database relationships, middleware protection, and scalable API development practices.

---

## Features

### Authentication & Security
- User Registration & Login
- Token Authentication using Laravel Sanctum
- Protected API Routes
- Role-Based Access Control

### Task Management
- Create Tasks
- Update Tasks
- Delete Tasks
- View All Tasks
- Mark Favorite Tasks

### Categories
- Create Categories
- Assign Categories to Tasks
- Many-to-Many Relationships

### User Profiles
- User Profile Management
- Profile Validation
- Resource Transformation

### Notifications
- Welcome Email after Registration

### Backend Best Practices
- Form Request Validation
- API Resources
- Middleware Protection
- Database Seeders
- Clean MVC Structure

---

## Tech Stack

- PHP
- Laravel
- MySQL
- Laravel Sanctum
- Mail System
- REST API

---

## Project Structure

```bash
app/
 ├── Http/Controllers
 ├── Http/Requests
 ├── Http/Resources
 ├── Models
 ├── Mail
database/
 ├── migrations
 ├── seeders
routes/
 ├── api.php