<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Hapus Akun - Inventory</title>
    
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
            --danger-dark: #dc2626;
            --danger-light: #fca5a5;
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
                radial-gradient(circle at 15% 25%, rgba(45, 125, 210, 0.04) 0%, transparent 45%),
                radial-gradient(circle at 85% 75%, rgba(59, 130, 246, 0.04) 0%, transparent 45%),
                radial-gradient(circle at 55% 90%, rgba(16, 185, 129, 0.03) 0%, transparent 45%);
            animation: float 35s infinite linear alternate;
        }

        @keyframes float {
            0% { transform: translate(0, 0) rotate(0deg); }
            25% { transform: translate(-30px, 20px) rotate(90deg); }
            50% { transform: translate(20px, -30px) rotate(180deg); }
            75% { transform: translate(-20px, 10px) rotate(270deg); }
            100% { transform: translate(30px, -20px) rotate(360deg); }
        }

        /* Main Container */
        .container {
            max-width: 800px;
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

        /* Header Section */
        .header {
            margin-bottom: 2rem;
            text-align: center;
        }

        .header h1 {
            font-size: 2rem;
            font-weight: 700;
            color: var(--dark);
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 1rem;
        }

        .header h1 i {
            background: linear-gradient(135deg, var(--primary) 0%, var(--accent) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .header p {
            color: var(--gray);
            font-size: 0.95rem;
            line-height: 1.5;
        }

        /* Delete Account Section */
        .delete-section {
            background: linear-gradient(135deg, #fef2f2 0%, #fee2e2 100%);
            border: 2px solid var(--danger-light);
            border-radius: 1rem;
            padding: 2rem;
            margin-bottom: 2rem;
            position: relative;
            overflow: hidden;
        }

        .delete-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 6px;
            height: 100%;
            background: linear-gradient(to bottom, var(--danger), var(--danger-dark));
        }

        .delete-header {
            margin-bottom: 1.5rem;
        }

        .delete-title {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--danger-dark);
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .delete-description {
            color: #7f1d1d;
            font-size: 0.9rem;
            line-height: 1.5;
        }

        /* Warning Box */
        .warning-box {
            background: linear-gradient(135deg, #fffbeb 0%, #fef3c7 100%);
            border: 2px solid #fcd34d;
            border-radius: 0.8rem;
            padding: 1.25rem;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: flex-start;
            gap: 1rem;
        }

        .warning-icon {
            color: #d97706;
            font-size: 1.5rem;
            margin-top: 0.1rem;
            flex-shrink: 0;
        }

        .warning-content {
            flex: 1;
        }

        .warning-title {
            color: #d97706;
            font-weight: 700;
            margin-bottom: 0.3rem;
            font-size: 0.9rem;
        }

        .warning-text {
            color: #92400e;
            font-size: 0.85rem;
            line-height: 1.5;
        }

        /* Buttons */
        .btn {
            padding: 0.85rem 2rem;
            border-radius: 0.8rem;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.6rem;
            font-size: 0.9rem;
            font-family: inherit;
            min-width: 140px;
            position: relative;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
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

        .btn-danger {
            background: linear-gradient(135deg, var(--danger), var(--danger-dark));
            color: white;
            box-shadow: 0 4px 15px rgba(239, 68, 68, 0.25);
        }

        .btn-danger:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(239, 68, 68, 0.35);
        }

        .btn-secondary {
            background: white;
            color: var(--dark);
            border: 2px solid var(--gray-light);
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
        }

        .btn-secondary:hover {
            background: var(--light-gray);
            border-color: var(--gray);
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
        }

        .btn:active {
            transform: translateY(-1px);
        }

        /* Modal */
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(4px);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 1000;
            padding: 1rem;
        }

        .modal-overlay.show {
            display: flex;
            animation: fadeIn 0.3s ease-out;
        }

        .modal {
            background: white;
            border-radius: 1rem;
            width: 100%;
            max-width: 500px;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
            border: 1px solid var(--glass-border);
            animation: slideUp 0.4s ease-out;
            overflow: hidden;
        }

        .modal-header {
            background: linear-gradient(135deg, #fef2f2 0%, #fee2e2 100%);
            padding: 1.5rem;
            border-bottom: 2px solid var(--danger-light);
        }

        .modal-title {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--danger-dark);
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .modal-description {
            color: #7f1d1d;
            font-size: 0.9rem;
            line-height: 1.5;
        }

        .modal-body {
            padding: 1.5rem;
        }

        /* Form Elements */
        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
            color: var(--dark);
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .form-label i {
            color: var(--danger);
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
            border-color: var(--danger);
            background: white;
            box-shadow: 0 0 0 4px rgba(239, 68, 68, 0.1);
            transform: translateY(-1px);
        }

        .form-input::placeholder {
            color: var(--gray);
            opacity: 0.7;
        }

        .error-message {
            color: #dc2626;
            font-size: 0.75rem;
            margin-top: 0.3rem;
            display: block;
            line-height: 1.4;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 0.3rem;
        }

        .error-message i {
            font-size: 0.7rem;
        }

        .modal-footer {
            padding: 1.5rem;
            border-top: 1px solid var(--gray-light);
            display: flex;
            gap: 1rem;
            justify-content: flex-end;
        }

        /* Action Buttons */
        .action-buttons {
            display: flex;
            gap: 1rem;
            margin-top: 1.5rem;
        }

        /* Animations */
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px) scale(0.95);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            10%, 30%, 50%, 70%, 90% { transform: translateX(-5px); }
            20%, 40%, 60%, 80% { transform: translateX(5px); }
        }

        .shake {
            animation: shake 0.5s ease-in-out;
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

        /* Floating Elements */
        .floating-element {
            position: absolute;
            z-index: 0;
            opacity: 0.6;
        }

        .element-1 {
            width: 150px;
            height: 150px;
            top: 10%;
            right: 10%;
            background: linear-gradient(135deg, rgba(239, 68, 68, 0.04), rgba(220, 38, 38, 0.04));
            border-radius: 40% 60% 70% 30% / 40% 50% 60% 50%;
            animation: float-element 25s infinite ease-in-out;
        }

        .element-2 {
            width: 100px;
            height: 100px;
            bottom: 20%;
            left: 15%;
            background: linear-gradient(135deg, rgba(45, 125, 210, 0.03), rgba(59, 130, 246, 0.03));
            border-radius: 60% 40% 30% 70% / 60% 30% 70% 40%;
            animation: float-element 20s infinite ease-in-out reverse;
        }

        @keyframes float-element {
            0%, 100% { transform: translate(0, 0) rotate(0deg) scale(1); }
            33% { transform: translate(20px, -15px) rotate(120deg) scale(1.05); }
            66% { transform: translate(-15px, 20px) rotate(240deg) scale(0.95); }
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            body {
                padding: 0.5rem;
                align-items: center;
            }
            
            .container {
                max-width: 100%;
                padding: 1.5rem;
                border-radius: 1.2rem;
            }
            
            .header h1 {
                font-size: 1.5rem;
                flex-direction: column;
                gap: 0.5rem;
            }
            
            .delete-section {
                padding: 1.5rem;
            }
            
            .warning-box {
                padding: 1rem;
                gap: 0.75rem;
            }
            
            .action-buttons {
                flex-direction: column;
            }
            
            .btn {
                width: 100%;
                justify-content: center;
            }
            
            .modal-footer {
                flex-direction: column;
            }
            
            .modal-footer .btn {
                width: 100%;
            }
            
            .element-1,
            .element-2 {
                display: none;
            }
        }

        @media (max-width: 480px) {
            .container {
                padding: 1.25rem;
                border-radius: 1rem;
            }
            
            .header h1 {
                font-size: 1.3rem;
            }
            
            .header p {
                font-size: 0.9rem;
            }
            
            .delete-section {
                padding: 1.25rem;
            }
            
            .modal {
                max-width: 100%;
            }
            
            .btn {
                padding: 0.75rem 1.5rem;
                font-size: 0.85rem;
            }
            
            .form-input {
                padding: 0.75rem 1rem;
                font-size: 0.85rem;
            }
        }

        /* Focus styles for accessibility */
        .btn:focus-visible,
        .form-input:focus-visible {
            outline: 2px solid var(--danger);
            outline-offset: 3px;
        }

        /* Password Container */
        .password-container {
            position: relative;
        }

        .toggle-password {
            position: absolute;
            right: 1rem;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: var(--gray);
            cursor: pointer;
            font-size: 1rem;
            padding: 0.3rem;
            border-radius: 50%;
            transition: all 0.3s ease;
            width: 30px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .toggle-password:hover {
            color: var(--danger);
            background: rgba(239, 68, 68, 0.1);
        }

        /* Confirmation Text */
        .confirmation-text {
            font-size: 0.8rem;
            color: #7f1d1d;
            font-style: italic;
            margin-top: 0.5rem;
            text-align: center;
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

    <div class="container">
        <!-- Header -->
        <div class="header">
            <h1>
                <i class="fas fa-user-cog"></i>
                Hapus Akun
            </h1>
            <p>Kelola preferensi akun Anda dengan aman</p>
        </div>

        <!-- Delete Account Section -->
        <div class="delete-section">
            <div class="delete-header">
                <h2 class="delete-title">
                    <i class="fas fa-exclamation-triangle"></i>
                    Hapus Akun Secara Permanen
                </h2>
                <p class="delete-description">
                    Setelah akun Anda dihapus, semua data dan resource yang terkait akan dihapus secara permanen.
                    Sebelum menghapus akun Anda, harap unduh data atau informasi apa pun yang ingin Anda simpan.
                </p>
            </div>

            <!-- Warning Box -->
            <div class="warning-box">
                <div class="warning-icon">
                    <i class="fas fa-exclamation-circle"></i>
                </div>
                <div class="warning-content">
                    <div class="warning-title">Tindakan Tidak Dapat Dibatalkan</div>
                    <div class="warning-text">
                        Tindakan ini tidak dapat dibatalkan. Semua data akun Anda termasuk profil, riwayat transaksi,
                        dan pengaturan akan dihapus secara permanen dari sistem kami.
                    </div>
                </div>
            </div>

            <!-- Action Button -->
            <div class="action-buttons">
                <button type="button" class="btn btn-danger" id="openDeleteModal">
                    <i class="fas fa-trash-alt"></i>
                    Hapus Akun Saya
                </button>
            </div>
        </div>
    </div>

    <!-- Modal Confirmation -->
    <div class="modal-overlay" id="deleteModal">
        <div class="modal">
            <div class="modal-header">
                <h2 class="modal-title">
                    <i class="fas fa-exclamation-triangle"></i>
                    Konfirmasi Penghapusan Akun
                </h2>
                <p class="modal-description">
                    Apakah Anda yakin ingin menghapus akun Anda? Setelah akun dihapus, semua resource dan data akan dihapus secara permanen.
                    Harap masukkan password Anda untuk mengkonfirmasi bahwa Anda ingin menghapus akun secara permanen.
                </p>
            </div>

            <form method="post" action="{{ route('profile.destroy') }}" id="deleteForm">
                @csrf
                @method('delete')

                <div class="modal-body">
                    <div class="form-group">
                        <label for="password" class="form-label">
                            <i class="fas fa-lock"></i>
                            Password Anda
                        </label>
                        <div class="password-container">
                            <input 
                                id="password" 
                                name="password" 
                                type="password" 
                                class="form-input" 
                                placeholder="Masukkan password Anda untuk konfirmasi"
                                required
                            >
                            <button type="button" class="toggle-password" id="togglePassword">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                        <div id="passwordError" class="error-message" style="display: none;">
                            <i class="fas fa-exclamation-circle"></i>
                            <span id="errorText"></span>
                        </div>
                    </div>

                    <div class="confirmation-text">
                        Dengan mengklik "Hapus Akun", Anda menyetujui bahwa semua data akan hilang secara permanen.
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" id="cancelDelete">
                        <i class="fas fa-times"></i>
                        Batalkan
                    </button>
                    <button type="submit" class="btn btn-danger" id="confirmDelete">
                        <i class="fas fa-trash-alt"></i>
                        Hapus Akun
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const deleteModal = document.getElementById('deleteModal');
            const openModalBtn = document.getElementById('openDeleteModal');
            const cancelBtn = document.getElementById('cancelDelete');
            const confirmBtn = document.getElementById('confirmDelete');
            const deleteForm = document.getElementById('deleteForm');
            const passwordInput = document.getElementById('password');
            const passwordError = document.getElementById('passwordError');
            const togglePasswordBtn = document.getElementById('togglePassword');
            const errorText = document.getElementById('errorText');

            // Open modal
            openModalBtn?.addEventListener('click', function() {
                deleteModal.classList.add('show');
                document.body.style.overflow = 'hidden';
                
                // Focus password input after modal opens
                setTimeout(() => {
                    passwordInput?.focus();
                }, 300);
            });

            // Close modal
            function closeModal() {
                deleteModal.classList.remove('show');
                document.body.style.overflow = 'auto';
                passwordInput.value = '';
                passwordError.style.display = 'none';
            }

            cancelBtn?.addEventListener('click', closeModal);

            // Close modal when clicking outside
            deleteModal?.addEventListener('click', function(e) {
                if (e.target === this) {
                    closeModal();
                }
            });

            // Close modal with Escape key
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape' && deleteModal.classList.contains('show')) {
                    closeModal();
                }
            });

            // Toggle password visibility
            togglePasswordBtn?.addEventListener('click', function() {
                const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                passwordInput.setAttribute('type', type);
                const icon = this.querySelector('i');
                icon.classList.toggle('fa-eye');
                icon.classList.toggle('fa-eye-slash');
                
                // Update aria-label for accessibility
                const isVisible = type === 'text';
                this.setAttribute('aria-label', isVisible ? 'Sembunyikan password' : 'Tampilkan password');
            });

            // Form submission
            deleteForm?.addEventListener('submit', function(e) {
                e.preventDefault();
                
                const password = passwordInput.value.trim();
                
                // Basic validation
                if (!password) {
                    showError('Password harus diisi');
                    shakeElement(passwordInput);
                    return;
                }

                if (password.length < 8) {
                    showError('Password minimal 8 karakter');
                    shakeElement(passwordInput);
                    return;
                }

                // Show loading state
                const originalText = confirmBtn.innerHTML;
                confirmBtn.innerHTML = '<span class="spinner"></span> Menghapus...';
                confirmBtn.disabled = true;
                confirmBtn.style.cursor = 'not-allowed';

                // Clear any previous errors
                passwordError.style.display = 'none';

                // Submit the form after delay for UX
                setTimeout(() => {
                    // Show final warning before actual submission
                    if (confirm('Apakah Anda benar-benar yakin ingin menghapus akun Anda? Tindakan ini TIDAK DAPAT DIBATALKAN.')) {
                        // Submit the form
                        this.submit();
                    } else {
                        // Reset button if user cancels
                        confirmBtn.innerHTML = originalText;
                        confirmBtn.disabled = false;
                        confirmBtn.style.cursor = 'pointer';
                    }
                }, 500);
            });

            // Helper function to show error
            function showError(message) {
                errorText.textContent = message;
                passwordError.style.display = 'flex';
                passwordInput.classList.add('shake');
                
                // Remove shake animation after it completes
                setTimeout(() => {
                    passwordInput.classList.remove('shake');
                }, 500);
            }

            // Helper function to shake element
            function shakeElement(element) {
                element.classList.add('shake');
                setTimeout(() => {
                    element.classList.remove('shake');
                }, 500);
            }

            // Remove error when user starts typing
            passwordInput?.addEventListener('input', function() {
                if (passwordError.style.display !== 'none') {
                    passwordError.style.display = 'none';
                }
            });

            // Add ripple effect to buttons
            document.querySelectorAll('.btn').forEach(button => {
                button.addEventListener('click', function(e) {
                    if (this.disabled) return;
                    
                    const rect = this.getBoundingClientRect();
                    const x = e.clientX - rect.left;
                    const y = e.clientY - rect.top;
                    
                    const ripple = document.createElement('span');
                    ripple.style.left = x + 'px';
                    ripple.style.top = y + 'px';
                    ripple.classList.add('ripple');
                    
                    this.appendChild(ripple);
                    
                    setTimeout(() => {
                        ripple.remove();
                    }, 600);
                });
            });

            // Keyboard shortcuts
            document.addEventListener('keydown', function(e) {
                if (deleteModal.classList.contains('show')) {
                    // Submit with Enter when password is focused
                    if (e.key === 'Enter' && document.activeElement === passwordInput) {
                        e.preventDefault();
                        confirmBtn.click();
                    }
                    
                    // Close with Escape
                    if (e.key === 'Escape') {
                        closeModal();
                    }
                }
            });

            // Focus trap for modal
            function trapFocus(e) {
                if (!deleteModal.classList.contains('show')) return;
                
                const focusableElements = deleteModal.querySelectorAll('button, input, [tabindex]:not([tabindex="-1"])');
                const firstElement = focusableElements[0];
                const lastElement = focusableElements[focusableElements.length - 1];
                
                if (e.key === 'Tab') {
                    if (e.shiftKey) {
                        if (document.activeElement === firstElement) {
                            e.preventDefault();
                            lastElement.focus();
                        }
                    } else {
                        if (document.activeElement === lastElement) {
                            e.preventDefault();
                            firstElement.focus();
                        }
                    }
                }
            }

            document.addEventListener('keydown', trapFocus);
        });
    </script>
</body>
</html>