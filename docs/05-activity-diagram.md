# 3.3.2 Activity Diagram

Activity Diagram menggambarkan alur kerja (*workflow*) dari proses-proses bisnis aplikasi **Prasetya Rent Car**. Setiap diagram dibuat menggunakan format **Swimlane (Partition)** untuk memisahkan tanggung jawab antara Aktor (Pengguna) dan Sistem (Laravel & Midtrans Gateway) berdasarkan Use Case Diagram resmi dan *source code* aplikasi.

---

## 3.3.2.1 Activity Diagram: Login

Activity Diagram ini menggambarkan proses autentikasi pengguna ke dalam sistem berdasarkan peran (*role*).

```mermaid
flowchart TD
    subgraph Swimlane_User["Aktor: Guest / Customer / Admin / Driver"]
        A1([Mulai]) --> A2[Membuka Halaman Login]
        A2 --> A3[Mengisi Email dan Password]
        A3 --> A4[Menekan Tombol 'Masuk']
    end

    subgraph Swimlane_System["Sistem: Laravel"]
        A4 --> S1[Route POST /login]
        S1 --> S2[Request Validation: Validate Email & Password]
        S2 --> S3{Validasi Input?}
        S3 -->|Gagal| S4[Kembalikan Pesan Validasi Error]
        S3 -->|Lolos| S5[Auth::attempt Credentials]
        S5 --> S6{Otentikasi Berhasil?}
        S6 -->|Gagal| S7[Tampilkan Pesan Error: Email/Password Salah]
        S6 -->|Berhasil| S8[Regenerasi Sesi Pengguna]
        S8 --> S9{Pengecekan Role User}
        S9 -->|Admin| S10[Redirect ke Dashboard Admin]
        S9 -->|Driver| S11[Redirect ke Dashboard Driver]
        S9 -->|Customer| S12[Redirect ke Dashboard Customer]
    end

    S4 --> A3
    S7 --> A3
    S10 --> A5([Selesai])
    S11 --> A5
    S12 --> A5
```

### Penjelasan Akademis:
- **Tujuan**: Memverifikasi identitas pengguna dan mengarahkan ke dashboard yang sesuai dengan peran (*role*).
- **Aktor**: Guest, Customer, Admin, Driver, dan Sistem Laravel.
- **Kondisi Awal**: Pengguna berada pada halaman login aplikasi.
- **Alur Proses**: Pengguna menginput email dan password. Sistem melakukan validasi form request dan autentikasi `Auth::attempt()`. Jika berhasil, sistem melakukan regenerasi sesi dan memeriksa atribut `role` untuk melakukan pengarahan (*redirect*).
- **Keputusan (Decision)**: Validasi input (Lolos/Gagal), Otentikasi (Berhasil/Gagal), dan Pengecekan Role (Admin/Driver/Customer).
- **Kondisi Akhir**: Pengguna berhasil masuk ke dashboard sesuai hak aksesnya.

---

## 3.3.2.2 Activity Diagram: Registrasi Akun

Activity Diagram ini menggambarkan proses pendaftaran akun baru bagi pengguna baru (*Customer*).

```mermaid
flowchart TD
    subgraph Swimlane_Guest["Aktor: Guest"]
        B1([Mulai]) --> B2[Membuka Halaman Registrasi]
        B2 --> B3[Mengisi Nama, Email, Phone, Password, Konfirmasi Password]
        B3 --> B4[Menekan Tombol 'Daftar']
    end

    subgraph Swimlane_System["Sistem: Laravel"]
        B4 --> S1[Route POST /register]
        S1 --> S2[Validate Input: Name, Email Unique, Phone, Password Min 8]
        S2 --> S3{Validasi Berhasil?}
        S3 -->|Tidak| S4[Kembalikan Form + Pesan Validation Error]
        S3 -->|Ya| S5[Hash Password dengan Bcrypt]
        S5 --> S6[Create Record User: role=customer, verification_status=unverified]
        S6 --> S7[Auto Login & Regenerasi Sesi]
        S7 --> S8[Redirect ke Dashboard Customer + Alert Sukses]
    end

    S4 --> B3
    S8 --> B5([Selesai])
```

### Penjelasan Akademis:
- **Tujuan**: Mendaftarkan calon pengguna baru ke dalam basis data aplikasi.
- **Aktor**: Guest dan Sistem Laravel.
- **Kondisi Awal**: Guest berada pada halaman pendaftaran akun (`/register`).
- **Alur Proses**: Guest menginput data diri. Sistem memvalidasi keunikan email dan kekuatan password, melakukan hashing password, menyimpan record `User` baru dengan *role* default `customer`, dan melakukan otentikasi otomatis.
- **Keputusan**: Validasi input (Lolos/Gagal).
- **Kondisi Akhir**: Akun terbuat dan pengguna langsung masuk ke Dashboard Customer.

