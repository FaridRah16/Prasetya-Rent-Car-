# 3.3.3 Sequence Diagram

Sequence Diagram menggambarkan urutan pertukaran pesan (*message flow*) secara kronologis antar komponen sistem (Aktor, Browser, Route, Request Validation, Controller, Model, Database, Storage, dan Midtrans Gateway) untuk setiap Use Case berdasarkan *source code* Laravel aplikasi **Prasetya Rent Car**.

---

## 3.3.3.1 Sequence Diagram: Login

```mermaid
sequenceDiagram
    autonumber
    actor User as Aktor (Guest/User)
    participant B as Browser
    participant R as Route (web.php)
    participant C as AuthController
    participant Auth as Authentication (Auth Facade)
    participant M as Model User
    participant DB as Database

    User->>B: Input Email & Password
    B->>R: POST /login (Credentials)
    R->>C: login(Request $request)
    activate C
    C->>C: Validate Email & Password
    C->>Auth: Auth::attempt(credentials, remember)
    activate Auth
    Auth->>M: User::where('email', $email)->first()
    activate M
    M->>DB: SELECT * FROM users WHERE email = ?
    DB-->>M: Record Data User & Password Hash
    deactivate M
    
    alt Credentials Valid
        Auth-->>C: true (Authenticated)
        C->>B: $request->session()->regenerate()
        C->>Auth: Auth::user()->role
        Auth-->>C: role ('admin' / 'driver' / 'customer')
        
        alt role == 'admin'
            C-->>B: Redirect route('admin.dashboard')
        else role == 'driver'
            C-->>B: Redirect route('driver.dashboard')
        else role == 'customer'
            C-->>B: Redirect route('customer.dashboard')
        end
    else Credentials Invalid
        Auth-->>C: false
        C-->>B: Throw ValidationException ('Email atau password salah')
    end
    deactivate Auth
    deactivate C
```

### Penjelasan Akademis:
- **Tujuan**: Menggambarkan proses verifikasi kredensial pengguna dan pembuatan sesi login.
- **Participant**: User, Browser, Route, AuthController, Authentication Facade, Model User, dan Database.
- **Kondisi Awal**: Pengguna mengirimkan formulir login.
- **Alur Pesan**: Controller memvalidasi input, memanggil `Auth::attempt()`, mencocokkan hash password di database, meregenerasi sesi, dan melakukan pengarahan berdasarkan *role*.
- **Kondisi Akhir**: Sesi terdaftar dan pengguna masuk ke dashboard role terkait.

---

## 3.3.3.2 Sequence Diagram: Registrasi Akun

```mermaid
sequenceDiagram
    autonumber
    actor Guest as Aktor (Guest)
    participant B as Browser
    participant R as Route (web.php)
    participant V as Request Validation
    participant C as AuthController
    participant M as Model User
    participant DB as Database

    Guest->>B: Input Data Diri pada Form Registrasi
    B->>R: POST /register
    R->>V: Validate Register Request
    activate V
    alt Validasi Gagal
        V-->>B: Redirect Back with Validation Errors
    else Validasi Lolos
        V->>C: register(Request $request)
        deactivate V
        activate C
        C->>C: Hash Password (Hash::make)
        C->>M: User::create(userData)
        activate M
        M->>DB: INSERT INTO users (name, email, password, role, ...)
        DB-->>M: Success & Inserted ID
        deactivate M
        C->>C: Auth::login($user) & Session Regenerate
        C-->>B: Redirect route('customer.dashboard') + Alert Sukses
        deactivate C
    end
```

### Penjelasan Akademis:
- **Tujuan**: Menggambarkan pendaftaran pengguna baru dan pembuatan akun di database.
- **Participant**: Guest, Browser, Route, Request Validation, AuthController, Model User, dan Database.
- **Alur Pesan**: Data registrasi divalidasi oleh Request Validation. Jika valid, controller mengenkripsi password, menyimpan ke tabel `users`, dan mengautentikasi pengguna secara otomatis.

