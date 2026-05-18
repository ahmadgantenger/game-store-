# Game Store System - Quick Testing Guide

## 🚀 Quick Start (5 minutes)

### 1. Start the Application
```bash
cd c:\xampp\htdocs\store
php artisan serve
```
Visit: `http://localhost:8000`

### 2. Database Setup (Already Done)
If migrations already ran:
```bash
php artisan migrate:fresh --seed
```

---

## 👤 Test Accounts

### Admin Account
- **Email**: `admin@gamestore.test`
- **Password**: `password`
- **Access**: Full admin panel + game management

### Customer Account  
- **Email**: `customer@example.com`
- **Password**: `password`
- **Access**: Shop, cart, checkout, order history

---

## 📝 Testing Workflows

### **WORKFLOW 1: Admin Testing**

#### Login as Admin
1. Visit `http://localhost:8000`
2. Click **Login**
3. Enter: `admin@gamestore.test` / `password`
4. You're redirected to `/admin` dashboard

#### View Admin Dashboard
- See stats: Total Customers, Games, Categories, Orders, Revenue
- Quick links to manage all resources

#### Manage Games
1. Click **Games** in navbar
2. You can:
   - **View all games** (with stock and category info)
   - **Create game**: Click "Tambah Game"
     - Fill: Name, Description, Price, Stock, Category, Image
     - Upload a game image
   - **Edit game**: Click "Edit" on any game row
     - Modify any field, upload new image
   - **Delete game**: Click "Hapus" with confirmation

#### Manage Categories
1. Click **Kategori** in navbar
2. You can:
   - **View all categories**
   - **Create**: Click "Tambah Kategori"
   - **Edit**: Click "Edit"
   - **Delete**: Click "Hapus" (warns about games in category)

#### Manage Customers
1. Click **Pelanggan** in navbar
2. View all customer accounts with:
   - Name, Email, Registration Date
   - Edit customer details
   - Delete customer account

#### View Orders
1. Click **Pesanan** in navbar
2. See all customer orders with:
   - Order ID, Customer Name, Total, Status, Date
   - Click **Lihat Detail** for order items breakdown
   - View customer's purchase history

---

### **WORKFLOW 2: Customer Testing (Shopping)**

#### Create a New Customer Account
1. Visit `http://localhost:8000`
2. Click **Register**
3. Fill details and submit
4. You're logged in with customer role

#### Browse Shop
1. You're redirected to `/shop`
2. See game grid with:
   - Game image, name, price
   - Stock status
   - Category badge
3. Click **Lihat Detail** to see full details
4. Click **Ke Keranjang** to add to cart

#### View Game Details
1. On game detail page:
   - Full description
   - Category info
   - Stock availability
   - Choose quantity
   - Click **Tambah ke Keranjang** (add to cart)

#### Shopping Cart
1. Click **Keranjang** in navbar
2. See cart items with:
   - Game image, name, category
   - Price, quantity selector
   - Subtotal calculation
3. Can:
   - **Update quantity**: Change number, click "Update"
   - **Remove item**: Click "Hapus"
   - **View summary**: Total price on right panel
4. Click **Checkout** to proceed

#### Checkout Process
1. Review cart items and total
2. Click **Checkout** button
3. Order created immediately with status "completed"
4. Cart is cleared
5. Redirected to order confirmation page

#### View Order History
1. Click **Pesanan Saya** in navbar
2. See all your orders with:
   - Order ID, Item count, Total price, Status, Date
3. Click **Lihat Detail** to see:
   - Order confirmation
   - Shipping address (email)
   - Full item list with prices
   - Total amount

#### Update Profile
1. Click **Profil** in navbar
2. Can edit:
   - Name
   - Email
   - Password (old password required)
3. Click **Save** to update

#### Logout
1. Click **Logout** button
2. Redirected to welcome page

---

### **WORKFLOW 3: Access Control Testing**