---

## 3.3.2.3 Activity Diagram: Landing Page

Activity Diagram ini menggambarkan alur eksplorasi beranda, katalog mobil, dan detail spesifikasi kendaraan.

```mermaid
flowchart TD
    subgraph Swimlane_User["Aktor: Guest / Customer"]
        C1([Mulai]) --> C2[Membuka Halaman Utama / Katalog Mobil]
        C2 --> C3[Mengisi Filter Merek, Tipe, Urutan Harga]
        C3 --> C4[Menekan Tombol 'Cari']
        C4 --> C5[Menekan Salah Satu Kartu Mobil]
    end

    subgraph Swimlane_System["Sistem: Laravel"]
        C2 --> S1[Query Featured Cars / Paginated Cars]
        S1 --> S2[Render View Landing Page / Catalog]
        C4 --> S3[Public\CarController@index: Apply Query Filters]
        S3 --> S4[Render View Catalog Terfilter]
        C5 --> S5[Public\CarController@show: Find Car by ID]
        S5 --> S6[Fetch Galeri Photos & Active Booking Status]
        S6 --> S7[Render Halaman Detail Mobil]
    end

    S2 --> C3
    S4 --> C5
    S7 --> C6([Selesai])
```

### Penjelasan Akademis:
- **Tujuan**: Menyajikan informasi publik terkait armada kendaraan yang disewakan.
- **Aktor**: Guest, Customer, dan Sistem Laravel.
- **Kondisi Awal**: Pengguna mengakses alamat domain utama aplikasi (`/` atau `/cars`).
- **Alur Proses**: Pengguna memfilter daftar mobil berdasarkan atribut. Sistem mengeksekusi query database dengan kriteria yang dipilih dan menampilkan halaman detail mobil.
- **Kondisi Akhir**: Pengguna melihat rincian spesifikasi kendaraan.

---

## 3.3.2.4 Activity Diagram: Buat Booking

Activity Diagram ini menggambarkan proses pembuatan transaksi sewa mobil oleh Customer.

```mermaid
flowchart TD
    subgraph Swimlane_Customer["Aktor: Customer"]
        D1([Mulai]) --> D2[Pilih Mobil & Klik 'Sewa Sekarang']
        D2 --> D3[Mengisi Tanggal, Jam, Lokasi, Pilihan Driver]
        D3 --> D4[Menekan Tombol 'Konfirmasi Booking']
    end

    subgraph Swimlane_System["Sistem: Laravel"]
        D4 --> S1[Route POST /customer/bookings]
        S1 --> S2{Cek Status Verifikasi User?}
        S2 -->|Unverified| S3[Redirect ke Profil: Verifikasi SIM Dahulu]
        S2 -->|Verified| S4[Form Request Validation]
        S4 --> S5{Validasi Tanggal & Waktu?}
        S5 -->|Tanggal Lalu / Salah| S6[Kembalikan Error Validasi Waktu]
        S5 -->|Valid| S7[Mulai DB Transaction + lockForUpdate]
        S7 --> S8{Pengecekan Overlap Mobil & Driver}
        S8 -->|Bentrok| S9[Rollback Transaction & Tampilkan Error Bentrok]
        S8 -->|Tersedia| S10[Kalkulasi Durasi & Total Harga + Driver Fee]
        S10 --> S11[Insert Record Booking status=pending, payment_status=unpaid]
        S11 --> S12[Commit Transaction & Set Payment Window]
        S12 --> S13[Redirect ke Halaman Detail Booking & Pembayaran]
    end

    S3 --> D5([Selesai])
    S6 --> D3
    S9 --> D3
    S13 --> D6([Selesai])
```

### Penjelasan Akademis:
- **Tujuan**: Membuat pesanan sewa mobil baru dengan perlindungan bentrok jadwal (*overlap protection*).
- **Aktor**: Customer dan Sistem Laravel.
- **Kondisi Awal**: Customer terautentikasi dan terverifikasi membuka formulir booking.
- **Alur Proses**: Customer menginput detail sewa. Sistem memeriksa status verifikasi akun, memvalidasi waktu, mengunci row database (`lockForUpdate`), menghitung total biaya, dan menyimpan pesanan.
- **Keputusan**: Verifikasi Akun (Verified/Unverified), Validasi Waktu (Valid/Salah), Overlap Schedule (Bentrok/Tersedia).
- **Kondisi Akhir**: Pesanan tersimpan dengan status `pending`.

---

## 3.3.2.5 Activity Diagram: Kelola Profil & Verifikasi Akun

Activity Diagram ini menggambarkan pengubahan profil pengguna dan pengajuan foto SIM untuk verifikasi identitas oleh Customer.