---

## 3.3.3.3 Sequence Diagram: Landing Page

```mermaid
sequenceDiagram
    autonumber
    actor User as Aktor (Guest/Customer)
    participant B as Browser
    participant R as Route (web.php)
    participant C as Public\CarController
    participant M as Model Car
    participant DB as Database

    User->>B: Akses Katalog Mobil / Filter
    B->>R: GET /cars?brand=Toyota&type=SUV
    R->>C: index(Request $request)
    activate C
    C->>M: Car::query()->whereFilters()->paginate()
    activate M
    M->>DB: SELECT * FROM cars WHERE brand='Toyota' AND type='SUV'
    DB-->>M: Collection Data Mobil
    deactivate M
    C-->>B: Render View public.cars.index
    deactivate C
```

### Penjelasan Akademis:
- **Tujuan**: Menampilkan halaman eksplorasi armada mobil publik.
- **Participant**: User, Browser, Route, Public\CarController, Model Car, dan Database.
- **Alur Pesan**: Controller menerjemahkan parameter URL filter dan mengeksekusi kueri filter pada Model Car.

---

## 3.3.3.4 Sequence Diagram: Buat Booking

```mermaid
sequenceDiagram
    autonumber
    actor Customer as Aktor (Customer)
    participant B as Browser
    participant R as Route (web.php)
    participant V as Request Validation
    participant C as Customer\BookingController
    participant DB as Database (Transaction)
    participant MC as Model Car
    participant MB as Model Booking

    Customer->>B: Input Form Booking (Tanggal, Jam, Driver)
    B->>R: POST /customer/bookings
    R->>C: store(Request $request)
    activate C
    C->>C: Auth::user()->isVerified()
    alt Unverified User
        C-->>B: Redirect route('customer.profile.edit') + Alert Warning
    else Verified User
        C->>V: Validate Booking Inputs & Dates
        activate V
        V-->>C: Validation Passed
        deactivate V
        C->>DB: DB::beginTransaction()
        activate DB
        C->>MC: Car::lockForUpdate()->find($carId)
        MC->>DB: SELECT * FROM cars WHERE id = ? FOR UPDATE
        DB-->>MC: Car Record Locked
        C->>MB: Booking::scopeBlockingSlot()->checkOverlap()
        MB->>DB: SELECT COUNT(*) FROM bookings WHERE car_id = ? AND overlap
        DB-->>MB: Overlap Count (0)
        
        alt Overlap / Maintenance
            DB-->>C: Rollback Transaction
            C-->>B: Redirect Back with Error 'Jadwal Bentrok'
        else Slot Available
            C->>C: Calculate Total Days & Driver Fee
            C->>MB: Booking::create(bookingData)
            MB->>DB: INSERT INTO bookings (...)
            DB-->>MB: New Booking Record
            DB-->>C: DB::commit()
            deactivate DB
            C-->>B: Redirect route('customer.bookings.show', $id)
        end
    end
    deactivate C
```

### Penjelasan Akademis:
- **Tujuan**: Menggambarkan pembuatan transaksi sewa mobil aman dengan penguncian baris database (*pessimistic locking*).
- **Participant**: Customer, Browser, Route, Request Validation, BookingController, Database Transaction, Model Car, dan Model Booking.
- **Alur Pesan**: Controller memastikan akun terverifikasi, memvalidasi input, membuka transaksi database, mengeksekusi `lockForUpdate()`, mengecek ketersediaan tanggal, dan menyimpan pesanan.

---

## 3.3.3.5 Sequence Diagram: Kelola Profil & Verifikasi Akun

