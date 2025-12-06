<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Update Password - InventoryFlow</title>
    
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            /* WARNA BIRU-PUTIH */
            --primary: #2d7dd2;
            --primary-dark: #1a5ca6;
            --primary-light: #4ba3e8;
            --secondary: #10b981;
            --secondary-dark: #059669;
            --accent: #3b82f6;
            --accent-dark: #2563eb;
            --danger: #ef4444;
            --success: #10b981;
            --dark: #1e293b;
            --darker: #0f172a;
            --dark-light: #334155;
            --light: #ffffff;
            --gray: #64748b;
            --gray-light: #e2e8f0;
            --glass: rgba(255, 255, 255, 0.95);
            --glass-border: rgba(226, 232, 240, 0.8);
        }

        * { 
            margin: 0; 
            padding: 0; 
            box-sizing: border-box; 
        }
        
        body {
            font-family: 'Instrument Sans', sans-serif;
            background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 50%, #f8fafc 100%);
            color: var(--dark);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
            position: relative;
            overflow-x: hidden;
            line-height: 1.6;
        }

        /* Background Animation */
        .bg-animation {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            overflow: hidden;
            z-index: 0;
        }

        .bg-animation::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: 
                radial-gradient(circle at 15% 25%, rgba(45, 125, 210, 0.06) 0%, transparent 45%),
                radial-gradient(circle at 85% 75%, rgba(59, 130, 246, 0.06) 0%, transparent 45%),
                radial-gradient(circle at 55% 90%, rgba(16, 185, 129, 0.04) 0%, transparent 45%);
            animation: float 35s infinite linear alternate;
        }

        @keyframes float {
            0% { transform: translate(0, 0) rotate(0deg); }
            25% { transform: translate(-30px, 20px) rotate(90deg); }
            50% { transform: translate(20px, -30px) rotate(180deg); }
            75% { transform: translate(-20px, 10px) rotate(270deg); }
            100% { transform: translate(30px, -20px) rotate(360deg); }
        }

        /* Back Link */
        .back-link {
            position: fixed;
            top: 2rem;
            right: 2rem;
            color: var(--gray);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.3s ease;
            font-size: 0.9rem;
            padding: 0.7rem 1.2rem;
            border-radius: 1rem;
            background: white;
            border: 1px solid var(--glass-border);
            font-weight: 500;
            z-index: 10;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }

        .back-link:hover {
            color: var(--primary);
            background: var(--primary-light);
            color: white;
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(45, 125, 210, 0.15);
        }

        /* Main Container */
        .container {
            max-width: 500px;
            width: 100%;
            background: white;
            backdrop-filter: blur(20px);
            border-radius: 1.8rem;
            overflow: hidden;
            box-shadow: 
                0 20px 40px rgba(45, 125, 210, 0.08),
                0 8px 16px rgba(0, 0, 0, 0.04),
                inset 0 1px 0 rgba(255, 255, 255, 0.95);
            border: 1.5px solid var(--glass-border);
            position: relative;
            z-index: 1;
            padding: 1.5rem;
        }

        /* Inner Card */
        .inner-card {
            background: white;
            border-radius: 1.5rem;
            padding: 2.5rem;
            box-shadow: 
                0 4px 12px rgba(0, 0, 0, 0.03),
                inset 0 1px 0 rgba(255, 255, 255, 1);
            border: 1px solid var(--glass-border);
        }

        /* Logo */
        .logo {
            text-align: center;
            margin-bottom: 2rem;
            position: relative;
            padding-bottom: 1rem;
        }

        .logo::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 60px;
            height: 3px;
            background: linear-gradient(90deg, var(--primary), var(--accent));
            border-radius: 2px;
        }

        .logo-text {
            font-size: 2rem;
            font-weight: 700;
            background: linear-gradient(135deg, var(--primary) 0%, var(--accent) 50%, var(--primary-light) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            display: inline-block;
            line-height: 1.2;
            letter-spacing: -0.5px;
        }

        .logo-subtitle {
            color: var(--gray);
            font-size: 0.9rem;
            margin-top: 0.5rem;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        /* Form Header */
        .form-header {
            margin-bottom: 2rem;
        }

        .form-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--dark);
            margin-bottom: 0.5rem;
        }

        .form-subtitle {
            color: var(--gray);
            font-size: 0.95rem;
            line-height: 1.5;
        }

        /* Form Elements */
        .form-content {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }

        .form-group {
            margin-bottom: 0;
        }

        .form-label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: var(--dark);
            font-size: 0.9rem;
        }

        .form-input {
            width: 100%;
            padding: 0.9rem 1.2rem;
            background: var(--light-gray);
            border: 2px solid var(--gray-light);
            border-radius: 0.9rem;
            color: var(--dark);
            font-size: 0.95rem;
            transition: all 0.3s ease;
            font-family: 'Instrument Sans', sans-serif;
            font-weight: 500;
        }

        .form-input:focus {
            outline: none;
            border-color: var(--primary);
            background: white;
            box-shadow: 0 0 0 4px rgba(45, 125, 210, 0.1);
            transform: translateY(-1px);
        }

        .form-input::placeholder {
            color: var(--gray);
            opacity: 0.7;
        }

        .input-with-icon {
            position: relative;
        }

        .input-icon {
            position: absolute;
            right: 1.2rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--gray);
            cursor: pointer;
            transition: color 0.3s ease;
            background: none;
            border: none;
            font-size: 1rem;
            width: 24px;
            height: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
        }

        .input-icon:hover {
            color: var(--primary);
            background: rgba(45, 125, 210, 0.1);
        }

        /* Error Messages */
        .error-message {
            color: #dc2626;
            font-size: 0.8rem;
            margin-top: 0.4rem;
            display: block;
            line-height: 1.4;
            font-weight: 500;
        }

        /* Success Message */
        .success-message {
            color: #059669;
            font-size: 0.9rem;
            padding: 0.5rem 1rem;
            background: rgba(16, 185, 129, 0.1);
            border: 1px solid rgba(16, 185, 129, 0.2);
            border-radius: 0.75rem;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            animation: fadeOut 2s ease-out forwards;
            animation-delay: 2s;
            opacity: 1;
        }

        @keyframes fadeOut {
            to {
                opacity: 0;
                transform: translateY(-10px);
            }
        }

        /* Action Buttons */
        .action-buttons {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-top: 1rem;
        }

        .btn {
            padding: 0.9rem 1.8rem;
            border-radius: 0.9rem;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.95rem;
            font-family: inherit;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: white;
            box-shadow: 0 4px 12px rgba(45, 125, 210, 0.15);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(45, 125, 210, 0.25);
        }

        .btn-primary:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none !important;
        }

        /* Password Strength Indicator */
        .password-strength {
            margin-top: 0.5rem;
        }

        .strength-bar {
            height: 4px;
            background: var(--gray-light);
            border-radius: 2px;
            overflow: hidden;
            margin-bottom: 0.5rem;
        }

        .strength-fill {
            height: 100%;
            width: 0%;
            border-radius: 2px;
            transition: all 0.3s ease;
        }

        .strength-weak .strength-fill {
            background: #dc2626;
            width: 33%;
        }

        .strength-medium .strength-fill {
            background: #f59e0b;
            width: 66%;
        }

        .strength-strong .strength-fill {
            background: #10b981;
            width: 100%;
        }

        .strength-text {
            font-size: 0.8rem;
            color: var(--gray);
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            body {
                padding: 0.5rem;
                align-items: center;
            }
            
            .back-link {
                top: 1rem;
                right: 1rem;
                font-size: 0.85rem;
                padding: 0.6rem 1rem;
            }
            
            .container {
                max-width: 100%;
                padding: 1rem;
                border-radius: 1.2rem;
            }
            
            .inner-card {
                padding: 2rem;
            }
            
            .logo-text {
                font-size: 1.8rem;
            }
            
            .form-title {
                font-size: 1.3rem;
            }
            
            .form-input {
                padding: 0.85rem 1.1rem;
                font-size: 0.9rem;
            }
            
            .action-buttons {
                flex-direction: column;
                align-items: stretch;
            }
            
            .btn {
                width: 100%;
                justify-content: center;
            }
        }

        @media (max-width: 480px) {
            .container {
                padding: 0.75rem;
                border-radius: 1rem;
            }
            
            .inner-card {
                padding: 1.5rem;
            }
            
            .logo-text {
                font-size: 1.6rem;
            }
            
            .logo-subtitle {
                font-size: 0.8rem;
            }
        }

        /* Animations */
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(15px) scale(0.98);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        .animate-slide-in {
            animation: slideIn 0.5s ease-out forwards;
            opacity: 0;
        }

        /* Loading spinner */
        .spinner {
            display: inline-block;
            width: 1rem;
            height: 1rem;
            border: 2px solid rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            border-top-color: white;
            animation: spin 0.8s linear infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }
    </style>