```mermaid
flowchart TD
    subgraph Swimlane_Customer["Aktor: Customer"]
        E1([Mulai]) --> E2[Membuka Halaman Profil]
        E2 --> E3[Mengunggah Foto SIM & Input No Telepon]
        E3 --> E4[Menekan Tombol 'Kirim Verifikasi']
    end

    subgraph Swimlane_System["Sistem: Laravel"]
        E4 --> S1[Route POST /customer/profile/verification]
        S1 --> S2{Cek Status Verifikasi?}
        S2 -->|Verified/Pending| S3[Error: Pengajuan Sudah Diproses]
        S2 -->|Unverified| S4[Validate SIM Image max 2MB & Phone Format]
        S4 --> S5{Validasi Berhasil?}
        S5 -->|Tidak| S6[Kembalikan Error Validasi File]
        S5 -->|Ya| S7[Simpan Berkas SIM ke Storage Privat (sim_photos)]
        S7 --> S8[Update User: verification_status=pending]
        S8 --> S9[Redirect Profil + Pesan Menunggu Admin]
    end

    S3 --> E5([Selesai])
    S6 --> E3
    S9 --> E6([Selesai])
```

### Penjelasan Akademis:
- **Tujuan**: Mengunggah dokumen SIM untuk memenuhi syarat pemesanan armada.
- **Aktor**: Customer dan Sistem Laravel.
- **Kondisi Awal**: Customer berada di halaman profil akun (`/customer/profile`).
- **Alur Proses**: Customer memilih file foto SIM. Sistem memvalidasi ukuran file, menyimpan ke storage privat, dan mengonversi status akun menjadi `pending`.
- **Keputusan**: Verification Status (Unverified/Pending/Verified) dan Validasi File (Lolos/Gagal).
- **Kondisi Akhir**: Berkas SIM tersimpan dan menunggu peninjauan Admin.

---

## 3.3.2.6 Activity Diagram: Pembayaran

Activity Diagram ini menggambarkan inisiasi dan penentuan metode pembayaran oleh Customer.

```mermaid
flowchart TD
    subgraph Swimlane_Customer["Aktor: Customer"]
        F1([Mulai]) --> F2[Membuka Detail Booking Pending]
        F2 --> F3[Pilih Jalur Pembayaran]
        F3 --> F4{Pilihan Metode?}
    end

    subgraph Swimlane_System["Sistem: Laravel"]
        F2 --> S1[PaymentController@show: Cek Batas Waktu Pembayaran]
        S1 --> S2{Batas Waktu Habis?}
        S2 -->|Ya| S3[Update Booking: status=cancelled]
        S3 --> S4[Tampilkan Alert Transaksi Kedaluwarsa]
        S2 -->|Tidak| S5[Tampilkan Opsi Pembayaran Manual & Midtrans]
    end

    F4 -->|Transfer Manual| F5[Arahkan ke Use Case Pembayaran Manual]
    F4 -->|Payment Gateway| F6[Arahkan ke Use Case Midtrans Snap]
    S4 --> F7([Selesai])
    F5 --> F7
    F6 --> F7
```

### Penjelasan Akademis:
- **Tujuan**: Memeriksa ketersediaan jendela pembayaran dan memfasilitasi penentuan metode bayar.
- **Aktor**: Customer dan Sistem Laravel.
- **Kondisi Awal**: Customer memiliki transaksi berstatus `pending` dan `unpaid`.
- **Alur Proses**: Sistem memeriksa timestamp batas waktu pembayaran. Jika masih berlaku, sistem menampilkan opsi Transfer Manual dan Midtrans Snap.
- **Keputusan**: Batas Waktu Bayar (Habis/Valid) dan Pilihan Metode (Manual/Midtrans).
- **Kondisi Akhir**: Customer diarahkan ke proses pembayaran yang dipilih.

---

## 3.3.2.7 Activity Diagram: Pembayaran Manual

Activity Diagram ini menggambarkan alur pengunggahan resi transfer bank secara manual oleh Customer.

```mermaid
flowchart TD
    subgraph Swimlane_Customer["Aktor: Customer"]
        G1([Mulai]) --> G2[Pilih Transfer Manual & Unggah Resi Transfer]
        G2 --> G3[Menekan Tombol 'Kirim Bukti Pembayaran']
    end

    subgraph Swimlane_System["Sistem: Laravel"]
        G3 --> S1[Route POST /customer/bookings/{id}/upload-payment]
        S1 --> S2[Validate Image Resi max 2MB]
        S2 --> S3{Validasi File?}
        S3 -->|Gagal| S4[Kembalikan Error Validasi Image]
        S3 -->|Valid| S5[Simpan File ke Storage Privat (payments)]
        S5 --> S6[Update Booking: payment_proof=path, payment_proof_uploaded_at=now]
        S6 --> S7[Tampilkan Status: Menunggu Verifikasi Admin]
    end

    S4 --> G2
    S7 --> G4([Selesai])
```

