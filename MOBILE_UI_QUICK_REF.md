# Mobile Auth UI - Quick Reference Guide

## 🚀 Quick Start (5 Minutes)

### 1. Enable Device Detection

**File**: `app/Http/Kernel.php`

```php
protected $middleware = [
    // ... existing
    \App\Http\Middleware\DetectDevice::class,
];
```

### 2. Update Auth Controllers

**File**: `app/Http/Controllers/Auth/RegisteredUserController.php`

```php
use App\Traits\ResponsiveAuthView;

class RegisteredUserController extends Controller
{
    use ResponsiveAuthView;

    public function create(Request $request): View
    {
        return view($this->getAuthView('register', $request));
    }
}
```

**File**: `app/Http/Controllers/Auth/AuthenticatedSessionController.php`

```php
use App\Traits\ResponsiveAuthView;

class AuthenticatedSessionController extends Controller
{
    use ResponsiveAuthView;

    public function create(Request $request): View
    {
        return view($this->getAuthView('login', $request));
    }
}
```

### 3. Test It

- Desktop: `http://localhost:8000/login`
- Mobile: Same URL, different view
- Mockup: `http://localhost:8000/public/mobile-auth-ui.html`

---

## 📁 Files at a Glance

| File | Purpose | Location |
|------|---------|----------|
| login-mobile.blade.php | Mobile login view | `resources/views/auth/` |
| register-mobile.blade.php | Mobile register view | `resources/views/auth/` |
| DetectDevice.php | Device detection middleware | `app/Http/Middleware/` |
| ResponsiveAuthView.php | View selection trait | `app/Traits/` |
| mobile-auth-ui.html | Standalone mockup | `public/` |

---

## 🎨 Customize Colors

Find & Replace in `login-mobile.blade.php` and `register-mobile.blade.php`:

```
#1A73E8  →  Your primary color
#1565c0  →  Your dark variant
#1F2937  →  Your header color
```

### Example: Change to Red Theme

```css
/* Old */
background: linear-gradient(135deg, #1A73E8 0%, #1565c0 100%);

/* New */
background: linear-gradient(135deg, #EF4444 0%, #991B1B 100%);
```

---

## 📱 Component Classes

### Containers
```html
<div class="auth-container">        <!-- Full height wrapper -->
  <div class="auth-card">            <!-- White card container -->
    <div class="auth-header">        <!-- Gradient header -->
    <div class="auth-body">          <!-- Form container -->
    <div class="auth-footer">        <!-- Links footer -->
```

### Form Elements
```html
<div class="form-group">
  <label class="form-label">Label</label>
  <input class="form-input">
</div>

<div class="input-with-icon">
  <i class="input-icon">icons</i>
  <input class="form-input">
</div>

<div class="password-wrapper">
  <input type="password">
  <button class="toggle-password">
    <i class="fa-eye"></i>
  </button>
</div>
```

### Buttons
```html
<button class="btn-primary">Primary Button</button>
<button class="btn-secondary">
  <svg>icon</svg> Secondary Button
</button>
```

### Checkboxes
```html
<div class="checkbox-group">
  <input type="checkbox" id="remember">
  <label for="remember" class="checkbox">
    <i class="fas fa-check"></i>
  </label>
  <label for="remember" class="checkbox-label">Ingat saya</label>
</div>
```

---

## 🔑 Key Colors

```
Primary:     #1A73E8  (Google Blue)
Dark:        #1565c0  (Darker Blue)
Success:     #2e7d32  (Green)
Warning:     #880000  (Orange)
Error:       #c00000  (Red)
Background:  #f5f5f5  (Light Gray)
Border:      #e5e7eb  (Gray)
Text:        #1f2937  (Dark Gray)
```

---

## 💡 JavaScript Functions

### Password Toggle
```javascript
togglePassword('password')  // Show/hide password
```

### Password Strength (Register only)
```javascript
checkPasswordStrength()  // Real-time strength feedback
```

### Google Login Placeholder
```javascript
loginWithGoogle()   // Alert placeholder
signUpWithGoogle()  // Alert placeholder
```

---

## ✏️ Common Customizations

