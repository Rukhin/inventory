<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>InventoryFlow - Sistem Manajemen Inventaris</title>
    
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
            --dark: #1e293b;
            --darker: #0f172a;
            --dark-light: #334155;
            --light: #ffffff;
            --light-gray: #f8fafc;
            --gray: #64748b;
            --glass: rgba(255, 255, 255, 0.9);
            --glass-border: rgba(229, 231, 235, 0.8);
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

        /* Animated background */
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
                radial-gradient(circle at 10% 20%, rgba(45, 125, 210, 0.08) 0%, transparent 40%),
                radial-gradient(circle at 90% 80%, rgba(59, 130, 246, 0.08) 0%, transparent 40%),
                radial-gradient(circle at 50% 50%, rgba(255, 255, 255, 0.1) 0%, transparent 50%);
            animation: float 40s infinite linear;
        }

        @keyframes float {
            0% { transform: translate(0, 0) rotate(0deg); }
            100% { transform: translate(-80px, -40px) rotate(360deg); }
        }

        /* Floating shapes */
        .floating-shape {
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.3);
            backdrop-filter: blur(5px);
            z-index: 0;
        }

        .shape-1 {
            width: 300px;
            height: 300px;
            top: 10%;
            right: 5%;
            background: radial-gradient(circle, rgba(45, 125, 210, 0.1), transparent 70%);
            animation: float-shape 25s infinite ease-in-out;
        }

        .shape-2 {
            width: 200px;
            height: 200px;
            bottom: 15%;
            left: 8%;
            background: radial-gradient(circle, rgba(59, 130, 246, 0.08), transparent 70%);
            animation: float-shape 30s infinite ease-in-out reverse;
        }

        .shape-3 {
            width: 150px;
            height: 150px;
            top: 50%;
            left: 10%;
            background: radial-gradient(circle, rgba(16, 185, 129, 0.05), transparent 70%);
            animation: float-shape 20s infinite ease-in-out;
        }

        @keyframes float-shape {
            0%, 100% { transform: translateY(0) rotate(0deg); }
            50% { transform: translateY(-30px) rotate(180deg); }
        }

        /* Main Container */
        .container {
            max-width: 1200px;
            width: 100%;
            background: var(--glass);
            backdrop-filter: blur(15px);
            border-radius: 2rem;
            overflow: hidden;
            box-shadow: 
                0 15px 40px rgba(45, 125, 210, 0.1),
                0 5px 15px rgba(0, 0, 0, 0.05),
                inset 0 1px 0 rgba(255, 255, 255, 0.9);
            border: 1px solid var(--glass-border);
            position: relative;
            z-index: 1;
        }

        /* Header - POSISI TETAP DI KANAN ATAS */
        .auth-header {
            position: absolute;
            top: 2rem;
            right: 2rem;
            display: flex;
            gap: 1rem;
            z-index: 100;
        }

        /* Main Content */
        .content {
            padding: 5rem 3rem 3rem;
            position: relative;
        }

        /* Grid Layout */
        .main-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 3rem;
            align-items: center;
        }

        /* Left Column */
        .left-column {
            text-align: left;
            padding-right: 1rem;
        }

        /* Right Column */
        .right-column {
            display: flex;
            flex-direction: column;
            gap: 2rem;
        }

        /* Logo & Typography */
        .logo {
            font-size: 3.8rem;
            font-weight: 700;
            background: linear-gradient(135deg, var(--primary) 0%, var(--accent) 50%, var(--primary-light) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 1rem;
            letter-spacing: -0.02em;
            position: relative;
            display: inline-block;
            line-height: 1.1;
        }

        .logo::after {
            content: '';
            position: absolute;
            bottom: -8px;
            left: 0;
            width: 120px;
            height: 4px;
            background: linear-gradient(90deg, var(--primary), var(--accent));
            border-radius: 2px;
        }

        .tagline {
            color: var(--primary-dark);
            font-size: 1.4rem;
            margin-bottom: 1.5rem;
            font-weight: 600;
            letter-spacing: 0.3px;
        }

        .description {
            color: var(--dark-light);
            margin-bottom: 2.5rem;
            line-height: 1.7;
            font-size: 1.1rem;
            max-width: 500px;
        }

        /* Buttons */
        .btn {
            padding: 1rem 2.5rem;
            border-radius: 1rem;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
            font-size: 1rem;
            border: none;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            box-shadow: 0 4px 12px rgba(45, 125, 210, 0.15);
        }

        .btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            transition: left 0.6s ease;
        }

        .btn:hover::before {
            left: 100%;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(45, 125, 210, 0.3);
        }

        .btn-secondary {
            background: linear-gradient(135deg, var(--secondary), var(--secondary-dark));
            color: white;
        }

        .btn-secondary:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(16, 185, 129, 0.3);
        }

        .btn-outline {
            background: white;
            color: var(--primary);
            border: 2px solid var(--primary-light);
            backdrop-filter: blur(10px);
        }

        .btn-outline:hover {
            background: var(--primary-light);
            color: white;
            border-color: var(--primary);
            transform: translateY(-3px);
        }

        /* Auth Buttons - KANAN ATAS */
        .btn-auth {
            padding: 0.8rem 1.8rem;
            font-size: 0.95rem;
            border-radius: 0.8rem;
        }

        .btn-login {
            background: white;
            color: var(--primary);
            border: 2px solid var(--primary-light);
            font-weight: 600;
        }

        .btn-login:hover {
            background: var(--primary);
            color: white;
            border-color: var(--primary);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(45, 125, 210, 0.2);
        }

        .btn-register {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: white;
            font-weight: 600;
        }

        .btn-register:hover {
            background: linear-gradient(135deg, var(--primary-dark), #1a5ca6);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(45, 125, 210, 0.3);
        }

        .btn-dashboard {
            background: linear-gradient(135deg, var(--accent), var(--accent-dark));
            color: white;
            font-weight: 600;
        }

        .btn-dashboard:hover {
            background: linear-gradient(135deg, var(--accent-dark), #1d4ed8);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(59, 130, 246, 0.3);
        }

        /* CTA Section */
        .cta-buttons {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
            margin: 2rem 0;
        }

        /* Stats */
        .stats {
            display: flex;
            gap: 2rem;
            margin: 2.5rem 0;
            flex-wrap: wrap;
        }

        .stat-item {
            text-align: center;
            padding: 1rem;
            background: white;
            border-radius: 1rem;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            border: 1px solid rgba(229, 231, 235, 0.8);
            min-width: 140px;
            transition: transform 0.3s ease;
        }

        .stat-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(45, 125, 210, 0.1);
        }

        .stat-number {
            font-size: 2.2rem;
            font-weight: 700;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            display: block;
            line-height: 1;
        }

        .stat-label {
            color: var(--gray);
            font-size: 0.95rem;
            margin-top: 0.5rem;
            font-weight: 500;
        }

        /* Features */
        .features {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin: 2rem 0;
        }

        .feature-card {
            background: white;
            padding: 1.8rem 1.5rem;
            border-radius: 1.2rem;
            border: 1px solid rgba(229, 231, 235, 0.8);
            transition: all 0.3s ease;
            text-align: center;
            position: relative;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        }

        .feature-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(90deg, var(--primary), var(--accent));
            transform: scaleX(0);
            transform-origin: left;
            transition: transform 0.3s ease;
        }

        .feature-card:hover::before {
            transform: scaleX(1);
        }

        .feature-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 35px rgba(45, 125, 210, 0.1);
        }

        .feature-icon {
            font-size: 2.2rem;
            margin-bottom: 1rem;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .feature-title {
            font-size: 1.2rem;
            font-weight: 600;
            margin-bottom: 0.8rem;
            color: var(--dark);
        }

        .feature-desc {
            color: var(--gray);
            line-height: 1.6;
            font-size: 0.95rem;
        }

        /* Footer */
        .footer {
            margin-top: 2.5rem;
            padding-top: 2rem;
            border-top: 1px solid rgba(229, 231, 235, 0.8);
            color: var(--gray);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .footer-links {
            display: flex;
            gap: 1.5rem;
        }

        .footer-links a {
            color: var(--gray);
            text-decoration: none;
            transition: color 0.3s ease;
            font-size: 0.9rem;
            font-weight: 500;
        }

        .footer-links a:hover {
            color: var(--primary);
        }

        /* Animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fade-in {
            animation: fadeInUp 0.8s ease-out forwards;
            opacity: 0;
        }

        /* Responsive Design - HEADER TETAP DI KANAN ATAS */
        @media (max-width: 1024px) {
            .content {
                padding: 5rem 2rem 2.5rem;
            }
            
            .main-grid {
                gap: 2rem;
            }
            
            .logo {
                font-size: 3.2rem;
            }
            
            /* Header tetap di kanan atas */
            .auth-header {
                top: 1.5rem;
                right: 1.5rem;
            }
        }

        @media (max-width: 900px) {
            .main-grid {
                grid-template-columns: 1fr;
                gap: 2.5rem;
            }
            
            .left-column {
                text-align: center;
                padding-right: 0;
            }
            
            .logo::after {
                left: 50%;
                transform: translateX(-50%);
            }
            
            .description {
                margin-left: auto;
                margin-right: auto;
            }
            
            /* Header tetap di kanan atas */
            .auth-header {
                top: 1.5rem;
                right: 1.5rem;
            }
            
            .right-column {
                order: -1;
            }
        }

        @media (max-width: 768px) {
            .content {
                padding: 6rem 1.5rem 2rem;
            }
            
            .logo {
                font-size: 2.8rem;
            }
            
            .tagline {
                font-size: 1.3rem;
            }
            
            .description {
                font-size: 1.05rem;
            }
            
            .cta-buttons {
                flex-direction: column;
                align-items: center;
            }
            
            .btn {
                width: 100%;
                max-width: 280px;
            }
            
            .features {
                grid-template-columns: 1fr;
                gap: 1.2rem;
            }
            
            .stats {
                gap: 1rem;
                justify-content: center;
            }
            
            .stat-item {
                min-width: 120px;
                padding: 0.8rem;
            }
            
            .stat-number {
                font-size: 1.8rem;
            }
            
            .footer {
                flex-direction: column;
                text-align: center;
                gap: 1.5rem;
            }
            
            .footer-links {
                justify-content: center;
                flex-wrap: wrap;
            }
            
            .shape-1, .shape-2, .shape-3 {
                display: none;
            }
            
            /* Header tetap di kanan atas dengan tombol lebih kecil */
            .auth-header {
                top: 1.2rem;
                right: 1.2rem;
                gap: 0.8rem;
            }
            
            .btn-auth {
                padding: 0.7rem 1.2rem;
                font-size: 0.85rem;
            }
        }

        @media (max-width: 480px) {
            .content {
                padding: 6rem 1rem 1.5rem;
            }
            
            .logo {
                font-size: 2.4rem;
            }
            
            .feature-card {
                padding: 1.5rem 1rem;
            }
            
            .stats {
                flex-direction: column;
                align-items: center;
            }
            
            .stat-item {
                width: 100%;
                max-width: 200px;
            }
            
            /* Header tetap di kanan atas dengan tombol vertikal di layar sangat kecil */
            @media (max-width: 380px) {
                .auth-header {
                    flex-direction: column;
                    gap: 0.5rem;
                }
                
                .btn-auth {
                    padding: 0.6rem 1rem;
                    font-size: 0.8rem;
                }
            }
        }
    </style>
</head>
<body>
    <!-- Background Animation -->
    <div class="bg-animation"></div>
    
    <!-- Floating Shapes -->
    <div class="floating-shape shape-1"></div>
    <div class="floating-shape shape-2"></div>
    <div class="floating-shape shape-3"></div>

    <div class="container">
        <!-- Auth Header - TETAP DI KANAN ATAS -->
        <div class="auth-header animate-fade-in">
            @if (Route::has('login'))
                @auth
                    <a href="{{ url('/dashboard') }}" class="btn btn-auth btn-dashboard">
                        <i class="fas fa-tachometer-alt"></i> Dashboard
                    </a>
                    <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                        @csrf
                        <button type="submit" class="btn btn-auth btn-login">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-auth btn-login">
                        <i class="fas fa-sign-in-alt"></i> Login
                    </a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="btn btn-auth btn-register">
                            <i class="fas fa-user-plus"></i> Register
                        </a>
                    @endif
                @endauth
            @endif
        </div>

        <!-- Main Content -->
        <div class="content">
            <div class="main-grid">
                <!-- Right Column (Features & Stats) -->
                <div class="right-column animate-fade-in" style="animation-delay: 0.2s;">
                    <!-- Features -->
                    <div class="features">
                        <div class="feature-card">
                            <div class="feature-icon"><i class="fas fa-boxes"></i></div>
                            <h3 class="feature-title">Manajemen Stok</h3>
                            <p class="feature-desc">Lacak tingkat inventaris, tetapkan titik pemesanan ulang, dan kelola stok di beberapa lokasi.</p>
                        </div>
                        <div class="feature-card">
                            <div class="feature-icon"><i class="fas fa-chart-line"></i></div>
                            <h3 class="feature-title">Analisis & Laporan</h3>
                            <p class="feature-desc">Dapatkan wawasan dengan laporan terperinci tentang penjualan, pergerakan stok, dan profitabilitas.</p>
                        </div>
                        <div class="feature-card">
                            <div class="feature-icon"><i class="fas fa-barcode"></i></div>
                            <h3 class="feature-title">Kode Batang</h3>
                            <p class="feature-desc">Memindai dan melacak item dengan mudah dengan dukungan kode batang untuk efisiensi.</p>
                        </div>
                        <div class="feature-card">
                            <div class="feature-icon"><i class="fas fa-users-cog"></i></div>
                            <h3 class="feature-title">Akses Pengguna</h3>
                            <p class="feature-desc">Berkolaborasi dengan tim Anda dengan izin berbasis peran dan kontrol akses.</p>
                        </div>
                    </div>
                    
                    <!-- Stats -->
                    <div class="stats animate-fade-in" style="animation-delay: 0.3s;">
                        <div class="stat-item">
                            <span class="stat-number">10K+</span>
                            <div class="stat-label">Produk Terkelola</div>
                        </div>
                        <div class="stat-item">
                            <span class="stat-number">500+</span>
                            <div class="stat-label">Percaya Bisnis</div>
                        </div>
                        <div class="stat-item">
                            <span class="stat-number">99.9%</span>
                            <div class="stat-label">Waktu Aktif</div>
                        </div>
                    </div>
                </div>
                
                <!-- Left Column (Logo, Description & CTA) -->
                <div class="left-column">
                    <!-- Logo & Description -->
                    <div class="logo animate-fade-in" style="animation-delay: 0.1s;">InventoryFlow</div>
                    <div class="tagline animate-fade-in" style="animation-delay: 0.2s;">Sistem Manajemen Inventaris Modern</div>
                    <p class="description animate-fade-in" style="animation-delay: 0.3s;">
                        Sederhanakan manajemen inventaris Anda dengan sistem kami yang canggih dan intuitif. 
                        Lacak produk, kelola tingkat stok, dan hasilkan laporan yang informatif dalam satu platform terintegrasi.
                    </p>
                    
                    <!-- CTA Buttons -->
                    @guest
                    <div class="cta-buttons animate-fade-in" style="animation-delay: 0.4s;">
                        <a href="{{ route('register') }}" class="btn btn-primary">
                            <i class="fas fa-rocket"></i> Mulai Gratis
                        </a>
                        <a href="{{ route('login') }}" class="btn btn-outline">
                            <i class="fas fa-sign-in-alt"></i> Masuk ke Akun
                        </a>
                    </div>
                    @endguest
                </div>
            </div>
            
            <!-- Footer -->
            <div class="footer animate-fade-in" style="animation-delay: 0.5s;">
                <div class="copyright">
                    &copy; 2024 InventoryFlow. Hak cipta dilindungi undang-undang.
                </div>
                <div class="footer-links">
                    <a href="#"><i class="fas fa-shield-alt"></i> Kebijakan Privasi</a>
                    <a href="#"><i class="fas fa-file-contract"></i> Syarat Layanan</a>
                    <a href="#"><i class="fas fa-headset"></i> Dukungan</a>
                    <a href="#"><i class="fas fa-envelope"></i> Hubungi Kami</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>