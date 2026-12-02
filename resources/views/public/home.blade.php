@extends('layouts.app')

@section('title', 'Beranda - Prasetya Rent Car')

@section('styles')
<style>
    /* ==========================================================================
       HERO SECTION
       ========================================================================== */
    .hero-section {
        background: linear-gradient(135deg, #0b1120 0%, #111827 50%, #1e293b 100%);
        position: relative;
        overflow: hidden;
        padding: 100px 0;
        color: #ffffff;
    }
    
    .hero-section::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: radial-gradient(circle at 80% 20%, rgba(227, 6, 19, 0.15) 0%, transparent 50%),
                    url('data:image/svg+xml,<svg width="60" height="60" xmlns="http://www.w3.org/2000/svg"><defs><pattern id="grid" width="30" height="30" patternUnits="userSpaceOnUse"><path d="M 30 0 L 0 0 0 30" fill="none" stroke="rgba(255,255,255,0.03)" stroke-width="1"/></pattern></defs><rect width="60" height="60" fill="url(%23grid)"/></svg>');
        opacity: 0.8;
    }
    
    .hero-content {
        position: relative;
        z-index: 2;
    }
    
    .hero-title {
        font-size: 3.5rem;
        font-weight: 850;
        line-height: 1.18;
        margin-bottom: 1.5rem;
        letter-spacing: -0.5px;
    }

    .hero-title .text-gradient-red {
        background: linear-gradient(135deg, #e30613 0%, #ff4b55 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }
    
    .hero-subtitle {
        font-size: 1.25rem;
        font-weight: 400;
        color: #94a3b8;
        line-height: 1.7;
        max-width: 580px;
    }
    
    .hero-car-icon {
        font-size: 18rem;
        opacity: 0.08;
        position: absolute;
        right: -30px;
        top: 50%;
        transform: translateY(-50%);
        color: #e30613;
        pointer-events: none;
    }

    .btn-hero-red {
        background: linear-gradient(135deg, #e30613 0%, #c40510 100%);
        color: #ffffff !important;
        border-radius: 12px;
        padding: 14px 28px;
        font-weight: 700;
        transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        display: inline-flex;
        align-items: center;
        gap: 8px;
        box-shadow: 0 8px 20px rgba(227, 6, 19, 0.35);
        text-decoration: none;
        border: none;
    }

    .btn-hero-red:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 25px rgba(227, 6, 19, 0.5);
    }

    .btn-hero-outline {
        border: 2px solid rgba(255, 255, 255, 0.25);
        color: #ffffff !important;
        border-radius: 12px;
        padding: 14px 28px;
        font-weight: 700;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        text-decoration: none;
        background: rgba(255, 255, 255, 0.05);
        backdrop-filter: blur(6px);
    }

    .btn-hero-outline:hover {
        background-color: #ffffff;
        color: #0f172a !important;
        border-color: #ffffff;
        transform: translateY(-3px);
    }

    /* ==========================================================================
       SECTION HEADERS
       ========================================================================== */
    .section-title {
        font-size: 2.3rem;
        font-weight: 850;
        color: #0f172a;
        position: relative;
        display: inline-block;
        margin-bottom: 0.8rem;
    }
    
    .section-title::after {
        content: '';
        position: absolute;
        bottom: -8px;
        left: 50%;
        transform: translateX(-50%);
        width: 50px;
        height: 4px;
        background: #e30613;
        border-radius: 4px;
    }

    .section-subtitle {
        color: #64748b;
        font-size: 1.05rem;
        max-width: 600px;
        margin: 0 auto;
    }

    /* ==========================================================================
       CAR DISPLAY CARD
       ========================================================================== */
    .car-display-card {
        background: #ffffff;
        border: 1px solid #f1f5f9;
        border-radius: 20px;
        padding: 22px;
        transition: all 0.35s cubic-bezier(0.16, 1, 0.3, 1);
        box-shadow: 0 8px 24px rgba(15, 23, 42, 0.04);
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        position: relative;
    }

    .car-display-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 40px rgba(15, 23, 42, 0.1);
        border-color: #e2e8f0;
    }

    .car-display-card .image-wrapper {
        width: 100%;
        height: 180px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 1.25rem;
        background: radial-gradient(circle, #f8fafc 0%, #f1f5f9 100%);
        border-radius: 16px;
        overflow: hidden;
        position: relative;
    }

    .car-display-card .image-wrapper img {
        max-width: 92%;
        max-height: 88%;
        object-fit: contain;
        filter: drop-shadow(0 10px 8px rgba(0, 0, 0, 0.12));
        transition: transform 0.4s ease;
    }

    .car-display-card:hover .image-wrapper img {
        transform: scale(1.06);
    }

    .car-name-title {
        font-weight: 800;
        font-size: 1.35rem;
        color: #0f172a;
    }

    .specs-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 12px 10px;
        margin-bottom: 1.4rem;
    }

    .spec-item-custom {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .spec-icon-box {
        width: 34px;
        height: 34px;
        border: 1.5px solid #fee2e2;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #e30613;
        font-size: 1rem;
        flex-shrink: 0;
        background-color: #fff5f5;
    }

    .spec-text-details {
        display: flex;
        flex-direction: column;
    }

    .spec-text-details .spec-label {
        font-size: 0.65rem;
        font-weight: 700;
        text-transform: uppercase;
        color: #94a3b8;
        letter-spacing: 0.5px;
        margin-bottom: 1px;
    }

    .spec-text-details .spec-value {
        font-size: 0.78rem;
        font-weight: 800;
        color: #1e293b;
        text-transform: uppercase;
    }

    .car-footer-action {
        border-top: 1px solid #f1f5f9;
        padding-top: 1.2rem;
        margin-top: auto;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
    }

    .car-price-info {
        display: flex;
        flex-direction: column;
    }

    .car-price-info .price-amount {
        font-size: 1.3rem;
        font-weight: 850;
        color: #e30613;
        line-height: 1.1;
    }

    .car-price-info .price-label {
        font-size: 0.75rem;
        color: #64748b;
        font-weight: 600;
    }

    .btn-details-custom {
        background-color: #0f172a;
        color: #ffffff;
        border: none;
        border-radius: 30px;
        padding: 9px 20px;
        font-weight: 700;
        font-size: 0.85rem;
        transition: all 0.25s ease;
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.15);
        display: inline-flex;
        align-items: center;
        gap: 6px;
        text-decoration: none;
    }

    .btn-details-custom:hover {
        background-color: #e30613;
        color: #ffffff;
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(227, 6, 19, 0.3);
    }

    /* ==========================================================================
       FEATURE HIGHLIGHT CARDS
       ========================================================================== */
    .feature-card {
        transition: all 0.35s cubic-bezier(0.16, 1, 0.3, 1);
        border: none;
        background: #ffffff;
        border-radius: 20px;
        padding: 2.2rem 1.8rem;
        box-shadow: 0 4px 20px rgba(15, 23, 42, 0.03);
        height: 100%;
        border: 1px solid #f1f5f9;
        text-align: center;
    }
    
    .feature-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 40px rgba(15, 23, 42, 0.08) !important;
        border-color: #e2e8f0;
    }
    
    .feature-icon {
        width: 70px;
        height: 70px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 18px;
        margin: 0 auto 1.5rem auto;
        font-size: 2rem;
    }

    /* ==========================================================================
       HOW IT WORKS (3-STEP GUIDE)
       ========================================================================== */
    .step-card {
        background: #ffffff;
        border-radius: 20px;
        padding: 2.2rem 1.5rem;
        border: 1px solid #f1f5f9;
        text-align: center;
        position: relative;
        height: 100%;
        transition: all 0.3s ease;
    }

    .step-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 15px 30px rgba(15, 23, 42, 0.06);
    }

    .step-number-badge {
        position: absolute;
        top: -15px;
        left: 50%;
        transform: translateX(-50%);
        width: 36px;
        height: 36px;
        background: #e30613;
        color: #ffffff;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
        font-size: 0.95rem;
        box-shadow: 0 4px 10px rgba(227, 6, 19, 0.3);
    }

    .step-icon {
        font-size: 2.5rem;
        color: #0f172a;
        margin-bottom: 1rem;
        margin-top: 0.5rem;
    }

    /* ==========================================================================
       CTA BANNER
       ========================================================================== */
    .cta-section {
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
        position: relative;
        overflow: hidden;
        color: #ffffff;
        border-radius: 24px;
        padding: 4rem 2rem;
        box-shadow: 0 20px 45px rgba(15, 23, 42, 0.15);
    }
    
    .cta-section::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -10%;
        width: 450px;
        height: 450px;
        background: radial-gradient(circle, rgba(227, 6, 19, 0.25) 0%, transparent 70%);
        border-radius: 50%;
    }

    /* Responsive adjustments */
    @media (max-width: 992px) {
        .hero-title {
            font-size: 2.6rem;
        }
    }

    @media (max-width: 768px) {
        .hero-title {
            font-size: 2.2rem;
        }
        .hero-section {
            padding: 70px 0;
        }
    }
