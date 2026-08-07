# 3.2.4 Normalisasi & 3.2.5 Spesifikasi Basis Data

Dokumen ini berisi penjelasan akademis mengenai proses **Normalisasi Basis Data** (UNF hingga 3NF) dan **Spesifikasi Detail Basis Data (Kamus Data)** untuk seluruh tabel domain aplikasi **Prasetya Rent Car**.

---

## 3.2.4 Normalisasi Basis Data

Normalisasi adalah teknik analisis data yang mengorganisasikan atribut-atribut data dengan menghilangkan inkonsistensi dan anomali (*insertion, deletion, update anomaly*).

### 1. Unnormalized Form (UNF)
Pada bentuk UNF, seluruh data pemesanan, pengguna, kendaraan, dan pembayaran berada dalam satu bentuk data mentah yang belum terstruktur dan mengandung pengulangan grup data (*repeating groups*).

| Data Unnormalized (UNF) |
|---|
| `No_Booking`, `Tanggal_Booking`, `Nama_Customer`, `Email_Customer`, `No_HP`, `Foto_SIM`, `Status_Verifikasi`, `Nama_Mobil`, `Plat_Nomor`, `Harga_Per_Hari`, `Warna`, `Tipe_Mobil`, `Nama_Driver`, `No_SIM_Driver`, `Tarif_Driver`, `Total_Hari`, `Total_Harga`, `Metode_Bayar`, `Status_Bayar`, `Order_ID_Midtrans` |

### 2. First Normal Form (1NF)
Bentuk 1NF dicapai dengan menghilangkan pengulangan grup (*repeating groups*) dan memastikan setiap kolom hanya berisi nilai atomic (tunggal/tidak berulang).

| Nama Tabel (1NF) | Atribut / Kolom | Primary Key |
|---|---|---|
| `USERS` | `id`, `name`, `email`, `password`, `role`, `verification_status`, `phone`, `whatsapp_number`, `avatar`, `sim_photo`, `verified_at` | `id` |
| `CARS` | `id`, `name`, `brand`, `type`, `year`, `color`, `plate_number`, `price_per_day`, `status`, `image`, `gallery`, `seats`, `transmission`, `fuel` | `id` |
| `DRIVERS` | `id`, `user_id`, `license_number`, `status` | `id` |
| `BOOKINGS` | `id`, `order_id`, `user_id`, `car_id`, `driver_id`, `start_date`, `end_date`, `total_days`, `total_price`, `status`, `payment_status`, `payment_proof` | `id` |

### 3. Second Normal Form (2NF)
Bentuk 2NF dicapai jika relasi sudah memenuhi 1NF dan seluruh atribut bukan kunci (*non-key attributes*) memiliki ketergantungan fungsional penuh (*Full Functional Dependency*) terhadap Primary Key, bukan sebagian (*Partial Dependency*).

- Pada tabel `BOOKINGS`, atribut `total_price`, `start_date`, dan `status` bergantung penuh pada `id` (Booking ID), bukan hanya pada `user_id` atau `car_id`.
- Data entitas mobil diisolasi pada entitas `CARS` dan data entitas pengguna diisolasi pada `USERS`.

### 4. Third Normal Form (3NF)
Bentuk 3NF dicapai jika relasi memenuhi 2NF dan tidak memiliki ketergantungan transitif (*Transitive Dependency*), yaitu kondisi di mana atribut non-key bergantung pada atribut non-key lainnya.

> **Alasan Akademis Pencapaian 3NF:**
> 1. Atribut seperti `driver_fee` dan `driver_type` disimpan secara eksplisit pada tabel `BOOKINGS` saat transaksi terjadi untuk mencegah ketergantungan transitif terhadap perubahan harga global di masa depan.
> 2. Seluruh atribut non-primary-key pada tabel `USERS`, `CARS`, `DRIVERS`, dan `BOOKINGS` hanya bergantung langsung pada Primary Key masing-masing tabel. Dengan demikian, skema basis data **Prasetya Rent Car** telah memenuhi standar **3NF**.

---

## 3.2.5 Spesifikasi Basis Data (Kamus Data)

| Properti | Informasi |
|---|---|
| **Nama Database** | `prasetya_rentcar` |
| **DBMS / Engine** | MySQL / MariaDB (Engine: InnoDB) |
| **Character Set** | `utf8mb4_unicode_ci` |

---

### 1. Tabel `users`
**Fungsi**: Menyimpan data akun pengguna (Admin, Customer, Driver) dan status verifikasi SIM.  
**Primary Key**: `id`  
**Foreign Key**: —  

