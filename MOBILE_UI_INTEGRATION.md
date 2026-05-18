# Mobile Authentication UI Integration Guide

## Gambaran Umum

Dokumen ini menjelaskan cara mengintegrasikan tampilan mobile authentication (Login & Register) ke dalam aplikasi Laravel GameStore Anda.

## File yang Dibuat

### 1. **Login Mobile View**
- **Path**: `resources/views/auth/login-mobile.blade.php`
- **Fitur**:
  - Material Design 3 styling
  - Email/Password input dengan icons
  - Password visibility toggle
  - Forgot password link
  - Remember me checkbox
  - Google OAuth button
  - Responsive design
  - Form validation messages

### 2. **Register Mobile View**
- **Path**: `resources/views/auth/register-mobile.blade.php`
- **Fitur**:
  - Full nama, email, password inputs
  - Password strength checker
  - Confirm password validation
  - Terms & Conditions checkbox
  - Google OAuth button
  - Form validation messages
  - Password visibility toggles untuk kedua field

### 3. **Standalone HTML Mockup**
- **Path**: `public/mobile-auth-ui.html`
- **Akses**: `http://localhost:8000/mobile-auth-ui.html`
- **Gunakan untuk**: Preview, prototyping, atau reference design

## Implementasi

### Opsi 1: Menggunakan Blade Views (Recommended)

#### Setup Authentication Routes

Edit `routes/web.php` dan tambahkan route untuk mobile auth:

```php
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])
        ->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store']);

    Route::get('/register', [RegisteredUserController::class, 'create'])
        ->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store']);
});
```

#### Opsi 1a: Menggunakan Mobile Views Secara Default

Edit file views yang dipanggil di routes auth. Di `app/Http/Controllers/Auth/RegisteredUserController.php`:

```php
public function create()
{
    return view('auth.register-mobile'); // Gunakan mobile view
}
```

Di `app/Http/Controllers/Auth/AuthenticatedSessionController.php`:

```php
public function create()
{
    return view('auth.login-mobile'); // Gunakan mobile view
}
```

#### Opsi 1b: Responsive - Menampilkan Desktop atau Mobile Berdasarkan Device

Buat middleware baru untuk mendeteksi device:

**Buat file**: `app/Http/Middleware/DetectDevice.php`

```php
<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class DetectDevice extends Closure
{
    public function handle(Request $request, Closure $next)
    {
        $isMobile = $this->isMobileDevice($request->header('User-Agent'));
        $request->attributes->add(['is_mobile' => $isMobile]);
        
        return $next($request);
    }

    private function isMobileDevice($userAgent): bool
    {
        return preg_match(
            '/(android|iphone|ipad|ipod|blackberry|iemobile|opera mini)/i',
            strtolower($userAgent)
        );
    }
}
```

Daftarkan di `app/Http/Kernel.php`:

```php
protected $middleware = [
    // ... existing middleware
    \App\Http\Middleware\DetectDevice::class,
];
```

Kemudian di controller auth:

```php
public function create()
{
    $viewName = request()->attributes->get('is_mobile', false) 
        ? 'auth.login-mobile' 
        : 'auth.login';
    
    return view($viewName);
}
```

### Opsi 2: Menggunakan HTML Mockup Terpisah

Jika Anda ingin menggunakan HTML mockup standalone tanpa integrasi penuh:

1. Akses di browser: `http://localhost:8000/public/mobile-auth-ui.html`
2. Atau tambahkan route di `routes/web.php`:

```php
Route::get('/auth/mobile', function () {
    return response()->file(public_path('mobile-auth-ui.html'));
})->name('auth.mobile');
```

3. Kemudian akses: `http://localhost:8000/auth/mobile`

## Customization

### Mengubah Warna Brand

Dalam Blade views, ubah nilai warna di bagian `<style>`:

```css
/* Ubah primary color dari #1A73E8 menjadi warna Anda */
background: linear-gradient(135deg, #YOUR_COLOR 0%, #DARKER_SHADE 100%);
```

### Mengubah Logo dan Header

Di dalam `<div class="logo-circle">`, ubah icon:

```html
<!-- Dari -->
<i class="fas fa-gamepad"></i>

<!-- Menjadi -->
<img src="{{ asset('images/your-logo.png') }}" alt="GameStore" width="40">
```

### Menambahkan Validasi Custom

Edit form di Blade view dan tambahkan validasi JavaScript:

```javascript
document.getElementById('registerForm').addEventListener('submit', function(e) {
    // Custom validation logic
    if (/* your condition */) {
        e.preventDefault();
        alert('Validation error message');
    }
});
```

### Mengintegrasikan dengan Email/OTP

Di controller auth, setelah registration:

```php
public function store(Request $request)
{
    // Existing validation...
    
    $user = User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => Hash::make($request->password),
        'role' => 'user',
    ]);

    // Send verification email
    Mail::send('emails.verify', ['user' => $user], function ($mail) use ($user) {
        $mail->to($user->email);
    });

    return redirect()->route('verify-email')->with('success', 'Check your email!');
}
```