```mermaid
sequenceDiagram
    autonumber
    actor Customer as Aktor (Customer)
    participant B as Browser
    participant R as Route (web.php)
    participant C as Customer\ProfileController
    participant S as Storage (Disk Private)
    participant M as Model User
    participant DB as Database

    Customer->>B: Unggah Foto SIM & Input No Telp
    B->>R: POST /customer/profile/verification
    R->>C: submitVerification(Request $request)
    activate C
    C->>C: Validate Image (max 2MB, mimes: jpg,png)
    C->>S: Storage::disk('private')->put('sim_photos', $file)
    activate S
    S-->>C: Returned File Path ($path)
    deactivate S
    C->>M: $user->update(['sim_photo' => $path, 'verification_status' => 'pending'])
    activate M
    M->>DB: UPDATE users SET sim_photo = ?, verification_status = 'pending'
    DB-->>M: Success
    deactivate M
    C-->>B: Redirect Profil + Alert 'Pengajuan Berhasil'
    deactivate C
```

### Penjelasan Akademis:
- **Tujuan**: Mengunggah dokumen SIM ke direktori privat dan memperbarui status akun.
- **Participant**: Customer, Browser, Route, ProfileController, Storage Disk, Model User, dan Database.

---

## 3.3.3.6 Sequence Diagram: Pembayaran

```mermaid
sequenceDiagram
    autonumber
    actor Customer as Aktor (Customer)
    participant B as Browser
    participant R as Route (web.php)
    participant C as Customer\PaymentController
    participant M as Model Booking
    participant DB as Database

    Customer->>B: Akses Halaman Bayar (GET /customer/bookings/{id}/payment)
    B->>R: GET /customer/bookings/{id}/payment
    R->>C: show($bookingId)
    activate C
    C->>M: Booking::findOrFail($bookingId)
    M->>DB: SELECT * FROM bookings WHERE id = ?
    DB-->>M: Booking Record
    C->>M: $booking->isPaymentExpired()
    
    alt Payment Expired
        C->>M: $booking->update(['status' => 'cancelled'])
        M->>DB: UPDATE bookings SET status = 'cancelled'
        C-->>B: Redirect Detail + Pesan 'Waktu Bayar Habis'
    else Payment Valid
        C-->>B: Render View Payment (Opsi Manual & Midtrans)
    end
    deactivate C
```

### Penjelasan Akademis:
- **Tujuan**: Memeriksa batas waktu pembayaran dan menampilkan opsi metode pembayaran.
- **Participant**: Customer, Browser, Route, PaymentController, Model Booking, dan Database.

---

## 3.3.3.7 Sequence Diagram: Pembayaran Manual

```mermaid
sequenceDiagram
    autonumber
    actor Customer as Aktor (Customer)
    participant B as Browser
    participant R as Route (web.php)
    participant C as Customer\BookingController
    participant S as Storage (Disk Private)
    participant M as Model Booking
    participant DB as Database

    Customer->>B: Upload Resi Transfer Bank Manual
    B->>R: POST /customer/bookings/{id}/upload-payment
    R->>C: uploadPayment(Request $request, $id)
    activate C
    C->>C: Validate Image File (max 2MB)
    C->>S: Storage::disk('private')->put('payments', $file)
    activate S
    S-->>C: Returned Path ($path)
    deactivate S
    C->>M: $booking->update(['payment_proof' => $path, 'payment_proof_uploaded_at' => now()])
    activate M
    M->>DB: UPDATE bookings SET payment_proof = ?, payment_proof_uploaded_at = NOW()
    DB-->>M: Success
    deactivate M
    C-->>B: Redirect Detail + Alert 'Menunggu Verifikasi Admin'
    deactivate C
```

### Penjelasan Akademis:
- **Tujuan**: Merekam berkas bukti transfer manual ke dalam storage privat dan mencatat timestamp pengunggahan.
- **Participant**: Customer, Browser, Route, BookingController, Storage Disk, Model Booking, dan Database.

---

## 3.3.3.8 Sequence Diagram: Payment Gateway (Midtrans)

