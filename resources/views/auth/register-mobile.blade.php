@extends('layouts.app')

@section('content')
<style>
    /* Mobile Auth Styles */
    body {
        background: linear-gradient(135deg, #f5f5f5 0%, #e0e0e0 100%);
    }

    .auth-container {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
    }

    .auth-card {
        background: white;
        border-radius: 20px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
        max-width: 450px;
        width: 100%;
        overflow: hidden;
    }

    .auth-header {
        text-align: center;
        padding: 40px 30px 30px;
        background: linear-gradient(135deg, #1A73E8 0%, #1F2937 100%);
        color: white;
    }

    .logo-circle {
        width: 70px;
        height: 70px;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 20px;
        margin: 0 auto 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 36px;
    }

    .auth-header h1 {
        font-size: 28px;
        margin: 0;
        font-weight: 700;
    }

    .auth-header p {
        font-size: 14px;
        margin-top: 8px;
        opacity: 0.9;
    }

    .auth-body {
        padding: 30px;
        max-height: 600px;
        overflow-y: auto;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-label {
        display: block;
        font-size: 14px;
        color: #1f2937;
        font-weight: 500;
        margin-bottom: 8px;
    }

    .form-input {
        width: 100%;
        padding: 14px 16px;
        border: 2px solid #e5e7eb;
        border-radius: 12px;
        font-size: 16px;
        font-family: 'Roboto', sans-serif;
        transition: all 0.3s ease;
        color: #1f2937;
    }

    .form-input:focus {
        outline: none;
        border-color: #1A73E8;
        box-shadow: 0 0 0 4px rgba(26, 115, 232, 0.1);
        background: #fafbff;
    }

    .form-input::placeholder {
        color: #9ca3af;
    }

    .btn-primary {
        width: 100%;
        padding: 14px 16px;
        background: linear-gradient(135deg, #1A73E8 0%, #1565c0 100%);
        color: white;
        border: none;
        border-radius: 12px;
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 4px 12px rgba(26, 115, 232, 0.25);
        margin-top: 10px;
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(26, 115, 232, 0.3);
    }

    .btn-primary:active {
        transform: scale(0.98);
    }

    .btn-secondary {
        width: 100%;
        padding: 14px 16px;
        background: white;
        color: #1f2937;
        border: 2px solid #e5e7eb;
        border-radius: 12px;
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        transition: all 0.3s ease;
        margin-bottom: 12px;
    }

    .btn-secondary:hover {
        background: #f9fafb;
        border-color: #d1d5db;
    }

    .divider-container {
        display: flex;
        align-items: center;
        margin: 20px 0;
        gap: 12px;
    }

    .divider {
        flex: 1;
        height: 1px;
        background: #e5e7eb;
    }

    .divider-text {
        color: #9ca3af;
        font-size: 13px;
        font-weight: 500;
    }

    .auth-footer {
        text-align: center;
        padding-top: 20px;
        border-top: 1px solid #e5e7eb;
        margin-top: 20px;
    }

    .auth-footer p {
        font-size: 14px;
        color: #666;
        margin: 0;
    }

    .auth-footer a {
        color: #1A73E8;
        text-decoration: none;
        font-weight: 500;
    }

    .auth-footer a:hover {
        color: #1565c0;
    }

    .password-wrapper {
        position: relative;
    }

    .toggle-password {
        position: absolute;
        right: 14px;
        top: 50%;
        transform: translateY(-50%);
        background: none;
        border: none;
        color: #9ca3af;
        cursor: pointer;
        font-size: 18px;
        padding: 6px;
    }

    .toggle-password:hover {
        color: #1A73E8;
    }

    .input-with-icon {
        position: relative;
    }

    .input-icon {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        color: #9ca3af;
        font-size: 18px;
        pointer-events: none;
    }

    .input-with-icon .form-input {
        padding-left: 44px;
    }

    .checkbox-group {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        margin-bottom: 20px;
    }

    .checkbox {
        width: 20px;
        height: 20px;
        border: 2px solid #e5e7eb;
        border-radius: 6px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s ease;
        flex-shrink: 0;
        margin-top: 3px;
    }

    input[type="checkbox"]:checked + .checkbox {
        background: #1A73E8;
        border-color: #1A73E8;
        color: white;
    }

    input[type="checkbox"] {
        display: none;
    }

    .checkbox-label {
        font-size: 13px;
        color: #4b5563;
        cursor: pointer;
        line-height: 1.4;
    }

    .checkbox-label a {
        color: #1A73E8;
        text-decoration: none;
    }

    .checkbox-label a:hover {
        color: #1565c0;
    }

    .password-strength {
        font-size: 12px;
        margin-top: 6px;
        padding: 8px;
        border-radius: 6px;
        display: none;
    }

    .password-strength.weak {
        background: #fee;
        color: #c00;
        display: block;
    }

    .password-strength.fair {
        background: #ffe;
        color: #880;
        display: block;
    }

    .password-strength.good {
        background: #efe;
        color: #080;
        display: block;
    }

    @media (max-width: 480px) {
        .auth-card {
            border-radius: 15px;
        }

        .auth-header h1 {
            font-size: 24px;
        }

        .auth-body {
            max-height: 500px;
        }
    }
</style>

<div class="auth-container">
    <div class="auth-card">
        <!-- Header -->
        <div class="auth-header">
            <div class="logo-circle">
                <i class="fas fa-gamepad"></i>
            </div>
            <h1>GameStore</h1>
            <p>Buat akun baru</p>
        </div>

        <!-- Body -->
        <div class="auth-body">
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}" id="registerForm">
                @csrf

                <!-- Full Name -->
                <div class="form-group">
                    <label class="form-label">Nama Lengkap</label>
                    <div class="input-with-icon">
                        <i class="fas fa-user input-icon"></i>
                        <input 
                            type="text" 
                            name="name"
                            class="form-input @error('name') is-invalid @enderror" 
                            placeholder="Nama lengkap Anda"
                            value="{{ old('name') }}"
                            required
                            autofocus
                        >
                    </div>
                    @error('name')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <!-- Email Input -->
                <div class="form-group">
                    <label class="form-label">Email</label>
                    <div class="input-with-icon">
                        <i class="fas fa-envelope input-icon"></i>
                        <input 
                            type="email" 
                            name="email"
                            class="form-input @error('email') is-invalid @enderror" 
                            placeholder="nama@email.com"
                            value="{{ old('email') }}"
                            required
                        >
                    </div>
                    @error('email')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <!-- Password Input -->
                <div class="form-group">
                    <label class="form-label">Kata Sandi</label>
                    <div class="input-with-icon password-wrapper">
                        <i class="fas fa-lock input-icon"></i>
                        <input 
                            type="password" 
                            name="password"
                            class="form-input @error('password') is-invalid @enderror" 
                            id="password"
                            placeholder="Min. 8 karakter"
                            required
                            onchange="checkPasswordStrength()"
                            oninput="checkPasswordStrength()"
                        >
                        <button type="button" class="toggle-password" onclick="togglePassword('password')">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                    <div class="password-strength" id="passwordStrength"></div>
                    @error('password')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <!-- Confirm Password -->
                <div class="form-group">
                    <label class="form-label">Konfirmasi Kata Sandi</label>
                    <div class="input-with-icon password-wrapper">
                        <i class="fas fa-lock input-icon"></i>
                        <input 
                            type="password" 
                            name="password_confirmation"
                            class="form-input" 
                            id="password_confirmation"
                            placeholder="Ulangi kata sandi Anda"
                            required
                        >
                        <button type="button" class="toggle-password" onclick="togglePassword('password_confirmation')">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                    @error('password_confirmation')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <!-- Terms & Conditions -->
                <div class="checkbox-group">
                    <input type="checkbox" name="terms" id="terms" required>
                    <label for="terms" class="checkbox">
                        <i class="fas fa-check"></i>
                    </label>
                    <label for="terms" class="checkbox-label">
                        Saya menyetujui <a href="#">Syarat dan Ketentuan</a> serta <a href="#">Kebijakan Privasi</a>
                    </label>
                </div>

                <!-- Sign Up Button -->
                <button type="submit" class="btn-primary">
                    Daftar Akun
                </button>
            </form>

            <!-- Divider -->
            <div class="divider-container">
                <div class="divider"></div>
                <span class="divider-text">atau</span>
                <div class="divider"></div>
            </div>

            <!-- Google Sign Up -->
            <button onclick="signUpWithGoogle()" class="btn-secondary">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none">
                    <circle cx="12" cy="12" r="11" fill="#F3F3F3" stroke="#E8E8E8" stroke-width="1"/>
                    <path d="M12 8.42857C13.1429 8.42857 14.1429 8.85714 14.8571 9.57143L17.0714 7.35714C15.4286 5.92857 13.4286 5 12 5C8.85714 5 6.21429 6.78571 5.35714 9.35714L7.71429 11.3571C8.35714 9.71429 9.92857 8.42857 12 8.42857Z" fill="#EA4335"/>
                    <path d="M19 12.5C19 12.0714 18.9286 11.6429 18.8571 11.2143H12V13.5714H15.8571C15.6429 14.5714 15.0714 15.4286 14.2857 16L16.6429 17.8571C18.2857 16.4286 19 14.6429 19 12.5Z" fill="#4285F4"/>
                    <path d="M12 19C13.4286 19 14.7143 18.5714 15.7143 17.8571L13.3571 16.1429C12.7143 16.5 11.9286 16.7143 11.1429 16.7143C9.21429 16.7143 7.57143 15.3571 7.07143 13.5714L4.71429 15.5714C5.57143 18.1429 8.21429 19.7143 12 19.7143C12.0714 19.7143 12 19 12 19Z" fill="#34A853"/>
                    <path d="M5.35714 9.35714C5.14286 9.92857 5 10.5714 5 11.2143C5 11.8571 5.14286 12.5 5.35714 13.0714L7.71429 11.3571C7.64286 10.9286 7.57143 10.5 7.57143 10.1429C7.57143 9.78571 7.64286 9.42857 7.71429 9.07143L5.35714 7.35714V9.35714Z" fill="#FBBC05"/>
                </svg>
                Daftar dengan Google
            </button>

            <!-- Footer -->
            <div class="auth-footer">
                <p>Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
            </div>
        </div>
    </div>
</div>

<script>
    function togglePassword(id) {
        const input = document.getElementById(id);
        const icon = event.target.closest('.toggle-password').querySelector('i');
        
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    }

    function checkPasswordStrength() {
        const password = document.getElementById('password').value;
        const strengthDiv = document.getElementById('passwordStrength');
        
        if (!password) {
            strengthDiv.classList.remove('weak', 'fair', 'good');
            return;
        }

        let strength = 0;
        if (password.length >= 8) strength++;
        if (/[a-z]/.test(password) && /[A-Z]/.test(password)) strength++;
        if (/[0-9]/.test(password)) strength++;
        if (/[^a-zA-Z0-9]/.test(password)) strength++;

        strengthDiv.classList.remove('weak', 'fair', 'good');
        
        if (strength <= 1) {
            strengthDiv.classList.add('weak');
            strengthDiv.textContent = '❌ Kata sandi terlalu lemah';
        } else if (strength <= 2) {
            strengthDiv.classList.add('fair');
            strengthDiv.textContent = '⚠️ Kata sandi cukup, tapi bisa lebih kuat';
        } else {
            strengthDiv.classList.add('good');
            strengthDiv.textContent = '✅ Kata sandi kuat';
        }
    }

    function signUpWithGoogle() {
        alert('Fitur "Daftar dengan Google" akan dihubungkan ke OAuth Google');
    }

    document.querySelectorAll('input[type="checkbox"]').forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            const label = this.nextElementSibling;
            if (this.checked) {
                label.style.backgroundColor = '#1A73E8';
                label.style.borderColor = '#1A73E8';
                label.querySelector('i').style.display = 'block';
            } else {
                label.style.backgroundColor = '#fff';
                label.style.borderColor = '#e5e7eb';
                label.querySelector('i').style.display = 'none';
            }
        });
    });

    document.getElementById('registerForm').addEventListener('submit', function(e) {
        const password = document.getElementById('password').value;
        const confirmation = document.getElementById('password_confirmation').value;
        
        if (password !== confirmation) {
            e.preventDefault();
            alert('Kata sandi tidak cocok! Silakan periksa kembali.');
        }
    });
</script>
@endsection
