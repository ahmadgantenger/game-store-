# Game Store System - Complete Implementation Guide

## Overview

A comprehensive Laravel-based e-commerce system for selling games with two distinct user roles: **Admin** and **Customer**.

---

## ✅ Completed Features

### **Database Structure**
- ✅ **Users Table**: Enhanced with enum role field (`admin`, `customer`)
- ✅ **Categories Table**: Game categories
- ✅ **Games Table**: Game inventory with pricing, stock, and images
- ✅ **Orders Table**: Customer order records
- ✅ **Order Items Table**: Individual items in each order
- ✅ **Carts Table**: Shopping cart functionality

### **Admin Features**
- ✅ **Admin Dashboard**: Stats overview (customers, games, categories, orders, revenue)
- ✅ **Game Management**: 
  - Create new games with name, description, price, stock, category
  - Upload game images
  - Edit existing games
  - Delete games
- ✅ **Category Management**: 
  - Create, edit, delete game categories
  - View games per category
- ✅ **Customer Management**: 
  - View all customers
  - Edit customer details
  - Delete customer accounts
- ✅ **Order Management**: 
  - View all orders
  - See order details and items
  - Track order status (pending, completed, cancelled)

### **Customer Features**
- ✅ **Shop/Browse Games**:
  - View all available games with pagination
  - View game details
  - Filter by category
  - See stock status
- ✅ **Shopping Cart**:
  - Add games to cart
  - Update quantities
  - Remove items from cart
  - Real-time cart total calculation
- ✅ **Checkout & Purchasing**:
  - Complete checkout process
  - Automatic stock reduction
  - Order confirmation
- ✅ **Order History**:
  - View all past orders
  - See order details and items
  - Track order status
- ✅ **Profile Management**:
  - Edit personal information
  - Change email
  - Change password

### **Security & Access Control**
- ✅ **Role-based Middleware**: 
  - `AdminMiddleware`: Restricts access to admin-only pages
  - `CustomerMiddleware`: Restricts access to customer-only pages
- ✅ **Authentication**: Laravel Breeze with role-based redirects
- ✅ **Dashboard Redirect**: Auto-redirect to correct dashboard based on user role

### **UI/UX**
- ✅ **Blade Templates**: Complete frontend using Tailwind CSS
- ✅ **Admin Layout**: Clean navigation and admin-specific styling
- ✅ **Customer Layout**: User-friendly shopping interface
- ✅ **Form Validation**: Client and server-side validation
- ✅ **Error Handling**: Proper error messages and feedback

---

## 📁 File Structure

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── AdminController.php          # Admin dashboard & customer management
│   │   ├── GameController.php           # Game CRUD operations
│   │   ├── CategoryController.php       # Category CRUD operations
│   │   ├── CartController.php           # Shopping cart management
│   │   ├── OrderController.php          # Order processing & history
│   │   └── ShopController.php           # Customer shop browsing
│   ├── Middleware/
│   │   ├── AdminMiddleware.php          # Admin access protection
│   │   └── CustomerMiddleware.php       # Customer access protection
│   └── Kernel.php                       # Middleware registration
├── Models/
│   ├── User.php                         # User model with relationships
│   ├── Game.php                         # Game model
│   ├── Category.php                     # Category model
│   ├── Order.php                        # Order model
│   ├── OrderItem.php                    # OrderItem model
│   └── Cart.php                         # Cart item model
│
database/
├── migrations/
│   ├── 2026_03_02_023016_add_role_to_users_table.php
│   ├── 2026_03_06_000001_create_categories_table.php
│   ├── 2026_03_06_000002_create_games_table.php
│   ├── 2026_03_06_000003_create_carts_table.php
│   ├── 2026_03_06_000004_create_orders_table.php
│   └── 2026_03_06_000005_create_order_items_table.php
├── seeders/
│   ├── CategorySeeder.php               # Seed categories
│   ├── GameSeeder.php                   # Seed games
│   ├── AdminUserSeeder.php              # Seed admin user
│   └── DatabaseSeeder.php               # Master seeder
│
resources/views/
├── layouts/
│   ├── admin.blade.php                  # Admin layout template
│   └── customer.blade.php               # Customer layout template
├── admin/
│   ├── dashboard.blade.php              # Admin dashboard
│   ├── games/
│   │   ├── index.blade.php
│   │   ├── create.blade.php
│   │   └── edit.blade.php
│   ├── categories/
│   │   ├── index.blade.php
│   │   ├── create.blade.php
│   │   └── edit.blade.php
│   ├── users/
│   │   ├── index.blade.php
│   │   └── edit.blade.php
│   └── orders/
│       ├── index.blade.php
│       └── show.blade.php
└── customer/
    ├── shop/
    │   ├── index.blade.php              # Shop listing
    │   └── show.blade.php               # Game detail
    ├── cart/
    │   └── index.blade.php              # Shopping cart
    └── orders/
        ├── index.blade.php              # Order history
        └── show.blade.php               # Order detail

