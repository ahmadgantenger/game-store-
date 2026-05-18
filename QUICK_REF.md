# GameStore - Quick Reference Card

## 🚀 Quick Start (5 Minutes)

```bash
# 1. Start XAMPP (Apache + MySQL)
# Open XAMPP Control Panel and click Start

# 2. Navigate to project
cd c:\xampp\htdocs\store

# 3. Install and build
composer install
npm install && npm run build

# 4. Run migrations
php artisan migrate:fresh --seed

# 5. Start server
php artisan serve

# 6. Visit: http://localhost:8000
```

---

## 📱 Default Accounts

| Account | Email | Password | Role |
|---------|-------|----------|------|
| **Admin** | admin@gamestore.test | password | admin |
| **User** | test@example.com | password | user |

---

## 🔗 Important URLs

| Purpose | URL |
|---------|-----|
| Homepage | http://localhost:8000/ |
| Login | http://localhost:8000/login |
| Register | http://localhost:8000/register |
| Dashboard | http://localhost:8000/dashboard |
| Admin Panel | http://localhost:8000/admin |
| Admin Users | http://localhost:8000/admin/users |
| phpMyAdmin | http://localhost/phpmyadmin |

---

## 📂 Key Directories

| Path | Purpose |
|------|---------|
| `app/Http/Controllers/` | Controllers |
| `app/Http/Middleware/` | Middleware |
| `app/Models/` | Database models |
| `database/migrations/` | Database schemas |
| `database/seeders/` | Sample data |
| `resources/views/` | Blade templates |
| `routes/web.php` | Web routes |

---

## 🛠️ Essential Commands

```bash
# Database
php artisan migrate:fresh --seed    # Reset database with seeds
php artisan migrate:rollback        # Undo last migration
php artisan db:seed                 # Run seeders

# Assets
npm run dev                         # Development watch
npm run build                       # Production build

# Artisan
php artisan serve                   # Start server
php artisan tinker                  # Interactive shell
php artisan route:list              # List all routes
php artisan make:controller Name    # Create controller

# Cache
php artisan cache:clear             # Clear cache
php artisan route:clear             # Clear routes
php artisan config:clear            # Clear config
```

---

## 🎯 Role Access Control

### Admin Permissions
- ✅ Access `/admin` routes
- ✅ View all users
- ✅ Edit user details
- ✅ Change user roles
- ✅ Delete users

### User Permissions
- ✅ Access `/dashboard`
- ✅ Edit own profile
- ✅ Delete own account
- ❌ Cannot access `/admin`

---

## 📋 Route Summary

### Public
- `GET /` - Homepage
- `GET /login` - Login form
- `GET /register` - Register form
- `POST /login` - Process login
- `POST /register` - Create account

### Authenticated
- `GET /dashboard` - User dashboard
- `GET /profile` - Edit profile
- `PATCH /profile` - Update profile
- `POST /logout` - Logout

### Admin Only
- `GET /admin` - Admin dashboard
- `GET /admin/users` - User list
- `GET /admin/users/{user}/edit` - Edit user
- `PUT /admin/users/{user}` - Update user
- `DELETE /admin/users/{user}` - Delete user

---

## 🗄️ Database Info

- **Host**: 127.0.0.1
- **Port**: 3306
- **Database**: store
- **Username**: root
- **Password**: (empty)

### Main Table: users
```
id | name | email | password | role | created_at | updated_at
```

---

## 🔐 Security Details

| Feature | Status |
|---------|--------|
| Password Hashing | ✅ Bcrypt (cost=12) |
| CSRF Protection | ✅ Automatic |
| Session Security | ✅ Secure cookies |
| Email Verification | ✅ Optional |
| Role Authorization | ✅ Middleware |

---

## 📝 File Changes

### New Files (10)
- `app/Http/Controllers/AdminController.php`
- `app/Http/Middleware/AdminMiddleware.php`
- `app/Http/Kernel.php`
- `database/migrations/*_add_role_to_users_table.php`
- `database/seeders/AdminUserSeeder.php`
- `resources/views/admin/dashboard.blade.php`
- `resources/views/admin/users/index.blade.php`
- `resources/views/admin/users/edit.blade.php`
- `SETUP.md`
- `CHECKLIST.md`

### Modified Files (5)
- `app/Models/User.php` - Added role
- `app/Http/Controllers/Auth/RegisteredUserController.php`
- `database/seeders/DatabaseSeeder.php`
- `routes/web.php` - Added admin routes
- `resources/views/dashboard.blade.php`

---

## 🐛 Common Issues

### Database Error
```
Solution: Start MySQL, run: php artisan migrate:fresh --seed
```

### Assets Not Loading
```
Solution: Run: npm run build
```

### Login Fails
```
Solution: Verify database seeded, reset: php artisan migrate:fresh --seed
```

### Cannot Access Admin
```
Solution: Login with admin@gamestore.test account
```

---

## 📚 Documentation Files

| File | Contains |
|------|----------|
| `SETUP.md` | Complete setup guide |
| `CHECKLIST.md` | Installation checklist |
| `ROUTES.md` | Routes reference |
| `DATABASE.md` | Database schema |
| `README_PROJECT.md` | Project summary |
| `QUICK_REF.md` | This file |

---

## 🎨 Tech Stack

- **Framework**: Laravel 12
- **Language**: PHP 8.2+
- **Database**: MySQL
- **Frontend**: Blade + Tailwind CSS
- **Auth**: Laravel Breeze
- **Build**: Vite + npm

---

## 💡 Tips

1. **Debug Mode**: Edit `.env` - `APP_DEBUG=true` for errors
2. **Tinker**: Use `php artisan tinker` to interact with database
3. **Routes**: Run `php artisan route:list` to see all routes
4. **Clear Cache**: Run cache clear commands if issues persist
5. **Check Logs**: Logs in `storage/logs/laravel.log`

---

## 📞 Quick Links

- Laravel Docs: https://laravel.com/docs/12.x
- Breeze Docs: https://laravel.com/docs/breeze
- Blade Docs: https://laravel.com/docs/12.x/blade
- Tailwind: https://tailwindcss.com

---

## ✅ Pre-Launch Checklist

- [ ] XAMPP running (Apache + MySQL)
- [ ] Database 'store' exists
- [ ] Dependencies installed (composer, npm)
- [ ] Migrations run successfully
- [ ] Assets built (npm run build)
- [ ] artisan serve running
- [ ] Can access http://localhost:8000
- [ ] Can login with test accounts
- [ ] Admin panel accessible
- [ ] User management working

---

**Version**: 1.0.0 | **Date**: March 2, 2026 | **Status**: ✅ Complete