| No | Nama Field | Tipe Data | Panjang | Null | Default | Key | Keterangan |
|---|---|---|---|---|---|---|---|
| 1 | `id` | bigint unsigned | — | Tidak | *Auto* | **PK** | ID Unik Pengguna |
| 2 | `name` | varchar | 100 | Tidak | — | — | Nama Lengkap Pengguna |
| 3 | `email` | varchar | 150 | Tidak | — | **UK** | Email Login (Unik) |
| 4 | `email_verified_at` | timestamp | — | Ya | `NULL` | — | Timestamp Verifikasi Email |
| 5 | `password` | varchar | 255 | Tidak | — | — | Password Ter-hash (Bcrypt) |
| 6 | `role` | enum | `admin`,`customer`,`driver` | Tidak | `customer` | — | Peran Hak Akses Pengguna |
| 7 | `verification_status` | enum | `unverified`,`pending`,`verified` | Tidak | `unverified` | — | Status Verifikasi Identitas |
| 8 | `phone` | varchar | 20 | Ya | `NULL` | — | Nomor Telepon Pengguna |
| 9 | `whatsapp_number` | varchar | 20 | Ya | `NULL` | — | Nomor WhatsApp Pengguna |
| 10 | `avatar` | varchar | 255 | Ya | `NULL` | — | Path File Foto Profil |
| 11 | `sim_photo` | varchar | 255 | Ya | `NULL` | — | Path File Foto SIM |
| 12 | `verified_at` | timestamp | — | Ya | `NULL` | — | Timestamp Waktu Verifikasi |
| 13 | `remember_token` | varchar | 100 | Ya | `NULL` | — | Token Sesi Ingin Diingat |
| 14 | `created_at` | timestamp | — | Ya | `NULL` | — | Timestamp Akun Dibuat |
| 15 | `updated_at` | timestamp | — | Ya | `NULL` | — | Timestamp Perubahan Terakhir |

---

### 2. Tabel `cars`
**Fungsi**: Menyimpan data katalog kendaraan mobil yang disewakan.  
**Primary Key**: `id`  
**Foreign Key**: —  

| No | Nama Field | Tipe Data | Panjang | Null | Default | Key | Keterangan |
|---|---|---|---|---|---|---|---|
| 1 | `id` | bigint unsigned | — | Tidak | *Auto* | **PK** | ID Unik Kendaraan |
| 2 | `name` | varchar | 100 | Tidak | — | — | Nama Seri Kendaraan |
| 3 | `brand` | varchar | 50 | Tidak | — | — | Merek Kendaraan |
| 4 | `type` | varchar | 30 | Tidak | — | — | Tipe Kendaraan (SUV/MPV) |
| 5 | `year` | year | 4 | Tidak | — | — | Tahun Pembuatan |
| 6 | `color` | varchar | 30 | Tidak | — | — | Warna Kendaraan |
| 7 | `plate_number` | varchar | 15 | Tidak | — | **UK** | Nomor Polisi (Unik) |
| 8 | `price_per_day` | decimal | 10,2 | Tidak | — | — | Harga Sewa per Hari (Rp) |
| 9 | `status` | enum | `available`,`rented`,`maintenance` | Tidak | `available` | — | Status Operasional Mobil |
| 10 | `image` | varchar | 255 | Ya | `NULL` | — | Path Foto Utama Mobil |
| 11 | `gallery` | text | — | Ya | `NULL` | — | JSON Array Path Galeri Foto |
| 12 | `seats` | int | — | Tidak | — | — | Jumlah Kursi Penumpang |
| 13 | `luggage_capacity` | smallint unsigned | — | Ya | `NULL` | — | Kapasitas Bagasi |
| 14 | `transmission` | enum | `Manual`,`Automatic`,`CVT` | Ya | `NULL` | — | Jenis Transmisi Mobil |
| 15 | `fuel` | enum | `Bensin`,`Diesel`,`Hybrid`,`Listrik` | Ya | `NULL` | — | Tipe Bahan Bakar |
| 16 | `fuel_capacity` | smallint unsigned | — | Ya | `NULL` | — | Kapasitas Bensin (Liter) |
| 17 | `description` | text | — | Ya | `NULL` | — | Deskripsi Tambahan Mobil |
| 18 | `created_at` | timestamp | — | Ya | `NULL` | — | Timestamp Data Dibuat |
| 19 | `updated_at` | timestamp | — | Ya | `NULL` | — | Timestamp Perubahan Terakhir |

---

### 3. Tabel `drivers`
**Fungsi**: Menyimpan data profil pengemudi yang terhubung ke akun User.  
**Primary Key**: `id`  
**Foreign Key**: `user_id` → `users.id`  

| No | Nama Field | Tipe Data | Panjang | Null | Default | Key | Keterangan |
|---|---|---|---|---|---|---|---|
| 1 | `id` | bigint unsigned | — | Tidak | *Auto* | **PK** | ID Unik Profil Driver |
| 2 | `user_id` | bigint unsigned | — | Tidak | — | **FK** | Referensi Akun `users.id` (`CASCADE`) |
| 3 | `license_number` | varchar | 30 | Tidak | — | **UK** | Nomor SIM Driver (Unik) |
| 4 | `status` | enum | `available`,`on_duty` | Tidak | `available` | — | Status Penugasan Driver |
| 5 | `created_at` | timestamp | — | Ya | `NULL` | — | Timestamp Profil Dibuat |
| 6 | `updated_at` | timestamp | — | Ya | `NULL` | — | Timestamp Perubahan Terakhir |

