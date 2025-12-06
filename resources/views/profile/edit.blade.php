<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Profile - InventoryFlow</title>
    
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        * { 
            margin: 0; 
            padding: 0; 
            box-sizing: border-box; 
        }
        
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
            --glass-dark: rgba(30, 41, 59, 0.7);
            --glass-border-dark: rgba(51, 65, 85, 0.5);
        }
        
        body {
            font-family: 'Instrument Sans', sans-serif;
            background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 50%, #f8fafc 100%);
            color: var(--dark);
            min-height: 100vh;
            line-height: 1.6;
            padding: 1rem;
        }

        /* Animated background */
        body::before {
            content: '';
            position: fixed;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: 
                radial-gradient(circle at 15% 25%, rgba(45, 125, 210, 0.04) 0%, transparent 45%),
                radial-gradient(circle at 85% 75%, rgba(59, 130, 246, 0.04) 0%, transparent 45%),
                radial-gradient(circle at 55% 90%, rgba(16, 185, 129, 0.03) 0%, transparent 45%);
            animation: float 35s infinite linear alternate;
            z-index: -1;
        }

        @keyframes float {
            0% { transform: translate(0, 0) rotate(0deg); }
            25% { transform: translate(-30px, 20px) rotate(90deg); }
            50% { transform: translate(20px, -30px) rotate(180deg); }
            75% { transform: translate(-20px, 10px) rotate(270deg); }
            100% { transform: translate(30px, -20px) rotate(360deg); }
        }

        .profile-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 1rem;
        }

        /* Header */
        .profile-header {
            text-align: center;
            margin-bottom: 2.5rem;
        }

        .back-button {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            color: var(--gray);
            text-decoration: none;
            padding: 0.8rem 1.5rem;
            border-radius: 1rem;
            background: var(--glass);
            border: 1px solid var(--glass-border);
            transition: all 0.3s ease;
            margin-bottom: 1.5rem;
            font-weight: 500;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            font-size: 0.9rem;
        }

        .back-button:hover {
            color: var(--primary);
            background: white;
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(45, 125, 210, 0.15);
        }

        .profile-title {
            font-size: 2.5rem;
            font-weight: 700;
            background: linear-gradient(135deg, var(--primary) 0%, var(--accent) 50%, var(--primary-light) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 0.5rem;
        }

        .profile-subtitle {
            color: var(--gray);
            font-size: 1.1rem;
            max-width: 600px;
            margin: 0 auto;
        }

        /* Profile Grid */
        .profile-grid {
            display: grid;
            grid-template-columns: 300px 1fr;
            gap: 2rem;
        }

        @media (max-width: 1024px) {
            .profile-grid {
                grid-template-columns: 1fr;
                gap: 1.5rem;
            }
        }

        /* Sidebar */
        .profile-sidebar {
            background: var(--glass);
            backdrop-filter: blur(25px);
            border-radius: 1.5rem;
            padding: 2rem;
            border: 1.5px solid var(--glass-border);
            box-shadow: 
                0 20px 40px rgba(45, 125, 210, 0.08),
                0 8px 16px rgba(0, 0, 0, 0.04),
                inset 0 1px 0 rgba(255, 255, 255, 0.95);
            height: fit-content;
        }

        @media (max-width: 1024px) {
            .profile-sidebar {
                order: 2;
            }
        }

        .user-card {
            text-align: center;
        }

        .user-avatar {
            width: 100px;
            height: 100px;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            font-size: 2.5rem;
            font-weight: 700;
            color: white;
            border: 4px solid var(--glass-border);
        }

        .user-name {
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--dark);
            margin-bottom: 0.5rem;
        }

        .user-role {
            color: var(--gray);
            margin-bottom: 1.5rem;
            font-weight: 500;
        }

        .user-stats {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
            margin-top: 2rem;
        }

        @media (max-width: 480px) {
            .user-stats {
                grid-template-columns: 1fr;
            }
        }

        .stat-item {
            text-align: center;
            padding: 1rem;
            background: var(--light-gray);
            border: 1.5px solid var(--glass-border);
            border-radius: 1rem;
            transition: all 0.3s ease;
        }

        .stat-item:hover {
            background: white;
            box-shadow: 0 4px 12px rgba(45, 125, 210, 0.1);
        }

        .stat-number {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--primary);
        }

        .stat-label {
            font-size: 0.8rem;
            color: var(--gray);
            margin-top: 0.3rem;
            font-weight: 500;
        }

        /* Main Content */
        .profile-content {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }

        .profile-section {
            background: var(--glass);
            backdrop-filter: blur(25px);
            border-radius: 1.5rem;
            padding: 2rem;
            border: 1.5px solid var(--glass-border);
            box-shadow: 
                0 20px 40px rgba(45, 125, 210, 0.08),
                0 8px 16px rgba(0, 0, 0, 0.04),
                inset 0 1px 0 rgba(255, 255, 255, 0.95);
            transition: transform 0.3s ease;
        }

        .profile-section:hover {
            transform: translateY(-5px);
        }

        .section-header {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .section-icon {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: white;
        }

        .section-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--dark);
        }

        .section-description {
            color: var(--gray);
            margin-top: 0.5rem;
            font-size: 0.95rem;
        }

        /* Form Styles */
        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-label {
            display: block;
            margin-bottom: 0.7rem;
            font-weight: 500;
            color: var(--dark);
            font-size: 0.9rem;
        }

        .form-input {
            width: 100%;
            padding: 1rem 1.2rem;
            background: var(--light-gray);
            border: 2px solid var(--gray-light);
            border-radius: 1rem;
            color: var(--dark);
            font-size: 1rem;
            transition: all 0.3s ease;
            font-family: 'Instrument Sans', sans-serif;
            font-weight: 500;
        }

        .form-input:focus {
            outline: none;
            border-color: var(--primary);
            background: white;
            box-shadow: 0 0 0 4px rgba(45, 125, 210, 0.1);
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
            transition: all 0.3s ease;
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

        /* Buttons */
        .btn {
            padding: 1rem 2rem;
            border-radius: 1rem;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.4s ease;
            border: none;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.7rem;
            font-family: 'Instrument Sans', sans-serif;
            font-size: 1rem;
            position: relative;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(45, 125, 210, 0.15);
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

        .btn-danger {
            background: linear-gradient(135deg, var(--danger), #dc2626);
            color: white;
        }

        .btn-danger:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(239, 68, 68, 0.25);
        }

        .btn-outline {
            background: var(--light-gray);
            color: var(--dark);
            border: 2px solid var(--gray-light);
        }

        .btn-outline:hover {
            background: white;
            border-color: var(--primary);
            color: var(--primary);
        }

        .btn:active {
            transform: translateY(-1px);
        }

        /* Alert Styles */
        .alert {
            padding: 1rem 1.5rem;
            border-radius: 1rem;
            margin-bottom: 1.5rem;
            border: 1px solid;
            font-weight: 500;
        }

        .alert-success {
            background: rgba(34, 197, 94, 0.08);
            border-color: rgba(34, 197, 94, 0.2);
            color: #059669;
        }

        .alert-error {
            background: rgba(239, 68, 68, 0.08);
            border-color: rgba(239, 68, 68, 0.2);
            color: #dc2626;
        }

        .alert-warning {
            background: rgba(245, 158, 11, 0.08);
            border-color: rgba(245, 158, 11, 0.2);
            color: #d97706;
        }

        .alert i {
            margin-right: 0.5rem;
        }

        /* Danger Zone */
        .danger-zone {
            border-left: 4px solid var(--danger);
            background: rgba(239, 68, 68, 0.05);
        }

        .danger-title {
            color: var(--danger);
        }

        /* Error messages */
        .error-message {
            color: #dc2626;
            font-size: 0.875rem;
            margin-top: 0.5rem;
            display: block;
            font-weight: 500;
        }

        /* Modal Styles */
        .modal {
            background: var(--glass);
            backdrop-filter: blur(25px);
            border: 1.5px solid var(--glass-border);
            border-radius: 1.5rem;
            padding: 2rem;
            color: var(--dark);
            max-width: 500px;
            width: 90%;
            box-shadow: 
                0 25px 50px rgba(0, 0, 0, 0.15),
                0 20px 40px rgba(45, 125, 210, 0.1);
        }

        .modal-header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .modal-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, var(--danger), #dc2626);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
            color: white;
            font-size: 2rem;
        }

        .modal-title {
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        .modal-description {
            color: var(--gray);
        }

        .modal-footer {
            display: flex;
            gap: 1rem;
            justify-content: flex-end;
            margin-top: 2rem;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            body {
                padding: 0.5rem;
            }
            
            .profile-container {
                padding: 0.5rem;
            }
            
            .profile-title {
                font-size: 2rem;
            }
            
            .profile-subtitle {
                font-size: 1rem;
            }
            
            .profile-section {
                padding: 1.5rem;
            }
            
            .section-header {
                flex-direction: column;
                text-align: center;
                gap: 0.8rem;
            }
            
            .btn {
                padding: 0.875rem 1.5rem;
            }
            
            .modal-footer {
                flex-direction: column;
            }
            
            .modal-footer .btn {
                width: 100%;
            }
        }

        @media (max-width: 480px) {
            .profile-title {
                font-size: 1.75rem;
            }
            
            .profile-section {
                padding: 1.25rem;
            }
            
            .profile-sidebar {
                padding: 1.5rem;
            }
            
            .user-avatar {
                width: 80px;
                height: 80px;
                font-size: 2rem;
            }
            
            .section-icon {
                width: 40px;
                height: 40px;
                font-size: 1.25rem;
            }
            
            .section-title {
                font-size: 1.25rem;
            }
            
            .form-input {
                padding: 0.875rem 1rem;
            }
        }

        /* Animation */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .profile-section {
            animation: fadeInUp 0.6s ease-out forwards;
            opacity: 0;
        }

        .profile-section:nth-child(1) { animation-delay: 0.1s; }
        .profile-section:nth-child(2) { animation-delay: 0.2s; }
        .profile-section:nth-child(3) { animation-delay: 0.3s; }
        .profile-sidebar { animation-delay: 0.4s; }

        /* Focus styles for accessibility */
        .btn:focus-visible,
        .form-input:focus-visible,
        .back-button:focus-visible,
        .input-icon:focus-visible {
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
            .profile-section,
            .back-button,
            .btn::after {
                animation: none !important;
                transition: none !important;
            }
            
            body::before {
                animation: none !important;
            }
        }
    </style>
</head>
<body>

    <div class="profile-container">
        <!-- Header -->
        <div class="profile-header">
            <a href="{{ route('dashboard') }}" class="back-button">
                <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
            </a>
            <h1 class="profile-title">Pengaturan Profil</h1>
            <p class="profile-subtitle">Kelola pengaturan dan preferensi akun Anda</p>
        </div>

        <div class="profile-grid">
            <!-- Sidebar -->
            <div class="profile-sidebar">
                <div class="user-card">
                    <div class="user-avatar">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>
                    <h2 class="user-name">{{ Auth::user()->name }}</h2>
                    <p class="user-role">Inventory Manager</p>
                    <p style="color: var(--gray); font-size: 0.9rem; margin-bottom: 1.5rem;">
                        <i class="fas fa-envelope mr-2"></i>{{ Auth::user()->email }}
                    </p>
                    
                    <div class="user-stats">
                        <div class="stat-item">
                            <div class="stat-number">12</div>
                            <div class="stat-label">Produk Ditambah</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-number">5</div>
                            <div class="stat-label">Bulan Ini</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main Content -->
            <div class="profile-content">
                <!-- Profile Information -->
                <div class="profile-section">
                    <div class="section-header">
                        <div class="section-icon">
                            <i class="fas fa-user-edit"></i>
                        </div>
                        <div>
                            <h2 class="section-title">Informasi Profil</h2>
                            <p class="section-description">Perbarui informasi profil dan alamat email akun Anda</p>
                        </div>
                    </div>

                    <!-- Session Status -->
                    @if (session('status') === 'profile-updated')
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle"></i> Pembaruan Profil Sukses!
                        </div>
                    @endif

                    <form method="POST" action="{{ route('profile.update') }}" id="profileForm">
                        @csrf
                        @method('patch')

                        <div class="form-group">
                            <label for="name" class="form-label">Nama Lengkap</label>
                            <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" 
                                   class="form-input" required autofocus autocomplete="name">
                            @error('name')
                                <span class="error-message">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="email" class="form-label">Alamat Email</label>
                            <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" 
                                   class="form-input" required autocomplete="email">
                            @error('email')
                                <span class="error-message">{{ $message }}</span>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary" id="profileSubmitBtn">
                            <i class="fas fa-save"></i> Simpan Perubahan
                        </button>
                    </form>
                </div>

                <!-- Update Password -->
                <div class="profile-section">
                    <div class="section-header">
                        <div class="section-icon">
                            <i class="fas fa-lock"></i>
                        </div>
                        <div>
                            <h2 class="section-title">Perbarui Password</h2>
                            <p class="section-description">Pastikan akun Anda menggunakan kata sandi yang panjang dan acak agar tetap aman</p>
                        </div>
                    </div>

                    @if (session('status') === 'password-updated')
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle"></i> Perubahan password sukses!
                        </div>
                    @endif

                    <form method="POST" action="{{ route('password.update') }}" id="passwordForm">
                        @csrf
                        @method('put')

                        <div class="form-group">
                            <label for="current_password" class="form-label">Kata Sandi Saat Ini</label>
                            <div class="input-with-icon">
                                <input type="password" id="current_password" name="current_password" 
                                       class="form-input" autocomplete="current-password">
                                <button type="button" class="input-icon" id="toggleCurrentPassword" aria-label="Toggle password visibility">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                            @error('current_password')
                                <span class="error-message">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="password" class="form-label">Password Baru</label>
                            <div class="input-with-icon">
                                <input type="password" id="password" name="password" 
                                       class="form-input" autocomplete="new-password">
                                <button type="button" class="input-icon" id="togglePassword" aria-label="Toggle password visibility">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                            @error('password')
                                <span class="error-message">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
                            <div class="input-with-icon">
                                <input type="password" id="password_confirmation" name="password_confirmation" 
                                       class="form-input" autocomplete="new-password">
                                <button type="button" class="input-icon" id="togglePasswordConfirmation" aria-label="Toggle password visibility">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary" id="passwordSubmitBtn">
                            <i class="fas fa-key"></i> Perbarui Password
                        </button>
                    </form>
                </div>

                <!-- Delete Account -->
                <div class="profile-section danger-zone">
                    <div class="section-header">
                        <div class="section-icon" style="background: linear-gradient(135deg, var(--danger), #dc2626);">
                            <i class="fas fa-exclamation-triangle"></i>
                        </div>
                        <div>
                            <h2 class="section-title danger-title">Hapus Akun</h2>
                            <p class="section-description">Hapus akun Anda secara permanen</p>
                        </div>
                    </div>

                    <div style="background: rgba(239, 68, 68, 0.08); padding: 1.5rem; border-radius: 1rem; margin-bottom: 1.5rem;">
                        <p style="color: #dc2626; margin-bottom: 1rem; font-weight: 500;">
                            <i class="fas fa-exclamation-circle mr-2"></i>
                            Setelah akun dihapus, semua data dan sumber daya akan dihapus secara permanen.
                        </p>
                        <button type="button" class="btn btn-outline" onclick="openDeleteModal()">
                            <i class="fas fa-trash mr-2"></i> Hapus Akun
                        </button>
                    </div>

                    <!-- Delete Confirmation Modal -->
                    <dialog id="confirm-delete" class="modal">
                        <div class="modal-header">
                            <div class="modal-icon">
                                <i class="fas fa-exclamation-triangle"></i>
                            </div>
                            <h3 class="modal-title">Hapus Akun</h3>
                            <p class="modal-description">Yakin ingin menghapus akun Anda? Tindakan ini tidak dapat dibatalkan.</p>
                        </div>
                        
                        <form method="POST" action="{{ route('profile.destroy') }}" id="deleteForm">
                            @csrf
                            @method('delete')
                            
                            <div class="form-group">
                                <label for="delete_password" class="form-label">Masukkan kata sandi Anda untuk konfirmasi</label>
                                <div class="input-with-icon">
                                    <input type="password" id="delete_password" name="password" 
                                           class="form-input" placeholder="Masukkan kata sandi Anda" required>
                                    <button type="button" class="input-icon" id="toggleDeletePassword" aria-label="Toggle password visibility">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                                @error('password')
                                    <span class="error-message">{{ $message }}</span>
                                @enderror
                            </div>
                            
                            <div class="modal-footer">
                                <button type="button" class="btn btn-outline" onclick="closeDeleteModal()">
                                    Batal
                                </button>
                                <button type="submit" class="btn btn-danger" id="deleteSubmitBtn">
                                    <i class="fas fa-trash mr-2"></i> Hapus Akun
                                </button>
                            </div>
                        </form>
                    </dialog>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Toggle password visibility
            function setupPasswordToggle(toggleId, inputId) {
                const toggle = document.getElementById(toggleId);
                const input = document.getElementById(inputId);
                
                if (toggle && input) {
                    toggle.addEventListener('click', function() {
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

            // Setup all password toggles
            setupPasswordToggle('toggleCurrentPassword', 'current_password');
            setupPasswordToggle('togglePassword', 'password');
            setupPasswordToggle('togglePasswordConfirmation', 'password_confirmation');
            setupPasswordToggle('toggleDeletePassword', 'delete_password');

            // Modal functionality
            const deleteModal = document.getElementById('confirm-delete');
            
            window.openDeleteModal = function() {
                if (deleteModal) {
                    deleteModal.showModal();
                    // Clear password field when opening modal
                    document.getElementById('delete_password').value = '';
                }
            };
            
            window.closeDeleteModal = function() {
                if (deleteModal) {
                    deleteModal.close();
                }
            };

            // Close modal when clicking outside
            if (deleteModal) {
                deleteModal.addEventListener('click', function(e) {
                    if (e.target === deleteModal) {
                        closeDeleteModal();
                    }
                });
            }

            // Add loading states to forms
            const profileForm = document.getElementById('profileForm');
            const passwordForm = document.getElementById('passwordForm');
            const deleteForm = document.getElementById('deleteForm');
            
            function addLoadingState(form, submitBtnId) {
                if (form && document.getElementById(submitBtnId)) {
                    form.addEventListener('submit', function(e) {
                        const submitButton = document.getElementById(submitBtnId);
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
                    });
                }
            }
            
            addLoadingState(profileForm, 'profileSubmitBtn');
            addLoadingState(passwordForm, 'passwordSubmitBtn');
            addLoadingState(deleteForm, 'deleteSubmitBtn');

            // Add ripple effect to buttons
            document.querySelectorAll('.btn, .back-button, .input-icon').forEach(button => {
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