```mermaid
sequenceDiagram
    autonumber
    actor Customer as Aktor (Customer)
    participant B as Browser
    participant C as Customer\PaymentController
    participant MS as MidtransService
    participant MT as Midtrans Snap API
    participant NC as PaymentNotificationController
    participant M as Model Booking
    participant DB as Database

    Customer->>B: Klik 'Bayar via Payment Gateway'
    B->>C: show($bookingId)
    activate C
    C->>MS: createSnapToken($booking)
    activate MS
    MS->>MT: Snap::getSnapToken($params)
    activate MT
    MT-->>MS: snap_token
    deactivate MT
    MS->>M: $booking->update(['order_id' => $orderId, 'snap_token' => $token])
    M->>DB: UPDATE bookings SET order_id = ?, snap_token = ?
    MS-->>C: snap_token
    deactivate MS
    C-->>B: Render Snap Modal JS Window
    deactivate C

    Customer->>MT: Selesaikan Pembayaran di Modal Snap
    MT->>NC: Webhook POST /api/payment/notification
    activate NC
    NC->>MS: verifySignature($request)
    activate MS
    MS-->>NC: Signature Valid (SHA512 Match)
    deactivate MS
    NC->>MS: handleNotification($payload)
    activate MS
    MS->>M: $booking->update(['payment_status' => 'paid', 'status' => 'confirmed'])
    M->>DB: UPDATE bookings SET payment_status = 'paid', status = 'confirmed'
    MS-->>NC: Success
    deactivate MS
    NC-->>MT: HTTP 200 OK Response
    deactivate NC
```

### Penjelasan Akademis:
- **Tujuan**: Mengisiasi sesi Midtrans Snap dan memproses notifikasi webhook secara real-time.
- **Participant**: Customer, Browser, PaymentController, MidtransService, Midtrans Snap API, PaymentNotificationController, Model Booking, dan Database.

---

## 3.3.3.9 Sequence Diagram: Kelola Mobil

```mermaid
sequenceDiagram
    autonumber
    actor Admin as Aktor (Admin)
    participant B as Browser
    participant R as Route (web.php)
    participant V as Request Validation
    participant C as Admin\CarController
    participant S as Storage (Public Disk)
    participant M as Model Car
    participant DB as Database

    Admin->>B: Submit Form Data Mobil Baru / Edit
    B->>R: POST /admin/cars
    R->>V: Validate Car Form Inputs (Plate Unique, Price)
    activate V
    V-->>C: Validation Passed
    deactivate V
    activate C
    opt Mengunggah Gambar Utama / Galeri
        C->>S: Storage::disk('public')->put('cars', $file)
        S-->>C: File Paths
    end
    C->>M: Car::create(carData)
    activate M
    M->>DB: INSERT INTO cars (...)
    DB-->>M: Success Record ID
    deactivate M
    C-->>B: Redirect route('admin.cars.index') + Alert Sukses
    deactivate C
```

### Penjelasan Akademis:
- **Tujuan**: Menambah atau mengedit data spesifikasi armada mobil pada basis data.
- **Participant**: Admin, Browser, Route, Request Validation, Admin\CarController, Storage, Model Car, dan Database.

---

## 3.3.3.10 Sequence Diagram: Kelola User / Driver

```mermaid
sequenceDiagram
    autonumber
    actor Admin as Aktor (Admin)
    participant B as Browser
    participant R as Route (web.php)
    participant C as Admin\UserController
    participant MU as Model User
    participant MD as Model Driver
    participant DB as Database

    Admin->>B: Submit Form Tambah User / Driver
    B->>R: POST /admin/users
    R->>C: store(Request $request)
    activate C
    C->>MU: User::create($userData)
    activate MU
    MU->>DB: INSERT INTO users (...)
    DB-->>MU: New User ID
    deactivate MU
    
    opt Role Selected == 'driver'
        C->>MD: Driver::create(['user_id' => $id, 'license_number' => $sim])
        activate MD
        MD->>DB: INSERT INTO drivers (user_id, license_number, ...)
        DB-->>MD: Success
        deactivate MD
    end
    
    C-->>B: Redirect route('admin.users.index') + Alert Sukses
    deactivate C
```

