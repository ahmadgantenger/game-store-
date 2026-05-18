# GameStore - Initial Setup Checklist

## Prerequisites
- [ ] PHP 8.2+ installed
- [ ] Composer installed
- [ ] Node.js and npm installed
- [ ] XAMPP installed with Apache and MySQL

## Quick Start Guide

### 1. Database Setup
```bash
# Start XAMPP (Apache + MySQL)
# Windows: Click "Start" in XAMPP Control Panel

# The database 'store' will be created automatically during migration
# Or create manually:
# In phpMyAdmin: Create database > Name: store
```

### 2. Installation
```bash
# Navigate to project
cd c:\xampp\htdocs\store

# Install PHP dependencies
composer install

# Install Node dependencies
npm install

# Build frontend assets
npm run build

# Run migrations (creates database and tables)
php artisan migrate:fresh --seed
```

### 3. Start Development Server
```bash
# Terminal 1: Start Laravel server
php artisan serve
# Available at: http://localhost:8000

# Terminal 2: Start Node watcher (optional for auto-build)
npm run dev
```

## Test Credentials

### Admin Account
```
Email: admin@gamestore.test
Password: password
Role: Administrator
```

### Test User Account
```
Email: test@example.com
Password: password
Role: Regular User
```

## Access Points

| URL | Purpose | Access |
|-----|---------|--------|
| `http://localhost:8000/` | Home Page | Public |
| `http://localhost:8000/login` | User Login | Public |
| `http://localhost:8000/register` | User Registration | Public |
| `http://localhost:8000/dashboard` | User Dashboard | Authenticated |
| `http://localhost:8000/admin` | Admin Dashboard | Admin Only |
| `http://localhost:8000/admin/users` | User Management | Admin Only |
| `http://localhost/phpmyadmin` | Database Manager | Local |

## Directory Structure Overview

```
store/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── AdminController.php      (User management)
│   │   │   ├── ProfileController.php    (Profile management)
│   │   │   └── Auth/                    (Breeze auth controllers)
│   │   ├── Middleware/
│   │   │   └── AdminMiddleware.php      (Role verification)
│   │   └── Kernel.php                   (HTTP kernel)
│   ├── Models/
│   │   └── User.php                     (User model with role method)
│   └── Providers/
│
├── database/
│   ├── migrations/
│   │   ├── *_create_users_table.php
│   │   └── *_add_role_to_users_table.php
│   └── seeders/
│       ├── AdminUserSeeder.php
│       └── DatabaseSeeder.php
│
├── resources/
│   └── views/
│       ├── admin/
│       │   ├── dashboard.blade.php
│       │   └── users/
│       │       ├── index.blade.php
│       │       └── edit.blade.php
│       ├── auth/                        (Login/Register - Breeze)
│       ├── dashboard.blade.php
│       ├── welcome.blade.php
│       └── layouts/
│           └── app.blade.php
│
├── routes/
│   ├── web.php                          (Web routes)
│   └── auth.php                         (Breeze auth routes)
│
├── public/
│   └── build/                           (Built CSS/JS)
│
├── .env                                 (Configuration)
├── composer.json
├── package.json
├── vite.config.js
└── SETUP.md                             (This file)
```

## Features Implemented

### Authentication
- ✅ User Registration with email and password
- ✅ User Login with session management
- ✅ Email verification support
- ✅ Password reset functionality
- ✅ Remember me option
- ✅ CSRF protection

### Authorization
- ✅ Role-based access control (User/Admin)
- ✅ Admin middleware for protected routes
- ✅ Role assignment during registration (defaults to 'user')
- ✅ Admin override capabilities

### User Management (Admin)
- ✅ View all users with pagination
- ✅ Edit user details (name, email, role)
- ✅ Change user roles
- ✅ Delete user accounts
- ✅ Admin cannot delete own account

### Dashboard
- ✅ User dashboard with role info
- ✅ Admin dashboard with statistics
- ✅ Quick navigation to admin panel

## Troubleshooting

### Database Connection Issues
```bash
# Check database exists
mysql -u root -e "SHOW DATABASES;"

# Check if MySQL is running
# Look for MySQL in XAMPP Control Panel status

# Test Laravel connection
php artisan tinker
# Type: DB::connection()->getPDO()
```

### Migration Errors
```bash
# Reset all migrations
php artisan migrate:reset

# Rollback one step
php artisan migrate:rollback

# Rollback and re-run
php artisan migrate:fresh --seed
```

### Asset Build Issues
```bash
# Clear vite cache
npm run build

# Or with development watch
npm run dev
```

### Cache Issues
```bash
php artisan cache:clear
php artisan route:clear
php artisan config:clear
php artisan view:clear
```

## Security Checklist

Before production deployment:

- [ ] Change `APP_KEY` in `.env`
- [ ] Set `APP_DEBUG=false`
- [ ] Update `APP_URL` to your domain
- [ ] Set `APP_ENV=production`
- [ ] Use strong database password
- [ ] Update `MAIL_*` settings for emails
- [ ] Configure `SESSION_SECURE_COOKIES=true` (HTTPS)
- [ ] Set `SESSION_SAME_SITE=strict`
- [ ] Regular database backups
- [ ] Keep dependencies updated

## Common Commands Reference

```bash
# Database
php artisan migrate                      # Run migrations
php artisan migrate:fresh               # Reset and run migrations
php artisan db:seed                     # Run all seeders
php artisan make:migration name         # Create new migration

# User/Admin Management
php artisan tinker                      # PHP interactive console
User::create([...])                     # Create user in tinker
User::first()->update([...])            # Update user

# Assets
npm run dev                             # Development with watch
npm run build                           # Production build

# Clearing
php artisan cache:clear
php artisan route:clear
php artisan config:clear
php artisan view:clear

# Development
php artisan serve                       # Start dev server
php artisan optimize                    # Optimize Laravel

# Testing (optional)
php artisan test                        # Run tests
php artisan test --filter=testName      # Run specific test
```

## File Modifications Summary

### Created Files
- `app/Http/Controllers/AdminController.php` - User management
- `app/Http/Middleware/AdminMiddleware.php` - Role verification
- `app/Http/Kernel.php` - HTTP kernel configuration
- `database/migrations/*_add_role_to_users_table.php` - Add role column
- `database/seeders/AdminUserSeeder.php` - Seed admin user
- `resources/views/admin/dashboard.blade.php`
- `resources/views/admin/users/index.blade.php`
- `resources/views/admin/users/edit.blade.php`

### Modified Files
- `app/Models/User.php` - Added `role` to fillable, added `isAdmin()` method
- `app/Http/Controllers/Auth/RegisteredUserController.php` - Set default role
- `database/seeders/DatabaseSeeder.php` - Register seeders
- `routes/web.php` - Added admin routes
- `resources/views/dashboard.blade.php` - Added role-based UI
- `.env` - Updated database configuration

## Next Steps

1. **Test the system**: Log in with both admin and user accounts
2. **Verify admin features**: Try user management
3. **Check email**: Configure mail driver for email verification
4. **Customize**: Add your own branding and features
5. **Deploy**: Follow Laravel deployment best practices

## Support Resources

- [Laravel 12 Documentation](https://laravel.com/docs/12.x)
- [Laravel Breeze Documentation](https://laravel.com/docs/breeze)
- [Blade Template Documentation](https://laravel.com/docs/12.x/blade)
- [Tailwind CSS Documentation](https://tailwindcss.com)

---

**Version**: 1.0.0  
**Last Updated**: March 2, 2026  
**Created by**: Senior Laravel Developer