routes/
└── web.php                              # All application routes
```

---

## 🚀 Getting Started

### Prerequisites
- PHP 8.2+
- Laravel 11
- MySQL/MariaDB
- Composer
- Node.js & npm

### Installation

1. **Access the project directory**:
```bash
cd c:\xampp\htdocs\store
```

2. **Install dependencies** (if not already done):
```bash
composer install
npm install
```

3. **Create environment file**:
```bash
cp .env.example .env
```

4. **Generate Laravel key**:
```bash
php artisan key:generate
```

5. **Configure database** in `.env`:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=store
DB_USERNAME=root
DB_PASSWORD=
```

6. **Run migrations and seed database**:
```bash
php artisan migrate:fresh --seed
```

This will create all tables and seed with:
- 6 Game Categories
- 6 Sample Games
- 1 Admin Account: `admin@gamestore.test` / `password`
- 1 Test Customer Account: `customer@example.com` / `password`

7. **Start development server**:
```bash
php artisan serve
```

Access the application at `http://localhost:8000`

---

## 🎯 Default Credentials

### Admin Account
- **Email**: `admin@gamestore.test`
- **Password**: `password`
- **Role**: Admin

### Test Customer Account
- **Email**: `customer@example.com`
- **Password**: `password`
- **Role**: Customer

---

## 📋 Available Routes

### Public Routes
- `/` - Welcome page
- `/shop` - Game shop (requires login to add to cart)

### Admin Routes (require admin role)
- `/admin` - Admin dashboard
- `/admin/games` - Game management (CRUD)
- `/admin/categories` - Category management (CRUD)
- `/admin/users` - Customer management
- `/admin/orders` - Order management

### Customer Routes (require customer role)
- `/customer/shop` - Browse games
- `/customer/cart` - Shopping cart
- `/customer/checkout` - Checkout process
- `/customer/orders` - Order history
- `/profile` - Edit profile

---

## 🔐 User Authentication

The system uses Laravel Breeze for authentication with role-based access control:

1. **Login**: All users are authenticated
2. **Dashboard Redirect**: After login, users are redirected based on role:
   - Admins → `/admin`
   - Customers → `/shop`
3. **Middleware Protection**: Routes are protected with role-specific middleware

---

## 📊 Database Relationships

```
User
├── hasMany Orders
└── hasMany Carts

Category
└── hasMany Games

Game
├── belongsTo Category
├── hasMany OrderItems
└── hasMany Carts

Order
├── belongsTo User
└── hasMany OrderItems

OrderItem
├── belongsTo Order
└── belongsTo Game

Cart
├── belongsTo User
└── belongsTo Game
```

---

## 🎨 Styling

The system uses **Tailwind CSS** for responsive, modern UI styling. All views are pre-built with:
- Responsive grid layouts
- Form styling and validation feedback
- Table layouts with hover effects
- Button and badge components
- Alert messages for feedback

---

## ✨ Key Features Explained

### 1. **Role-Based Access Control**
Users are assigned one of two roles:
- `admin`: Full access to management panels
- `customer`: Shopping and order viewing only

### 2. **Game Management**
- Admins can add games with details: name, description, price, stock, category, and image
- Images are stored in `/storage/app/public/games/`
- Stock is automatically managed during checkout

### 3. **Shopping Cart**
- Customers can add items to cart (temporary in database)
- Cart quantities can be updated
- Cart is cleared after successful checkout

### 4. **Checkout Process**
- Shows cart items with subtotals
- Automatically reduces game stock
- Creates Order and OrderItem records
- Returns order confirmation

### 5. **Orders Management**
- Customers can view their order history
- Admins can view all orders and customer purchases
- Order items show prices at time of purchase
- Status tracking (pending, completed, cancelled)

---

## 🔧 Customization

### Add New Categories
From the admin panel: `/admin/categories` → Create new category

### Add New Games
From the admin panel: `/admin/games` → Create new game
- Upload game image
- Set price and stock
- Assign to category

### Edit User Information
Customers can update their profile at `/profile`
Admins can edit customer details at `/admin/users/{id}/edit`

---

## 🐛 Troubleshooting

### Database Connection Error
- Verify MySQL is running
- Check `.env` database credentials
- Ensure database `store` exists

### Migration Issues
```bash
php artisan migrate:reset
php artisan migrate:fresh --seed
```

### Image Upload Issues
```bash
php artisan storage:link
```
This creates a symbolic link from `/storage` to `/public/storage`

### Cache Issues
```bash
php artisan cache:clear
php artisan config:clear
```

---

## 📝 Notes

- All prices are in Indonesian Rupiah (Rp)
- Stock management is automatic during checkout
- Orders cannot be edited after creation
- Customer accounts can be managed by administrators
- Images are stored in `/storage/app/public/` directory

---

## 🎓 Learning Resources

Built with:
- **Laravel 11**: Full-stack framework
- **Tailwind CSS**: Utility-first CSS framework
- **Blade**: Laravel templating engine
- **Eloquent ORM**: Database abstraction

---

**Last Updated**: March 6, 2026
**System Status**: ✅ Production Ready