### Penjelasan Akademis:
- **Tujuan**: Mendaftarkan akun pengguna baru beserta profil driver jika role yang dipilih adalah pengemudi.
- **Participant**: Admin, Browser, Route, Admin\UserController, Model User, Model Driver, dan Database.

---

## 3.3.3.11 Sequence Diagram: Kelola Booking

```mermaid
sequenceDiagram
    autonumber
    actor Admin as Aktor (Admin)
    participant B as Browser
    participant R as Route (web.php)
    participant C as Admin\BookingController
    participant MB as Model Booking
    participant MC as Model Car
    participant MD as Model Driver
    participant DB as Database

    Admin->>B: Ubah Status Booking (misal: Ongoing / Completed)
    B->>R: POST /admin/bookings/{id}/update-status
    R->>C: updateStatus(Request $request, $id)
    activate C
    C->>MB: Booking::findOrFail($id)
    MB->>DB: SELECT * FROM bookings WHERE id = ?
    DB-->>MB: Booking Record
    
    C->>MB: $booking->update(['status' => $newStatus])
    MB->>DB: UPDATE bookings SET status = ?
    
    alt Status Baru == 'completed' / 'cancelled'
        C->>MB: $booking->releaseResources()
        activate MB
        MB->>MC: $car->update(['status' => 'available'])
        MC->>DB: UPDATE cars SET status = 'available'
        opt Booking Memiliki Driver
            MB->>MD: $driver->update(['status' => 'available'])
            MD->>DB: UPDATE drivers SET status = 'available'
        end
        deactivate MB
    end
    
    C-->>B: Redirect Detail + Alert 'Status Diperbarui'
    deactivate C
```

### Penjelasan Akademis:
- **Tujuan**: Memperbarui status siklus sewa dan merilis ketersediaan unit mobil dan driver saat transaksi selesai.
- **Participant**: Admin, Browser, Route, Admin\BookingController, Model Booking, Model Car, Model Driver, dan Database.

---

## 3.3.3.12 Sequence Diagram: Verifikasi Akun

```mermaid
sequenceDiagram
    autonumber
    actor Admin as Aktor (Admin)
    participant B as Browser
    participant R as Route (web.php)
    participant C as Admin\UserController
    participant MU as Model User
    participant DB as Database

    Admin->>B: Klik 'Verifikasi SIM' atau 'Tolak SIM'
    B->>R: POST /admin/users/{id}/verify
    R->>C: verifyUser($id)
    activate C
    alt Keputusan: Verifikasi SIM (Terima)
        C->>MU: $user->update(['verification_status' => 'verified', 'verified_at' => now()])
        MU->>DB: UPDATE users SET verification_status = 'verified', verified_at = NOW()
        C-->>B: Redirect + Alert 'SIM Terverifikasi'
    else Keputusan: Tolak SIM
        C->>MU: $user->update(['verification_status' => 'unverified'])
        MU->>DB: UPDATE users SET verification_status = 'unverified'
        C-->>B: Redirect + Alert 'SIM Ditolak'
    end
    deactivate C
```

### Penjelasan Akademis:
- **Tujuan**: Menyetujui dokumen kelayakan SIM pengguna sebelum diperbolehkan melakukan pemesanan sewa mobil.
- **Participant**: Admin, Browser, Route (`web.php`), Admin\UserController, Model User, dan Database.
- **Kondisi Awal**: Dokumen foto SIM Customer berada pada status `pending`.
- **Alur Pesan**: Admin meninjau berkas SIM dan menekan tombol verifikasi. Controller memanggil method `verifyUser()` dan memperbarui `verification_status` di basis data.
- **Kondisi Akhir**: Akun Customer resmi terverifikasi (`verified`) atau ditolak (`unverified`).

