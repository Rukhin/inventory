@extends('layout.app')

@section('title', 'Dashboard - Inventory')
@section('page-title', 'Dashboard')
@section('title-icon', 'fa-tachometer-alt')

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

    .dashboard-content {
        animation: fadeInUp 0.6s ease-out;
        background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 50%, #f8fafc 100%);
        min-height: 100vh;
        padding: 1.5rem;
        position: relative;
        overflow-x: hidden;
    }

    /* Background Animation */
    .dashboard-bg-animation {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        overflow: hidden;
        z-index: 0;
    }

    .dashboard-bg-animation::before {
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

    /* Stats Grid */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        gap: 1.25rem;
        margin-bottom: 2rem;
        position: relative;
        z-index: 1;
    }

    .stat-card {
        background: white;
        padding: 1.75rem;
        border-radius: 1rem;
        border: 1px solid var(--glass-border);
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
        overflow: hidden;
        box-shadow: 
            0 4px 6px -1px rgba(59, 130, 246, 0.05),
            0 2px 4px -1px rgba(59, 130, 246, 0.03);
    }

    .stat-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, var(--primary), var(--accent));
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 
            0 20px 40px rgba(45, 125, 210, 0.08),
            0 8px 16px rgba(0, 0, 0, 0.04);
        border-color: var(--primary-light);
    }

    .stat-icon {
        font-size: 2.25rem;
        margin-bottom: 1rem;
        background: linear-gradient(135deg, var(--primary) 0%, var(--accent) 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .stat-value {
        font-size: 2.25rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
        color: var(--dark);
        line-height: 1;
    }

    .stat-label {
        color: var(--gray);
        font-size: 0.9rem;
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    /* Main Content Layout */
    .main-content-area {
        display: grid;
        grid-template-columns: 1fr 320px;
        gap: 1.5rem;
        align-items: start;
        position: relative;
        z-index: 1;
    }

    .left-column {
        display: flex;
        flex-direction: column;
        gap: 1.5rem;
    }

    .right-column {
        display: flex;
        flex-direction: column;
        gap: 1.5rem;
    }

    .content-card {
        background: white;
        backdrop-filter: blur(20px);
        border-radius: 1rem;
        padding: 1.75rem;
        border: 1px solid var(--glass-border);
        transition: all 0.3s ease;
        box-shadow: 
            0 4px 12px rgba(59, 130, 246, 0.05),
            0 2px 4px rgba(0, 0, 0, 0.03);
    }

    .content-card:hover {
        border-color: var(--primary-light);
        box-shadow: 
            0 8px 24px rgba(45, 125, 210, 0.12),
            0 4px 8px rgba(0, 0, 0, 0.05);
    }

    .section-title {
        font-size: 1.25rem;
        font-weight: 600;
        margin-bottom: 1.25rem;
        color: var(--dark);
        display: flex;
        align-items: center;
        gap: 0.5rem;
        padding-bottom: 0.75rem;
        border-bottom: 2px solid var(--gray-light);
    }

    .section-title i {
        color: var(--primary);
        font-size: 1.1rem;
    }

    /* Quick Actions */
    .quick-actions-container {
        min-height: 200px;
        display: flex;
        flex-direction: column;
    }

    .quick-actions {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 1rem;
        flex: 1;
    }

    .action-btn {
        padding: 1.5rem 1rem;
        background: var(--light-gray);
        border: 2px solid var(--gray-light);
        border-radius: 0.75rem;
        color: var(--dark);
        text-decoration: none;
        text-align: center;
        transition: all 0.3s ease;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        height: 100%;
        min-height: 90px;
    }

    .action-btn:hover {
        background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);
        border-color: var(--primary);
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(45, 125, 210, 0.15);
        color: var(--primary-dark);
    }

    .action-icon {
        font-size: 1.75rem;
        background: linear-gradient(135deg, var(--primary) 0%, var(--accent) 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .action-text {
        font-size: 0.85rem;
        font-weight: 500;
        text-align: center;
        line-height: 1.3;
    }

    /* Recent Products */
    .recent-products-container {
        flex: 1;
    }

    /* Table */
    .table-container {
        background: var(--light-gray);
        border-radius: 0.75rem;
        overflow: hidden;
        border: 1px solid var(--gray-light);
        overflow-x: auto;
    }

    .table {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.875rem;
        min-width: 600px;
    }

    .table th {
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        padding: 1rem 1.25rem;
        text-align: left;
        color: var(--dark-light);
        font-weight: 600;
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border-bottom: 2px solid var(--gray-light);
    }

    .table td {
        padding: 1rem 1.25rem;
        border-bottom: 1px solid var(--gray-light);
        color: var(--dark);
    }

    .table tbody tr:last-child td {
        border-bottom: none;
    }

    .table tbody tr:hover {
        background: #f0f9ff;
    }

    /* Status Badges */
    .status-badge {
        padding: 0.35rem 0.75rem;
        border-radius: 1rem;
        font-size: 0.75rem;
        font-weight: 600;
        display: inline-block;
        border: 2px solid;
        white-space: nowrap;
    }

    .status-in-stock {
        background: rgba(34, 197, 94, 0.1);
        color: #059669;
        border-color: rgba(34, 197, 94, 0.2);
    }

    .status-low-stock {
        background: rgba(245, 158, 11, 0.1);
        color: #d97706;
        border-color: rgba(245, 158, 11, 0.2);
    }

    .status-out-of-stock {
        background: rgba(239, 68, 68, 0.1);
        color: #dc2626;
        border-color: rgba(239, 68, 68, 0.2);
    }

    /* Stock Summary */
    .stock-summary-container {
        min-height: 200px;
        display: flex;
        flex-direction: column;
    }

    .summary-stats {
        display: flex;
        flex-direction: column;
        gap: 1rem;
        flex: 1;
    }

    .summary-stat {
        background: white;
        padding: 1.25rem;
        border-radius: 0.75rem;
        border: 1px solid var(--gray-light);
        text-align: center;
        transition: all 0.3s ease;
        flex: 1;
        box-shadow: 0 2px 4px rgba(59, 130, 246, 0.05);
    }

    .summary-stat:hover {
        background: #f0f9ff;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(59, 130, 246, 0.1);
    }

    .summary-value {
        font-size: 2rem;
        font-weight: 700;
        color: var(--dark);
        line-height: 1;
        margin-bottom: 0.5rem;
    }

    .summary-label {
        color: var(--gray);
        font-size: 0.85rem;
        font-weight: 500;
        line-height: 1.3;
    }

    /* Stock Alerts */
    .stock-alerts-container {
        flex: 1;
    }

    /* Alert Cards */
    .alert-card {
        padding: 1.25rem;
        border-radius: 0.75rem;
        margin-bottom: 1rem;
        border: 2px solid;
        background: white;
        transition: all 0.3s ease;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
    }

    .alert-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    .alert-danger {
        background: linear-gradient(135deg, #fef2f2 0%, #fee2e2 100%);
        border-color: #fca5a5;
    }

    .alert-warning {
        background: linear-gradient(135deg, #fffbeb 0%, #fef3c7 100%);
        border-color: #fcd34d;
    }

    .alert-success {
        background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%);
        border-color: #86efac;
    }

    .alert-icon {
        font-size: 1.25rem;
        margin-right: 0.5rem;
        flex-shrink: 0;
        margin-top: 0.125rem;
    }

    .alert-danger .alert-icon { color: #dc2626; }
    .alert-warning .alert-icon { color: #d97706; }
    .alert-success .alert-icon { color: #059669; }

    .alert-content {
        flex: 1;
        min-width: 0;
    }

    .alert-content strong {
        display: block;
        margin-bottom: 0.25rem;
        font-size: 0.9rem;
        color: var(--dark);
    }

    .alert-content p {
        margin: 0;
        font-size: 0.8rem;
        color: var(--gray);
        line-height: 1.4;
    }

    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 2rem 1rem;
        color: var(--gray);
    }

    .empty-state i {
        font-size: 2.5rem;
        margin-bottom: 1rem;
        background: linear-gradient(135deg, var(--primary) 0%, var(--accent) 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .empty-state a {
        color: var(--primary);
        text-decoration: none;
        font-weight: 600;
        transition: color 0.3s ease;
        padding: 0.2rem 0.6rem;
        border-radius: 0.4rem;
    }

    .empty-state a:hover {
        color: var(--primary-dark);
        background: rgba(45, 125, 210, 0.1);
        text-decoration: none;
    }

    /* RESPONSIVE DESIGN */
    @media (max-width: 1200px) {
        .main-content-area {
            grid-template-columns: 1fr;
            gap: 1.25rem;
        }
        
        .right-column {
            grid-template-columns: repeat(2, 1fr);
            display: grid;
        }
        
        .stock-summary-container,
        .stock-alerts-container {
            min-height: auto;
        }
    }

    @media (max-width: 1024px) {
        .stats-grid {
            grid-template-columns: repeat(2, 1fr);
            gap: 1rem;
        }
        
        .stat-card {
            padding: 1.5rem;
        }
        
        .stat-value {
            font-size: 2rem;
        }
    }

    @media (max-width: 768px) {
        .dashboard-content {
            padding: 1rem;
        }
        
        .stats-grid {
            grid-template-columns: 1fr;
            gap: 1rem;
        }
        
        .quick-actions {
            grid-template-columns: 1fr;
            gap: 0.75rem;
        }
        
        .action-btn {
            padding: 1.25rem 1rem;
            min-height: 80px;
            flex-direction: row;
            justify-content: flex-start;
            text-align: left;
        }
        
        .action-icon {
            font-size: 1.5rem;
            margin-right: 0.75rem;
        }
        
        .action-text {
            font-size: 0.9rem;
        }
        
        .right-column {
            grid-template-columns: 1fr;
            gap: 1rem;
        }
        
        .table {
            font-size: 0.8rem;
            min-width: 500px;
        }
        
        .table th, .table td {
            padding: 0.75rem 1rem;
        }
        
        .content-card {
            padding: 1.25rem;
            border-radius: 0.75rem;
        }
        
        .summary-stats {
            flex-direction: row;
            gap: 0.75rem;
        }
        
        .summary-stat {
            padding: 1rem;
            min-height: 80px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        
        .summary-value {
            font-size: 1.5rem;
            margin-bottom: 0.25rem;
        }
        
        .summary-label {
            font-size: 0.8rem;
        }
        
        .section-title {
            font-size: 1.1rem;
            margin-bottom: 1rem;
            padding-bottom: 0.5rem;
        }
        
        .alert-card {
            padding: 1rem;
            margin-bottom: 0.75rem;
        }
        
        .alert-content strong {
            font-size: 0.85rem;
        }
        
        .alert-content p {
            font-size: 0.75rem;
        }
    }

    @media (max-width: 640px) {
        .summary-stats {
            flex-direction: column;
        }
        
        .summary-stat {
            min-height: 70px;
        }
        
        .table-container {
            border-radius: 0.5rem;
            margin: 0 -1rem;
            width: calc(100% + 2rem);
        }
    }

    @media (max-width: 480px) {
        .content-card {
            padding: 1rem;
            margin: 0 -0.5rem;
            width: calc(100% + 1rem);
            border-radius: 0.75rem;
        }
        
        .stat-card {
            padding: 1.25rem;
            margin: 0;
        }
        
        .stat-value {
            font-size: 1.75rem;
        }
        
        .stat-icon {
            font-size: 2rem;
        }
        
        .action-btn {
            padding: 1rem 0.75rem;
            min-height: 70px;
        }
        
        .action-icon {
            font-size: 1.25rem;
            margin-right: 0.5rem;
        }
        
        .action-text {
            font-size: 0.8rem;
        }
        
        .table {
            min-width: 450px;
            font-size: 0.75rem;
        }
        
        .table th, .table td {
            padding: 0.5rem 0.75rem;
        }
        
        .status-badge {
            font-size: 0.7rem;
            padding: 0.25rem 0.5rem;
        }
        
        .empty-state {
            padding: 1.5rem 1rem;
        }
        
        .empty-state i {
            font-size: 2rem;
        }
    }

    @media (max-width: 360px) {
        .quick-actions {
            gap: 0.5rem;
        }
        
        .action-btn {
            padding: 0.875rem 0.5rem;
            min-height: 65px;
        }
        
        .action-icon {
            font-size: 1.1rem;
            margin-right: 0.4rem;
        }
        
        .action-text {
            font-size: 0.75rem;
        }
        
        .content-card {
            padding: 0.875rem;
        }
    }

    /* Mobile First Improvements */
    .mobile-optimized {
        -webkit-overflow-scrolling: touch;
    }

    .table-container {
        -webkit-overflow-scrolling: touch;
    }

    /* Touch improvements for mobile */
    @media (hover: none) {
        .stat-card:hover,
        .action-btn:hover,
        .summary-stat:hover,
        .alert-card:hover {
            transform: none;
        }
        
        .action-btn:active {
            background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);
            transform: scale(0.98);
        }
    }

    /* Floating elements for dashboard */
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
        background: linear-gradient(135deg, rgba(45, 125, 210, 0.04), rgba(59, 130, 246, 0.04));
        border-radius: 40% 60% 70% 30% / 40% 50% 60% 50%;
        animation: float-element 25s infinite ease-in-out;
    }

    .element-2 {
        width: 120px;
        height: 120px;
        bottom: 20%;
        left: 10%;
        background: linear-gradient(135deg, rgba(16, 185, 129, 0.03), rgba(5, 150, 105, 0.03));
        border-radius: 60% 40% 30% 70% / 60% 30% 70% 40%;
        animation: float-element 20s infinite ease-in-out reverse;
    }

    @keyframes float-element {
        0%, 100% { transform: translate(0, 0) rotate(0deg) scale(1); }
        33% { transform: translate(20px, -15px) rotate(120deg) scale(1.05); }
        66% { transform: translate(-15px, 20px) rotate(240deg) scale(0.95); }
    }

    /* Focus styles for accessibility */
    .action-btn:focus-visible {
        outline: 2px solid var(--primary);
        outline-offset: 3px;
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

<div class="dashboard-content">
    <!-- Background Animation -->
    <div class="dashboard-bg-animation"></div>
    
    <!-- Floating Elements -->
    <div class="floating-element element-1"></div>
    <div class="floating-element element-2"></div>

    <!-- Stats Grid -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon"><i class="fas fa-boxes"></i></div>
            <div class="stat-value">{{ $totalProducts }}</div>
            <div class="stat-label">Total Produk</div>
        </div>
        <div class="stat-card">
            <div class="stat-icon"><i class="fas fa-users"></i></div>
            <div class="stat-value">{{ $totalUsers }}</div>
            <div class="stat-label">Total Pengguna</div>
        </div>
        <div class="stat-card">
            <div class="stat-icon"><i class="fas fa-exclamation-triangle"></i></div>
            <div class="stat-value">{{ $lowStockItems }}</div>
            <div class="stat-label">Stok Barang Sedikit</div>
        </div>
        <div class="stat-card">
            <div class="stat-icon"><i class="fas fa-money-bill-wave"></i></div>
            <div class="stat-value">Rp{{ number_format($totalValue, 0, ',', '.') }}</div>
            <div class="stat-label">Total Nilai Persediaan</div>
        </div>
    </div>

    <!-- Main Content Area -->
    <div class="main-content-area">
        <!-- Left Column -->
        <div class="left-column">
            <!-- Quick Actions -->
            <div class="content-card quick-actions-container">
                <h2 class="section-title"><i class="fas fa-rocket"></i> Tindakan Cepat</h2>
                <div class="quick-actions">
                    <a href="{{ route('products.create') }}" class="action-btn">
                        <i class="fas fa-plus action-icon"></i>
                        <span class="action-text">Tambah Produk</span>
                    </a>
                    <a href="{{ route('stock.in.form') }}" class="action-btn">
                        <i class="fas fa-arrow-down action-icon"></i>
                        <span class="action-text">Stok Masuk</span>
                    </a>
                    <a href="{{ route('stock.out.form') }}" class="action-btn">
                        <i class="fas fa-arrow-up action-icon"></i>
                        <span class="action-text">Stok Keluar</span>
                    </a>
                    <a href="{{ route('reports.index') }}" class="action-btn">
                        <i class="fas fa-chart-bar action-icon"></i>
                        <span class="action-text">Lihat Laporan</span>
                    </a>
                </div>
            </div>

            <!-- Recent Products -->
            <div class="content-card recent-products-container">
                <h2 class="section-title"><i class="fas fa-clock"></i> Produk Terbaru</h2>
                @if($recentProducts->count() > 0)
                <div class="table-container mobile-optimized">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Nama Produk</th>
                                <th>SKU</th>
                                <th>Stok</th>
                                <th>Harga</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentProducts as $product)
                            <tr>
                                <td><strong>{{ $product->name }}</strong></td>
                                <td><code>{{ $product->sku ?? 'T/A' }}</code></td>
                                <td>{{ $product->stock }} pcs</td>
                                <td><strong>Rp {{ number_format($product->price, 0, ',', '.') }}</strong></td>
                                <td>
                                    @if($product->stock == 0)
                                        <span class="status-badge status-out-of-stock">Stok Habis</span>
                                    @elseif($product->stock <= 5)
                                        <span class="status-badge status-low-stock">Stok Menipis</span>
                                    @else
                                        <span class="status-badge status-in-stock">Tersedia</span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="empty-state">
                    <i class="fas fa-box-open"></i>
                    <p>Belum ada produk. <a href="{{ route('products.create') }}">Tambah produk pertama</a></p>
                </div>
                @endif
            </div>
        </div>

        <!-- Right Column -->
        <div class="right-column">
            <!-- Stock Summary -->
            <div class="content-card stock-summary-container">
                <h2 class="section-title"><i class="fas fa-chart-pie"></i> Ringkasan Stok</h2>
                <div class="summary-stats">
                    <div class="summary-stat">
                        <div class="summary-value">{{ $outOfStockItems }}</div>
                        <div class="summary-label">Stok Barang Habis</div>
                    </div>
                    <div class="summary-stat">
                        <div class="summary-value">{{ $lowStockItems }}</div>
                        <div class="summary-label">Stok Barang Rendah</div>
                    </div>
                </div>
            </div>

            <!-- Stock Alerts -->
            <div class="content-card stock-alerts-container">
                <h2 class="section-title"><i class="fas fa-bell"></i> Peringatan Stok</h2>
                @if($outOfStockItems > 0)
                <div class="alert-card alert-danger">
                    <div style="display: flex; align-items: flex-start;">
                        <i class="fas fa-exclamation-circle alert-icon"></i> 
                        <div class="alert-content">
                            <strong>{{ $outOfStockItems }} produk stok habis</strong>
                            <p>Segera isi ulang produk ini</p>
                        </div>
                    </div>
                </div>
                @endif
                
                @if($lowStockItems > 0)
                <div class="alert-card alert-warning">
                    <div style="display: flex; align-items: flex-start;">
                        <i class="fas fa-exclamation-triangle alert-icon"></i> 
                        <div class="alert-content">
                            <strong>{{ $lowStockItems }} produk stok menipis</strong>
                            <p>Pertimbangkan untuk isi ulang segera</p>
                        </div>
                    </div>
                </div>
                @endif
                
                @if($outOfStockItems == 0 && $lowStockItems == 0)
                <div class="alert-card alert-success">
                    <div style="display: flex; align-items: flex-start;">
                        <i class="fas fa-check-circle alert-icon"></i> 
                        <div class="alert-content">
                            <strong>Semua Produk Tersedia Dengan Baik</strong>
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection