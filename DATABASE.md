# GameStore Database Schema Documentation

## Database Overview
- **Database Name**: `store`
- **Character Set**: `utf8mb4`
- **Collation**: `utf8mb4_unicode_ci`
- **Tables**: 3 main tables (users, password_reset_tokens, sessions)

---

## Users Table

### Table Name
`users`

### Purpose
Stores all user accounts with authentication and role information

### Columns

| Column | Type | Length | Nullable | Default | Unique | Index | Purpose |
|--------|------|--------|----------|---------|--------|-------|---------|
| `id` | BIGINT | - | NO | - | YES | Primary | Unique user identifier |
| `name` | VARCHAR | 255 | NO | - | NO | - | User's full name |
| `email` | VARCHAR | 255 | NO | - | YES | YES | User's email address |
| `email_verified_at` | TIMESTAMP | - | YES | NULL | NO | - | Email verification timestamp |
| `password` | VARCHAR | 255 | NO | - | NO | - | Bcrypt hashed password |
| `role` | VARCHAR | 255 | NO | user | NO | - | User role (user/admin) |
| `remember_token` | VARCHAR | 100 | YES | NULL | NO | - | Remember me token |
| `created_at` | TIMESTAMP | - | YES | NULL | NO | - | Account creation time |
| `updated_at` | TIMESTAMP | - | YES | NULL | NO | - | Last update time |

### Indexes
```sql
PRIMARY KEY (id)
UNIQUE KEY (email)
```

### Schema Definition
```sql
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'user',
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### Role Values
- `user` - Regular user account (default)
- `admin` - Administrator account

### Sample Records

**Admin User**
```sql
INSERT INTO users (name, email, password, role, created_at, updated_at)
VALUES (
  'Administrator',
  'admin@gamestore.test',
  '$2y$12$...(bcrypt hash of "password")...',
  'admin',
  NOW(),
  NOW()
);
```

**Regular User**
```sql
INSERT INTO users (name, email, password, role, created_at, updated_at)
VALUES (
  'Test User',
  'test@example.com',
  '$2y$12$...(bcrypt hash of "password")...',
  'user',
  NOW(),
  NOW()
);
```

---

## Password Reset Tokens Table

### Table Name
`password_reset_tokens`

### Purpose
Stores temporary tokens for password reset functionality

### Columns

| Column | Type | Length | Nullable | Default | Unique | Purpose |
|--------|------|--------|----------|---------|--------|---------|
| `email` | VARCHAR | 255 | NO | - | Primary | User email address |
| `token` | VARCHAR | 255 | NO | - | - | Reset token |
| `created_at` | TIMESTAMP | - | YES | NULL | - | Token creation time |

### Indexes
```sql
PRIMARY KEY (email)
```

### Auto Cleanup
- Tokens created over 60 minutes ago are automatically purged
- Handled by Laravel's password reset middleware

---

## Sessions Table

### Table Name
`sessions`

### Purpose
Stores user session data for session-based authentication

### Columns

| Column | Type | Length | Nullable | Default | Primary | Purpose |
|--------|------|--------|----------|---------|---------|---------|
| `id` | VARCHAR | 255 | NO | - | YES | Session identifier |
| `user_id` | BIGINT unsigned | - | YES | NULL | - | Associated user ID |
| `ip_address` | VARCHAR | 45 | YES | NULL | - | Client IP address |
| `user_agent` | TEXT | - | YES | NULL | - | Browser user agent |
| `payload` | LONGTEXT | - | NO | - | - | Serialized session data |
| `last_activity` | INT | - | NO | - | - | Last activity timestamp |

---

## Database Relationships

```
Users
  ├─ Has Many Sessions
  ├─ Has Many Password Reset Tokens
  └─ Profile Management Relations (in app/Models/User.php)