---

## 3.3.3.13 Sequence Diagram: Verifikasi Pembayaran

```mermaid
sequenceDiagram
    autonumber
    actor Admin as Aktor (Admin)
    participant B as Browser
    participant R as Route (web.php)
    participant C as Admin\BookingController
    participant MB as Model Booking
    participant DB as Database

    Admin->>B: Klik 'Verifikasi Pembayaran' atau 'Tolak Resi'
    B->>R: POST /admin/bookings/{id}/verify-payment
    R->>C: verifyPayment($id)
    activate C
    alt Keputusan: Terima Pembayaran
        C->>MB: $booking->update(['payment_status' => 'paid', 'status' => 'confirmed'])
        MB->>DB: UPDATE bookings SET payment_status = 'paid', status = 'confirmed'
        C-->>B: Redirect + Alert 'Pembayaran Diverifikasi & Booking Confirmed'
    else Keputusan: Tolak Pembayaran
        C->>MB: $booking->update(['payment_proof' => null, 'payment_status' => 'unpaid'])
        MB->>DB: UPDATE bookings SET payment_proof = NULL, payment_status = 'unpaid'
        C-->>B: Redirect + Alert 'Resi Ditolak & Diminta Upload Ulang'
    end
    deactivate C
```

### Penjelasan Akademis:
- **Tujuan**: Mengonfirmasi keabsahan resi bukti transfer bank manual yang diunggah customer.
- **Participant**: Admin, Browser, Route (`web.php`), Admin\BookingController, Model Booking, dan Database.
- **Kondisi Awal**: Transaksi booking memiliki resi pembayaran manual yang diunggah customer.
- **Alur Pesan**: Admin memeriksa bukti bayar. Controller memproses eksekusi `verifyPayment()`, mengubah `payment_status` menjadi `paid`, dan mengonfirmasi status booking menjadi `confirmed`.
- **Kondisi Akhir**: Pembayaran terverifikasi lunas dan transaksi dikonfirmasi.

---

## 3.3.3.14 Sequence Diagram: Tugaskan Driver

```mermaid
sequenceDiagram
    autonumber
    actor Admin as Aktor (Admin)
    participant B as Browser
    participant R as Route (web.php)
    participant C as Admin\BookingController
    participant MD as Model Driver
    participant MB as Model Booking
    participant DB as Database

    Admin->>B: Pilih Driver dari Dropdown & Klik 'Tugaskan'
    B->>R: POST /admin/bookings/{id}/assign-driver
    R->>C: assignDriver(Request $request, $id)
    activate C
    C->>MD: Driver::where('user_id', $driverId)->first()
    C->>MB: Booking::checkDriverOverlap($driverId, $dates)
    MB->>DB: SELECT COUNT(*) FROM bookings WHERE driver_id = ? AND overlap
    DB-->>MB: Overlap Count (0)
    
    alt Driver Bentrok
        C-->>B: Redirect Back with Error 'Driver Memiliki Tugas Lain'
    else Driver Free
        C->>MB: $booking->update(['driver_id' => $driverId])
        MB->>DB: UPDATE bookings SET driver_id = ? WHERE id = ?
        C-->>B: Redirect Detail + Alert 'Driver Berhasil Ditugaskan'
    end
    deactivate C
```

### Penjelasan Akademis:
- **Tujuan**: Menetapkan pengemudi yang bebas jadwal pada transaksi booking.
- **Participant**: Admin, Browser, Route, Admin\BookingController, Model Driver, Model Booking, dan Database.

---

## 3.3.3.15 Sequence Diagram: Lihat & Cetak Laporan

