# GameStore Routes Reference

## Complete Route Map

### Public Routes (No Authentication Required)

#### GET Routes
| Route | Name | Controller | Purpose |
|-------|------|-----------|---------|
| `/` | - | `welcome` view | Homepage with features |
| `/login` | `login` | `LoginController` | Display login form |
| `/register` | `register` | `RegisteredUserController` | Display registration form |
| `/forgot-password` | `password.request` | `PasswordResetLinkController` | Password reset request form |
| `/reset-password/{token}` | `password.reset` | `NewPasswordController` | Password reset form |

#### POST Routes
| Route | Name | Controller | Purpose |
|-------|------|-----------|---------|
| `/login` | - | `AuthenticatedSessionController` | Process login |
| `/register` | - | `RegisteredUserController` | Process registration (sets role='user') |
| `/forgot-password` | `password.email` | `PasswordResetLinkController` | Send reset email |
| `/reset-password` | `password.store` | `NewPasswordController` | Update password |

---

## Authenticated Routes (login required)

### GET Routes
| Route | Name | Middleware | Controller | Purpose |
|-------|------|-----------|-----------|---------|
| `/dashboard` | `dashboard` | `auth,verified` | `DashboardController` | User dashboard (shows role info) |
| `/profile` | `profile.edit` | `auth` | `ProfileController@edit` | Edit profile form |
| `/verify-email` | `verification.notice` | `auth` | `EmailVerificationPromptController` | Email verification notice |
| `/logout` | - | `auth` | `AuthenticatedSessionController` | Process logout |

### PATCH/POST Routes
| Route | Name | Middleware | Controller | Purpose |
|-------|------|-----------|-----------|---------|
| `/profile` | `profile.update` | `auth` | `ProfileController@update` | Update user profile |
| `/profile` | `profile.destroy` | `auth` | `ProfileController@destroy` | Delete user account |
| `/email/verification-notification` | `verification.send` | `auth,throttle:6,1` | `EmailVerificationNotificationController` | Send verification email |

---

## Admin Routes (Admin Role Required)

**Middleware**: `auth` + `admin` (AdminMiddleware checks `user->role === 'admin'`)

### Dashboard & Management

#### GET Routes
| Route | Name | Purpose |
|-------|------|---------|
| `/admin` | `admin.dashboard` | Admin dashboard with statistics |
| `/admin/users` | `admin.users` | List all users (paginated) |
| `/admin/users/{user}/edit` | `admin.users.edit` | Edit user form |

#### POST/PUT Routes
| Route | Name | Method | Purpose |
|-------|------|--------|---------|
| `/admin/users/{user}` | `admin.users.update` | `PUT` | Update user (name, email, role) |
| `/admin/users/{user}` | `admin.users.destroy` | `DELETE` | Delete user |

---

## Authentication Flow

```
Public User
    ↓
/register ←→ /login
    ↓           ↓
Create Account  Authenticate
    ↓           ↓
Role = 'user' ←→ Session Created
    ↓
/dashboard (User Dashboard)
    ↓
Can access profile routes

Admin User
    ↓
Login with admin account
    ↓
/dashboard → See admin panel link
    ↓
/admin (Protected by AdminMiddleware)
    ↓
Can manage all users
```

---

## Route Configuration Details

### web.php Routes Structure

```php
// Public routes
GET  /                    → welcome view
GET  /login              → Breeze login form
GET  /register           → Breeze registration form
GET  /forgot-password    → password reset

// Authenticated user routes
GET    /dashboard        (middleware: auth, verified)
GET    /profile/edit     (middleware: auth)
PATCH  /profile          (middleware: auth)
DELETE /profile          (middleware: auth)

// Admin protected routes (middleware: auth, admin)
GET    /admin                      → admin.dashboard
GET    /admin/users                → admin.users (index)
GET    /admin/users/{user}/edit    → admin.users.edit
PUT    /admin/users/{user}         → admin.users.update
DELETE /admin/users/{user}         → admin.users.destroy

// Breeze auth routes (from auth.php)
POST   /verify-email                → verification.notify
GET    /verify-email/{id}/{hash}    → verification.verify
POST   /email/verification-notification → verification.send
GET    /confirm-password            → password.confirm
POST   /confirm-password            → password.confirm
POST   /logout                      → logout
```