</head>
<body>
    <!-- Background Animation -->
    <div class="bg-animation"></div>

    <!-- Back Link -->
    <a href="{{ url('/profile') }}" class="back-link animate-slide-in">
        <i class="fas fa-arrow-left"></i> Kembali ke Profil
    </a>

    <div class="container animate-slide-in" style="animation-delay: 0.1s;">
        <div class="inner-card">
            <!-- Logo -->
            <div class="logo">
                <div class="logo-text">InventoryFlow</div>
                <div class="logo-subtitle">Update Password</div>
            </div>

            <!-- Form Header -->
            <div class="form-header">
                <h2 class="form-title">Perbarui Kata Sandi</h2>
                <p class="form-subtitle">
                    Pastikan akun Anda menggunakan kata sandi yang panjang dan acak untuk tetap aman.
                </p>
            </div>

            <!-- Success Message -->
            @if (session('status') === 'password-updated')
                <div class="success-message animate-slide-in" style="animation-delay: 0.2s;">
                    <i class="fas fa-check-circle"></i>
                    Kata sandi berhasil diperbarui.
                </div>
            @endif

            <!-- Update Password Form -->
            <form method="POST" action="{{ route('password.update') }}" class="form-content">
                @csrf
                @method('put')

                <!-- Current Password -->
                <div class="form-group animate-slide-in" style="animation-delay: 0.2s;">
                    <label for="current_password" class="form-label">Kata Sandi Saat Ini</label>
                    <div class="input-with-icon">
                        <input id="current_password" 
                               name="current_password" 
                               type="password" 
                               class="form-input" 
                               autocomplete="current-password"
                               placeholder="Masukkan kata sandi saat ini">
                        <button type="button" class="input-icon toggle-password" data-target="current_password">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                    @error('current_password')
                        <span class="error-message">
                            <i class="fas fa-exclamation-circle"></i> {{ $message }}
                        </span>
                    @enderror
                </div>

                <!-- New Password -->
                <div class="form-group animate-slide-in" style="animation-delay: 0.3s;">
                    <label for="password" class="form-label">Kata Sandi Baru</label>
                    <div class="input-with-icon">
                        <input id="password" 
                               name="password" 
                               type="password" 
                               class="form-input" 
                               autocomplete="new-password"
                               placeholder="Masukkan kata sandi baru">
                        <button type="button" class="input-icon toggle-password" data-target="password">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                    
                    <!-- Password Strength Indicator -->
                    <div class="password-strength">
                        <div class="strength-bar">
                            <div class="strength-fill"></div>
                        </div>
                        <div class="strength-text" id="strengthText">Kekuatan kata sandi</div>
                    </div>
                    
                    @error('password')
                        <span class="error-message">
                            <i class="fas fa-exclamation-circle"></i> {{ $message }}
                        </span>
                    @enderror
                </div>

                <!-- Confirm Password -->
                <div class="form-group animate-slide-in" style="animation-delay: 0.4s;">
                    <label for="password_confirmation" class="form-label">Konfirmasi Kata Sandi Baru</label>
                    <div class="input-with-icon">
                        <input id="password_confirmation" 
                               name="password_confirmation" 
                               type="password" 
                               class="form-input" 
                               autocomplete="new-password"
                               placeholder="Konfirmasi kata sandi baru">
                        <button type="button" class="input-icon toggle-password" data-target="password_confirmation">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                    @error('password_confirmation')
                        <span class="error-message">
                            <i class="fas fa-exclamation-circle"></i> {{ $message }}
                        </span>
                    @enderror
                </div>

                <!-- Action Buttons -->
                <div class="action-buttons animate-slide-in" style="animation-delay: 0.5s;">
                    <button type="submit" class="btn btn-primary" id="submitBtn">
                        <i class="fas fa-save"></i>
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Toggle password visibility
        document.querySelectorAll('.toggle-password').forEach(button => {
            button.addEventListener('click', function() {
                const targetId = this.getAttribute('data-target');
                const passwordInput = document.getElementById(targetId);
                const icon = this.querySelector('i');
                
                if (passwordInput.type === 'password') {
                    passwordInput.type = 'text';
                    icon.classList.remove('fa-eye');
                    icon.classList.add('fa-eye-slash');
                    this.setAttribute('aria-label', 'Sembunyikan kata sandi');
                } else {
                    passwordInput.type = 'password';
                    icon.classList.remove('fa-eye-slash');
                    icon.classList.add('fa-eye');
                    this.setAttribute('aria-label', 'Tampilkan kata sandi');
                }
            });
        });

        // Password strength indicator
        const passwordInput = document.getElementById('password');
        const strengthBar = document.querySelector('.password-strength');
        const strengthFill = document.querySelector('.strength-fill');
        const strengthText = document.getElementById('strengthText');
        
        if (passwordInput) {
            passwordInput.addEventListener('input', function() {
                const password = this.value;
                let strength = 0;
                
                // Reset classes
                strengthBar.className = 'password-strength';
                strengthFill.style.width = '0%';
                
                if (password.length > 0) {
                    // Length check
                    if (password.length >= 8) strength += 1;
                    if (password.length >= 12) strength += 1;
                    
                    // Complexity checks
                    if (/[A-Z]/.test(password)) strength += 1; // Uppercase
                    if (/[a-z]/.test(password)) strength += 1; // Lowercase
                    if (/[0-9]/.test(password)) strength += 1; // Numbers
                    if (/[^A-Za-z0-9]/.test(password)) strength += 1; // Special characters
                    
                    // Update UI based on strength
                    if (strength <= 2) {
                        strengthBar.classList.add('strength-weak');
                        strengthFill.style.width = '33%';
                        strengthText.textContent = 'Kata sandi lemah';
                        strengthText.style.color = '#dc2626';
                    } else if (strength <= 4) {
                        strengthBar.classList.add('strength-medium');
                        strengthFill.style.width = '66%';
                        strengthText.textContent = 'Kata sandi sedang';
                        strengthText.style.color = '#f59e0b';
                    } else {
                        strengthBar.classList.add('strength-strong');
                        strengthFill.style.width = '100%';
                        strengthText.textContent = 'Kata sandi kuat';
                        strengthText.style.color = '#10b981';
                    }
                } else {
                    strengthText.textContent = 'Kekuatan kata sandi';
                    strengthText.style.color = 'var(--gray)';
                }
            });
        }

        // Form submission loading state
        const updateForm = document.querySelector('form[action="{{ route('password.update') }}"]');
        if (updateForm) {
            updateForm.addEventListener('submit', function(e) {
                const submitButton = this.querySelector('button[type="submit"]');
                if (submitButton) {
                    const originalText = submitButton.innerHTML;
                    submitButton.innerHTML = '<span class="spinner"></span> Memproses...';
                    submitButton.disabled = true;
                    
                    // Revert after 5 seconds if form doesn't submit (fallback)
                    setTimeout(() => {
                        if (submitButton.disabled) {
                            submitButton.innerHTML = originalText;
                            submitButton.disabled = false;
                        }
                    }, 5000);
                }
            });
        }

        // Password confirmation validation
        const confirmPasswordInput = document.getElementById('password_confirmation');
        if (passwordInput && confirmPasswordInput) {
            function validatePasswordMatch() {
                if (passwordInput.value !== confirmPasswordInput.value) {
                    confirmPasswordInput.style.borderColor = '#dc2626';
                } else {
                    confirmPasswordInput.style.borderColor = passwordInput.value ? '#10b981' : 'var(--gray-light)';
                }
            }
            
            passwordInput.addEventListener('input', validatePasswordMatch);
            confirmPasswordInput.addEventListener('input', validatePasswordMatch);
        }

        // Add animation to form groups
        document.addEventListener('DOMContentLoaded', function() {
            const formGroups = document.querySelectorAll('.animate-slide-in');
            formGroups.forEach((el, index) => {
                el.style.animationDelay = `${index * 0.1 + 0.2}s`;
            });
            
            // Focus on current password field
            setTimeout(() => {
                const currentPasswordField = document.getElementById('current_password');
                if (currentPasswordField) {
                    currentPasswordField.focus();
                }
            }, 300);
        });
    </script>
</body>
</html>