```

---

## Migrations Overview

### Migration 1: Create Users Table
**File**: `database/migrations/****_01_14_000000_create_users_table.php`

Creates base users table with standard Breeze fields.

### Migration 2: Add Role Column
**File**: `database/migrations/2026_03_02_023016_add_role_to_users_table.php`

Adds the `role` column to support user/admin distinction.

**Up Method**:
```php
Schema::table('users', function (Blueprint $table) {
    $table->string('role')->default('user')->after('email');
});
```

**Down Method**:
```php
Schema::table('users', function (Blueprint $table) {
    $table->dropColumn('role');
});
```

---

## Seeders

### DatabaseSeeder
**File**: `database/seeders/DatabaseSeeder.php`

Main seeder that runs all seeders:
- Creates test user with `role='user'`
- Calls AdminUserSeeder to create admin user

### AdminUserSeeder
**File**: `database/seeders/AdminUserSeeder.php`

Creates or retrieves admin user:
```php
User::firstOrCreate(
    ['email' => 'admin@gamestore.test'],
    [
        'name' => 'Administrator',
        'password' => bcrypt('password'),
        'role' => 'admin',
    ]
);
```

---

## Sample Queries

### Get All Users
```sql
SELECT id, name, email, role FROM users ORDER BY created_at DESC;
```

### Get All Admins
```sql
SELECT id, name, email FROM users WHERE role = 'admin';
```

### Get All Regular Users
```sql
SELECT id, name, email FROM users WHERE role = 'user';
```

### Get User by Email
```sql
SELECT * FROM users WHERE email = 'admin@gamestore.test';
```

### Count Users by Role
```sql
SELECT role, COUNT(*) as count FROM users GROUP BY role;
```

### Update User Role
```sql
UPDATE users SET role = 'admin' WHERE id = 1;
```

### Delete User
```sql
DELETE FROM users WHERE id = 5;
```

### Get Login Activity
```sql
SELECT id, email, last_activity FROM sessions WHERE user_id IS NOT NULL;
```

---

## Eloquent Model Usage

### User Model
**File**: `app/Models/User.php`

```php
class User extends Authenticatable
{
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',  // Added for role support
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Check if user is admin
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }
}
```

### Using the Model

```php
// Find user
$user = User::find(1);

// Check if admin
if ($user->isAdmin()) {
    // Show admin menu
}

// Get all admins
$admins = User::where('role', 'admin')->get();

// Change role
$user->update(['role' => 'admin']);

// Create admin
User::create([
    'name' => 'New Admin',
    'email' => 'newadmin@example.com',
    'password' => bcrypt('password'),
    'role' => 'admin',
]);
```

---

## Data Integrity & Constraints

### Email Unique Constraint
- Ensures no two users have the same email
- Prevents duplicate registrations

### Role Default Value
- New users automatically get `role = 'user'`
- Prevents null values in role column

### Password Hashing
- Passwords are hashed using Bcrypt (cost=12)
- Cannot be reversed for security
- Use `Hash::make()` to hash, `Hash::check()` to verify

### Timestamps
- `created_at` - Set at user creation
- `updated_at` - Updated on any change
- `email_verified_at` - Set when email verified

---

## Backup & Restore

### Backup Database
```bash
# Using mysqldump
mysqldump -u root store > backup.sql

# From phpMyAdmin
# Select database > Export
```

### Restore Database
```bash
# Using mysql command
mysql -u root store < backup.sql

# From phpMyAdmin
# Select database > Import
```

---

## Database Statistics

### Table Sizes
```sql
SELECT 
    TABLE_NAME,
    ROUND(((data_length + index_length) / 1024 / 1024), 2) AS size_mb
FROM information_schema.TABLES
WHERE TABLE_SCHEMA = 'store';
```

### Row Counts
```sql
SELECT 
    TABLE_NAME,
    TABLE_ROWS
FROM information_schema.TABLES
WHERE TABLE_SCHEMA = 'store';
```

---

## Performance Considerations

### Indexes
- Email field indexed for login queries
- ID (primary key) indexed for all lookups
- user_id in sessions indexed for user queries

### Query Optimization
- Use `where('role', 'admin')` instead of loading all and filtering
- Paginate large result sets (already implemented)
- Use eager loading for related data

### Maintenance
```bash
# Optimize tables
php artisan tinker
> DB::statement("OPTIMIZE TABLE users")

# Clear old sessions
php artisan session:clear
```

---

## Common Issues & Solutions

### Duplicate Key Error
```
Error: Duplicate entry for key 'email'
Solution: Email already exists in database, use different email
```

### Role Column Missing
```
Error: Unknown column 'role' in 'field list'
Solution: Run migration: php artisan migrate
```

### Login Fails
```
Error: User not found or password incorrect
Solution: Verify email and password in users table
```

---

**Database Version**: 1.0.0  
**Updated**: March 2, 2026  
**For**: GameStore Application