### Change Logo Icon
```html
<!-- From -->
<i class="fas fa-gamepad"></i>

<!-- To -->
<i class="fas fa-YOUR-ICON"></i>
<!-- Or -->
<img src="{{ asset('logo.png') }}" alt="Logo">
```

### Change Header Text
```html
<h1>Your App Name</h1>
<p>Your tagline here</p>
```

### Change Button Text
```html
<button type="submit" class="btn-primary">
    Ganti text ini
</button>
```

### Change Form Labels
```html
<label class="form-label">Email atau Nomor Telepon</label>
```

---

## 🧪 Testing Checklist

- [ ] Views load correctly
- [ ] Forms accept input
- [ ] Password toggle works
- [ ] Checkboxes work
- [ ] Form validates
- [ ] Mobile responsive
- [ ] Tablet readable
- [ ] Desktop centered
- [ ] Colors correct
- [ ] Icons display
- [ ] Links work
- [ ] Submit works

---

## 🔗 CSS Classes Reference

### Layout
- `.auth-container` - Full height centered wrapper
- `.auth-card` - Main card container
- `.auth-header` - Header with gradient
- `.auth-body` - Form content area
- `.auth-footer` - Footer with links

### Forms
- `.form-group` - Label + input wrapper
- `.form-label` - Input label
- `.form-input` - Input field
- `.input-with-icon` - Icon + input wrapper
- `.input-icon` - Icon positioning

### Buttons
- `.btn-primary` - Main action button (gradient blue)
- `.btn-secondary` - Secondary button (white border)

### Checkboxes
- `.checkbox-group` - Checkbox + labels wrapper
- `.checkbox` - Custom checkbox styling
- `.checkbox-label` - Checkbox label text

### Other
- `.divider-container` - Text with divider lines
- `.divider` - Divider line
- `.divider-text` - "atau" text
- `.password-wrapper` - Position wrapper for toggle
- `.toggle-password` - Eye icon button

---

## 🎯 Most Common Issues & Fixes

**Issue**: Icons not showing
```html
<!-- Add Font Awesome CDN -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
```

**Issue**: Styles look wrong
```html
<!-- Ensure <style> block is inside -->
@extends('layouts.app')
@section('content')
<style>
    /* Your styles here */
</style>
```

**Issue**: Password toggle not working
```javascript
// Ensure function is called with correct input ID
onclick="togglePassword('password')"
```

**Issue**: Form not submitting
```html
<!-- Ensure method and action are set -->
<form method="POST" action="{{ route('login') }}">
    @csrf
    <!-- form fields -->
</form>
```

---

## 📊 File Sizes

| File | Size | Purpose |
|------|------|---------|
| login-mobile.blade.php | 12 KB | Mobile login |
| register-mobile.blade.php | 14 KB | Mobile register |
| mobile-auth-ui.html | 45 KB | Standalone mockup |
| Total | 71 KB | All views |

---

## 🌐 Browser Support

✅ Chrome 90+
✅ Firefox 88+
✅ Safari 14+
✅ Edge 90+
✅ Mobile Safari (iOS)
✅ Chrome Mobile (Android)

---

## 📖 Reading Order

1. **This file** - Quick reference
2. **MOBILE_UI_INTEGRATION.md** - Setup guide
3. **MOBILE_UI_FEATURES.md** - Deep dive documentation
4. **MOBILE_UI_IMPLEMENTATION_SUMMARY.md** - Complete overview

---

## 🚀 TL;DR Setup

```bash
# 1. Edit app/Http/Kernel.php
# Add: \App\Http\Middleware\DetectDevice::class,

# 2. Update Auth Controllers
# Add: use App\Traits\ResponsiveAuthView;
# Add: use ResponsiveAuthView; trait
# Change: return view($this->getAuthView('register', $request));

# 3. Test
# Desktop: http://localhost:8000/login
# Mobile: Same URL, different view
# Mockup: http://localhost:8000/public/mobile-auth-ui.html

# Done! ✅
```

---

**Quick Reference Version**: 1.0
**For Full Documentation**: See MOBILE_UI_INTEGRATION.md and MOBILE_UI_FEATURES.md
