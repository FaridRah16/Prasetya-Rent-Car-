@extends('layouts.admin')

@section('title', 'Laporan & Analitik - Admin')
@section('page-title', 'Laporan Transaksi & Analitik')

@section('styles')
<style>
    /* Styling Rapi untuk Stat Cards */
    .stat-card-custom {
        border-radius: 16px;
        padding: 1.5rem;
        color: #ffffff;
        position: relative;
        overflow: hidden;
        border: none;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.04);
        transition: all 0.3s ease;
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    
    .stat-card-custom:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 25px rgba(0, 0, 0, 0.08);
    }
    
    .stat-card-custom .stat-number {
        font-size: 1.8rem;
        font-weight: 850;
        line-height: 1.2;
        margin-bottom: 0.3rem;
        word-break: break-word;
    }
    
    .stat-card-custom .stat-label {
        font-size: 0.78rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        opacity: 0.9;
        margin: 0;
    }
    
    .stat-card-custom .stat-icon {
        font-size: 3rem;
        opacity: 0.2;
        position: absolute;
        right: 15px;
        top: 50%;
        transform: translateY(-50%);
        pointer-events: none;
    }
    
    .bg-gradient-blue {
        background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);
    }
    
    .bg-gradient-green {
        background: linear-gradient(135deg, #064e3b 0%, #10b981 100%);
    }
    
    .bg-gradient-orange {
        background: linear-gradient(135deg, #78350f 0%, #f59e0b 100%);
    }
    
    .bg-gradient-red {
        background: linear-gradient(135deg, #7f1d1d 0%, #ef4444 100%);
    }

    /* Filter Form Styling */
    .filter-card {
        background: #ffffff;
        border-radius: 16px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 4px 15px rgba(0,0,0,0.02);
    }

    .form-control-custom, .form-select-custom {
        border-radius: 10px;
        border: 1px solid #cbd5e1;
        padding: 9px 14px;
        font-size: 0.88rem;
        font-weight: 500;
    }

    .form-control-custom:focus, .form-select-custom:focus {
        border-color: #e30613;
        box-shadow: 0 0 0 3px rgba(227, 6, 19, 0.1);
    }
</style>
@endsection

@section('content')

<!-- 1. Row Summary Stat Cards (Diperbaiki Rapi & Simetris) -->
<div class="row g-3 mb-4">
    <div class="col-xl-3 col-md-6">
        <div class="stat-card-custom bg-gradient-blue">
            <div>
                <p class="stat-label">Total Pemesanan</p>
                <div class="stat-number">{{ $totalBookings }}</div>
            </div>
            <i class="bi bi-calendar-check stat-icon"></i>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="stat-card-custom bg-gradient-green">
            <div>
                <p class="stat-label">Booking Selesai</p>
                <div class="stat-number">{{ $completedBookings }}</div>
            </div>
            <i class="bi bi-check-circle stat-icon"></i>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="stat-card-custom bg-gradient-orange">
            <div>
                <p class="stat-label">Total Revenue Lunas</p>
                <div class="stat-number">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
            </div>
            <i class="bi bi-cash-stack stat-icon"></i>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="stat-card-custom bg-gradient-red">
            <div>
                <p class="stat-label">Revenue Bulan Ini</p>
                <div class="stat-number">Rp {{ number_format($monthRevenue, 0, ',', '.') }}</div>
            </div>
            <i class="bi bi-graph-up-arrow stat-icon"></i>
        </div>
    </div>
</div>

<!-- 2. Section Filter & Sorting & Cetak Laporan (Fitur Baru) -->
<div class="card filter-card mb-4">
    <div class="card-header bg-white border-bottom-0 pt-4 px-4 pb-0 d-flex justify-content-between align-items-center flex-wrap gap-2">
        <h5 class="mb-0 text-dark fw-bold">
            <i class="bi bi-sliders text-danger me-1"></i> Filter & Pengurutan Cetak Laporan
        </h5>
        @if(request()->anyFilled(['start_date', 'end_date', 'status', 'payment_status', 'sort_by', 'sort_order']))
            <span class="badge bg-danger">Filter Aktif</span>
        @endif
    </div>
    <div class="card-body p-4">
        <form method="GET" action="{{ route('admin.reports') }}">
            <div class="row g-3">
                <div class="col-md-3">
                    <label class="form-label text-muted small fw-bold text-uppercase">Tanggal Mulai</label>
                    <input type="date" 
                           class="form-control form-control-custom" 
                           name="start_date" 
                           value="{{ request('start_date', $startDate) }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label text-muted small fw-bold text-uppercase">Tanggal Selesai</label>
                    <input type="date" 
                           class="form-control form-control-custom" 
                           name="end_date" 
                           value="{{ request('end_date', $endDate) }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label text-muted small fw-bold text-uppercase">Status Booking</label>
                    <select class="form-select form-select-custom" name="status">
                        <option value="">Semua Status Booking</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending (Menunggu)</option>
                        <option value="confirmed" {{ request('status') == 'confirmed' ? 'selected' : '' }}>Confirmed (Dikonfirmasi)</option>
                        <option value="ongoing" {{ request('status') == 'ongoing' ? 'selected' : '' }}>Ongoing (Sedang Disewa)</option>
                        <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed (Selesai)</option>
                        <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled (Dibatalkan)</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label text-muted small fw-bold text-uppercase">Status Pembayaran</label>
                    <select class="form-select form-select-custom" name="payment_status">
                        <option value="">Semua Status Bayar</option>
                        <option value="paid" {{ request('payment_status') == 'paid' ? 'selected' : '' }}>Paid (Lunas)</option>
                        <option value="unpaid" {{ request('payment_status') == 'unpaid' ? 'selected' : '' }}>Unpaid (Belum Lunas)</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label text-muted small fw-bold text-uppercase">Urutkan Berdasarkan</label>
                    <select class="form-select form-select-custom" name="sort_by">
                        <option value="created_at" {{ request('sort_by', $sortBy) == 'created_at' ? 'selected' : '' }}>Tanggal Transaksi</option>
                        <option value="total_price" {{ request('sort_by') == 'total_price' ? 'selected' : '' }}>Total Harga / Revenue</option>
                        <option value="start_date" {{ request('sort_by') == 'start_date' ? 'selected' : '' }}>Tanggal Mulai Sewa</option>
                        <option value="id" {{ request('sort_by') == 'id' ? 'selected' : '' }}>ID Booking</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label text-muted small fw-bold text-uppercase">Arah Urutan (Sorting)</label>
                    <select class="form-select form-select-custom" name="sort_order">
                        <option value="desc" {{ request('sort_order', $sortOrder) == 'desc' ? 'selected' : '' }}>Terbaru / Tertinggi (DESC)</option>
                        <option value="asc" {{ request('sort_order') == 'asc' ? 'selected' : '' }}>Terlama / Terendah (ASC)</option>
                    </select>
                </div>
                <div class="col-md-6 d-flex align-items-end gap-2">
                    <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold">
                        <i class="bi bi-funnel-fill me-1"></i> Terapkan Filter & Sorting
                    </button>
                    @if(request()->anyFilled(['start_date', 'end_date', 'status', 'payment_status', 'sort_by', 'sort_order']))
                        <a href="{{ route('admin.reports') }}" class="btn btn-outline-secondary rounded-pill px-3 fw-bold">
                            <i class="bi bi-arrow-counterclockwise"></i> Reset
                        </a>
                    @endif
                    
                    <!-- Tombol Cetak Laporan (Membuka Print Preview Halaman Cetak) -->
                    <a href="{{ route('admin.reports', array_merge(request()->all(), ['print' => 1])) }}" 
                       target="_blank" 
                       class="btn btn-danger rounded-pill px-4 fw-bold ms-auto">
                        <i class="bi bi-printer-fill me-1"></i> Cetak Laporan
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- 3. Tabel Data Transaksi Ter-filter & Ter-sortir -->
<div class="card mb-4">
    <div class="card-header bg-white pt-4 px-4 pb-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 text-dark fw-bold">
            <i class="bi bi-table text-danger me-1"></i> Data Transaksi Ter-filter & Ter-sortir
        </h5>
        <span class="text-muted small">
            Ditemukan: <strong>{{ $filteredBookings->count() }}</strong> Data | 
            Total Omset Lunas: <strong class="text-danger">Rp {{ number_format($filteredTotalRevenue, 0, ',', '.') }}</strong>
        </span>
    </div>
    <div class="card-body px-4 pb-4">
        @if($filteredBookings->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Order ID / Waktu</th>
                            <th>Customer</th>
                            <th>Mobil</th>
                            <th>Driver</th>
                            <th>Jadwal Sewa</th>
                            <th class="text-end">Total Harga</th>
                            <th class="text-center">Status Bayar</th>
                            <th class="text-center">Status Booking</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($filteredBookings as $index => $booking)
                            <tr>
                                <td class="fw-bold">{{ $index + 1 }}</td>
                                <td>
                                    @if($booking->order_id)
                                        <strong class="text-danger">BOOKING-#{{ $booking->id }}</strong><br>
                                        <small class="text-muted" style="font-size: 0.72rem;" title="{{ $booking->order_id }}">
                                            <i class="bi bi-credit-card-2-front"></i> Midtrans: {{ Str::limit($booking->order_id, 18) }}
                                        </small>
                                    @else
                                        <strong class="text-danger">BOOKING-#{{ $booking->id }}</strong><br>
                                        <small class="text-muted" style="font-size: 0.72rem;"><i class="bi bi-wallet2"></i> Manual / Tunai</small>
                                    @endif
                                    <br>
                                    <small class="text-muted"><i class="bi bi-clock"></i> {{ $booking->created_at->format('d M Y H:i') }}</small>
                                </td>
                                <td>
                                    <strong>{{ $booking->user->name }}</strong><br>
                                    <small class="text-muted">{{ $booking->user->email }}</small>
                                </td>
                                <td>
                                    <strong>{{ $booking->car->name }}</strong><br>
                                    <small class="text-muted">{{ $booking->car->brand }} • {{ $booking->car->plate_number }}</small>
                                </td>
                                <td>
                                    @if($booking->driver)
                                        <span class="badge bg-info text-dark"><i class="bi bi-person-badge"></i> {{ $booking->driver->name }}</span>
                                    @else
                                        <span class="badge bg-secondary">Lepas Kunci</span>
                                    @endif
                                </td>
                                <td>
                                    <small class="fw-bold">{{ $booking->start_date->format('d M Y') }} s/d {{ $booking->end_date->format('d M Y') }}</small><br>
                                    <small class="text-muted">({{ $booking->total_days }} Hari)</small>
                                </td>
                                <td class="text-end fw-bold text-dark">
                                    Rp {{ number_format($booking->total_price, 0, ',', '.') }}
                                </td>
                                <td class="text-center">
                                    @if($booking->payment_status === 'paid')
                                        <span class="badge bg-success"><i class="bi bi-check-circle-fill"></i> Paid</span>
                                    @else
                                        <span class="badge bg-warning text-dark"><i class="bi bi-clock-history"></i> Unpaid</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if($booking->status === 'completed')
                                        <span class="badge bg-success">Completed</span>
                                    @elseif($booking->status === 'ongoing')
                                        <span class="badge bg-primary">Ongoing</span>
                                    @elseif($booking->status === 'confirmed')
                                        <span class="badge bg-info">Confirmed</span>
                                    @elseif($booking->status === 'pending')
                                        <span class="badge bg-warning text-dark">Pending</span>
                                    @else
                                        <span class="badge bg-danger">Cancelled</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="text-center py-5">
                <i class="bi bi-inbox text-muted fs-1 mb-3 d-block"></i>
                <h6 class="fw-bold text-dark">Tidak ada data transaksi yang ditemukan</h6>
                <p class="text-muted small">Coba ubah kriteria filter rentang tanggal atau status transaksi Anda.</p>
            </div>
        @endif
    </div>
</div>

<div class="row g-4">
    <!-- 4. Monthly Stats Table -->
    <div class="col-lg-8">
        <div class="card h-100">
            <div class="card-header bg-white pt-4 px-4 pb-3">
                <h5 class="mb-0 text-dark fw-bold">
                    <i class="bi bi-bar-chart-fill text-danger me-1"></i> Statistik Bulanan (6 Bulan Terakhir)
                </h5>
            </div>
            <div class="card-body px-4 pb-4">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Bulan</th>
                                <th class="text-center">Jumlah Booking</th>
                                <th class="text-end">Total Revenue</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($monthlyStats as $stat)
                                <tr>
                                    <td class="fw-bold">{{ $stat['month'] }}</td>
                                    <td class="text-center">
                                        <span class="badge bg-primary rounded-pill px-3">{{ $stat['bookings'] }}</span>
                                    </td>
                                    <td class="text-end fw-bold">Rp {{ number_format($stat['revenue'], 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="table-light fw-bold">
                            <tr>
                                <td>Total (6 Bulan)</td>
                                <td class="text-center">{{ collect($monthlyStats)->sum('bookings') }}</td>
                                <td class="text-end text-danger">Rp {{ number_format(collect($monthlyStats)->sum('revenue'), 0, ',', '.') }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- 5. Right Side Cards Breakdown -->
    <div class="col-lg-4">
        <!-- Booking Status Breakdown -->
        <div class="card mb-4">
            <div class="card-header bg-white pt-4 px-4 pb-3">
                <h5 class="mb-0 text-dark fw-bold">
                    <i class="bi bi-pie-chart-fill text-danger me-1"></i> Breakdown Status Booking
                </h5>
            </div>
            <div class="card-body px-4 pb-3">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span><i class="bi bi-clock-history text-warning me-2 fs-6"></i> Pending</span>
                    <span class="badge bg-light text-dark fw-bold fs-7">{{ $pendingBookings }}</span>
                </div>
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span><i class="bi bi-check-circle-fill text-info me-2 fs-6"></i> Confirmed</span>
                    <span class="badge bg-light text-dark fw-bold fs-7">{{ $confirmedBookings }}</span>
                </div>
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span><i class="bi bi-car-front-fill text-primary me-2 fs-6"></i> Ongoing</span>
                    <span class="badge bg-light text-dark fw-bold fs-7">{{ $ongoingBookings }}</span>
                </div>
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span><i class="bi bi-check-all text-success me-2 fs-6"></i> Completed</span>
                    <span class="badge bg-light text-dark fw-bold fs-7">{{ $completedBookings }}</span>
                </div>
                <div class="d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-x-circle-fill text-danger me-2 fs-6"></i> Cancelled</span>
                    <span class="badge bg-light text-dark fw-bold fs-7">{{ $cancelledBookings }}</span>
                </div>
            </div>
        </div>

        <!-- Resource Summary -->
        <div class="card">
            <div class="card-header bg-white pt-4 px-4 pb-3">
                <h5 class="mb-0 text-dark fw-bold">
                    <i class="bi bi-diagram-3-fill text-danger me-1"></i> Ringkasan Resource
                </h5>
            </div>
            <div class="card-body px-4 pb-3">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span><i class="bi bi-car-front text-primary me-2 fs-6"></i> Total Armada Mobil</span>
                    <span class="fw-bold">{{ $totalCars }} Unit</span>
                </div>
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span><i class="bi bi-people text-info me-2 fs-6"></i> Total Akun Customer</span>
                    <span class="fw-bold">{{ $totalCustomers }} User</span>
                </div>
                <div class="d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-person-badge text-success me-2 fs-6"></i> Total Driver Aktif</span>
                    <span class="fw-bold">{{ $totalDrivers }} Driver</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- 6. Top Cars Popularity -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-white pt-4 px-4 pb-3">
                <h5 class="mb-0 text-dark fw-bold">
                    <i class="bi bi-trophy-fill text-warning me-1"></i> Mobil Paling Populer (Berdasarkan Jumlah Rental)
                </h5>
            </div>
            <div class="card-body px-4 pb-4">
                @if($topCars->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th># Peringkat</th>
                                    <th>Nama Mobil</th>
                                    <th>Brand Merek</th>
                                    <th>Tipe Unit</th>
                                    <th class="text-center">Total Pemesanan</th>
                                    <th class="text-end">Tarif Sewa/Hari</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($topCars as $index => $car)
                                    <tr>
                                        <td class="fw-bold text-danger">#{{ $index + 1 }}</td>
                                        <td class="fw-bold text-dark">{{ $car->name }}</td>
                                        <td>{{ $car->brand }}</td>
                                        <td>{{ $car->type }}</td>
                                        <td class="text-center">
                                            <span class="badge bg-primary px-3">{{ $car->bookings_count }} Transaksi</span>
                                        </td>
                                        <td class="text-end fw-bold">{{ $car->price_per_day !== null ? 'Rp ' . number_format($car->price_per_day, 0, ',', '.') : 'Tanya Admin' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-muted text-center mb-0 py-3">Belum ada data booking</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