## CSS Classes dan Styling

### Utilities

| Class | Purpose |
|-------|---------|
| `.auth-container` | Main container, centered, min-height 100vh |
| `.auth-card` | Card wrapper dengan rounded corners |
| `.auth-header` | Header section dengan gradient background |
| `.btn-primary` | Primary action button (gradient blue) |
| `.btn-secondary` | Secondary button (white border) |
| `.form-input` | Input fields dengan consistent styling |
| `.form-group` | Wrapper untuk label + input |
| `.password-wrapper` | Relative positioned wrapper untuk toggle button |
| `.divider-container` | Text divider dengan lines |

### Color Palette

- **Primary Blue**: `#1A73E8`
- **Primary Dark**: `#1565c0`
- **Light Background**: `#f5f5f5`
- **Border Color**: `#e5e7eb`
- **Text Primary**: `#1f2937`
- **Text Secondary**: `#9ca3af`

## JavaScript Features

### Password Toggle

Tombol mata untuk show/hide password:

```javascript
function togglePassword(id) {
    const input = document.getElementById(id);
    const icon = event.target.closest('.toggle-password').querySelector('i');
    // Toggle visibility
}
```

### Password Strength Checker

Menampilkan kekuatan password dalam register form:

```javascript
function checkPasswordStrength() {
    // Evaluates: length, case mix, numbers, special chars
    // Shows weak/fair/good status
}
```

### Checkbox Styling

Custom styled checkboxes dengan visual feedback:

```javascript
// Automatically handles checkbox styling on change
document.querySelectorAll('input[type="checkbox"]').forEach(checkbox => {
    checkbox.addEventListener('change', function() {
        // Update visual state
    });
});
```

## Accessibility Features

✅ Input labels terhubung dengan `for` attribute
✅ Form icons dengan `aria-hidden` untuk screen readers
✅ Focus states dengan shadow untuk keyboard navigation
✅ Sufficient color contrast (WCAG AA compliant)
✅ Semantic HTML structure
✅ Responsive design untuk semua screen sizes

## Responsive Breakpoints

```css
/* Mobile (default) */
@media (max-width: 480px) {
    .auth-card {
        border-radius: 15px;
    }
    
    .auth-header h1 {
        font-size: 24px;
    }
}

/* Tablet & Desktop */
.auth-card {
    max-width: 450px;
}
```

## Testing

### Manual Testing

1. **Login Flow**:
   - Buka `/login`
   - Masukkan email: `admin@gamestore.test`
   - Masukkan password: `password`
   - Klik "Masuk"
   - Verifikasi redirect ke dashboard

2. **Register Flow**:
   - Buka `/register`
   - Isi semua field
   - Test password strength checker
   - Test checkbox interaction
   - Submit form
   - Verifikasi user dibuat di database

3. **Responsive Testing**:
   - Test di desktop browser
   - Test di mobile device (atau browser dev tools)
   - Test orientasi portrait/landscape

### Browser Compatibility

✅ Chrome 90+
✅ Firefox 88+
✅ Safari 14+
✅ Edge 90+
✅ Mobile browsers (iOS Safari, Chrome Mobile)

## Troubleshooting

### Issue: Style tidak muncul dengan benar

**Solution**: Pastikan Font Awesome CDN dimuat di layout:

```html
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
```

### Issue: Password toggle tidak bekerja

**Solution**: Verifikasi JavaScript `togglePassword()` function ada dan `id` input match dengan function parameter.

### Issue: Form submission tidak bekerja

**Solution**: 
- Pastikan CSRF token ada: `@csrf`
- Verifikasi route login/register di `routes/web.php`
- Check controller implement form handling

### Issue: Google OAuth buttons tidak berfungsi

**Solution**: 
- Integrasi dengan Google OAuth SDK
- Gunakan package seperti `laravel/socialite`
- Setup Google credentials di `.env`

## Next Steps

1. **Database Setup**:
   ```bash
   php artisan migrate:fresh --seed
   ```

2. **Testing Login**:
   - Username: `admin@gamestore.test`
   - Password: `password`

3. **Customization**:
   - Ubah colors/logos sesuai brand
   - Tambahkan validasi custom
   - Integrasikan dengan OAuth providers

4. **Deployment**:
   - Update `.env` dengan production credentials
   - Run migrations di production database
   - Test authentication flows

## Resources

- [Laravel Breeze Documentation](https://laravel.com/docs/breeze)
- [Material Design 3 Guidelines](https://m3.material.io/)
- [Font Awesome Icons](https://fontawesome.com/)
- [Laravel Authentication](https://laravel.com/docs/authentication)

## Support

Untuk bantuan lebih lanjut silakan lihat:
- `SETUP.md` - Setup instructions
- `ROUTES.md` - Route definitions
- `DATABASE.md` - Database schema
- `IMPLEMENTATION_GUIDE.md` - Implementation details