---

### 4. Tabel `bookings`
**Fungsi**: Menyimpan rincian transaksi sewa, status pembayaran, dan data logistik.  
**Primary Key**: `id`  
**Foreign Key**: `user_id` → `users.id`, `car_id` → `cars.id`, `driver_id` → `users.id`  

| No | Nama Field | Tipe Data | Panjang | Null | Default | Key | Keterangan |
|---|---|---|---|---|---|---|---|
| 1 | `id` | bigint unsigned | — | Tidak | *Auto* | **PK** | ID Unik Booking |
| 2 | `order_id` | varchar | 100 | Ya | `NULL` | **UK** | Order ID Payment Gateway |
| 3 | `snap_token` | varchar | 255 | Ya | `NULL` | — | Token Snap Midtrans |
| 4 | `user_id` | bigint unsigned | — | Tidak | — | **FK** | Referensi Customer (`RESTRICT`) |
| 5 | `car_id` | bigint unsigned | — | Tidak | — | **FK** | Referensi Kendaraan (`RESTRICT`) |
| 6 | `driver_id` | bigint unsigned | — | Ya | `NULL` | **FK** | Referensi Driver (`SET NULL`) |
| 7 | `driver_type` | varchar | 30 | Ya | `NULL` | — | Jenis Lokasi (`dalam_kota`/`luar_kota`) |
| 8 | `driver_fee` | decimal | 10,2 | Tidak | `0.00` | — | Biaya Jasa Driver |
| 9 | `start_date` | date | — | Tidak | — | **Index** | Tanggal Mulai Sewa |
| 10 | `pickup_time` | time | — | Ya | `NULL` | — | Jam Penjemputan |
| 11 | `end_date` | date | — | Tidak | — | **Index** | Tanggal Selesai Sewa |
| 12 | `return_time` | time | — | Ya | `NULL` | — | Jam Pengembalian |
| 13 | `total_days` | int | — | Tidak | — | — | Total Durasi Hari |
| 14 | `total_price` | decimal | 10,2 | Tidak | — | — | Total Biaya Transaksi (Rp) |
| 15 | `pickup_location` | varchar | 255 | Tidak | — | — | Alamat Penjemputan |
| 16 | `pickup_lat` | decimal | 10,7 | Ya | `NULL` | — | Latitude Penjemputan |
| 17 | `pickup_lng` | decimal | 10,7 | Ya | `NULL` | — | Longitude Penjemputan |
| 18 | `dropoff_location` | varchar | 255 | Tidak | — | — | Alamat Pengantaran |
| 19 | `dropoff_lat` | decimal | 10,7 | Ya | `NULL` | — | Latitude Pengantaran |
| 20 | `dropoff_lng` | decimal | 10,7 | Ya | `NULL` | — | Longitude Pengantaran |
| 21 | `status` | enum | `pending`,`confirmed`,`ongoing`,`completed`,`cancelled` | Tidak | `pending` | **Index** | Status Progres Transaksi |
| 22 | `payment_status` | enum | `unpaid`,`paid` | Tidak | `unpaid` | **Index** | Status Pelunasan Bayar |
| 23 | `payment_proof` | varchar | 255 | Ya | `NULL` | — | Path Bukti Transfer Manual |
| 24 | `payment_proof_uploaded_at` | timestamp | — | Ya | `NULL` | — | Waktu Upload Bukti Manual |
| 25 | `payment_window_started_at` | timestamp | — | Ya | `NULL` | — | Awal Countdown Batas Bayar |
| 26 | `delivery_proof` | varchar | 255 | Ya | `NULL` | — | Path Bukti Pengantaran Driver |
| 27 | `payment_type` | varchar | 30 | Ya | `NULL` | — | Metode Pembayaran (`qris`/`bank_transfer`) |
| 28 | `payment_channel` | varchar | 30 | Ya | `NULL` | — | Channel Bank/E-wallet |
| 29 | `transaction_status` | varchar | 30 | Ya | `NULL` | — | Status Callback Midtrans |
| 30 | `transaction_time` | timestamp | — | Ya | `NULL` | — | Waktu Transaksi Midtrans |
| 31 | `settlement_time` | timestamp | — | Ya | `NULL` | — | Waktu Pelunasan Midtrans |
| 32 | `gross_amount` | decimal | 10,2 | Ya | `NULL` | — | Total Gross Nominal Midtrans |
| 33 | `midtrans_response` | json | — | Ya | `NULL` | — | Payload JSON Raw Response |
| 34 | `notes` | text | — | Ya | `NULL` | — | Catatan Pesanan |
| 35 | `payment_notification_sent_at` | timestamp | — | Ya | `NULL` | — | Timestamp Pengiriman Notifikasi |
| 36 | `created_at` | timestamp | — | Ya | `NULL` | **Index** | Timestamp Transaksi Dibuat |
| 37 | `updated_at` | timestamp | — | Ya | `NULL` | — | Timestamp Perubahan Terakhir |