### Penjelasan Akademis:
- **Tujuan**: Mengunggah berkas bukti transfer bank manual untuk diverifikasi pengelola.
- **Aktor**: Customer dan Sistem Laravel.
- **Kondisi Awal**: Customer telah melakukan transfer bank manual.
- **Alur Proses**: Customer mengunggah file resi. Sistem memvalidasi ekstensi dan ukuran gambar, menyimpan file ke folder privat, serta memperbarui timestamp `payment_proof_uploaded_at`.
- **Keputusan**: Validasi File Gambar (Lolos/Gagal).
- **Kondisi Akhir**: Berkas bukti transfer tersimpan dan jendela auto-cancel dibekukan.

---

## 3.3.2.8 Activity Diagram: Payment Gateway (Midtrans)

Activity Diagram ini menggambarkan pembayaran instan menggunakan Midtrans Snap SDK dan pemrosesan callback webhook server-to-server.

```mermaid
flowchart TD
    subgraph Swimlane_Customer["Aktor: Customer"]
        H1([Mulai]) --> H2[Pilih Payment Gateway & Klik 'Bayar Sekarang']
    end

    subgraph Swimlane_System["Sistem: Laravel"]
        H2 --> S1[MidtransService::createSnapToken]
        S1 --> S2[Request Snap Token ke API Midtrans]
    end

    subgraph Swimlane_Midtrans["Sistem Eksternal: Midtrans"]
        S2 --> M1[Generate Token Snap]
        M1 --> M2[Tampilkan Pop-up Snap Payment Modal]
    end

    subgraph Swimlane_Customer
        M2 --> H3[Customer Pilih Channel Bank/E-Wallet & Selesaikan Bayar]
    end

    subgraph Swimlane_Midtrans
        H3 --> M3[Kirim Webhook Callback POST /api/payment/notification]
    end

    subgraph Swimlane_System
        M3 --> S3[Verifikasi Signature Key SHA512]
        S3 --> S4{Signature Valid?}
        S4 -->|Tidak| S5[Tolak Webhook: HTTP 400 Bad Request]
        S4 -->|Valid| S6{Status Transaksi Midtrans?}
        S6 -->|settlement/capture| S7[Update Booking: payment_status=paid, status=confirmed]
        S6 -->|expire/cancel| S8[Update Booking: status=cancelled]
        S7 --> S9[Kirim Respon HTTP 200 OK ke Midtrans]
        S8 --> S9
    end

    S5 --> H4([Selesai])
    S9 --> H4
```

### Penjelasan Akademis:
- **Tujuan**: Memproses pembayaran otomatis secara real-time via Midtrans Snap API.
- **Aktor**: Customer, Midtrans Gateway, dan Sistem Laravel.
- **Kondisi Awal**: Customer memilih opsi bayar online.
- **Alur Proses**: Sistem meminta token Snap dari Midtrans, menampilkan modal pembayaran, menerima callback notifikasi server-to-server, memverifikasi *signature key*, dan memperbarui status transaksi secara otomatis.
- **Keputusan**: Validasi Signature Key (Valid/Tidak) dan Transaction Status (Settlement/Expire/Pending).
- **Kondisi Akhir**: Transaksi lunas dan terkonfirmasi secara otomatis.

---

## 3.3.2.9 Activity Diagram: Kelola Mobil

Activity Diagram ini menggambarkan pengelolaan data armada mobil (Tambah, Edit, Hapus, Toggle Status) oleh Admin.

```mermaid
flowchart TD
    subgraph Swimlane_Admin["Aktor: Admin"]
        I1([Mulai]) --> I2[Membuka Halaman Kelola Mobil]
        I2 --> I3[Pilih Aksi: Tambah / Edit / Hapus / Toggle Status]
        I3 --> I4[Mengisi Form Data Mobil & Gambar]
        I4 --> I5[Menekan Tombol 'Simpan']
    end

    subgraph Swimlane_System["Sistem: Laravel"]
        I5 --> S1[Route Admin\CarController Store / Update]
        S1 --> S2[Form Request Validation: Plat Nomor Unique, Specs]
        S2 --> S3{Validasi Form?}
        S3 -->|Gagal| S4[Kembalikan Error Validasi Input]
        S3 -->|Valid| S5[Upload Gambar Utama & Array Galeri Foto]
        S5 --> S6[Save Record Car ke Database]
        S6 --> S7[Redirect index mobil + Pesan Alert Sukses]
    end

    S4 --> I4
    S7 --> I6([Selesai])
```

