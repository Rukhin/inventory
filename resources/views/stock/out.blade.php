@extends('layout.app')

@section('title', 'Stok Keluar - Inventory')
@section('page-title', 'Stok Keluar')
@section('title-icon', 'fa-arrow-up')

@section('content')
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

    .stock-out-content {
        animation: fadeInUp 0.6s ease-out;
        background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 50%, #f8fafc 100%);
        min-height: 100vh;
        padding: 1.5rem;
        position: relative;
        overflow-x: hidden;
    }

    /* Background Animation */
    .stock-bg-animation {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        overflow: hidden;
        z-index: 0;
    }

    .stock-bg-animation::before {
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

    /* Form Card */
    .form-card {
        background: white;
        border-radius: 1.5rem;
        padding: 2.5rem;
        border: 1px solid var(--glass-border);
        box-shadow: 
            0 20px 40px rgba(45, 125, 210, 0.08),
            0 8px 16px rgba(0, 0, 0, 0.04),
            inset 0 1px 0 rgba(255, 255, 255, 0.95);
        max-width: 800px;
        margin: 0 auto;
        position: relative;
        z-index: 1;
    }

    /* Form Header */
    .form-header {
        text-align: center;
        margin-bottom: 2.5rem;
    }

    .form-title {
        font-size: 2rem;
        font-weight: 700;
        color: var(--dark);
        margin-bottom: 0.5rem;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 1rem;
    }

    .form-title i {
        background: linear-gradient(135deg, var(--primary) 0%, var(--accent) 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .form-subtitle {
        color: var(--gray);
        font-size: 1.1rem;
        line-height: 1.5;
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

    .form-label i {
        color: var(--primary);
    }

    .form-label .required {
        color: #ef4444;
        font-size: 0.8rem;
    }

    .form-input, .form-select, .form-textarea {
        width: 100%;
        padding: 1rem 1.2rem;
        background: var(--light-gray);
        border: 2px solid var(--gray-light);
        border-radius: 0.8rem;
        color: var(--dark);
        font-size: 0.95rem;
        transition: all 0.3s ease;
        font-family: 'Instrument Sans', sans-serif;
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
        line-height: 1.5;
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
        border-color: #dc2626 !important;
        box-shadow: 0 0 0 4px rgba(239, 68, 68, 0.1) !important;
    }

    /* Form Actions */
    .form-actions {
        display: flex;
        gap: 1rem;
        justify-content: flex-end;
        margin-top: 2rem;
        padding-top: 2rem;
        border-top: 2px solid var(--gray-light);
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
        border-radius: 0.8rem;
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
        background: linear-gradient(135deg, #dc2626, #ef4444);
        color: white;
    }

    .btn-primary:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(239, 68, 68, 0.3);
    }

    .btn-secondary {
        background: white;
        color: var(--dark);
        border: 2px solid var(--gray-light);
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
    }

    .btn-secondary:hover {
        background: var(--light-gray);
        border-color: var(--primary);
        transform: translateY(-3px);
        box-shadow: 0 6px 20px rgba(45, 125, 210, 0.15);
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
    }

    .helper-text.warning {
        background: linear-gradient(135deg, #fffbeb 0%, #fef3c7 100%);
        border: 2px solid #fcd34d;
        color: #d97706;
        padding: 1rem 1.2rem;
        border-radius: 0.75rem;
        margin-top: 1rem;
        font-weight: 500;
        display: flex;
        align-items: flex-start;
        gap: 0.75rem;
    }

    .helper-text.warning i {
        color: #d97706;
        font-size: 1rem;
        margin-top: 0.1rem;
        flex-shrink: 0;
    }

    /* Success Alert */
    .alert-success {
        background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%);
        border: 2px solid #86efac;
        color: #059669;
        padding: 1.5rem 1.75rem;
        border-radius: 1rem;
        margin-bottom: 2rem;
        display: flex;
        align-items: center;
        gap: 1rem;
        max-width: 800px;
        margin-left: auto;
        margin-right: auto;
        position: relative;
        z-index: 1;
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.15);
    }

    .alert-success i {
        color: #059669;
        font-size: 1.2rem;
        flex-shrink: 0;
    }

    /* Stock Warning */
    .stock-warning {
        background: linear-gradient(135deg, #fef2f2 0%, #fee2e2 100%);
        border: 2px solid #fca5a5;
        color: #dc2626;
        padding: 1rem 1.2rem;
        border-radius: 0.75rem;
        margin-top: 0.75rem;
        display: none;
        align-items: flex-start;
        gap: 0.75rem;
    }

    .stock-warning i {
        color: #dc2626;
        font-size: 1rem;
        margin-top: 0.1rem;
        flex-shrink: 0;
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
        animation: fadeInUp 0.5s ease-out forwards;
        opacity: 0;
    }

    .form-group {
        animation: fadeInUp 0.5s ease-out forwards;
        opacity: 0;
    }

    /* Staggered animations */
    .form-group:nth-child(1) { animation-delay: 0.1s; }
    .form-group:nth-child(2) { animation-delay: 0.2s; }
    .form-group:nth-child(3) { animation-delay: 0.3s; }
    .form-group:nth-child(4) { animation-delay: 0.4s; }
    .form-actions { animation-delay: 0.5s; }

    /* Focus styles for accessibility */
    .btn:focus-visible,
    .form-input:focus-visible,
    .form-select:focus-visible,
    .form-textarea:focus-visible {
        outline: 2px solid var(--primary);
        outline-offset: 3px;
    }

    /* Loading spinner */
    .fa-spin {
        animation: spin 1s linear infinite;
    }

    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }

    /* Floating elements for stock page */
    .floating-element {
        position: absolute;
        z-index: 0;
        opacity: 0.5;
    }

    .stock-element-1 {
        width: 150px;
        height: 150px;
        top: 20%;
        right: 10%;
        background: linear-gradient(135deg, rgba(45, 125, 210, 0.03), rgba(59, 130, 246, 0.03));
        border-radius: 40% 60% 70% 30% / 40% 50% 60% 50%;
        animation: float-element 25s infinite ease-in-out;
    }

    .stock-element-2 {
        width: 100px;
        height: 100px;
        bottom: 15%;
        left: 15%;
        background: linear-gradient(135deg, rgba(239, 68, 68, 0.02), rgba(220, 38, 38, 0.02));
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
        .stock-out-content {
            padding: 1rem;
        }
        
        .form-card {
            padding: 1.5rem;
            border-radius: 1rem;
        }
        
        .form-title {
            font-size: 1.5rem;
            flex-direction: column;
            gap: 0.5rem;
        }
        
        .form-subtitle {
            font-size: 0.95rem;
        }
        
        .btn {
            padding: 0.875rem 1.5rem;
            font-size: 0.9rem;
        }
        
        .form-input, .form-select, .form-textarea {
            padding: 0.875rem 1rem;
            font-size: 0.9rem;
        }
        
        .stock-element-1,
        .stock-element-2 {
            display: none;
        }
    }

    @media (max-width: 480px) {
        .form-card {
            padding: 1.25rem;
        }
        
        .form-title {
            font-size: 1.3rem;
        }
        
        .form-header {
            margin-bottom: 1.5rem;
        }
        
        .form-actions {
            padding-top: 1.5rem;
            margin-top: 1.5rem;
        }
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

<div class="stock-out-content">
    <!-- Background Animation -->
    <div class="stock-bg-animation"></div>
    
    <!-- Floating Elements -->
    <div class="floating-element stock-element-1"></div>
    <div class="floating-element stock-element-2"></div>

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
                <i class="fas fa-arrow-up"></i>
                Stok Keluar
            </h1>
            <p class="form-subtitle">
                Kurangi stok dari inventori
            </p>
        </div>

        <form method="POST" action="{{ route('stock.out') }}" id="stockForm">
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
                                    data-stock="{{ $p->stock }}"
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
                        Pilih produk yang akan dikurangi stoknya
                    </div>
                    <div class="stock-warning" id="stockWarning">
                        <i class="fas fa-exclamation-triangle"></i>
                        <span id="warningText"></span>
                    </div>
                </div>

                <!-- Quantity -->
                <div class="form-group">
                    <label for="quantity" class="form-label">
                        <i class="fas fa-boxes"></i>
                        Jumlah Stok Keluar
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
                        Jumlah stok yang akan dikeluarkan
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
                        Nomor SO, delivery, atau referensi lainnya (opsional)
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
                        Keterangan tentang stok keluar (opsional)
                    </div>
                </div>
            </div>

            <!-- Warning Info -->
            <div class="helper-text warning animate-fade-in">
                <i class="fas fa-exclamation-circle"></i>
                <strong>Perhatian:</strong> Pastikan jumlah stok keluar tidak melebihi stok yang tersedia.
                Sistem akan memvalidasi ketersediaan stok sebelum proses disimpan.
            </div>

            <!-- Form Actions -->
            <div class="form-actions animate-fade-in">
                <a href="{{ route('products.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i>
                    Kembali
                </a>
                <button type="submit" class="btn btn-primary" id="submitBtn">
                    <i class="fas fa-save"></i>
                    Simpan Stok Keluar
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
        const quantityInput = document.getElementById('quantity');
        const stockWarning = document.getElementById('stockWarning');
        const warningText = document.getElementById('warningText');

        // Stock validation
        function validateStock() {
            const selectedOption = productSelect.options[productSelect.selectedIndex];
            const currentStock = parseInt(selectedOption.getAttribute('data-stock')) || 0;
            const quantity = parseInt(quantityInput.value) || 0;

            if (selectedOption.value && quantity > 0) {
                if (quantity > currentStock) {
                    stockWarning.style.display = 'flex';
                    warningText.textContent = `Stok tidak mencukupi! Stok tersedia: ${currentStock} pcs, permintaan: ${quantity} pcs`;
                    submitBtn.disabled = true;
                    submitBtn.style.opacity = '0.6';
                    submitBtn.style.cursor = 'not-allowed';
                } else if (quantity === currentStock) {
                    stockWarning.style.display = 'flex';
                    warningText.textContent = `Perhatian! Stok akan habis setelah transaksi ini`;
                    submitBtn.disabled = false;
                    submitBtn.style.opacity = '1';
                    submitBtn.style.cursor = 'pointer';
                } else if (currentStock - quantity <= 5) {
                    stockWarning.style.display = 'flex';
                    warningText.textContent = `Stok akan menipis! Sisa stok: ${currentStock - quantity} pcs`;
                    submitBtn.disabled = false;
                    submitBtn.style.opacity = '1';
                    submitBtn.style.cursor = 'pointer';
                } else {
                    stockWarning.style.display = 'none';
                    submitBtn.disabled = false;
                    submitBtn.style.opacity = '1';
                    submitBtn.style.cursor = 'pointer';
                }
            } else {
                stockWarning.style.display = 'none';
                submitBtn.disabled = false;
                submitBtn.style.opacity = '1';
                submitBtn.style.cursor = 'pointer';
            }
        }

        // Event listeners for stock validation
        productSelect?.addEventListener('change', validateStock);
        quantityInput?.addEventListener('input', validateStock);

        // Add loading state to form submission
        form?.addEventListener('submit', function(e) {
            const selectedOption = productSelect.options[productSelect.selectedIndex];
            const currentStock = parseInt(selectedOption.getAttribute('data-stock')) || 0;
            const quantity = parseInt(quantityInput.value) || 0;

            // Final validation
            if (quantity > currentStock) {
                e.preventDefault();
                alert('Stok tidak mencukupi! Silahkan periksa jumlah stok yang diminta.');
                return;
            }

            const originalText = submitBtn.innerHTML;
            
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Menyimpan...';
            submitBtn.disabled = true;
            submitBtn.style.cursor = 'wait';
            
            // Revert after 5 seconds if form doesn't submit (fallback)
            setTimeout(() => {
                if (submitBtn.disabled) {
                    submitBtn.innerHTML = originalText;
                    submitBtn.disabled = false;
                    submitBtn.style.cursor = 'pointer';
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
            
            // Remove error on input
            input.addEventListener('input', function() {
                if (this.value.trim()) {
                    this.classList.remove('input-error');
                }
            });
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

        // Initial validation
        validateStock();
    });
</script>
@endsection