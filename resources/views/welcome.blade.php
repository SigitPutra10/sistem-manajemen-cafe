<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CaféNusa. — Smart Cafe & Business Cycle</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --cafe-amber: #D97706;
            --cafe-amber-hover: #B45309;
            --cafe-cream: #FEF3C7;
            --cafe-cream-text: #92400E;
            --cafe-bg: #F8FAFC;
            --cafe-border: #E2E8F0;
        }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--cafe-bg);
            color: #0F172A;
        }
        .navbar-cafe {
            background-color: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid var(--cafe-border);
        }
        .brand-logo {
            width: 42px;
            height: 42px;
            background-color: var(--cafe-amber);
            color: #FFFFFF;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
        }
        .btn-cafe {
            background-color: var(--cafe-amber);
            border-color: var(--cafe-amber);
            color: #FFFFFF;
            font-weight: 600;
            border-radius: 12px;
            padding: 11px 22px;
            transition: all 0.2s ease;
        }
        .btn-cafe:hover {
            background-color: var(--cafe-amber-hover);
            border-color: var(--cafe-amber-hover);
            color: #FFFFFF;
            transform: translateY(-1px);
        }
        .badge-cream {
            background-color: var(--cafe-cream);
            color: var(--cafe-cream-text);
            font-weight: 600;
            padding: 7px 14px;
            border-radius: 999px;
            font-size: 0.8rem;
        }
        .hero-section {
            background: linear-gradient(180deg, #FFFBEB 0%, #F8FAFC 100%);
            padding: 80px 0 64px;
        }
        .hero-img-wrapper {
            border-radius: 24px;
            overflow: hidden;
            border: 6px solid #FFFFFF;
            box-shadow: 0 20px 40px rgba(15, 23, 42, 0.08);
        }
        .card-cafe {
            background-color: #FFFFFF;
            border: 1px solid var(--cafe-border);
            border-radius: 18px;
            transition: all 0.2s ease;
        }
        .card-cafe:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 24px rgba(15, 23, 42, 0.06);
        }
        .icon-box {
            width: 48px;
            height: 48px;
            border-radius: 14px;
            background-color: var(--cafe-cream);
            color: var(--cafe-amber);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.35rem;
        }
        .menu-thumb {
            height: 175px;
            object-fit: cover;
            width: 100%;
            background-color: #FEF3C7;
        }
        .menu-desc-html p {
            margin-bottom: 0.35rem;
        }
        .menu-desc-html p:last-child {
            margin-bottom: 0;
        }
    </style>