### Penjelasan Akademis:
- **Tujuan**: Mengelola informasi armada kendaraan yang ditampilkan pada katalog.
- **Aktor**: Admin dan Sistem Laravel.
- **Kondisi Awal**: Admin berada di dashboard pengelola mobil (`/admin/cars`).
- **Alur Proses**: Admin menginput rincian fisik dan tarif mobil. Sistem memvalidasi keunikan nomor polisi, mengunggah media gambar, dan menyimpan record ke basis data.
- **Keputusan**: Validasi Input Form (Lolos/Gagal).
- **Kondisi Akhir**: Data mobil berhasil diperbarui di katalog.

---

## 3.3.2.10 Activity Diagram: Kelola User / Driver

Activity Diagram ini menggambarkan pengelolaan data akun pengguna dan akun driver oleh Admin.

```mermaid
flowchart TD
    subgraph Swimlane_Admin["Aktor: Admin"]
        J1([Mulai]) --> J2[Membuka Halaman Kelola User & Driver]
        J2 --> J3[Input Data User Baru & Pilih Role (Driver/Customer/Admin)]
        J3 --> J4[Menekan Tombol 'Simpan Data User']
    end

    subgraph Swimlane_System["Sistem: Laravel"]
        J4 --> S1[Route Admin\UserController Store]
        S1 --> S2[Validate Input: Email Unique, License Number if Driver]
        S2 --> S3{Validasi Input?}
        S3 -->|Gagal| S4[Kembalikan Form Error]
        S3 -->|Valid| S5[Create User Record]
        S5 --> S6{Apakah Role == Driver?}
        S6 -->|Ya| S7[Create Record Profil Driver (drivers table)]
        S6 -->|Tidak| S8[Skip Profil Driver]
        S7 --> S9[Redirect Index User + Alert Sukses]
        S8 --> S9
    end

    S4 --> J3
    S9 --> J5([Selesai])
```

### Penjelasan Akademis:
- **Tujuan**: Mengelola akun pengguna dan mendaftarkan profil khusus pengemudi.
- **Aktor**: Admin dan Sistem Laravel.
- **Kondisi Awal**: Admin berada di halaman pengelolaan akun (`/admin/users`).
- **Alur Proses**: Admin memasukkan data pengguna. Jika peran yang dipilih adalah `driver`, sistem secara otomatis membuat relasi record pada tabel `drivers`.
- **Keputusan**: Validasi Input (Lolos/Gagal) dan Role User (Driver/Lainnya).
- **Kondisi Akhir**: Akun pengguna/driver baru berhasil didaftarkan.

---

## 3.3.2.11 Activity Diagram: Kelola Booking

Activity Diagram ini menggambarkan pemantauan dan pembaruan status transaksi booking oleh Admin.

```mermaid
flowchart TD
    subgraph Swimlane_Admin["Aktor: Admin"]
        K1([Mulai]) --> K2[Membuka Halaman Manajemen Booking]
        K2 --> K3[Pilih Transaksi Booking & Ubah Status]
        K3 --> K4[Menekan Tombol 'Update Status']
    end

    subgraph Swimlane_System["Sistem: Laravel"]
        K4 --> S1[Route POST /admin/bookings/{id}/update-status]
        S1 --> S2{Validasi Transisi Status?}
        S2 -->|Illegal Transition| S3[Error: Transisi Status Tidak Diperbolehkan]
        S2 -->|Valid| S4[Update booking.status]
        S4 --> S5{Status Baru?}
        S5 -->|completed/cancelled| S6[Release Resources: Car=available, Driver=available]
        S5 -->|ongoing| S7[Lock Resources: Car=rented, Driver=on_duty]
        S6 --> S8[Redirect Detail Booking + Alert Sukses]
        S7 --> S8
    end

    S3 --> K2
    S8 --> K5([Selesai])
```

### Penjelasan Akademis:
- **Tujuan**: Mengontrol siklus hidup transaksi sewa mobil.
- **Aktor**: Admin dan Sistem Laravel.
- **Kondisi Awal**: Admin membuka daftar transaksi booking (`/admin/bookings`).
- **Alur Proses**: Admin mengubah status transaksi. Sistem memvalidasi aturan transisi status dan memperbarui status operasional mobil dan driver terkait.
- **Keputusan**: Transisi Status (Valid/Illegal) dan Status Baru (Completed/Cancelled/Ongoing).
- **Kondisi Akhir**: Status transaksi dan ketersediaan armada diperbarui.

---

## 3.3.2.12 Activity Diagram: Verifikasi Akun

Activity Diagram ini menggambarkan proses peninjauan dan persetujuan foto SIM Customer oleh Admin.

