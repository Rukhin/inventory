@extends('layout.app')

@section('title', 'Tambah Produk - Inventory')
@section('page-title', 'Tambah Produk')
@section('title-icon', 'fa-plus-circle')

@section('content')
<style>
    /* Color Variables */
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

    .create-product-content {
        animation: fadeInUp 0.6s ease-out;
    }

    /* Form Card */
    .form-card {
        background: var(--glass);
        backdrop-filter: blur(20px);
        border-radius: 1.5rem;
        padding: 2.5rem;
        border: 1.5px solid var(--glass-border);
        box-shadow: 
            0 20px 40px rgba(45, 125, 210, 0.08),
            0 8px 16px rgba(0, 0, 0, 0.04),
            inset 0 1px 0 rgba(255, 255, 255, 0.95);
        max-width: 800px;
        margin: 0 auto;
    }

    /* Form Header */
    .form-header {
        text-align: center;
        margin-bottom: 2.5rem;
        position: relative;
        padding-bottom: 1rem;
    }

    .form-header::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 50%;
        transform: translateX(-50%);
        width: 100px;
        height: 4px;
        background: linear-gradient(90deg, var(--primary), var(--accent));
        border-radius: 2px;
    }

    .form-title {
        font-size: 2rem;
        font-weight: 700;
        background: linear-gradient(135deg, var(--primary) 0%, var(--accent) 50%, var(--primary-light) 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        margin-bottom: 0.5rem;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 1rem;
    }

    .form-subtitle {
        color: var(--gray);
        font-size: 1.1rem;
    }

    /* Form Elements */
    .form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1.5rem;
        margin-bottom: 2rem;
    }

    @media (max-width: 768px) {
        .form-grid {
            grid-template-columns: 1fr;
        }
    }

    .form-group {
        margin-bottom: 1.5rem;
    }

    .form-group.full-width {
        grid-column: 1 / -1;
    }

    .form-label {
        display: block;
        margin-bottom: 0.75rem;
        font-weight: 600;
        color: var(--dark);
        font-size: 0.95rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .form-label .required {
        color: var(--danger);
        font-size: 0.8rem;
    }

    .form-input {
        width: 100%;
        padding: 1rem 1.2rem;
        background: var(--light-gray);
        border: 2px solid var(--gray-light);
        border-radius: 1rem;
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
        transform: translateY(-2px);
    }

    .form-input::placeholder {
        color: var(--gray);
        opacity: 0.7;
    }

    textarea.form-input {
        resize: vertical;
        min-height: 120px;
        line-height: 1.6;
    }

    /* Error Messages */
    .error-message {
        color: #dc2626;
        font-size: 0.85rem;
        margin-top: 0.5rem;
        display: block;
        line-height: 1.4;
        font-weight: 500;
    }

    .input-error {
        border-color: var(--danger) !important;
        box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.15) !important;
    }

    /* Form Actions */
    .form-actions {
        display: flex;
        gap: 1rem;
        justify-content: flex-end;
        margin-top: 2rem;
        padding-top: 2rem;
        border-top: 1px solid var(--glass-border);
        flex-wrap: wrap;
    }

    @media (max-width: 480px) {
        .form-actions {
            flex-direction: column;
        }
    }

    /* Buttons */
    .btn {
        padding: 1rem 2rem;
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
        min-width: 120px;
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

    .btn:active {
        transform: translateY(-1px);
    }

    .btn-secondary {
        background: var(--light-gray);
        color: var(--dark);
        border: 2px solid var(--gray-light);
    }

    .btn-secondary:hover {
        background: white;
        border-color: var(--primary);
        color: var(--primary);
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(45, 125, 210, 0.1);
    }

    /* Helper Text */
    .helper-text {
        color: var(--gray);
        font-size: 0.8rem;
        margin-top: 0.5rem;
        line-height: 1.4;
        font-weight: 500;
    }

    .helper-text.info {
        background: rgba(59, 130, 246, 0.08);
        border: 1px solid rgba(59, 130, 246, 0.2);
        color: #1d4ed8;
        padding: 0.75rem 1rem;
        border-radius: 0.75rem;
        margin-top: 1rem;
    }

    /* Price Input Container */
    .price-container {
        position: relative;
    }

    .price-prefix {
        position: absolute;
        left: 1rem;
        top: 50%;
        transform: translateY(-50%);
        color: var(--gray);
        font-weight: 600;
        font-family: 'Instrument Sans', sans-serif;
    }

    .price-input {
        padding-left: 3rem !important;
    }

    /* Success Alert */
    .alert-success {
        background: rgba(34, 197, 94, 0.08);
        border: 1px solid rgba(34, 197, 94, 0.2);
        color: #059669;
        padding: 1.5rem;
        border-radius: 1rem;
        margin-bottom: 2rem;
        backdrop-filter: blur(10px);
        display: flex;
        align-items: center;
        gap: 1rem;
        max-width: 800px;
        margin-left: auto;
        margin-right: auto;
        font-weight: 500;
    }

    .alert-success i {
        color: #10b981;
        font-size: 1.2rem;
    }

    /* Animations */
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

    .animate-fade-in {
        animation: fadeInUp 0.6s ease-out forwards;
        opacity: 0;
    }

    .form-group {
        animation: fadeInUp 0.6s ease-out forwards;
        opacity: 0;
    }

    /* Staggered animations */
    .form-group:nth-child(1) { animation-delay: 0.1s; }
    .form-group:nth-child(2) { animation-delay: 0.2s; }
    .form-group:nth-child(3) { animation-delay: 0.3s; }
    .form-group:nth-child(4) { animation-delay: 0.4s; }
    .form-group:nth-child(5) { animation-delay: 0.5s; }
    .form-group:nth-child(6) { animation-delay: 0.6s; }
    .form-actions { animation-delay: 0.7s; }

    /* Form icon colors */
    .form-label i {
        color: var(--primary);
        font-size: 1rem;
        width: 20px;
        text-align: center;
    }

    /* Character counter */
    .char-counter {
        text-align: right;
        margin-top: 0.5rem;
    }

    .char-counter .limit-exceeded {
        color: var(--danger);
        font-weight: 600;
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

    /* Focus styles for accessibility */
    .btn:focus-visible,
    .form-input:focus-visible {
        outline: 2px solid var(--primary);
        outline-offset: 3px;
    }

    /* Reduced motion */
    @media (prefers-reduced-motion: reduce) {
        .create-product-content,
        .form-group,
        .animate-fade-in,
        .btn::after {
            animation: none !important;
            transition: none !important;
        }
    }
</style>

<div class="create-product-content">
    <!-- Success Alert -->
    @if(session('success'))
    <div class="alert-success animate-fade-in">
        <i class="fas fa-check-circle"></i>
        <span>{{ session('success') }}</span>
    </div>
    @endif

    <div class="form-card">
        <!-- Form Header -->
        <div class="form-header animate-fade-in">
            <h1 class="form-title">
                <i class="fas fa-plus-circle"></i>
                Tambah Produk Baru
            </h1>
            <p class="form-subtitle">
                Isi informasi produk untuk menambahkan item baru ke inventori
            </p>
        </div>

        <form method="POST" action="{{ route('products.store') }}" id="productForm">
            @csrf

            <div class="form-grid">
                <!-- SKU -->
                <div class="form-group">
                    <label for="sku" class="form-label">
                        <i class="fas fa-barcode"></i>
                        SKU Produk
                    </label>
                    <input type="text" 
                           id="sku" 
                           name="sku" 
                           class="form-input @error('sku') input-error @enderror" 
                           value="{{ old('sku') }}"
                           placeholder="Masukkan kode SKU produk">
                    @error('sku')
                        <span class="error-message">
                            <i class="fas fa-exclamation-circle mr-1"></i>
                            {{ $message }}
                        </span>
                    @enderror
                    <div class="helper-text">
                        Kode unik untuk identifikasi produk (opsional)
                    </div>
                </div>

                <!-- Nama Produk -->
                <div class="form-group">
                    <label for="name" class="form-label">
                        <i class="fas fa-tag"></i>
                        Nama Produk
                        <span class="required">*</span>
                    </label>
                    <input type="text" 
                           id="name" 
                           name="name" 
                           class="form-input @error('name') input-error @enderror" 
                           value="{{ old('name') }}"
                           placeholder="Masukkan nama produk"
                           required>
                    @error('name')
                        <span class="error-message">
                            <i class="fas fa-exclamation-circle mr-1"></i>
                            {{ $message }}
                        </span>
                    @enderror
                </div>

                <!-- Stock -->
                <div class="form-group">
                    <label for="stock" class="form-label">
                        <i class="fas fa-boxes"></i>
                        Jumlah Stok Awal
                    </label>
                    <input type="number" 
                           id="stock" 
                           name="stock" 
                           class="form-input @error('stock') input-error @enderror" 
                           value="{{ old('stock', 0) }}"
                           min="0"
                           placeholder="0">
                    @error('stock')
                        <span class="error-message">
                            <i class="fas fa-exclamation-circle mr-1"></i>
                            {{ $message }}
                        </span>
                    @enderror
                    <div class="helper-text">
                        Jumlah stok awal yang tersedia (opsional)
                    </div>
                    <div class="helper-text info">
                        <i class="fas fa-info-circle"></i>
                        <strong>Fitur Otomatis:</strong> Jika dikosongkan, sistem akan otomatis set stok = 0
                    </div>
                </div>

                <!-- Price -->
                <div class="form-group">
                    <label for="price" class="form-label">
                        <i class="fas fa-money-bill-wave"></i>
                        Harga Satuan
                        <span class="required">*</span>
                    </label>
                    <div class="price-container">
                        <span class="price-prefix">Rp</span>
                        <input type="number" 
                               id="price" 
                               name="price" 
                               class="form-input price-input @error('price') input-error @enderror" 
                               value="{{ old('price', 0) }}"
                               min="0"
                               step="0.01"
                               placeholder="0"
                               required>
                    </div>
                    @error('price')
                        <span class="error-message">
                            <i class="fas fa-exclamation-circle mr-1"></i>
                            {{ $message }}
                        </span>
                    @enderror
                    <div class="helper-text">
                        Harga per unit produk
                    </div>
                </div>

                <!-- Category -->
                <div class="form-group">
                    <label for="category" class="form-label">
                        <i class="fas fa-folder"></i>
                        Kategori
                    </label>
                    <input type="text" 
                           id="category" 
                           name="category" 
                           class="form-input @error('category') input-error @enderror" 
                           value="{{ old('category', 'Uncategorized') }}"
                           placeholder="Masukkan kategori produk">
                    @error('category')
                        <span class="error-message">
                            <i class="fas fa-exclamation-circle mr-1"></i>
                            {{ $message }}
                        </span>
                    @enderror
                    <div class="helper-text">
                        Kategori produk (default: Uncategorized)
                    </div>
                </div>

                <!-- Min Stock -->
                <div class="form-group">
                    <label for="min_stock" class="form-label">
                        <i class="fas fa-exclamation-triangle"></i>
                        Stok Minimum
                    </label>
                    <input type="number" 
                           id="min_stock" 
                           name="min_stock" 
                           class="form-input @error('min_stock') input-error @enderror" 
                           value="{{ old('min_stock', 5) }}"
                           min="0"
                           placeholder="5">
                    @error('min_stock')
                        <span class="error-message">
                            <i class="fas fa-exclamation-circle mr-1"></i>
                            {{ $message }}
                        </span>
                    @enderror
                    <div class="helper-text">
                        Batas minimum stok sebelum sistem memberi peringatan (default: 5)
                    </div>
                </div>

                <!-- Description -->
                <div class="form-group full-width">
                    <label for="description" class="form-label">
                        <i class="fas fa-align-left"></i>
                        Deskripsi Produk
                    </label>
                    <textarea 
                        id="description" 
                        name="description" 
                        class="form-input @error('description') input-error @enderror" 
                        placeholder="Masukkan deskripsi produk (opsional)"
                        rows="4">{{ old('description') }}</textarea>
                    @error('description')
                        <span class="error-message">
                            <i class="fas fa-exclamation-circle mr-1"></i>
                            {{ $message }}
                        </span>
                    @enderror
                    <div class="helper-text">
                        Deskripsi detail tentang produk (maksimal 500 karakter)
                    </div>
                    <div class="char-counter">
                        <span id="charCount">0</span>/500 karakter
                    </div>
                </div>
            </div>

            <!-- Form Actions -->
            <div class="form-actions animate-fade-in">
                <a href="{{ route('products.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i>
                    Kembali
                </a>
                <button type="submit" class="btn btn-primary" id="submitBtn">
                    <i class="fas fa-save"></i>
                    Simpan Produk
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('productForm');
        const submitBtn = document.getElementById('submitBtn');
        const priceInput = document.getElementById('price');
        const stockInput = document.getElementById('stock');
        const charCounter = document.querySelector('.char-counter');
        const charCount = document.getElementById('charCount');
        const descriptionTextarea = document.getElementById('description');

        // Auto-set stock to 0 if empty on form submission
        form?.addEventListener('submit', function(e) {
            if (!stockInput.value.trim()) {
                stockInput.value = 0;
            }

            const originalText = submitBtn.innerHTML;
            
            submitBtn.innerHTML = '<span class="spinner"></span> Menyimpan...';
            submitBtn.disabled = true;
            
            // Revert after 5 seconds if form doesn't submit (fallback)
            setTimeout(() => {
                if (submitBtn.disabled) {
                    submitBtn.innerHTML = originalText;
                    submitBtn.disabled = false;
                }
            }, 5000);
        });

        // Format price input on blur
        priceInput?.addEventListener('blur', function() {
            const value = parseFloat(this.value);
            if (!isNaN(value)) {
                this.value = value.toFixed(2);
            }
        });

        // Stock input helper
        stockInput?.addEventListener('input', function() {
            if (this.value === '') {
                this.style.borderColor = 'var(--gray-light)';
            } else {
                this.style.borderColor = 'var(--primary)';
            }
        });

        // Auto-focus first input field
        const firstInput = document.querySelector('.form-input');
        if (firstInput) {
            setTimeout(() => firstInput.focus(), 400);
        }

        // Character counter for description
        if (descriptionTextarea && charCounter && charCount) {
            descriptionTextarea.addEventListener('input', function() {
                const currentLength = this.value.length;
                charCount.textContent = currentLength;
                
                if (currentLength > 500) {
                    charCounter.classList.add('limit-exceeded');
                } else {
                    charCounter.classList.remove('limit-exceeded');
                }
            });

            // Initialize counter
            const initialCount = descriptionTextarea.value.length;
            charCount.textContent = initialCount;
            if (initialCount > 500) {
                charCounter.classList.add('limit-exceeded');
            }
        }

        // Real-time validation
        const inputs = document.querySelectorAll('.form-input[required]');
        inputs.forEach(input => {
            input.addEventListener('blur', function() {
                if (!this.value.trim()) {
                    this.classList.add('input-error');
                } else {
                    this.classList.remove('input-error');
                }
            });
        });

        // Add ripple effect to buttons
        document.querySelectorAll('.btn').forEach(button => {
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
@endsection