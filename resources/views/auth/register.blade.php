<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register - InventoryFlow</title>
    
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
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
            --light-gray: #f8fafc;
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

        /* Floating Elements */
        .floating-element {
            position: absolute;
            z-index: 0;
            opacity: 0.6;
        }

        .element-1 {
            width: 180px;
            height: 180px;
            top: 10%;
            right: 15%;
            background: linear-gradient(135deg, rgba(45, 125, 210, 0.08), rgba(59, 130, 246, 0.08));
            border-radius: 40% 60% 70% 30% / 40% 50% 60% 50%;
            animation: float-element 25s infinite ease-in-out;
        }

        .element-2 {
            width: 120px;
            height: 120px;
            bottom: 20%;
            left: 10%;
            background: linear-gradient(135deg, rgba(16, 185, 129, 0.06), rgba(5, 150, 105, 0.06));
            border-radius: 60% 40% 30% 70% / 60% 30% 70% 40%;
            animation: float-element 20s infinite ease-in-out reverse;
        }

        .element-3 {
            width: 90px;
            height: 90px;
            top: 60%;
            right: 20%;
            background: linear-gradient(135deg, rgba(59, 130, 246, 0.05), rgba(37, 99, 235, 0.05));
            border-radius: 30% 70% 50% 50% / 50% 50% 50% 50%;
            animation: float-element 15s infinite ease-in-out;
        }

        @keyframes float-element {
            0%, 100% { transform: translate(0, 0) rotate(0deg) scale(1); }
            33% { transform: translate(20px, -15px) rotate(120deg) scale(1.1); }
            66% { transform: translate(-15px, 20px) rotate(240deg) scale(0.9); }
        }

        /* Back Home Link */
        .back-home {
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
            background: var(--glass);
            border: 1px solid var(--glass-border);
            backdrop-filter: blur(10px);
            font-weight: 500;
            z-index: 10;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }

        .back-home:hover {
            color: var(--primary);
            background: white;
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(45, 125, 210, 0.15);
        }

        /* Main Container */
        .container {
            max-width: 500px;
            width: 100%;
            background: white;
            backdrop-filter: blur(20px);
            border-radius: 1.5rem;
            padding: 2.5rem;
            box-shadow: 
                0 20px 40px rgba(45, 125, 210, 0.08),
                0 8px 16px rgba(0, 0, 0, 0.04),
                inset 0 1px 0 rgba(255, 255, 255, 0.95);
            border: 1.5px solid var(--glass-border);
            position: relative;
            z-index: 1;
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
            width: 50px;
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
            font-size: 0.85rem;
            margin-top: 0.4rem;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.8px;
        }

        /* Form Header */
        .form-header {
            text-align: center;
            margin-bottom: 1.5rem;
        }

        .form-title {
            font-size: 1.4rem;
            font-weight: 600;
            margin-bottom: 0.3rem;
            color: var(--dark);
            line-height: 1.3;
        }

        .form-subtitle {
            color: var(--gray);
            font-size: 0.85rem;
            line-height: 1.5;
        }

        /* Form Elements */
        .form-group {
            margin-bottom: 1.2rem;
            position: relative;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }

        @media (max-width: 768px) {
            .form-row {
                grid-template-columns: 1fr;
                gap: 0;
            }
        }

        .form-label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
            color: var(--dark);
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .form-input {
            width: 100%;
            padding: 0.85rem 1.2rem;
            background: var(--light-gray);
            border: 2px solid var(--gray-light);
            border-radius: 0.8rem;
            color: var(--dark);
            font-size: 0.9rem;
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

        /* Password Requirements */
        .password-requirements {
            background: var(--light-gray);
            padding: 1.25rem;
            border-radius: 0.8rem;
            margin-bottom: 1.2rem;
            border: 2px solid var(--gray-light);
        }

        .password-requirements h4 {
            margin-bottom: 0.8rem;
            color: var(--dark);
            font-size: 0.9rem;
            font-weight: 600;
        }

        .requirements-list {
            list-style: none;
            color: var(--gray);
            font-size: 0.8rem;
            line-height: 1.5;
        }

        .requirements-list li {
            margin-bottom: 0.3rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            transition: color 0.3s ease;
        }

        .requirements-list li.valid {
            color: var(--success);
        }

        .requirements-list li::before {
            content: '✓';
            color: currentColor;
            font-weight: bold;
            font-size: 0.9rem;
        }

        /* Buttons */
        .btn {
            width: 100%;
            padding: 0.85rem;
            border-radius: 0.8rem;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            font-size: 0.9rem;
            border: none;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.6rem;
            box-shadow: 0 4px 12px rgba(45, 125, 210, 0.15);
            font-family: 'Instrument Sans', sans-serif;
            letter-spacing: 0.3px;
        }

        .btn::after {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            transition: left 0.6s ease;
        }

        .btn:hover::after {
            left: 100%;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(45, 125, 210, 0.25);
        }

        .btn:active {
            transform: translateY(-1px);
        }

        /* Login Link */
        .login-link {
            text-align: center;
            margin-top: 1.5rem;
            color: var(--gray);
            font-size: 0.8rem;
            font-weight: 500;
        }

        .login-link a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            margin-left: 0.3rem;
            padding: 0.2rem 0.6rem;
            border-radius: 0.4rem;
        }

        .login-link a:hover {
            color: var(--primary-dark);
            background: rgba(45, 125, 210, 0.1);
            text-decoration: none;
        }

        /* Alerts & Messages */
        .alert {
            padding: 0.8rem 1rem;
            border-radius: 0.8rem;
            margin-bottom: 1.2rem;
            background: rgba(239, 68, 68, 0.08);
            border: 1px solid rgba(239, 68, 68, 0.2);
            color: #dc2626;
            font-size: 0.8rem;
            line-height: 1.5;
            font-weight: 500;
        }

        .alert ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .alert li {
            margin-bottom: 0.3rem;
        }

        .alert li:last-child {
            margin-bottom: 0;
        }

        .error-message {
            color: #dc2626;
            font-size: 0.75rem;
            margin-top: 0.3rem;
            display: block;
            line-height: 1.4;
            font-weight: 500;
        }

        /* Password visibility toggle */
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

        /* Animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(15px) scale(0.98);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        .animate-fade-in {
            animation: fadeInUp 0.5s ease-out forwards;
            opacity: 0;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            body {
                padding: 0.5rem;
                align-items: center;
            }
            
            .back-home {
                top: 1rem;
                right: 1rem;
                font-size: 0.85rem;
                padding: 0.6rem 1rem;
            }
            
            .container {
                max-width: 100%;
                padding: 1.5rem;
                border-radius: 1.2rem;
            }
            
            .logo-text {
                font-size: 1.8rem;
            }
            
            .form-title {
                font-size: 1.3rem;
            }
            
            .form-row {
                flex-direction: column;
                gap: 0;
            }
            
            .element-1,
            .element-2,
            .element-3 {
                display: none;
            }
        }

        @media (max-width: 480px) {
            .container {
                padding: 1.25rem;
                border-radius: 1rem;
            }
            
            .logo-text {
                font-size: 1.6rem;
            }
            
            .logo-subtitle {
                font-size: 0.75rem;
            }
            
            .form-title {
                font-size: 1.2rem;
            }
            
            .form-input {
                padding: 0.75rem 1rem;
                font-size: 0.85rem;
            }
            
            .btn {
                padding: 0.75rem;
                font-size: 0.85rem;
            }
            
            .password-requirements {
                padding: 1rem;
            }
        }

        /* Focus styles for accessibility */
        .btn:focus-visible,
        .form-input:focus-visible,
        .back-home:focus-visible,
        .input-icon:focus-visible,
        .login-link a:focus-visible {
            outline: 2px solid var(--primary);
            outline-offset: 3px;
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

        /* Reduced motion */
        @media (prefers-reduced-motion: reduce) {
            * {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
            }
        }
    </style>
</head>
<body>
    <!-- Background Animation -->
    <div class="bg-animation"></div>
    
    <!-- Floating Elements -->
    <div class="floating-element element-1"></div>
    <div class="floating-element element-2"></div>
    <div class="floating-element element-3"></div>

    <!-- Back to Home -->
    <a href="{{ url('/') }}" class="back-home animate-fade-in">
        <i class="fas fa-home"></i> Kembali ke Beranda
    </a>

    <div class="container animate-fade-in" style="animation-delay: 0.1s;">
        <div class="logo">
            <div class="logo-text">InventoryFlow</div>
            <div class="logo-subtitle">Management System</div>
        </div>

        <div class="form-header">
            <h1 class="form-title">Buat Akun Baru</h1>
            <p class="form-subtitle">Bergabunglah dengan kami untuk mengelola inventaris Anda secara efisien</p>
        </div>

        <!-- Validation Errors -->
        @if ($errors->any())
            <div class="alert animate-fade-in" style="animation-delay: 0.2s;">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="form-row">
                <div class="form-group animate-fade-in" style="animation-delay: 0.2s;">
                    <label for="name" class="form-label">Nama Lengkap</label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus 
                           class="form-input" placeholder="Masukkan nama lengkap Anda">
                    @error('name')
                        <span class="error-message">
                            {{ $message }}
                        </span>
                    @enderror
                </div>

                <div class="form-group animate-fade-in" style="animation-delay: 0.3s;">
                    <label for="email" class="form-label">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required 
                           class="form-input" placeholder="Masukkan email Anda">
                    @error('email')
                        <span class="error-message">
                            {{ $message }}
                        </span>
                    @enderror
                </div>
            </div>

            <div class="password-requirements animate-fade-in" style="animation-delay: 0.4s;">
                <h4>Persyaratan Kata Sandi:</h4>
                <ul class="requirements-list">
                    <li id="req-length">Minimal 8 karakter</li>
                    <li id="req-uppercase">Minimal satu huruf besar</li>
                    <li id="req-number">Minimal satu angka</li>
                    <li id="req-special">Minimal satu karakter spesial</li>
                </ul>
            </div>

            <div class="form-row">
                <div class="form-group animate-fade-in" style="animation-delay: 0.5s;">
                    <label for="password" class="form-label">Kata Sandi</label>
                    <div class="input-with-icon">
                        <input id="password" type="password" name="password" required 
                               class="form-input" placeholder="Buat kata sandi">
                        <button type="button" class="input-icon" id="togglePassword" aria-label="Toggle password visibility">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                    @error('password')
                        <span class="error-message">
                            {{ $message }}
                        </span>
                    @enderror
                </div>

                <div class="form-group animate-fade-in" style="animation-delay: 0.6s;">
                    <label for="password_confirmation" class="form-label">Konfirmasi Kata Sandi</label>
                    <div class="input-with-icon">
                        <input id="password_confirmation" type="password" name="password_confirmation" required 
                               class="form-input" placeholder="Konfirmasi kata sandi">
                        <button type="button" class="input-icon" id="togglePasswordConfirm" aria-label="Toggle password visibility">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>
            </div>

            <button type="submit" class="btn btn-primary animate-fade-in" style="animation-delay: 0.7s;" id="submitBtn">
                <i class="fas fa-user-plus"></i> Buat Akun
            </button>
        </form>

        <div class="login-link animate-fade-in" style="animation-delay: 0.8s;">
            Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Toggle password visibility
            const togglePassword = document.getElementById('togglePassword');
            const togglePasswordConfirm = document.getElementById('togglePasswordConfirm');
            
            function setupPasswordToggle(buttonId, inputId) {
                const button = document.getElementById(buttonId);
                const input = document.getElementById(inputId);
                
                if (button && input) {
                    button.addEventListener('click', function() {
                        const type = input.getAttribute('type') === 'password' ? 'text' : 'password';
                        const icon = this.querySelector('i');
                        
                        input.setAttribute('type', type);
                        icon.classList.toggle('fa-eye');
                        icon.classList.toggle('fa-eye-slash');
                        
                        // Update aria-label for accessibility
                        const isVisible = type === 'text';
                        this.setAttribute('aria-label', isVisible ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
                    });
                }
            }
            
            setupPasswordToggle('togglePassword', 'password');
            setupPasswordToggle('togglePasswordConfirm', 'password_confirmation');

            // Add loading state to form submission
            const form = document.querySelector('form');
            if (form) {
                form.addEventListener('submit', function(e) {
                    const submitButton = this.querySelector('button[type="submit"]');
                    const originalText = submitButton.innerHTML;
                    
                    submitButton.innerHTML = '<span class="spinner"></span> Membuat Akun...';
                    submitButton.disabled = true;
                    
                    // Revert after 3 seconds if form doesn't submit (fallback)
                    setTimeout(() => {
                        if (submitButton.disabled) {
                            submitButton.innerHTML = originalText;
                            submitButton.disabled = false;
                        }
                    }, 3000);
                });
            }

            // Auto-focus name field on page load
            const nameField = document.getElementById('name');
            if (nameField && !nameField.value) {
                setTimeout(() => nameField.focus(), 500);
            }

            // Password strength indicator with visual feedback
            const passwordInput = document.getElementById('password');
            const requirements = {
                length: document.getElementById('req-length'),
                uppercase: document.getElementById('req-uppercase'),
                number: document.getElementById('req-number'),
                special: document.getElementById('req-special')
            };

            if (passwordInput) {
                passwordInput.addEventListener('input', function() {
                    const password = this.value;
                    
                    // Check requirements
                    const hasMinLength = password.length >= 8;
                    const hasUppercase = /[A-Z]/.test(password);
                    const hasNumber = /[0-9]/.test(password);
                    const hasSpecial = /[!@#$%^&*(),.?":{}|<>]/.test(password);
                    
                    // Update visual feedback
                    updateRequirement(requirements.length, hasMinLength);
                    updateRequirement(requirements.uppercase, hasUppercase);
                    updateRequirement(requirements.number, hasNumber);
                    updateRequirement(requirements.special, hasSpecial);
                    
                    // Update submit button state
                    const allValid = hasMinLength && hasUppercase && hasNumber && hasSpecial;
                    const submitBtn = document.getElementById('submitBtn');
                    if (submitBtn) {
                        if (allValid) {
                            submitBtn.style.opacity = '1';
                            submitBtn.style.cursor = 'pointer';
                        } else {
                            submitBtn.style.opacity = '0.7';
                            submitBtn.style.cursor = 'not-allowed';
                        }
                    }
                });
                
                // Initial check
                passwordInput.dispatchEvent(new Event('input'));
            }

            function updateRequirement(element, isValid) {
                if (element) {
                    if (isValid) {
                        element.classList.add('valid');
                        element.style.color = 'var(--success)';
                    } else {
                        element.classList.remove('valid');
                        element.style.color = 'var(--gray)';
                    }
                }
            }

            // Add ripple effect to buttons
            document.querySelectorAll('.btn, .back-home, .input-icon').forEach(button => {
                button.addEventListener('click', function(e) {
                    const rect = this.getBoundingClientRect();
                    const x = e.clientX - rect.left;
                    const y = e.clientY - rect.top;
                    
                    const ripple = document.createElement('span');
                    ripple.style.cssText = `
                        position: absolute;
                        border-radius: 50%;
                        background: rgba(255, 255, 255, 0.7);
                        transform: translate(-50%, -50%);
                        pointer-events: none;
                        animation: ripple 0.6s linear;
                        width: 100px;
                        height: 100px;
                        left: ${x}px;
                        top: ${y}px;
                        opacity: 0;
                    `;
                    
                    this.appendChild(ripple);
                    
                    setTimeout(() => {
                        ripple.remove();
                    }, 600);
                });
            });

            // Add keyframes for ripple animation
            const style = document.createElement('style');
            style.textContent = `
                @keyframes ripple {
                    0% {
                        transform: translate(-50%, -50%) scale(0);
                        opacity: 0.5;
                    }
                    100% {
                        transform: translate(-50%, -50%) scale(4);
                        opacity: 0;
                    }
                }
            `;
            document.head.appendChild(style);
        });
    </script>
</body>
</html>