---

## URL Helper Examples

Generate URLs in blade templates:

```blade
<!-- Public Links -->
<a href="{{ route('login') }}">Login</a>
<a href="{{ route('register') }}">Register</a>

<!-- User Dashboard -->
<a href="{{ route('dashboard') }}">Dashboard</a>
<a href="{{ route('profile.edit') }}">Edit Profile</a>

<!-- Admin Links (check isAdmin() first) -->
@if(auth()->user()->isAdmin())
    <a href="{{ route('admin.dashboard') }}">Admin Panel</a>
    <a href="{{ route('admin.users') }}">Users</a>
    <a href="{{ route('admin.users.edit', $user) }}">Edit {{ $user->name }}</a>
@endif

<!-- Forms -->
<form method="POST" action="{{ route('admin.users.update', $user) }}">
    @csrf
    @method('PUT')
    <!-- form fields -->
</form>

<form method="POST" action="{{ route('admin.users.destroy', $user) }}">
    @csrf
    @method('DELETE')
    <button type="submit">Delete</button>
</form>
```

---

## Request & Response Flow

### Register Request
```
POST /register
├─ Input: name, email, password, password_confirmation
├─ Validation: Required, email unique, password confirmed
├─ Action: Create User (role='user')
├─ Event: Registered event fired
└─ Response: Redirect to /dashboard
```

### Login Request
```
POST /login
├─ Input: email, password, remember
├─ Validation: Email exists, password valid
├─ Action: Create authenticated session
└─ Response: Redirect to /dashboard
```

### Admin Update User
```
PUT /admin/users/{user}
├─ Middleware: auth, admin (verified admin role)
├─ Input: name, email, role
├─ Validation: Required, email unique (except self), role in ['user','admin']
├─ Action: Update user record
└─ Response: Redirect to admin.users with success message
```

### Admin Delete User
```
DELETE /admin/users/{user}
├─ Middleware: auth, admin
├─ Check: User cannot delete themselves
├─ Action: Delete user record
└─ Response: Redirect to admin.users with success message
```

---

## Status Codes & Responses

| Status | Condition |
|--------|-----------|
| 200 | Successful GET request |
| 201 | Resource created |
| 204 | Successful DELETE (no content) |
| 302 | Redirect (after POST/PUT/DELETE) |
| 403 | Forbidden (admin middleware fails) |
| 404 | User not found |
| 422 | Validation failed |

---

## Middleware Stack

### AdminMiddleware
```php
// Location: app/Http/Middleware/AdminMiddleware.php
// Checks: if (!auth()->user() || auth()->user()->role !== 'admin') abort(403)
// Returns: 403 Forbidden if not admin
```

### Authenticate (Built-in)
```php
// Redirects unauthenticated users to /login
// Applied to all protected routes
```

### Verified (Built-in - Breeze)
```php
// Redirects to email verification if email not verified
// Applied to /dashboard
// Optional: can be removed from dashboard route
```

---

## Testing Routes

Use these commands to test routes:

```bash
# List all routes
php artisan route:list

# List specific route
php artisan route:list --path=admin

# With details
php artisan route:list -vvv

# Test in artisan tinker
php artisan tinker
> route('login')
> route('admin.dashboard')
> route('admin.users.edit', $user)
```

---

## Common Route Patterns

### Redirect After Login
```php
// Place of request stored by Authenticate middleware
# Non-admin users: redirected to /dashboard
# Admin users: redirected to /dashboard (but can access /admin)
```

### Guest-Only Routes
```php
# Login/Register pages are protected with 'guest' middleware
# Authenticated users viewing these are redirected to /dashboard
```

### Validate User Exists
```php
# All user routes use route model binding
# {user} automatically validates and returns User model
# Returns 404 if user not found
```

---

**Reference**: March 2, 2026  
**Version**: 1.0.0
