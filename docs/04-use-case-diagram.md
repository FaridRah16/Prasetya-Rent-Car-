# 3.3.1 Use Case Diagram

Use Case Diagram menggambarkan fungsionalitas utama aplikasi **Prasetya Rent Car**, interaksi antara aktor (pengguna) dengan sistem, serta relasi dependensi `<include>>` berdasarkan diagram resmi yang telah disetujui Dosen Pembimbing.

---

## 1. Identifikasi Aktor Sistem

Sistem ini memiliki **4 Aktor Utama**:

1. **Guest (Pengunjung Publik)**: Pengguna yang belum melakukan login. Dapat melakukan registrasi, login, serta melihat beranda dan katalog mobil.
2. **Customer (Pelanggan)**: Pengguna terautentikasi yang melakukan pemesanan rental mobil, mengelola profil & verifikasi SIM, serta melakukan pembayaran (manual / Midtrans).
3. **Admin (Pengelola Sistem)**: Pengguna terautentikasi dengan hak akses penuh untuk mengelola armada mobil, pengguna/driver, verifikasi akun customer, verifikasi pembayaran manual, penugasan driver, dan melihat laporan.
4. **Driver (Pengemudi)**: Pengguna terautentikasi yang bertugas mengelola tugas penjemputan, mengunggah bukti pengantaran, dan melihat riwayat tugas.

---

## 2. Diagram Use Case (Mermaid Diagram)

```mermaid
flowchart LR
    Guest(("👤 Guest"))
    Customer(("👤 Customer"))
    Admin(("👤 Admin"))
    Driver(("👤 Driver"))

    subgraph SYS["Sistem Prasetya Rent Car"]
        UC_Login["Login"]
        UC_Reg["Registrasi Akun"]
        UC_Landing["Landing Page"]
        UC_Booking["Buat Booking"]
        UC_Profile["Kelola Profil & Verifikasi Akun"]
        UC_Pay["Pembayaran"]
        UC_PayManual["Pembayaran Manual"]
        UC_PayMidtrans["Payment Gateway (Midtrans)"]

        UC_Mobil["Kelola Mobil"]
        UC_UserDriver["Kelola User / Driver"]
        UC_KelolaBooking["Kelola Booking"]
        UC_VerifAkun["Verifikasi Akun"]
        UC_VerifPay["Verifikasi Pembayaran"]
        UC_AssignDriver["Tugaskan Driver"]
        UC_Laporan["Lihat & Cetak Laporan"]

        UC_Tugas["Kelola Tugas & Pengantaran"]
        UC_RiwayatTugas["Lihat Riwayat Tugas"]
        UC_UploadPengantaran["Upload Bukti Pengantaran"]
    end

    Guest --- UC_Login
    Guest --- UC_Reg
    Guest --- UC_Landing

    Customer --- UC_Login
    Customer --- UC_Landing
    Customer --- UC_Booking
    Customer --- UC_Profile
    Customer --- UC_Pay

    UC_Pay -. "«include»" .-> UC_PayManual
    UC_Pay -. "«include»" .-> UC_PayMidtrans

    Admin --- UC_Login
    Admin --- UC_Mobil
    Admin --- UC_UserDriver
    Admin --- UC_KelolaBooking
    Admin --- UC_VerifAkun
    Admin --- UC_VerifPay
    Admin --- UC_AssignDriver
    Admin --- UC_Laporan

    Driver --- UC_Login
    Driver --- UC_Tugas
    Driver --- UC_RiwayatTugas
    Driver --- UC_UploadPengantaran
```

---

## 3. Rincian Pemetaan Use Case Berdasarkan Route & Controller Laravel

| No | Nama Use Case | Aktor Terlibat | Route HTTP | Controller / Action |
|---|---|---|---|---|
| 1 | **Login** | Guest, Customer, Admin, Driver | `GET/POST /login` | `App\Http\Controllers\Auth\AuthController@login` |
| 2 | **Registrasi Akun** | Guest | `GET/POST /register` | `App\Http\Controllers\Auth\AuthController@register` |
| 3 | **Landing Page** | Guest, Customer | `GET /`, `GET /cars`, `GET /cars/{id}` | `App\Http\Controllers\Public\CarController@index/show` |
| 4 | **Buat Booking** | Customer | `GET/POST /customer/bookings/create` | `App\Http\Controllers\Customer\BookingController@create/store` |
| 5 | **Kelola Profil & Verifikasi Akun** | Customer | `GET/PUT /customer/profile`, `POST .../verification` | `App\Http\Controllers\Customer\ProfileController` |
| 6 | **Pembayaran** | Customer | `GET /customer/bookings/{id}/payment` | `App\Http\Controllers\Customer\PaymentController@show` |
| 6a | **Pembayaran Manual** *(Include)* | Customer | `POST /customer/bookings/{id}/upload-payment` | `App\Http\Controllers\Customer\BookingController@uploadPayment` |
| 6b | **Payment Gateway (Midtrans)** *(Include)* | Customer | `POST /api/payment/notification` | `App\Services\MidtransService` & `PaymentNotificationController` |
| 7 | **Kelola Mobil** | Admin | `GET/POST/PUT/DELETE /admin/cars` | `App\Http\Controllers\Admin\CarController` |
| 8 | **Kelola User / Driver** | Admin | `GET/POST/PUT/DELETE /admin/users` | `App\Http\Controllers\Admin\UserController` |
| 9 | **Kelola Booking** | Admin | `GET/POST /admin/bookings`, `POST .../update-status` | `App\Http\Controllers\Admin\BookingController` |
| 10 | **Verifikasi Akun** | Admin | `POST /admin/users/{id}/verify` | `App\Http\Controllers\Admin\UserController@verifyUser` |
| 11 | **Verifikasi Pembayaran** | Admin | `POST /admin/bookings/{id}/verify-payment` | `App\Http\Controllers\Admin\BookingController@verifyPayment` |
| 12 | **Tugaskan Driver** | Admin | `POST /admin/bookings/{id}/assign-driver` | `App\Http\Controllers\Admin\BookingController@assignDriver` |
| 13 | **Lihat & Cetak Laporan** | Admin | `GET /admin/reports` | `App\Http\Controllers\Admin\ReportController@index` |
| 14 | **Kelola Tugas & Pengantaran** | Driver | `GET /driver/tasks`, `POST /driver/tasks/{id}/start` | `App\Http\Controllers\Driver\TaskController@index/startTask` |
| 15 | **Lihat Riwayat Tugas** | Driver | `GET /driver/tasks/history` | `App\Http\Controllers\Driver\TaskController@history` |
| 16 | **Upload Bukti Pengantaran** | Driver | `POST /driver/tasks/{id}/complete` | `App\Http\Controllers\Driver\TaskController@completeTask` |