</head>
<body>

    {{-- Navbar Atas --}}
    <nav class="navbar navbar-expand-lg navbar-cafe sticky-top py-3">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-3 text-decoration-none" href="{{ route('home') }}">
                <div class="brand-logo shadow-sm">
                    <i class="bi bi-cup-hot-fill"></i>
                </div>
                <div>
                    <div class="fw-bold fs-5 lh-1 text-dark">CaféNusa.</div>
                    <small class="text-muted d-block" style="font-size: 0.72rem;">Smart Cafe & Business Cycle</small>
                </div>
            </a>

            <div class="d-flex align-items-center gap-3">
                <a href="#fitur" class="text-decoration-none text-muted fw-medium small d-none d-md-inline">Fitur Sistem</a>
                <a href="#katalog" class="text-decoration-none text-muted fw-medium small d-none d-md-inline me-2">Katalog Menu</a>

                @auth
                    <a href="{{ auth()->user()->role === 'admin' ? route('admin.dashboard') : route('kasir.dashboard') }}"
                       class="btn btn-cafe btn-sm px-3 py-2 shadow-sm">
                        <i class="bi bi-speedometer2 me-1"></i> Ke Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-cafe btn-sm px-3 py-2 shadow-sm">
                        <i class="bi bi-box-arrow-in-right me-1"></i> Masuk Sistem
                    </a>
                @endauth
            </div>
        </div>
    </nav>

    {{-- Hero Section --}}
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <span class="badge-cream d-inline-flex align-items-center gap-2 mb-3">
                        <i class="bi bi-stars"></i> Sistem Manajemen Kasir & Operasional Kafe
                    </span>
                    <h1 class="display-5 fw-bold text-dark lh-sm mb-3">
                        Racik Layanan Cepat, Pantau Siklus Bisnis <span style="color: #D97706;">CaféNusa.</span>
                    </h1>
                    <p class="lead text-muted fs-6 mb-4" style="line-height: 1.7;">
                        Platform terintegrasi untuk pencatatan transaksi Point of Sale (POS) kasir, pengelolaan stok & kategori menu, antrean pesanan real-time, hingga rekap laporan keuangan otomatis.
                    </p>
                    <div class="d-flex flex-wrap gap-3">
                        @auth
                            <a href="{{ auth()->user()->role === 'admin' ? route('admin.dashboard') : route('kasir.dashboard') }}"
                               class="btn btn-cafe shadow-sm">
                                Buka Panel {{ ucfirst(auth()->user()->role) }} <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-cafe shadow-sm">
                                Masuk Sebagai Admin / Kasir <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                        @endauth
                        <a href="#katalog" class="btn btn-outline-secondary fw-semibold px-4 py-2 rounded-3">
                            Lihat Daftar Menu
                        </a>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="hero-img-wrapper">
                        <img src="https://images.unsplash.com/photo-1554118811-1e0d58224f24?auto=format&fit=crop&w=1000&q=80"
                             alt="Suasana Interior CaféNusa"
                             class="img-fluid w-100"
                             style="max-height: 400px; object-fit: cover;">
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Highlight Siklus Bisnis (3 Kartu) --}}
    <section id="fitur" class="py-5">
        <div class="container">
            <div class="text-center mb-5">
                <h3 class="fw-bold text-dark mb-2">Siklus Operasional Terpadu</h3>
                <p class="text-muted small mb-0">Dirancang untuk mempercepat alur kerja antara Admin pengelola dan Kasir di meja depan.</p>
            </div>

            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card-cafe p-4 h-100">
                        <div class="icon-box mb-3">
                            <i class="bi bi-receipt-cutoff"></i>
                        </div>
                        <h5 class="fw-bold text-dark">POS Kasir & Antrean</h5>
                        <p class="text-muted small mb-0" style="line-height: 1.6;">
                            Input pesanan pelanggan secara cepat dengan perhitungan kembalian tunai maupun QRIS, pemotongan stok otomatis, dan cetak struk instan.
                        </p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card-cafe p-4 h-100">
                        <div class="icon-box mb-3">
                            <i class="bi bi-cup-hot"></i>
                        </div>
                        <h5 class="fw-bold text-dark">Katalog & Kategori Menu</h5>
                        <p class="text-muted small mb-0" style="line-height: 1.6;">
                            Pengelompokan menu kopi, non-kopi, dan pastry yang rapi beserta kontrol ketersediaan stok harian yang langsung sinkron ke kasir.
                        </p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card-cafe p-4 h-100">
                        <div class="icon-box mb-3">
                            <i class="bi bi-file-earmark-bar-graph"></i>
                        </div>
                        <h5 class="fw-bold text-dark">Analitik & Laporan Otomatis</h5>
                        <p class="text-muted small mb-0" style="line-height: 1.6;">
                            Pantau grafik tren omzet harian secara real-time serta unduh laporan penjualan dalam format PDF dan Excel kapan saja.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Katalog Menu Dinamis dari Database --}}
    <section id="katalog" class="py-5 bg-white border-top">
        <div class="container">
            <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
                <div>
                    <span class="badge-cream mb-2 d-inline-block">Menu Tersedia Hari Ini</span>
                    <h3 class="fw-bold text-dark mb-1">Pilihan Sajian CaféNusa</h3>
                    <p class="text-muted small mb-0">Menampilkan produk aktif langsung dari database operasional kafe.</p>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    @foreach($categories as $category)
                        <span class="badge rounded-pill border text-dark fw-medium px-3 py-2 bg-light">
                            {{ $category->name }} ({{ $category->menus_count }})
                        </span>
                    @endforeach
                </div>
            </div>

            <div class="row g-4">
                @forelse($menus as $menu)
                    <div class="col-sm-6 col-lg-3">
                        <div class="card-cafe overflow-hidden h-100 d-flex flex-column">
                            @if($menu->image)
                                <img src="{{ asset('storage/' . $menu->image) }}" alt="{{ $menu->name }}" class="menu-thumb">
                            @else
                                <div class="menu-thumb d-flex flex-column align-items-center justify-content-center" style="color: #D97706;">
                                    <i class="bi bi-cup-hot-fill fs-1 mb-1"></i>
                                    <small class="fw-semibold">{{ $menu->category->name ?? 'Menu CaféNusa' }}</small>
                                </div>
                            @endif

                            <div class="p-3 d-flex flex-column flex-grow-1">
                                <div class="mb-1">
                                    <span class="badge rounded-pill" style="background-color: #FEF3C7; color: #92400E; font-size: 0.7rem;">
                                        {{ $menu->category->name ?? 'Umum' }}
                                    </span>
                                </div>
                                <h6 class="fw-bold text-dark mb-1">{{ $menu->name }}</h6>
                                <div class="text-muted small mb-3 flex-grow-1 menu-desc-html">
                                    {!! strip_tags($menu->description, '<p><br><b><strong><i><em><u><ul><ol><li>') ?: 'Sajian segar khas CaféNusa.' !!}
                                </div>
                                <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                                    <span class="fw-bold" style="color: #D97706;">
                                        Rp {{ number_format($menu->price, 0, ',', '.') }}
                                    </span>
                                    <span class="small text-muted">Stok: {{ $menu->stock }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="text-center py-5 rounded-4 border bg-light text-muted">
                            <i class="bi bi-cup-straw fs-2 d-block mb-2"></i>
                            Belum ada menu aktif yang ditampilkan. Silakan login sebagai Admin untuk menambahkan menu.
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    {{-- Footer --}}
    <footer class="py-4 border-top bg-light">
        <div class="container d-flex flex-wrap justify-content-between align-items-center gap-2 small text-muted">
            <div>
                <strong class="text-dark">CaféNusa.</strong> — Smart Cafe & Business Cycle
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>