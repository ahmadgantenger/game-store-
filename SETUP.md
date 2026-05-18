# GameStore Authentication System - Setup Guide

## Project Overview
GameStore is a Laravel 12 application with multi-user authentication featuring user and admin roles, built with Laravel Breeze (Blade templating).

## Technology Stack
- **Laravel**: 12.x
- **PHP**: 8.2+
- **Database**: MySQL (via XAMPP)
- **Frontend**: Blade templates with Tailwind CSS
- **Authentication**: Laravel Breeze

## Database Configuration

### Database Credentials
- **Host**: 127.0.0.1
- **Port**: 3306
- **Database**: `store`
- **Username**: `root`
- **Password**: (empty)

### Create Database
Before running migrations, create the database in phpMyAdmin or via terminal:
```sql
CREATE DATABASE IF NOT EXISTS store CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

## Installation Steps

1. **Navigate to project directory**
```bash
cd c:\xampp\htdocs\store
```

2. **Install PHP dependencies**
```bash
composer install
```

3. **Install Node dependencies**
```bash
npm install
npm run build
```

4. **Create .env file**
```bash
cp .env.example .env
```

5. **Ensure MySQL is running in XAMPP**
   - Start Apache and MySQL from XAMPP Control Panel

6. **Run migrations and seeders**
```bash
php artisan migrate:fresh --seed
```

## Default Credentials

### Administrator Account
- **Email**: `admin@gamestore.test`
- **Password**: `password`
- **Role**: Admin

### Test User Account
- **Email**: `test@example.com`
- **Password**: `password`
- **Role**: User

## User Roles & Permissions

### User Role
- Access to user dashboard
- View and edit own profile
- Access limited to personal data

### Admin Role
- Access to admin dashboard (`/admin`)
- View all users
- Edit user information (name, email, role)
- Delete user accounts
- Change user roles between "admin" and "user"

## Routes

### Public Routes
- `/` - Welcome page
- `/login` - User login
- `/register` - User registration
- `/forgot-password` - Password reset

### Authenticated Routes
- `/dashboard` - User dashboard
- `/profile` - User profile management

### Admin Routes (Protected with `admin` middleware)
- `/admin` - Admin dashboard
- `/admin/users` - User management list
- `/admin/users/{user}/edit` - Edit user
- `/admin/users/{user}` - Delete user (DELETE)

## Authentication Flow

1. **Registration**: New users register with name, email, and password
   - Default role assigned: `user`
   - Email verification available (optional)

2. **Login**: Users authenticate with email and password
   - Session-based authentication
   - Remember me functionality available

3. **Authorization**: Role-based access control
   - Admin middleware checks for `admin` role
   - Prevents unauthorized access to admin panels

## Database Schema

### Users Table
```
id              - Primary key
name            - User's full name
email           - Unique email address
password        - Hashed password
role            - 'user' or 'admin'
email_verified_at - Email verification timestamp
remember_token  - Remember me token
created_at      - Account creation date
updated_at      - Last update date
```

## File Structure

```
/app
  /Http
    /Controllers
      - AdminController.php (User management)
      - ProfileController.php (Profile management)
      - Auth/* (Breeze authentication controllers)
    /Middleware
      - AdminMiddleware.php (Role verification)
      - Authenticate.php
      - RedirectIfAuthenticated.php
    Kernel.php

/database
  /migrations
    - *_create_users_table.php
    - *_add_role_to_users_table.php
  /seeders
    - AdminUserSeeder.php
    - DatabaseSeeder.php

/resources/views
  /admin
    - dashboard.blade.php
    /users
      - index.blade.php
      - edit.blade.php
  /auth
    - login.blade.php
    - register.blade.php
    - password-reset.blade.php
  - dashboard.blade.php
  /layouts
    - app.blade.php
```

## Running the Application

1. **Start XAMPP services**
   - Open XAMPP Control Panel
   - Click "Start" for Apache and MySQL

2. **Build assets**
```bash
npm run dev    # Development with hot reload
npm run build  # Production build
```

3. **Run application**
```bash
php artisan serve
```
   - Application will be available at: `http://localhost:8000`

4. **Access phpMyAdmin**
   - Navigate to: `http://localhost/phpmyadmin`
   - Verify database and tables

## Key Features

✅ **User Registration & Login** - Secure authentication system
✅ **Role-Based Access Control** - Admin and User roles
✅ **User Management Panel** - Admin can manage all users
✅ **Password Hashing** - Bcrypt password hashing
✅ **Email Verification** - Optional email verification
✅ **Session Management** - Persistent login sessions
✅ **CSRF Protection** - Built-in security
✅ **Profile Management** - Users can update their profile

## Admin Panel Features

- **Dashboard**: View statistics (total users, admin count, user count)
- **User List**: Paginated list of all users
- **Edit User**: Change user name, email, and role
- **Delete User**: Remove user accounts
- **Role Assignment**: Change between admin and user roles

## Troubleshooting

### Database Connection Error
- Ensure MySQL is running in XAMPP
- Verify database credentials in `.env`
- Check that database `store` exists

### Migration Errors
```bash
php artisan migrate:reset    # Rollback all migrations
php artisan migrate:fresh    # Reset and rerun migrations
```

### Cache Issues
```bash
php artisan cache:clear
php artisan route:clear
php artisan config:clear
```

### Build Assets
```bash
npm run dev     # Rebuild CSS/JS
```

## Security Notes

- Always use strong passwords in production
- Change the `APP_KEY` on production deployment
- Update `APP_URL` to your domain
- Enable `APP_DEBUG=false` in production
- Regularly backup your database
- Keep dependencies updated

## Additional Commands

```bash
# Create new admin user
php artisan tinker
User::create(['name' => 'Admin Name', 'email' => 'admin@example.com', 'password' => bcrypt('password'), 'role' => 'admin']);

# Create new user
user::create(['name' => 'User Name', 'email' => 'user@example.com', 'password' => bcrypt('password'), 'role' => 'user']);

# Run seeders
php artisan db:seed --class=AdminUserSeeder

# Make new request class
php artisan make:request UserRequest

# Generate new middleware
php artisan make:middleware YourMiddleware
```

## Support & Documentation

- [Laravel Documentation](https://laravel.com/docs)
- [Laravel Breeze Documentation](https://laravel.com/docs/breeze)
- [Tailwind CSS](https://tailwindcss.com)

---

**Last Updated**: March 2, 2026
**Version**: 1.0.0
