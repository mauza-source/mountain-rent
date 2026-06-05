<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>M.A OUTDOOR | Premium Trekking & Camping Gear Rental</title>
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body {
            background-color: #f8fafc;
            color: #1e293b;
            font-family: 'Plus Jakarta Sans', sans-serif;
            overflow-x: hidden; /* Mencegah scrollbar horizontal akibat animasi */
        }

        /* HEADER FIXED GLASSMORPHISM FULL WIDTH */
        .sticky-header-wrapper {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            z-index: 1000;
            background-color: rgba(12, 31, 22, 0.55); 
            backdrop-filter: blur(14px); 
            -webkit-backdrop-filter: blur(14px);
            border-bottom: 1px solid rgba(82, 183, 136, 0.15); 
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.15);
        }

        /* 1. TOP BAR STYLING */
        .top-bar-custom {
            background-color: rgba(0, 0, 0, 0.2); 
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
            padding: 8px 0;
            font-size: 0.85rem;
            color: rgba(255, 255, 255, 0.95);
        }
        .top-bar-info i {
            color: #5cf772 !important; 
            text-shadow: 0 0 8px rgba(92, 247, 114, 0.4);
        }
        .btn-top-promo {
            background-color: #5cf772; 
            color: #114217;
            font-weight: 700;
            font-size: 0.75rem;
            padding: 4px 14px;
            border-radius: 20px;
            text-decoration: none;
            transition: all 0.2s ease;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }
        .btn-top-promo:hover {
            background-color: #ffffff;
            color: #1b4332;
            transform: translateY(-1px);
        }

        /* 2. NAVBAR STYLING */
        .foresta-nav {
            background-color: transparent !important; 
            padding: 10px 0;
        }
        .foresta-nav .nav-link {
            color: rgba(255, 255, 255, 0.9) !important;
            font-weight: 600;
            font-size: 0.95rem;
            transition: all 0.25s ease;
            text-shadow: 0 1px 2px rgba(0,0,0,0.2); 
        }
        .foresta-nav .nav-link:hover { color: #5cf772 !important; }

        .dropdown-menu-custom {
            background-color: #112a20 !important; 
            border: 1px solid rgba(82, 183, 136, 0.3) !important;
            border-radius: 12px !important;
            padding: 10px 0 !important;
            box-shadow: 0 10px 30px rgba(0,0,0,0.4) !important;
            max-height: 400px;
            overflow-y: auto;
            width: 260px;
        }
        .dropdown-menu-custom .dropdown-item {
            color: rgba(255, 255, 255, 0.85) !important;
            font-size: 0.9rem;
            font-weight: 500;
            padding: 10px 20px;
            transition: all 0.2s ease;
        }
        .dropdown-menu-custom .dropdown-item:hover {
            background-color: #1b4332 !important;
            color: #5cf772 !important;
            padding-left: 25px;
        }

        .btn-masuk {
            color: #ffffff !important;
            font-weight: 600;
            text-decoration: none;
            font-size: 0.95rem;
            transition: color 0.2s;
        }
        .btn-masuk:hover { color: #5cf772 !important; }
        
        .cart-box {
            background-color: #ffffff;
            color: #1b4332;
            padding: 8px 14px;
            border-radius: 8px;
            position: relative;
            font-weight: 600;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        .cart-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background-color: #ef4444;
            color: white;
            font-size: 0.7rem;
            padding: 2px 6px;
            border-radius: 50%;
        }

        /* 3. HERO SECTION */
        .hero-section {
            background: linear-gradient(rgba(0, 0, 0, 0.25), rgba(0, 0, 0, 0.5)), 
                        url('https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?auto=format&fit=crop&w=1600&q=80');
            background-size: cover;
            background-position: center 60%;
            background-attachment: scroll; 
            padding: 200px 0 170px 0; 
            color: #ffffff;
        }
        .animated-hero { animation: fadeInUp 1s ease-out both; }
        .hero-sub { color: #5cf772; font-weight: 700; font-size: 1.1rem; letter-spacing: 1px; text-transform: uppercase; }
        .hero-title { font-size: 3.3rem; font-weight: 800; letter-spacing: -1px; line-height: 1.2; }
        .checklist-item {
            font-weight: 600;
            font-size: 0.95rem;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(255, 255, 255, 0.15);
            padding: 6px 16px;
            border-radius: 30px;
            backdrop-filter: blur(4px);
        }
        .checklist-item i { color: #5cf772; }

        /* 4. FLOATING SEARCH BAR */
        .floating-search-bar {
            background-color: #ffffff;
            border-radius: 20px;
            padding: 24px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.08);
            margin-top: -65px;
            position: relative;
            z-index: 20;
            border: 1px solid #e2e8f0;
        }
        .search-divider { border-right: 1px solid #e2e8f0; }
        .input-label { font-size: 0.75rem; font-weight: 700; color: #64748b; margin-bottom: 6px; text-transform: uppercase; }
        .search-input-text { font-weight: 600; color: #1e293b; border: none; padding: 0; width: 100%; font-size: 0.95rem; background: transparent; }
        .search-input-text:focus { outline: none; }
        .btn-foresta-search { background-color: #1b4332; color: #ffffff; font-weight: 700; border: none; border-radius: 12px; padding: 14px 28px; width: 100%; }

        /* ==========================================================================
           5. BRAND SECTION STYLING (FIXED TANPA TEKS CADANGAN)
           ========================================================================== */
        .brand-section { padding: 60px 0 40px 0; background-color: #ffffff; overflow: hidden; }
        .brand-title { font-size: 1.8rem; font-weight: 800; color: #0f172a; }
        .marquee-wrapper { width: 100%; overflow: hidden; padding: 15px 0; }
        .marquee-content { display: flex; gap: 16px; width: max-content; animation: scrollMarquee 25s linear infinite; }
        
        .brand-badge-custom {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 6px 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            height: 85px;
            width: 175px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.02);
            transition: all 0.3s ease;
            overflow: hidden;
        }
        
        .brand-badge-custom img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            mix-blend-mode: multiply; 
            filter: contrast(110%);
            transition: all 0.3s ease;
        }
        
        .brand-badge-custom:hover {
            border-color: #2d6a4f;
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(0,0,0,0.05);
        }
        .marquee-wrapper:hover .marquee-content { animation-play-state: paused; }

        /* 6. KATALOG STYLING */
        .section-header-flex { display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 30px; }
        .btn-view-more { background-color: #1b4332; color: white; font-weight: 600; padding: 10px 22px; border-radius: 10px; text-decoration: none; }
        .product-card { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 16px; overflow: hidden; transition: all 0.3s ease; }
        .product-card:hover { transform: translateY(-6px); box-shadow: 0 15px 30px rgba(0,0,0,0.06); }
        .product-img-box { height: 230px; background-color: #f1f5f9; overflow: hidden; }
        .btn-order { background-color: #1b4332; color: #ffffff; font-weight: 600; border-radius: 10px; text-align: center; padding: 12px; display: block; text-decoration: none; }

        @keyframes fadeInUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes scrollMarquee { 0% { transform: translateX(0); } 100% { transform: translateX(-50%); } }

        /* RESPONSIF HP */
        @media (max-width: 768px) {
            .top-bar-custom { display: none !important; }
            .sticky-header-wrapper { position: fixed !important; top: 0 !important; left: 0 !important; width: 100% !important; background-color: rgba(12, 31, 22, 0.93) !important; }
            .foresta-nav .container-fluid { display: flex !important; flex-direction: row !important; justify-content: space-between !important; align-items: center !important; flex-wrap: nowrap !important; padding-left: 10px !important; padding-right: 10px !important; }
            .navbar-brand span { font-size: 1rem !important; } .navbar-brand img { height: 32px !important; }
            .foresta-nav .d-flex.align-items-center.gap-4 { display: flex !important; flex-direction: row !important; align-items: center !important; gap: 10px !important; }
            .btn-masuk { font-size: 0.8rem !important; padding: 6px 10px !important; border: 1px solid rgba(255,255,255,0.2) !important; border-radius: 8px !important; background-color: rgba(255,255,255,0.08) !important; display: inline-block !important; }
            .cart-box { padding: 6px 12px !important; font-size: 0.85rem !important; border-radius: 8px !important; display: inline-block !important; }
            .cart-badge { top: -6px !important; right: -6px !important; font-size: 0.65rem !important; padding: 2px 5px !important; }
            .hero-section { padding: 130px 0 80px 0 !important; } .hero-title { font-size: 1.9rem !important; line-height: 1.3 !important; } .hero-sub { font-size: 0.85rem !important; } .checklist-item { font-size: 0.8rem !important; padding: 4px 12px !important; }
            
            .brand-badge-custom { 
                height: 55px !important; 
                width: 125px !important; 
                padding: 4px 8px !important; 
                border-radius: 8px !important; 
            }
        }
    </style>
</head>
<body>

    @if(session('success'))
    <div class="position-fixed bottom-0 end-0 p-3" style="z-index: 1100;">
        <div class="alert alert-success alert-dismissible fade show shadow-lg border-0 rounded-3" role="alert" style="background-color: #1b4332; color: #ffffff;">
            <i class="fa-solid fa-circle-check text-warning me-2"></i> <strong>Berhasil!</strong> {{ session('success') }}
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    </div>
    @endif

    <div class="sticky-header-wrapper">
        <div class="top-bar-custom w-100">
            <div class="container-fluid px-4 d-flex justify-content-between align-items-center">
                <div class="top-bar-info d-flex gap-4">
                    <span><i class="fa-solid fa-phone me-2"></i> 62 896-0698-1787</span>
                    <span><i class="fa-solid fa-envelope me-2"></i> maoutdoorrent@gmail.com</span>
                </div>
                <div class="d-flex align-items-center gap-3">
                    <span class="small">Lebih dari <b style="color: #5cf772 !important;">500+</b> perlengkapan muncak steril</span>
                    <a href="#katalog-section" class="btn-top-promo">Lihat <i class="fa-solid fa-arrow-right"></i></a>
                </div>
            </div>
        </div>

        <nav class="navbar navbar-expand-lg foresta-nav">
            <div class="container-fluid px-4">
                <a class="navbar-brand d-flex align-items-center gap-2 text-white fw-bold" href="{{ url('/') }}">
                    <img src="{{ asset('images/logo-ma.png') }}" alt="M.A Outdoor Logo" style="height: 42px; width: auto; object-fit: contain; display: inline-block; vertical-align: middle;">
                    <span style="letter-spacing: 0.5px; font-size: 1.25rem; margin-left: 2px; font-weight: 800;"><span style="color: #5cf772;">M.A</span> OUTDOOR</span>
                </a>
                
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-4 gap-2">
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                Kategori Alat
                            </a>
                            <ul class="dropdown-menu dropdown-menu-custom" aria-labelledby="navbarDropdown">
                                <li><a class="dropdown-item" href="#katalog-section">Perlengkapan Masak & Makan</a></li>
                                <li><a class="dropdown-item" href="#katalog-section">Tenda 6 Orang</a></li>
                                <li><a class="dropdown-item" href="#katalog-section">Tenda 4 Orang</a></li>
                                <li><a class="dropdown-item" href="#katalog-section">Tenda 2-3 Orang</a></li>
                                <li><a class="dropdown-item" href="#katalog-section">Trekking Pole</a></li>
                                <li><a class="dropdown-item" href="#katalog-section">Sepatu & Sandal Trekking</a></li>
                                <li><a class="dropdown-item" href="#katalog-section">Semi Carrier 35L - 45L</a></li>
                                <li><a class="dropdown-item" href="#katalog-section">Sleeping Bag & Matras</a></li>
                                <li><a class="dropdown-item" href="#katalog-section">Jaket Puffer / Down</a></li>
                                <li><a class="dropdown-item" href="#katalog-section">Kamera & Drone & Mic</a></li>
                                <li><a class="dropdown-item" href="#katalog-section">Power Bank & Kabel</a></li>
                                <li><a class="dropdown-item" href="#katalog-section">Jaket Outer Layer</a></li>
                                <li><a class="dropdown-item" href="#katalog-section">Aksesoris Hiking & Camping</a></li>
                                <li><a class="dropdown-item" href="#katalog-section">Meja & Kursi</a></li>
                                <li><a class="dropdown-item" href="#katalog-section">Jaket Midlayer</a></li>
                                <li><a class="dropdown-item" href="#katalog-section">Lampu & Senter Kepala</a></li>
                            </ul>
                        </li>
                        <li class="nav-item"><a class="nav-link" href="#katalog-section">Panduan Sewa</a></li>
                        <li class="nav-item"><a class="nav-link" href="#katalog-section">Hubungi Kami</a></li>
                    </ul>
                </div>

                <div class="d-flex align-items-center gap-4">
                    <a href="/admin" class="btn-masuk"><i class="fa-regular fa-user me-1"></i> Dashboard</a>
                    <a href="{{ url('/cart') }}" class="text-decoration-none">
                        <div class="cart-box">
                            <i class="fa-solid fa-basket-shopping"></i>
                            <span class="cart-badge">{{ count((array) session('cart')) }}</span>
                        </div>
                    </a>
                </div>
            </div>
        </nav>
    </div>

    <section class="hero-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 text-start animated-hero">
                    <div class="hero-sub mb-2">Eksplorasi Alam Bebas Tanpa Batas</div>
                    <h1 class="hero-title mb-4">Sewa Perlengkapan Outdoor<br>Premium & Terpercaya</h1>
                    
                    <div class="d-flex flex-wrap gap-3 mt-2">
                        <div class="checklist-item"><i class="fa-solid fa-shield-halved"></i> Alat Higienis & Steril</div>
                        <div class="checklist-item"><i class="fa-solid fa-bolt"></i> Transaksi Praktis Cepat</div>
                        <div class="checklist-item"><i class="fa-solid fa-tags"></i> Harga Kompetitif</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="container">
        <div class="floating-search-bar">
            <div class="row align-items-center g-3">
                <div class="col-md-3 search-divider">
                    <div class="input-label">Destinasi Gunung</div>
                    <input type="text" class="search-input-text" placeholder="Contoh: Merbabu, Gede, Prau">
                </div>
                <div class="col-md-2 search-divider">
                    <div class="input-label">Durasi Trip</div>
                    <select class="search-input-text">
                        <option>2 Hari 1 Malam</option>
                        <option>3 Hari 2 Malam</option>
                        <option>4 Hari 3 Malam</option>
                    </select>
                </div>
                <div class="col-md-3 search-divider">
                    <div class="input-label">Tanggal Mulai Muncak</div>
                    <div class="fw-bold text-dark small mt-1"><i class="fa-regular fa-calendar text-muted me-2"></i>Kam, 28 Mei 2026</div>
                </div>
                <div class="col-md-2 search-divider">
                    <div class="input-label">Kategori Gear</div>
                    <input type="text" class="search-input-text" placeholder="Tenda, carrier, dll...">
                </div>
                <div class="col-md-2">
                    <button class="btn-foresta-search d-flex align-items-center justify-content-center gap-2">
                        <i class="fa-solid fa-circle-check"></i> Cek Kuota
                    </button>
                </div>
            </div>
        </div>
    </section>

    <section class="brand-section">
        <div class="container">
            <h3 class="brand-title text-start mb-1">Brand Resmi</h3>
            <p class="text-muted text-start mb-4">Menyediakan deretan produsen alat muncak dengan standar mutu ekspedisi internasional.</p>
            
            <div class="marquee-wrapper">
                <div class="marquee-content">
                    <div class="brand-badge-custom"><img src="{{ asset('brands/eiger.jpeg') }}" alt="Eiger Logo"></div>
                    <div class="brand-badge-custom"><img src="{{ asset('brands/rei.jpeg') }}" alt="Rei Logo"></div>
                    <div class="brand-badge-custom"><img src="{{ asset('brands/naturehike.jpeg') }}" alt="Naturehike Logo"></div>
                    <div class="brand-badge-custom"><img src="{{ asset('brands/wildshell.jpeg') }}" alt="Wildshell Logo"></div>
                    <div class="brand-badge-custom"><img src="{{ asset('brands/speeds.jpeg') }}" alt="Speeds Logo"></div>
                    <div class="brand-badge-custom"><img src="{{ asset('brands/tenwas.jpeg') }}" alt="Tenwas Logo"></div>

                    <div class="brand-badge-custom"><img src="{{ asset('brands/eiger.jpeg') }}" alt="Eiger Logo"></div>
                    <div class="brand-badge-custom"><img src="{{ asset('brands/rei.jpeg') }}" alt="Rei Logo"></div>
                    <div class="brand-badge-custom"><img src="{{ asset('brands/naturehike.jpeg') }}" alt="Naturehike Logo"></div>
                    <div class="brand-badge-custom"><img src="{{ asset('brands/wildshell.jpeg') }}" alt="Wildshell Logo"></div>
                    <div class="brand-badge-custom"><img src="{{ asset('brands/speeds.jpeg') }}" alt="Speeds Logo"></div>
                    <div class="brand-badge-custom"><img src="{{ asset('brands/tenwas.jpeg') }}" alt="Tenwas Logo"></div>
                </div>
            </div>
        </div>
    </section>

    <main class="container my-5" id="katalog-section">
        <div class="section-header-flex">
            <div class="text-start">
                <h3 class="fw-bold text-dark mb-1">Pilihan Terbaik Minggu Ini!</h3>
                <p class="text-muted mb-0">Gear pilihan pendaki, siap temani petualanganmu di alam bebas.</p>
            </div>
            <div>
                <a href="#katalog-section" class="btn-view-more">Lihat Lainnya <i class="fa-solid fa-arrow-right ms-1"></i></a>
            </div>
        </div>
        
        <div class="row g-4">
            @foreach($products as $item)
            <div class="col-12 col-md-6 col-lg-4">
                <div class="card product-card h-100 d-flex flex-column">
                    <div class="product-img-box">
                        @if(isset($item->gambar) && $item->gambar && file_exists(public_path('uploads/' . $item->gambar)))
                            <img src="{{ asset('uploads/' . $item->gambar) }}" alt="{{ $item->nama_alat }}" style="width: 100%; height: 100%; object-fit: cover;">
                        @else
                            <img src="{{ asset('images/default_mountain.jpg') }}" alt="Default" style="width: 100%; height: 100%; object-fit: cover;">
                        @endif
                    </div>
                    
                    <div class="card-body p-4 d-flex flex-column flex-grow-1">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="badge bg-dark-subtle text-dark text-uppercase font-monospace" style="font-size: 0.75rem;">{{ $item->kategori ?? 'Gear' }}</span>
                            <span class="small text-muted"><i class="fa-solid fa-star text-warning me-1"></i>4.9</span>
                        </div>
                        <h5 class="fw-bold text-dark mb-2" style="font-size: 1.15rem; letter-spacing: -0.3px;">{{ $item->nama_alat }}</h5>
                        
                        <ul class="list-unstyled small text-muted mb-4 flex-grow-1" style="font-size: 0.85rem; line-height: 1.6;">
                            <li class="mb-1"><i class="fa-solid fa-circle-check text-success me-2"></i>Kondisi: Selesai Cuci Steril & Higienis</li>
                            <li class="mb-1"><i class="fa-solid fa-mountain text-secondary me-2"></i>Standar: Ekspedisi Internasional</li>
                            <li class="mb-1"><i class="fa-solid fa-compass text-secondary me-2"></i>Kelengkapan: Fullset Siap Muncak</li>
                        </ul>
                        
                        <div class="d-flex justify-content-between align-items-center mt-auto pt-3 border-top mb-3">
                            <div>
                                <span class="text-muted d-block small font-monospace" style="font-size: 0.65rem; letter-spacing: 0.5px;">TARIF / HARI</span>
                                <span class="fw-bold text-success fs-5">Rp {{ number_format($item->harga_sewa, 0, ',', '.') }}<span class="text-muted fw-normal" style="font-size: 0.75rem;">/hari</span></span>
                            </div>
                            <div class="text-end">
                                <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1.5" style="font-size: 0.8rem; border-radius: 8px;">
                                    <i class="fa-solid fa-boxes-stacked me-1"></i> Ready: {{ $item->stok }} Unit
                                </span>
                            </div>
                        </div>
                        
                        <a href="{{ route('add.to.cart', $item->id) }}" class="btn-order d-flex align-items-center justify-content-center gap-2">
                            <i class="fa-solid fa-basket-shopping"></i> Masukkan Keranjang
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </main>

    <footer class="text-center py-4 bg-white border-top">
        <p class="small text-muted mb-0">&copy; 2026 M.A OUTDOOR. Built Custom & Authentic.</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>