<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Verify Email - InventoryFlow</title>
    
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
            background: white;
            border: 1px solid var(--glass-border);
            backdrop-filter: blur(10px);
            font-weight: 500;
            z-index: 10;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }

        .back-home:hover {
            color: var(--primary);
            background: var(--primary-light);
            color: white;
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(45, 125, 210, 0.15);
        }

        /* Main Container */
        .container {
            max-width: 480px;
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
            padding: 3rem;
            box-shadow: 
                0 4px 12px rgba(0, 0, 0, 0.03),
                inset 0 1px 0 rgba(255, 255, 255, 1);
            border: 1px solid var(--glass-border);
            text-align: center;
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

        /* Icon Header */
        .icon-header {
            margin-bottom: 2rem;
        }

        .icon-circle {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, rgba(45, 125, 210, 0.1), rgba(59, 130, 246, 0.1));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            border: 2px solid var(--primary-light);
        }

        .icon-circle i {
            font-size: 2.5rem;
            color: var(--primary);
        }

        /* Message */
        .message {
            color: var(--gray);
            font-size: 1rem;
            line-height: 1.6;
            margin-bottom: 2rem;
            text-align: center;
        }

        /* Success Alert */
        .alert-success {
            background: rgba(16, 185, 129, 0.1);
            border: 1px solid rgba(16, 185, 129, 0.2);
            color: #059669;
            padding: 1rem 1.2rem;
            border-radius: 1rem;
            margin-bottom: 2rem;
            text-align: center;
            font-size: 0.9rem;
            line-height: 1.5;
        }

        .alert-success i {
            margin-right: 0.5rem;
        }

        /* Action Buttons */
        .action-buttons {
            display: flex;
            flex-direction: column;
            gap: 1rem;
            margin-top: 2rem;
        }

        .btn {
            padding: 1rem 1.5rem;
            border-radius: 1rem;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            font-size: 0.95rem;
            font-family: inherit;
            width: 100%;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: white;
            box-shadow: 0 4px 15px rgba(45, 125, 210, 0.2);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(45, 125, 210, 0.3);
        }

        .btn-secondary {
            background: var(--light-gray);
            color: var(--dark);
            border: 1px solid var(--glass-border);
        }

        .btn-secondary:hover {
            background: rgba(45, 125, 210, 0.1);
            transform: translateY(-2px);
        }

        .btn-logout {
            background: rgba(239, 68, 68, 0.1);
            color: #dc2626;
            border: 1px solid rgba(239, 68, 68, 0.2);
        }

        .btn-logout:hover {
            background: rgba(239, 68, 68, 0.2);
            transform: translateY(-2px);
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
                padding: 1rem;
                border-radius: 1.2rem;
            }
            
            .inner-card {
                padding: 2rem;
            }
            
            .logo-text {
                font-size: 1.8rem;
            }
            
            .message {
                font-size: 0.95rem;
            }
            
            .icon-circle {
                width: 70px;
                height: 70px;
            }
            
            .icon-circle i {
                font-size: 2rem;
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
            
            .message {
                font-size: 0.9rem;
            }
            
            .btn {
                padding: 0.9rem 1.25rem;
                font-size: 0.9rem;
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
    </style>
</head>
<body>
    <!-- Background Animation -->
    <div class="bg-animation"></div>

    <!-- Back to Home -->
    <a href="{{ url('/') }}" class="back-home animate-slide-in">
        <i class="fas fa-home"></i> Kembali ke Beranda
    </a>

    <div class="container animate-slide-in" style="animation-delay: 0.1s;">
        <div class="inner-card">
            <!-- Logo -->
            <div class="logo">
                <div class="logo-text">InventoryFlow</div>
                <div class="logo-subtitle">Verifikasi Email</div>
            </div>

            <!-- Icon Header -->
            <div class="icon-header">
                <div class="icon-circle">
                    <i class="fas fa-envelope"></i>
                </div>
            </div>

            <!-- Message -->
            <div class="message animate-slide-in" style="animation-delay: 0.2s;">
                Terima kasih telah mendaftar! Sebelum memulai, harap verifikasi alamat email Anda dengan mengklik tautan yang baru saja kami kirimkan ke email Anda. Jika Anda tidak menerima email tersebut, kami dengan senang hati akan mengirimkan yang baru.
            </div>

            <!-- Success Message -->
            @if (session('status') == 'verification-link-sent')
                <div class="alert-success animate-slide-in" style="animation-delay: 0.3s;">
                    <i class="fas fa-check-circle"></i>
                    Tautan verifikasi baru telah dikirim ke alamat email yang Anda berikan saat pendaftaran.
                </div>
            @endif

            <!-- Action Buttons -->
            <div class="action-buttons animate-slide-in" style="animation-delay: 0.4s;">
                <!-- Resend Verification Email -->
                <form method="POST" action="{{ route('verification.send') }}" style="width: 100%;">
                    @csrf
                    <button type="submit" class="btn btn-primary" id="resendBtn">
                        <i class="fas fa-paper-plane"></i>
                        Kirim Ulang Email Verifikasi
                    </button>
                </form>

                <!-- Log Out -->
                <form method="POST" action="{{ route('logout') }}" style="width: 100%;">
                    @csrf
                    <button type="submit" class="btn btn-logout">
                        <i class="fas fa-sign-out-alt"></i>
                        Keluar
                    </button>
                </form>

                <!-- Back to Dashboard -->
                <a href="{{ url('/') }}" class="btn btn-secondary">
                    <i class="fas fa-tachometer-alt"></i>
                    Kembali ke Dashboard
                </a>
            </div>
        </div>
    </div>

    <script>
        // Form submission loading state
        const resendForm = document.querySelector('form[action="{{ route('verification.send') }}"]');
        if (resendForm) {
            resendForm.addEventListener('submit', function(e) {
                const submitButton = this.querySelector('button[type="submit"]');
                if (submitButton) {
                    const originalText = submitButton.innerHTML;
                    submitButton.innerHTML = '<span class="spinner"></span> Mengirim...';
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

        // Add cooldown timer for resend button
        document.addEventListener('DOMContentLoaded', function() {
            const resendBtn = document.getElementById('resendBtn');
            let cooldown = localStorage.getItem('verificationCooldown');
            
            if (cooldown && Date.now() < parseInt(cooldown)) {
                setCooldown(parseInt(cooldown) - Date.now());
            }

            function setCooldown(timeLeft) {
                if (resendBtn) {
                    resendBtn.disabled = true;
                    const interval = setInterval(() => {
                        timeLeft -= 1000;
                        const seconds = Math.ceil(timeLeft / 1000);
                        
                        if (seconds > 0) {
                            resendBtn.innerHTML = `<i class="fas fa-clock"></i> Kirim Ulang (${seconds}s)`;
                        } else {
                            clearInterval(interval);
                            resendBtn.disabled = false;
                            resendBtn.innerHTML = '<i class="fas fa-paper-plane"></i> Kirim Ulang Email Verifikasi';
                            localStorage.removeItem('verificationCooldown');
                        }
                    }, 1000);
                }
            }

            // Set cooldown on click
            if (resendBtn && !resendBtn.disabled) {
                resendBtn.addEventListener('click', function() {
                    const cooldownTime = 60000; // 60 seconds
                    const cooldownEnd = Date.now() + cooldownTime;
                    localStorage.setItem('verificationCooldown', cooldownEnd);
                    setCooldown(cooldownTime);
                });
            }
        });

        // Add animation to elements
        document.addEventListener('DOMContentLoaded', function() {
            const elements = document.querySelectorAll('.animate-slide-in');
            elements.forEach((el, index) => {
                el.style.animationDelay = `${index * 0.1}s`;
            });
        });
    </script>
</body>
</html>