</style>
@endsection

@section('content')
<!-- Hero Section -->
<section class="hero-section position-relative">
    <div class="container hero-content">
        <div class="row align-items-center">
            <div class="col-lg-7">
                <h1 class="hero-title">
                    Sewa Mobil <span class="text-gradient-red">Premium</span> & Terpercaya
                </h1>
                <p class="hero-subtitle mb-4">
                    Nikmati pengalaman berkendara mewah, nyaman, dan aman dengan armada terlengkap serta harga transparan dari Prasetya Rent Car.
                </p>
                <div class="d-flex gap-3 flex-wrap">
                    <a href="{{ route('cars.index') }}" class="btn-hero-red">
                        <i class="bi bi-car-front-fill"></i> Lihat Katalog Mobil
                    </a>
                    @guest
                        <a href="{{ route('register') }}" class="btn-hero-outline">
                            <i class="bi bi-person-plus-fill"></i> Daftar Gratis
                        </a>
                    @else
                        <a href="{{ route('customer.dashboard') }}" class="btn-hero-outline">
                            <i class="bi bi-speedometer2"></i> Dashboard Saya
                        </a>
                    @endguest
                </div>
            </div>
            <div class="col-lg-5 d-none d-lg-block text-center position-relative">
                <i class="bi bi-car-front-fill hero-car-icon"></i>
            </div>
        </div>
    </div>
