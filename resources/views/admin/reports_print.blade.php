<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Transaksi Penyewaan - Prasetya Rent Car</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #1e293b;
            background-color: #ffffff;
            font-size: 13px;
        }

        .report-header {
            border-bottom: 3px double #0f172a;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }

        .company-title {
            font-size: 22px;
            font-weight: 850;
            color: #e30613;
            letter-spacing: 0.5px;
            margin: 0;
            text-transform: uppercase;
        }

        .company-subtitle {
            font-size: 12px;
            color: #64748b;
            margin: 0;
        }

        .report-title {
            font-size: 16px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #0f172a;
            margin-bottom: 15px;
            text-decoration: underline;
        }

        .filter-info-box {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 12px 18px;
            margin-bottom: 20px;
        }

        .table-report {
            width: 100%;
            border-collapse: collapse;
        }

        .table-report th {
            background-color: #0f172a !important;
            color: #ffffff !important;
            font-size: 11px;
            text-transform: uppercase;
            padding: 10px 8px;
            border: 1px solid #0f172a;
            text-align: center;
        }

        .table-report td {
            padding: 8px;
            border: 1px solid #cbd5e1;
            vertical-align: middle;
            font-size: 12px;
        }

        .badge-status {
            font-size: 10px;
            padding: 4px 8px;
            border-radius: 4px;
            font-weight: 700;
            text-transform: uppercase;
        }

        .signature-section {
            margin-top: 50px;
            display: flex;
            justify-content: flex-end;
        }

        .signature-box {
            text-align: center;
            width: 220px;
        }

        @media print {
            .no-print {
                display: none !important;
            }
            body {
                padding: 0;
                background: #fff;
            }
            .table-report th {
                background-color: #0f172a !important;
                color: #ffffff !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
        }
    </style>
</head>
<body class="p-4">

    <!-- Print Control Bar (Non-Printable) -->
    <div class="no-print d-flex justify-content-between align-items-center mb-4 p-3 bg-light rounded-3 border">
        <div>
            <h6 class="mb-0 fw-bold"><i class="bi bi-printer-fill text-danger"></i> Pratinjau Cetak Laporan</h6>
            <small class="text-muted">Gunakan tombol di kanan untuk mencetak atau menyimpan dokumen sebagai PDF.</small>
        </div>
        <div class="d-flex gap-2">
            <button onclick="window.print()" class="btn btn-danger fw-bold rounded-pill px-4">
                <i class="bi bi-printer"></i> Cetak / Simpan PDF
            </button>
            <button onclick="window.close()" class="btn btn-outline-secondary fw-bold rounded-pill px-3">
                <i class="bi bi-x-lg"></i> Tutup
            </button>
        </div>
    </div>

    <!-- Kop Surat Laporan -->
    <div class="report-header d-flex justify-content-between align-items-center">
        <div>
            <h1 class="company-title"><i class="bi bi-car-front-fill"></i> PRASETYA RENT CAR</h1>
            <p class="company-subtitle">Layanan Rental Mobil Terpercaya & Terjangkau</p>
            <p class="company-subtitle">Jl. Simpang 5, Pd. Petir, Kec. Bojongsari, Kota Depok, Jawa Barat 16517 • Telp: +62 812-1309-2043 • Email: info@prasetyarentcar.com</p>
        </div>
        <div class="text-end">
            <span class="badge bg-dark fs-7 px-3 py-2">DOKUMEN RESMI</span>
            <p class="small text-muted mb-0 mt-1">Dicetak: {{ date('d F Y H:i') }} WIB</p>
        </div>
    </div>

    <div class="text-center">
        <h2 class="report-title">LAPORAN TRANSAKSI PENYEWAAN ARMADA</h2>
    </div>

    <!-- Parameter Filter & Sorting Information -->
    <div class="filter-info-box">
        <div class="row g-2 small">
            <div class="col-6">
                <strong>Periode Filter:</strong> 
                {{ $startDate ? \Carbon\Carbon::parse($startDate)->format('d M Y') : 'Awal Transaksi' }} 
                s/d 
                {{ $endDate ? \Carbon\Carbon::parse($endDate)->format('d M Y') : 'Hari Ini' }}
            </div>
            <div class="col-6 text-end">
                <strong>Pengurutan Data:</strong> 
                @if($sortBy == 'created_at') Tanggal Transaksi
                @elseif($sortBy == 'total_price') Total Harga
                @elseif($sortBy == 'start_date') Tanggal Sewa
                @else ID Transaksi @endif
                ({{ strtoupper($sortOrder) }})
            </div>
            <div class="col-6">
                <strong>Filter Status Booking:</strong> {{ $status ? strtoupper($status) : 'Semua Status' }}
            </div>
            <div class="col-6 text-end">
                <strong>Filter Status Pembayaran:</strong> {{ $paymentStatus ? strtoupper($paymentStatus) : 'Semua Status' }}
            </div>
        </div>
    </div>

    <!-- Summary Box -->
    <div class="row mb-3 g-2">
        <div class="col-6">
            <div class="p-2 border rounded bg-light">
                <small class="text-muted d-block fw-bold text-uppercase">Total Transaksi Ditemukan</small>
                <span class="fs-5 fw-bold text-dark">{{ $filteredBookings->count() }} Data Transaksi</span>
            </div>
        </div>
        <div class="col-6">
            <div class="p-2 border rounded bg-light text-end">
                <small class="text-muted d-block fw-bold text-uppercase">Total Omset / Pendapatan (Lunas)</small>
                <span class="fs-5 fw-bold text-danger">Rp {{ number_format($filteredTotalRevenue, 0, ',', '.') }}</span>
            </div>
        </div>
    </div>

    <!-- Table Report -->
    <table class="table-report mb-4">
        <thead>
            <tr>
                <th style="width: 4%;">No</th>
                <th style="width: 14%;">Order ID / Tanggal</th>
                <th style="width: 18%;">Customer</th>
                <th style="width: 16%;">Mobil</th>
                <th style="width: 14%;">Driver</th>
                <th style="width: 14%;">Jadwal Sewa</th>
                <th style="width: 10%;">Total Biaya</th>
                <th style="width: 10%;">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($filteredBookings as $index => $booking)
                <tr>
                    <td class="text-center fw-bold">{{ $index + 1 }}</td>
                    <td>
                        <strong class="text-danger">BOOKING-#{{ $booking->id }}</strong><br>
                        @if($booking->order_id)
                            <small class="text-muted" style="font-size: 10px;">Midtrans: {{ Str::limit($booking->order_id, 20) }}</small><br>
                        @else
                            <small class="text-muted" style="font-size: 10px;">Transfer Manual</small><br>
                        @endif
                        <small class="text-muted">{{ $booking->created_at->format('d/m/Y H:i') }}</small>
                    </td>
                    <td>
                        <strong>{{ $booking->user->name }}</strong><br>
                        <small class="text-muted">{{ $booking->user->phone ?? '-' }}</small>
                    </td>
                    <td>
                        <strong>{{ $booking->car->name }}</strong><br>
                        <small class="text-muted">{{ $booking->car->brand }} ({{ $booking->car->plate_number }})</small>
                    </td>
                    <td>
                        @if($booking->driver)
                            <span class="text-primary fw-bold"><i class="bi bi-person-badge"></i> {{ $booking->driver->name }}</span>
                        @else
                            <span class="text-muted">Lepas Kunci</span>
                        @endif
                    </td>
                    <td>
                        <small>{{ $booking->start_date->format('d/m/Y') }} s/d {{ $booking->end_date->format('d/m/Y') }}</small><br>
                        <span class="badge bg-secondary" style="font-size: 9px;">{{ $booking->total_days }} Hari</span>
                    </td>
                    <td class="text-end fw-bold">
                        Rp {{ number_format($booking->total_price, 0, ',', '.') }}
                    </td>
                    <td class="text-center">
                        @if($booking->payment_status === 'paid')
                            <span class="badge bg-success badge-status mb-1">LUNAS</span><br>
                        @else
                            <span class="badge bg-warning text-dark badge-status mb-1">UNPAID</span><br>
                        @endif

                        @if($booking->status === 'completed')
                            <span class="badge bg-success badge-status">Completed</span>
                        @elseif($booking->status === 'ongoing')
                            <span class="badge bg-primary badge-status">Ongoing</span>
                        @elseif($booking->status === 'confirmed')
                            <span class="badge bg-info badge-status">Confirmed</span>
                        @elseif($booking->status === 'pending')
                            <span class="badge bg-warning text-dark badge-status">Pending</span>
                        @else
                            <span class="badge bg-danger badge-status">Cancelled</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center py-4 text-muted">
                        <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                        Tidak ada data transaksi yang sesuai dengan kriteria filter & pengurutan.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Signature Section -->
    <div class="signature-section">
        <div class="signature-box">
            <p class="mb-1">Depok, {{ date('d F Y') }}</p>
            <p class="fw-bold mb-5">Pengelola Prasetya Rent Car</p>
            <br>
            <p class="fw-bold text-decoration-underline mb-0">{{ Auth::user()->name }}</p>
            <small class="text-muted">Administrator</small>
        </div>
    </div>

</body>
</html>