```mermaid
flowchart TD
    subgraph Swimlane_Admin["Aktor: Admin"]
        L1([Mulai]) --> L2[Memeriksa Foto Dokumen SIM Customer]
        L2 --> L3{Keputusan Admin?}
        L3 -->|Terima| L4[Klik Tombol 'Verifikasi SIM']
        L3 -->|Tolak| L5[Klik Tombol 'Tolak Verifikasi']
    end

    subgraph Swimlane_System["Sistem: Laravel"]
        L4 --> S1[Route POST /admin/users/{id}/verify]
        S1 --> S2[Update User: verification_status=verified, verified_at=now]
        S2 --> S3[Redirect Detail User + Alert SIM Diverifikasi]

        L5 --> S4[Route POST /admin/users/{id}/reject]
        S4 --> S5[Update User: verification_status=unverified & Hapus File SIM]
        S5 --> S6[Redirect Detail User + Alert SIM Ditolak]
    end

    S3 --> L6([Selesai])
    S6 --> L6
```

### Penjelasan Akademis:
- **Tujuan**: Memverifikasi keabsahan lisensi mengemudi (SIM) pengguna sebelum diizinkan menyewa kendaraan.
- **Aktor**: Admin dan Sistem Laravel.
- **Kondisi Awal**: Foto SIM Customer berada pada status `pending`.
- **Alur Proses**: Admin memeriksa fisik foto SIM pada dashboard admin. Jika memenuhi kriteria, Admin menekan 'Verifikasi SIM' dan sistem mengonversi status user menjadi `verified`. Jika ditolak, status diubah menjadi `unverified` dan berkas dihapus.
- **Keputusan**: Keputusan Admin (Terima/Tolak).
- **Kondisi Akhir**: Akun Customer resmi terverifikasi atau ditolak.

---

## 3.3.2.13 Activity Diagram: Verifikasi Pembayaran

Activity Diagram ini menggambarkan proses verifikasi manual oleh Admin terhadap berkas resi bukti transfer bank Customer.

```mermaid
flowchart TD
    subgraph Swimlane_Admin["Aktor: Admin"]
        V1([Mulai]) --> V2[Memeriksa Resi Bukti Transfer Manual Customer]
        V2 --> V3{Keputusan Verifikasi?}
        V3 -->|Terima / Lunas| V4[Klik Tombol 'Verifikasi Pembayaran']
        V3 -->|Tolak / Invalid| V5[Klik Tombol 'Tolak Pembayaran']
    end

    subgraph Swimlane_System["Sistem: Laravel"]
        V4 --> S1[Route POST /admin/bookings/{id}/verify-payment]
        S1 --> S2[Update Booking: payment_status=paid, status=confirmed]
        S2 --> S3[Redirect Detail Booking + Alert Pembayaran Lunas]

        V5 --> S4[Route POST /admin/bookings/{id}/reject-payment]
        S4 --> S5[Reset Booking: payment_proof=null, payment_status=unpaid]
        S5 --> S6[Redirect Detail Booking + Alert Pembayaran Ditolak]
    end

    S3 --> V6([Selesai])
    S6 --> V6
```

### Penjelasan Akademis:
- **Tujuan**: Memastikan dana transfer manual telah diterima pada rekening bank resmi perusahaan.
- **Aktor**: Admin dan Sistem Laravel.
- **Kondisi Awal**: Transaksi booking memiliki resi bukti transfer yang diunggah customer.
- **Alur Proses**: Admin mencocokkan mutasi bank dengan gambar resi. Jika valid, Admin mengonfirmasi pembayaran dan sistem memperbarui status transaksi menjadi `paid` dan `confirmed`. Jika invalid, sistem mereset bukti bayar agar customer mengunggah resi baru.
- **Keputusan**: Hasil Verifikasi Pembayaran (Valid/Invalid).
- **Kondisi Akhir**: Pembayaran terverifikasi lunas atau ditolak.

---

## 3.3.2.14 Activity Diagram: Tugaskan Driver

Activity Diagram ini menggambarkan penugasan pengemudi ke transaksi booking tertentu oleh Admin.

```mermaid
flowchart TD
    subgraph Swimlane_Admin["Aktor: Admin"]
        M1([Mulai]) --> M2[Membuka Detail Booking Tanpa Driver / Ganti Driver]
        M2 --> M3[Pilih Driver dari Dropdown List Driver Available]
        M3 --> M4[Menekan Tombol 'Tugaskan Driver']
    end

    subgraph Swimlane_System["Sistem: Laravel"]
        M4 --> S1[Route POST /admin/bookings/{id}/assign-driver]
        S1 --> S2[Validate driver_id Exists in Drivers Table]
        S2 --> S3{Apakah Driver Bebas Bentrok Jadwal?}
        S3 -->|Bentrok| S4[Tampilkan Error Driver Sudah Ada Tugas Lain]
        S3 -->|Bebas| S5[Update Booking: driver_id=selected_id]
        S5 --> S6[Redirect Detail Booking + Alert Driver Ditugaskan]
    end

    S4 --> M3
    S6 --> M5([Selesai])
```