</section>

<!-- Cars Section (Armada Mobil Unggulan) -->
<section class="py-5 bg-white">
    <div class="container py-3">
        <div class="text-center mb-5">
            <h2 class="section-title">Armada Mobil Unggulan</h2>
            <p class="section-subtitle mt-2">Jelajahi koleksi kendaraan terbaik kami dengan kondisi prima yang siap menemani setiap momen perjalanan Anda.</p>
        </div>

        @if($featuredCars->count() > 0)
            <div class="row g-4 mb-5">
                @foreach($featuredCars as $car)
                    <div class="col-lg-4 col-md-6">
                        <div class="card car-display-card">
                            <div class="position-relative">
                                <div class="image-wrapper">
                                    <img src="{{ $car->image_url }}" alt="{{ $car->name }}">
                                </div>
                                @if($car->status === 'rented')
                                    @php $rentedUntil = optional($car->activeBooking)->end_date; @endphp
                                    <span class="badge bg-warning text-dark" style="position: absolute; top: 12px; right: 12px; border-radius: 30px; padding: 6px 14px; font-weight: 700; font-size: 0.75rem; box-shadow: 0 4px 10px rgba(255,193,7,0.25);">
                                        {{ $rentedUntil ? 'Disewa s/d ' . $rentedUntil->format('d M Y') : 'Sedang Disewa' }}
                                    </span>
                                @else
                                    <span class="badge bg-success" style="position: absolute; top: 12px; right: 12px; border-radius: 30px; padding: 6px 14px; font-weight: 700; font-size: 0.75rem; box-shadow: 0 4px 10px rgba(40,167,69,0.2);">
                                        <i class="bi bi-check2-circle"></i> Tersedia
                                    </span>
                                @endif
                            </div>

                            <div class="mb-3">
                                <h4 class="car-name-title mb-1">{{ $car->name }}</h4>
                                <p class="text-muted small mb-3" style="font-weight: 600;">
                                    <i class="bi bi-tag-fill text-danger me-1"></i> {{ $car->brand }} • {{ $car->type }}
                                </p>
                                
                                <div class="specs-grid">
                                    <!-- TEMPAT DUDUK -->
                                    <div class="spec-item-custom">
                                        <div class="spec-icon-box">
                                            <i class="bi bi-people-fill"></i>
                                        </div>
                                        <div class="spec-text-details">
                                            <span class="spec-label">Penumpang</span>
                                            <span class="spec-value">{{ $car->seats }} Kursi</span>
                                        </div>
                                    </div>
                                    <!-- BAGASI -->
                                    <div class="spec-item-custom">
                                        <div class="spec-icon-box">
                                            <i class="bi bi-briefcase-fill"></i>
                                        </div>
                                        <div class="spec-text-details">
                                            <span class="spec-label">Bagasi</span>
                                            <span class="spec-value">{{ $car->luggage_capacity_label }}</span>
                                        </div>
                                    </div>
                                    <!-- TRANSMISI -->
                                    <div class="spec-item-custom">
                                        <div class="spec-icon-box">
                                            <i class="bi bi-gear-wide-connected"></i>
                                        </div>
                                        <div class="spec-text-details">
                                            <span class="spec-label">Transmisi</span>
                                            <span class="spec-value">{{ strtoupper($car->transmission ?? (in_array(strtolower($car->type), ['suv', 'mpv']) ? 'AUTOMATIC' : 'MANUAL/AUTO')) }}</span>
                                        </div>
                                    </div>
                                    <!-- BAHAN BAKAR -->
                                    <div class="spec-item-custom">
                                        <div class="spec-icon-box">
                                            <i class="bi bi-fuel-pump-fill"></i>
                                        </div>
                                        <div class="spec-text-details">
                                            <span class="spec-label">Bahan Bakar</span>
                                            <span class="spec-value">{{ strtoupper($car->fuel ?? (str_contains(strtolower($car->name), 'innova') ? 'DIESEL' : 'BENSIN')) }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="car-footer-action">
                                <div class="car-price-info">
                                    @if($car->price_per_day !== null)
                                        <span class="price-amount">Rp {{ number_format($car->price_per_day, 0, ',', '.') }}</span>
                                        <span class="price-label">/ Hari</span>
                                    @else
                                        <span class="price-amount">Tanya Admin</span>
                                    @endif
                                </div>
                                <a href="{{ route('cars.show', $car->id) }}" class="btn-details-custom">
                                    Lihat Detail <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="text-center">
                <a href="{{ route('cars.index') }}" class="btn btn-outline-danger rounded-pill px-5 py-3 fw-bold shadow-sm">
                    <i class="bi bi-grid-3x3-gap-fill me-1"></i> Lihat Semua Katalog Mobil
                </a>
            </div>
        @else
            <div class="alert alert-info text-center py-4 rounded-4" style="border: none; background-color: #f0f7ff; color: #0056b3;">
                <i class="bi bi-info-circle-fill fs-3 mb-2 d-block"></i>
                <span class="fw-semibold">Belum ada mobil yang tersedia saat ini.</span>
            </div>
        @endif
    </div>
</section>

<!-- Features Section (Mengapa Memilih Kami) -->
<section class="py-5" style="background-color: #f8fafc;">
    <div class="container py-4">
        <div class="text-center mb-5">
            <h2 class="section-title">Mengapa Memilih Kami?</h2>
            <p class="section-subtitle mt-2">Komitmen kami memberikan standar pelayanan terbaik untuk kenyamanan dan keamanan perjalanan Anda.</p>
        </div>
        <div class="row g-4">
            <div class="col-lg-4 col-md-6">
                <div class="card feature-card">
                    <div class="feature-icon" style="background-color: #f0f7ff; color: #0056b3;">
                        <i class="bi bi-shield-check"></i>
                    </div>
                    <h5 class="fw-bold mb-3 text-dark">Armada Bersih & Terawat</h5>
                    <p class="text-muted mb-0 small" style="line-height: 1.7;">
                        Seluruh armada mobil melalui servis rutin berkala dan selalu dibersihkan secara higienis sebelum diserahkan kepada pelanggan.
                    </p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="card feature-card">
                    <div class="feature-icon" style="background-color: #fff5f5; color: #e30613;">
                        <i class="bi bi-cash-coin"></i>
                    </div>
                    <h5 class="fw-bold mb-3 text-dark">Harga Transparan</h5>
                    <p class="text-muted mb-0 small" style="line-height: 1.7;">
                        Tarif sewa kompetitif dan transparan tanpa biaya tersembunyi, dengan berbagai pilihan promo hemat setiap bulannya.
                    </p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="card feature-card">
                    <div class="feature-icon" style="background-color: #f0fdf4; color: #15803d;">
                        <i class="bi bi-headset"></i>
                    </div>
                    <h5 class="fw-bold mb-3 text-dark">Layanan CS 24/7</h5>
                    <p class="text-muted mb-0 small" style="line-height: 1.7;">
                        Tim customer service dan bantuan darurat jalanan siap melayani serta membantu kebutuhan Anda kapan saja.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- How It Works (Cara Pemesanan) -->
<section class="py-5 bg-white">
    <div class="container py-4">
        <div class="text-center mb-5">
            <h2 class="section-title">Cara Pemesanan</h2>
            <p class="section-subtitle mt-2">Hanya butuh 3 langkah mudah untuk menyewa mobil impian Anda di Prasetya Rent Car.</p>
        </div>

        <div class="row g-4 position-relative">
            <div class="col-lg-4 col-md-6">
                <div class="step-card">
                    <div class="step-number-badge">1</div>
                    <div class="step-icon">
                        <i class="bi bi-car-front-fill text-danger"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Pilih Mobil</h5>
                    <p class="text-muted small mb-0" style="line-height: 1.6;">
                        Telusuri katalog armada kami dan tentukan mobil yang paling pas dengan kebutuhan dan kapasitas rombongan Anda.
                    </p>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="step-card">
                    <div class="step-number-badge">2</div>
                    <div class="step-icon">
                        <i class="bi bi-calendar-range-fill text-danger"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Atur Jadwal & Lokasi</h5>
                    <p class="text-muted small mb-0" style="line-height: 1.6;">
                        Tentukan tanggal mulai dan selesai sewa, lokasi penjemputan, serta opsi supir (lepas kunci / dengan pengemudi).
                    </p>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="step-card">
                    <div class="step-number-badge">3</div>
                    <div class="step-icon">
                        <i class="bi bi-shield-lock-fill text-danger"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Konfirmasi & Nikmati Perjalanan</h5>
                    <p class="text-muted small mb-0" style="line-height: 1.6;">
                        Lakukan pembayaran secara aman melalui transfer bank, dan kendaraan siap dikendarai dengan nyaman.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-5" style="background-color: #f8fafc;">
    <div class="container py-2">
        <div class="cta-section text-center position-relative">
            <div class="position-relative" style="z-index: 2;">
                <h2 class="fw-bold mb-3 text-white" style="font-size: 2.4rem;">Siap Memulai Perjalanan Anda?</h2>
                <p class="mb-4 text-white-50" style="font-size: 1.15rem; max-width: 600px; margin: 0 auto;">
                    Bergabunglah dengan ratusan pelanggan yang puas menggunakan layanan Prasetya Rent Car.
                </p>
                @guest
                    <div class="d-flex justify-content-center gap-3 flex-wrap">
                        <a href="{{ route('register') }}" class="btn-hero-red">
                            <i class="bi bi-person-plus-fill"></i> Daftar Sekarang
                        </a>
                        <a href="{{ route('cars.index') }}" class="btn-hero-outline">
                            <i class="bi bi-car-front-fill"></i> Lihat Katalog
                        </a>
                    </div>
                @else
                    <a href="{{ route('customer.bookings.create') }}" class="btn-hero-red">
                        <i class="bi bi-calendar-check-fill"></i> Mulai Booking Sekarang
                    </a>
                @endguest
            </div>
        </div>
    </div>
</section>
@endsection