```mermaid
sequenceDiagram
    autonumber
    actor Admin as Aktor (Admin)
    participant B as Browser
    participant R as Route (web.php)
    participant C as Admin\ReportController
    participant MB as Model Booking
    participant DB as Database

    Admin->>B: Atur Filter & Pilihan Sorting (start_date, status, sort_by)
    B->>R: GET /admin/reports?start_date=...&sort_by=total_price&sort_order=desc
    R->>C: index(Request $request)
    activate C
    C->>MB: Booking::query()->whereFilters()->orderBy($sortBy, $sortOrder)->get()
    MB->>DB: SELECT * FROM bookings WHERE ... ORDER BY total_price DESC
    DB-->>MB: Collection Data Transaksi Ter-sortir
    C->>C: Calculate Filtered Total Revenue & Stats
    C-->>B: Render View admin.reports (Tabel & Summary Ter-filter)
    deactivate C

    opt Admin Klik 'Cetak Laporan'
        Admin->>B: Menekan Tombol 'Cetak Laporan'
        B->>R: GET /admin/reports?start_date=...&print=1
        R->>C: index(Request $request)
        activate C
        C-->>B: Render View admin.reports_print (Halaman Khusus Cetak)
        deactivate C
        B->>B: Execute window.print() (Pop-up Dialog Cetak Browser)
    end
```

### Penjelasan Akademis:
- **Tujuan**: Memproses pengurutan data transaksi (*sorting*) dan menghasilkan pratinjau cetak laporan resmi.
- **Participant**: Admin, Browser, Route (`web.php`), Admin\ReportController, Model Booking, dan Database.
- **Kondisi Awal**: Admin berada di halaman laporan dengan filter dan pilihan sorting yang telah ditentukan.
- **Alur Pesan**: Controller memproses parameter kriteria filter dan kolom pengurutan (`sort_by` & `sort_order`), mengeksekusi kueri ter-sortir pada Model Booking, dan menyajikan data. Saat opsi cetak dipicu, controller merender tampilan cetak khusus (`admin.reports_print`) dan memicu dialog cetak browser (`window.print()`).
- **Kondisi Akhir**: Dokumen laporan resmi berhasil dicetak atau disimpan sebagai berkas PDF.

---

## 3.3.3.16 Sequence Diagram: Kelola Tugas & Pengantaran

```mermaid
sequenceDiagram
    autonumber
    actor Driver as Aktor (Driver)
    participant B as Browser
    participant R as Route (web.php)
    participant C as Driver\TaskController
    participant MB as Model Booking
    participant MC as Model Car
    participant MD as Model Driver
    participant DB as Database

    Driver->>B: Klik 'Mulai Penjemputan' pada Detail Tugas
    B->>R: POST /driver/tasks/{id}/start
    R->>C: startTask($id)
    activate C
    C->>MB: Booking::findOrFail($id)
    C->>C: Check pickup_time <= now()
    
    alt Belum Jam Penjemputan
        C-->>B: Redirect Back with Error 'Belum Waktu Penjemputan'
    else Waktu Sesuai
        C->>MB: $booking->update(['status' => 'ongoing'])
        MB->>DB: UPDATE bookings SET status = 'ongoing'
        C->>MC: $car->update(['status' => 'rented'])
        MC->>DB: UPDATE cars SET status = 'rented'
        C->>MD: $driver->update(['status' => 'on_duty'])
        MD->>DB: UPDATE drivers SET status = 'on_duty'
        C-->>B: Redirect Detail + Alert 'Tugas Berhasil Dimulai'
    end
    deactivate C
```

### Penjelasan Akademis:
- **Tujuan**: Memulai penjemputan armada dan mengonversi status operasional mobil menjadi `rented`.
- **Participant**: Driver, Browser, Route, Driver\TaskController, Model Booking, Model Car, Model Driver, dan Database.

---

## 3.3.3.17 Sequence Diagram: Lihat Riwayat Tugas