### Penjelasan Akademis:
- **Tujuan**: Mengalokasikan personil pengemudi pada transaksi sewa yang membutuhkan driver.
- **Aktor**: Admin dan Sistem Laravel.
- **Kondisi Awal**: Transaksi booking terkonfirmasi dan memilih opsi jasa driver.
- **Alur Proses**: Admin memilih driver. Sistem memastikan driver tidak memiliki bentrok jadwal pada rentang tanggal sewa dan merekam `driver_id` pada transaksi.
- **Keputusan**: Ketersediaan Jadwal Driver (Bebas/Bentrok).
- **Kondisi Akhir**: Driver resmi ditugaskan pada transaksi sewa.

---

## 3.3.2.15 Activity Diagram: Lihat & Cetak Laporan

Activity Diagram ini menggambarkan pemantauan laporan transaksi, penyesuaian filter rentang tanggal & status, pengurutan data (*sorting*), serta pencetakan dokumen laporan resmi oleh Admin.

```mermaid
flowchart TD
    subgraph Swimlane_Admin["Aktor: Admin"]
        N1([Mulai]) --> N2[Membuka Halaman Laporan]
        N2 --> N3[Mengatur Filter Tanggal, Status, & Pilihan Sorting]
        N3 --> N4[Menekan Tombol 'Terapkan Filter & Sorting']
        N4 --> N5[Menekan Tombol 'Cetak Laporan']
    end

    subgraph Swimlane_System["Sistem: Laravel"]
        N4 --> S1[Admin\ReportController@index: Query Filter & Sorting Bookings]
        S1 --> S2[Hitung Total Revenue Ter-filter & Summary Matrix]
        S2 --> S3[Render View Laporan dengan Data Ter-filter & Ter-sortir]
        
        N5 --> S4[Admin\ReportController@index dengan Parameter ?print=1]
        S4 --> S5[Render Halaman Khusus Cetak (reports_print.blade.php)]
        S5 --> S6[Trigger Pop-up Window Print Browser (window.print)]
    end

    S3 --> N3
    S6 --> N6([Selesai])
```

### Penjelasan Akademis:
- **Tujuan**: Menyajikan rekapitulasi data transaksi, memfasilitasi pengurutan data (*sorting*), dan mencetak dokumen laporan fisik/PDF.
- **Aktor**: Admin dan Sistem Laravel.
- **Kondisi Awal**: Admin berada di halaman laporan (`/admin/reports`).
- **Alur Proses**: Admin mengatur kriteria filter dan urutan (*sort_by* & *sort_order*). Sistem menyajikan data ter-filter. Saat tombol cetak ditekan, sistem membuka tampilan laporan cetak khusus (*kop surat & ringkasan*) dan memicu fungsi cetak browser.
- **Keputusan**: Opsi Filter & Sorting Data dan Opsi Cetak Laporan.
- **Kondisi Akhir**: Dokumen laporan transaksi berhasil dicetak / disimpan sebagai PDF.

---

## 3.3.2.16 Activity Diagram: Kelola Tugas & Pengantaran

Activity Diagram ini menggambarkan alur Driver dalam memantau daftar tugas penjemputan dan mengawali perjalanan.

```mermaid
flowchart TD
    subgraph Swimlane_Driver["Aktor: Driver"]
        O1([Mulai]) --> O2[Membuka Dashboard / Daftar Tugas Driver]
        O2 --> O3[Pilih Tugas Booking Hari Ini]
        O3 --> O4[Menekan Tombol 'Mulai Penjemputan']
    end

    subgraph Swimlane_System["Sistem: Laravel"]
        O4 --> S1[Route POST /driver/tasks/{id}/start]
        S1 --> S2{Pengecekan Waktu Penjemputan?}
        S2 -->|Belum Masuk Waktu| S3[Error: Belum Waktunya Penjemputan]
        S2 -->|Sudah Waktunya| S4[Update Booking: status=ongoing]
        S4 --> S5[Update Car: status=rented & Driver: status=on_duty]
        S5 --> S6[Redirect Halaman Detail Tugas + Alert Tugas Dimulai]
    end

    S3 --> O3
    S6 --> O5([Selesai])
```

### Penjelasan Akademis:
- **Tujuan**: Memulai pelaksanaan penjemputan unit kendaraan sesuai jadwal.
- **Aktor**: Driver dan Sistem Laravel.
- **Kondisi Awal**: Driver terautentikasi memiliki tugas booking berstatus `confirmed`.
- **Alur Proses**: Driver menekan tombol mulai. Sistem memastikan waktu penjemputan telah tiba, mengonversi status booking menjadi `ongoing`, dan mengubah status mobil menjadi `rented`.
- **Keputusan**: Validasi Waktu Penjemputan (Sudah Waktunya/Belum).
- **Kondisi Akhir**: Perjalanan sewa resmi dimulai.

---

## 3.3.2.17 Activity Diagram: Lihat Riwayat Tugas