#### Test Admin-Only Access
1. Logout from admin account
2. Try to visit `/admin` directly
3. Should redirect to `/shop` (customer area)

#### Test Customer-Only Access
1. Login as admin
2. Try to visit `/customer/shop` directly
3. Should redirect to `/admin` (admin area)

#### Test Authentication
1. Try to visit `/admin` or `/customer/shop` without login
2. Should redirect to login page

---

## 🧪 Test Cases

### **Game Management**
- [ ] Create game with image
- [ ] Edit game details
- [ ] Delete game
- [ ] Verify stock changes after order
- [ ] Test category filter

### **Category Management**
- [ ] Create category with description
- [ ] Edit category
- [ ] Delete category
- [ ] View category game count

### **Shopping Experience**
- [ ] Add single game to cart
- [ ] Add multiple games to cart
- [ ] Update cart quantity
- [ ] Remove from cart
- [ ] Checkout process
- [ ] Stock reduces after checkout

### **Order Processing**
- [ ] View order list (admin)
- [ ] View customer's orders
- [ ] See order details and items
- [ ] Verify pricing accuracy
- [ ] Check order status

### **User Management**
- [ ] Register new customer
- [ ] Edit customer profile
- [ ] Admin edit customer
- [ ] Admin delete customer
- [ ] Change password

### **Security**
- [ ] Admin cannot access customer routes
- [ ] Customer cannot access admin routes
- [ ] Unauthenticated users redirected to login
- [ ] Wrong role redirects appropriately
- [ ] Form validation works

---

## 📊 Sample Data Reference

### Pre-seeded Categories
1. Action - Game dengan aksi penuh
2. RPG - Role-Playing Game
3. Strategy - Game strategi
4. Adventure - Game petualangan
5. Puzzle - Game puzzle
6. Sports - Game olahraga

### Pre-seeded Games
1. Dark Souls III (Action) - Rp 299,000
2. Elden Ring (RPG) - Rp 599,000
3. Starcraft II (Strategy) - Rp 199,000
4. The Legend of Zelda: BOTW (Adventure) - Rp 399,000
5. Portal 2 (Puzzle) - Rp 149,000
6. FIFA 24 (Sports) - Rp 449,000

---

## 🔧 Useful Commands

### View All Users
```bash
php artisan tinker
>>> User::all()
```

### Reset Database
```bash
php artisan migrate:fresh --seed
```

### Clear Cache
```bash
php artisan cache:clear
php artisan config:clear
```

### Check Migrations
```bash
php artisan migrate:status
```

### Access File Uploads
```
http://localhost:8000/storage/games/
```

---

## ❌ Common Issues & Fixes

### Cart shows empty after login
- Make sure user is logged in
- Check if games exist in database
- Verify cart table has user_id

### Game image not showing
```bash
php artisan storage:link
```

### Checkout fails
- Verify stock > 0
- Check database connection
- Review error logs in `storage/logs/`

### Routes not found
- Run `php artisan route:list` to view all routes
- Check route permissions and middleware

---

## 📈 Performance Notes

- Pagination: 10-15 items per page
- Images: Max 2MB, JPEG/PNG/GIF
- Cart: Temporary storage (cleared after checkout)
- Orders: Permanent record with history

---

## 🎯 Feature Checklist

- [x] Admin login & dashboard
- [x] Game CRUD operations
- [x] Category management
- [x] Customer management  
- [x] Shopping cart
- [x] Checkout process
- [x] Order history
- [x] User profile management
- [x] Image upload for games
- [x] Stock management
- [x] Role-based access control
- [x] Form validation
- [x] Responsive UI
- [x] Database migrations & seeders
- [x] Error handling

---

## 📚 Additional Resources

### Laravel Breeze Authentication
The system uses Laravel Breeze for user authentication which provides:
- Login/Register pages
- Email verification
- Password reset
- Session management

Breeze views are in: `resources/views/auth/`

---

**Last Updated**: March 6, 2026  
**Status**: ✅ Ready for Testing
