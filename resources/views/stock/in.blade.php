@extends('layout.app')

@section('title', 'Stok Masuk - Inventory')
@section('page-title', 'Stok Masuk')
@section('title-icon', 'fa-arrow-down')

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

    .stock-in-content {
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

    .form-input, .form-select, .form-textarea {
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

    .form-input:focus, .form-select:focus, .form-textarea:focus {
        outline: none;
        border-color: var(--primary);
        background: white;
        box-shadow: 0 0 0 4px rgba(45, 125, 210, 0.1);
        transform: translateY(-2px);
    }

    .form-input::placeholder, .form-textarea::placeholder {
        color: var(--gray);
        opacity: 0.7;
    }

    .form-textarea {
        resize: vertical;
        min-height: 100px;
        line-height: 1.6;
    }

    .form-select {
        appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%2364748b'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M19 9l-7 7-7-7'%3E%3C/path%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 1.2rem center;
        background-size: 1rem;
        padding-right: 3rem;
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
        background: linear-gradient(135deg, var(--secondary), var(--secondary-dark));
        color: white;
    }

    .btn-primary:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(16, 185, 129, 0.25);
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

    .btn:active {
        transform: translateY(-1px);
    }

    /* Helper Text */
    .helper-text {
        color: var(--gray);
        font-size: 0.8rem;
        margin-top: 0.5rem;
        line-height: 1.4;
        font-weight: 500;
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

    /* Product Info */
    .product-info {
        background: rgba(59, 130, 246, 0.08);
        border: 1px solid rgba(59, 130, 246, 0.2);
        color: #1d4ed8;
        padding: 1rem;
        border-radius: 0.75rem;
        margin-top: 0.5rem;
        font-weight: 500;
    }

    /* Product Details Display */
    .product-details {
        background: var(--light-gray);
        border: 2px solid var(--gray-light);
        border-radius: 1rem;
        padding: 1rem;
        margin-top: 0.5rem;
        display: none;
    }

    .product-details.visible {
        display: block;
        animation: fadeInUp 0.3s ease-out;
    }

    .detail-item {
        display: flex;
        justify-content: space-between;
        margin-bottom: 0.5rem;
        font-size: 0.9rem;
    }

    .detail-label {
        color: var(--gray);
        font-weight: 500;
    }

    .detail-value {
        color: var(--dark);
        font-weight: 600;
    }

    /* Animations */
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(10px);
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
    .form-actions { animation-delay: 0.5s; }

    /* Form icon colors */
    .form-label i {
        color: var(--primary);
        font-size: 1rem;
        width: 20px;
        text-align: center;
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
    .form-input:focus-visible,
    .form-select:focus-visible,
    .form-textarea:focus-visible {
        outline: 2px solid var(--primary);
        outline-offset: 3px;
    }

    /* Reduced motion */
    @media (prefers-reduced-motion: reduce) {
        .stock-in-content,
        .form-group,
        .animate-fade-in,
        .btn::after {
            animation: none !important;
            transition: none !important;
        }
    }
</style>

<div class="stock-in-content">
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
                <i class="fas fa-arrow-down"></i>
                Stok Masuk
            </h1>
            <p class="form-subtitle">
                Tambahkan stok baru ke dalam inventori
            </p>
        </div>

        <form method="POST" action="{{ route('stock.in') }}" id="stockForm">
            @csrf

            <div class="form-grid">
                <!-- Produk -->
                <div class="form-group full-width">
                    <label for="product_id" class="form-label">
                        <i class="fas fa-box"></i>
                        Pilih Produk
                        <span class="required">*</span>
                    </label>
                    <select id="product_id" name="product_id" class="form-select @error('product_id') input-error @enderror" required>
                        <option value="">-- Pilih Produk --</option>
                        @foreach($products as $p)
                            <option value="{{ $p->id }}" 
                                    data-sku="{{ $p->sku }}" 
                                    data-stock="{{ $p->stock }}" 
                                    data-price="{{ $p->price }}"
                                    data-category="{{ $p->category }}"
                                    {{ old('product_id') == $p->id ? 'selected' : '' }}>
                                {{ $p->name }} ({{ $p->sku ?? 'No SKU' }}) - Stok: {{ $p->stock }} pcs
                            </option>
                        @endforeach
                    </select>
                    @error('product_id')
                        <span class="error-message">
                            <i class="fas fa-exclamation-circle mr-1"></i>
                            {{ $message }}
                        </span>
                    @enderror
                    <div class="helper-text">
                        Pilih produk yang akan ditambahkan stoknya
                    </div>
                    
                    <!-- Product Details -->
                    <div id="productDetails" class="product-details">
                        <div class="detail-item">
                            <span class="detail-label">SKU:</span>
                            <span class="detail-value" id="detailSku">-</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Stok Saat Ini:</span>
                            <span class="detail-value" id="detailStock">-</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Harga:</span>
                            <span class="detail-value" id="detailPrice">-</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Kategori:</span>
                            <span class="detail-value" id="detailCategory">-</span>
                        </div>
                    </div>
                </div>

                <!-- Quantity -->
                <div class="form-group">
                    <label for="quantity" class="form-label">
                        <i class="fas fa-boxes"></i>
                        Jumlah Stok Masuk
                        <span class="required">*</span>
                    </label>
                    <input type="number" 
                           id="quantity" 
                           name="quantity" 
                           class="form-input @error('quantity') input-error @enderror" 
                           value="{{ old('quantity', 1) }}"
                           min="1"
                           placeholder="1"
                           required>
                    @error('quantity')
                        <span class="error-message">
                            <i class="fas fa-exclamation-circle mr-1"></i>
                            {{ $message }}
                        </span>
                    @enderror
                    <div class="helper-text">
                        Jumlah stok yang akan ditambahkan
                    </div>
                </div>

                <!-- Reference -->
                <div class="form-group">
                    <label for="reference" class="form-label">
                        <i class="fas fa-hashtag"></i>
                        Referensi
                    </label>
                    <input type="text" 
                           id="reference" 
                           name="reference" 
                           class="form-input @error('reference') input-error @enderror" 
                           value="{{ old('reference') }}"
                           placeholder="Masukkan nomor referensi">
                    @error('reference')
                        <span class="error-message">
                            <i class="fas fa-exclamation-circle mr-1"></i>
                            {{ $message }}
                        </span>
                    @enderror
                    <div class="helper-text">
                        Nomor PO, invoice, atau referensi lainnya (opsional)
                    </div>
                </div>

                <!-- Notes -->
                <div class="form-group full-width">
                    <label for="notes" class="form-label">
                        <i class="fas fa-sticky-note"></i>
                        Keterangan
                    </label>
                    <textarea 
                        id="notes" 
                        name="notes" 
                        class="form-textarea @error('notes') input-error @enderror" 
                        placeholder="Masukkan keterangan tambahan"
                        rows="3">{{ old('notes') }}</textarea>
                    @error('notes')
                        <span class="error-message">
                            <i class="fas fa-exclamation-circle mr-1"></i>
                            {{ $message }}
                        </span>
                    @enderror
                    <div class="helper-text">
                        Keterangan tentang stok masuk (opsional)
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
                    Simpan Stok Masuk
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('stockForm');
        const submitBtn = document.getElementById('submitBtn');
        const productSelect = document.getElementById('product_id');
        const productDetails = document.getElementById('productDetails');
        
        // Format currency
        function formatCurrency(amount) {
            return new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
                minimumFractionDigits: 0,
                maximumFractionDigits: 0
            }).format(amount);
        }

        // Update product details when product is selected
        function updateProductDetails() {
            const selectedOption = productSelect.options[productSelect.selectedIndex];
            
            if (productSelect.value) {
                // Show product details
                productDetails.classList.add('visible');
                
                // Update details
                document.getElementById('detailSku').textContent = selectedOption.dataset.sku || '-';
                document.getElementById('detailStock').textContent = selectedOption.dataset.stock + ' pcs';
                document.getElementById('detailPrice').textContent = formatCurrency(selectedOption.dataset.price);
                document.getElementById('detailCategory').textContent = selectedOption.dataset.category || '-';
                
                // Update border color
                productSelect.style.borderColor = 'var(--primary)';
            } else {
                // Hide product details
                productDetails.classList.remove('visible');
                productSelect.style.borderColor = 'var(--gray-light)';
            }
        }

        // Initialize product details if product is pre-selected
        if (productSelect.value) {
            updateProductDetails();
        }

        // Listen for product selection changes
        productSelect?.addEventListener('change', updateProductDetails);

        // Add loading state to form submission
        form?.addEventListener('submit', function(e) {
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

        // Auto-focus first input field
        const firstInput = document.querySelector('.form-input, .form-select');
        if (firstInput) {
            setTimeout(() => firstInput.focus(), 400);
        }

        // Real-time validation
        const inputs = document.querySelectorAll('.form-input[required], .form-select[required]');
        inputs.forEach(input => {
            input.addEventListener('blur', function() {
                if (!this.value.trim()) {
                    this.classList.add('input-error');
                } else {
                    this.classList.remove('input-error');
                }
            });
        });

        // Quantity validation
        const quantityInput = document.getElementById('quantity');
        quantityInput?.addEventListener('input', function() {
            if (this.value < 1) {
                this.value = 1;
            }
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