Activity Diagram ini menggambarkan alur Driver dalam melihat arsip tugas penjemputan yang telah selesai dilaksanakan.

```mermaid
flowchart TD
    subgraph Swimlane_Driver["Aktor: Driver"]
        P1([Mulai]) --> P2[Membuka Menu Riwayat Tugas Driver]
    end

    subgraph Swimlane_System["Sistem: Laravel"]
        P2 --> S1[Driver\TaskController@history: Query Completed Tasks]
        S1 --> S2[Fetch Bookings WHERE driver_id = Auth::id AND status = completed]
        S2 --> S3[Render Halaman Riwayat Tugas Driver]
    end

    S3 --> P3([Selesai])
```

### Penjelasan Akademis:
- **Tujuan**: Menampilkan daftar rekam jejak tugas pengantaran yang telah diselesaikan.
- **Aktor**: Driver dan Sistem Laravel.
- **Kondisi Awal**: Driver berada di dashboard driver (`/driver/dashboard`).
- **Alur Proses**: Driver memilih tab riwayat. Sistem memfilter transaksi sewa yang ditugaskan kepada driver tersebut dengan status `completed`.
- **Kondisi Akhir**: Tabel riwayat tugas historis tampil di layar.

---

## 3.3.2.18 Activity Diagram: Upload Bukti Pengantaran

Activity Diagram ini menggambarkan pengunggahan foto serah terima/bukti pengantaran kendaraan oleh Driver.

```mermaid
flowchart TD
    subgraph Swimlane_Driver["Aktor: Driver"]
        Q1([Mulai]) --> Q2[Membuka Detail Tugas Ongoing & Unggah Foto Pengantaran]
        Q2 --> Q3[Menekan Tombol 'Selesaikan Tugas & Upload Bukti']
    end

    subgraph Swimlane_System["Sistem: Laravel"]
        Q3 --> S1[Route POST /driver/tasks/{id}/complete]
        S1 --> S2[Validate Image delivery_proof max 5MB]
        S2 --> S3{Validasi Foto?}
        S3 -->|Gagal| S4[Kembalikan Error Validasi Gambar]
        S3 -->|Valid| S5[Simpan File Foto ke Storage Privat (delivery_proofs)]
        S5 --> S6[Update Booking: delivery_proof=path]
        S6 --> S7[Tampilkan Pesan: Bukti Pengantaran Berhasil Diunggah]
    end

    S4 --> Q2
    S7 --> Q4([Selesai])
```

### Penjelasan Akademis:
- **Tujuan**: Merekam dokumen bukti fisik pengantaran unit kendaraan kepada pelanggan.
- **Aktor**: Driver dan Sistem Laravel.
- **Kondisi Awal**: Tugas perjalanan sewa sedang berlangsung (`ongoing`).
- **Alur Proses**: Driver mengambil foto serah terima unit dan mengunggahnya. Sistem memvalidasi berkas, menyimpannya di storage privat, dan mencatat path berkas pada database.
- **Keputusan**: Validasi File Foto (Lolos/Gagal).
- **Kondisi Akhir**: Berkas bukti pengantaran tersimpan.

---

## 3.3.2.19 Activity Diagram: Logout

Activity Diagram ini menggambarkan proses keluar (*logout*) dari sistem oleh pengguna terautentikasi (Customer, Admin, Driver).

```mermaid
flowchart TD
    subgraph Swimlane_User["Aktor: Customer / Admin / Driver"]
        R1([Mulai]) --> R2[Menekan Tombol 'Keluar' / Logout]
    end

    subgraph Swimlane_System["Sistem: Laravel"]
        R2 --> S1[Route POST /logout]
        S1 --> S2[Auth::logout: Hapus Kredensial Otentikasi Sesi]
        S2 --> S3[Session::invalidate: Hapus Seluruh Data Sesi]
        S3 --> S4[Session::regenerateToken: Regenerasi Token CSRF]
        S4 --> S5[Redirect ke Halaman Utama / Beranda]
    end

    S5 --> R3([Selesai])
```

### Penjelasan Akademis:
- **Tujuan**: Mengakhiri sesi pengguna yang sedang aktif dan mengamankan akun dari akses yang tidak disahihkan.
- **Aktor**: Customer, Admin, Driver, dan Sistem Laravel.
- **Kondisi Awal**: Pengguna berada dalam keadaan terautentikasi (*logged in*).
- **Alur Proses**: Pengguna menekan tombol logout. Sistem mencabut otentikasi melalui `Auth::logout()`, membatalkan sesi pengguna (`session()->invalidate()`), membarui token CSRF (`session()->regenerateToken()`), dan melakukan pengarahan (*redirect*) ke halaman beranda publik.
- **Kondisi Akhir**: Sesi pengguna hancur dan pengguna kembali menjadi Guest.