```mermaid
sequenceDiagram
    autonumber
    actor Driver as Aktor (Driver)
    participant B as Browser
    participant R as Route (web.php)
    participant C as Driver\TaskController
    participant MB as Model Booking
    participant DB as Database

    Driver->>B: Akses Menu Riwayat Tugas
    B->>R: GET /driver/tasks/history
    R->>C: history()
    activate C
    C->>MB: Booking::where('driver_id', Auth::id())->where('status', 'completed')->get()
    MB->>DB: SELECT * FROM bookings WHERE driver_id = ? AND status = 'completed'
    DB-->>MB: Collection Riwayat Tugas Completed
    C-->>B: Render View driver.tasks.history
    deactivate C
```

### Penjelasan Akademis:
- **Tujuan**: Menampilkan arsip transaksi sewa yang telah sukses dituntaskan oleh driver.
- **Participant**: Driver, Browser, Route, Driver\TaskController, Model Booking, dan Database.

---

## 3.3.3.18 Sequence Diagram: Upload Bukti Pengantaran

```mermaid
sequenceDiagram
    autonumber
    actor Driver as Aktor (Driver)
    participant B as Browser
    participant R as Route (web.php)
    participant C as Driver\TaskController
    participant S as Storage (Disk Private)
    participant MB as Model Booking
    participant DB as Database

    Driver->>B: Unggah Foto Serah Terima / Bukti Pengantaran
    B->>R: POST /driver/tasks/{id}/complete
    R->>C: completeTask(Request $request, $id)
    activate C
    C->>C: Validate Image File (max 5MB)
    C->>S: Storage::disk('private')->put('delivery_proofs', $file)
    activate S
    S-->>C: Returned Path ($path)
    deactivate S
    C->>MB: $booking->update(['delivery_proof' => $path])
    MB->>DB: UPDATE bookings SET delivery_proof = ? WHERE id = ?
    DB-->>MB: Success
    C-->>B: Redirect Detail + Alert 'Bukti Pengantaran Diunggah'
    deactivate C
```

### Penjelasan Akademis:
- **Tujuan**: Merekam foto bukti fisik pengantaran kendaraan ke direktori privat server.
- **Participant**: Driver, Browser, Route, Driver\TaskController, Storage, Model Booking, dan Database.

---

## 3.3.3.19 Sequence Diagram: Logout

```mermaid
sequenceDiagram
    autonumber
    actor User as Aktor (Customer/Admin/Driver)
    participant B as Browser
    participant R as Route (web.php)
    participant C as AuthController
    participant Auth as Authentication (Auth Facade)
    participant S as Session

    User->>B: Klik Tombol 'Keluar' / Logout
    B->>R: POST /logout (CSRF Token)
    R->>C: logout(Request $request)
    activate C
    C->>Auth: Auth::logout()
    activate Auth
    Auth-->>C: Sesi Otentikasi Dicabut
    deactivate Auth
    C->>S: $request->session()->invalidate()
    C->>S: $request->session()->regenerateToken()
    C-->>B: Redirect route('home') + Alert 'Anda telah keluar'
    deactivate C
```

### Penjelasan Akademis:
- **Tujuan**: Menggambarkan pencabutan otentikasi pengguna, penghancuran sesi, dan pengarahan kembali ke halaman publik.
- **Participant**: User (Customer/Admin/Driver), Browser, Route, AuthController, Authentication Facade, dan Session.
- **Kondisi Awal**: Pengguna terautentikasi mengirimkan permintaan logout via formulir POST.
- **Alur Pesan**: Controller memanggil `Auth::logout()` untuk mencabut identitas pengguna, diikuti dengan `$request->session()->invalidate()` untuk membatalkan seluruh data sesi, serta `$request->session()->regenerateToken()` untuk memperbarui token CSRF demi keamanan aplikasi.
- **Kondisi Akhir**: Sesi hancur dan pengguna diarahkan ke halaman beranda (`route('home')`).
