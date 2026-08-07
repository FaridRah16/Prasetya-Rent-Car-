# Struktur Detail Tabel Basis Data

Struktur detail setiap tabel domain pada aplikasi **Prasetya Rent Car** disusun berdasarkan file migration dan skema basis data terkini. Tipe data, panjang kolom (*length*), nullability, nilai default, dan constraint diambil 100% dari definisi `Schema::create` dan `Schema::table`.

---

## 1. Tabel `users`

Tabel `users` berfungsi menyimpan data akun seluruh pengguna aplikasi (Admin, Customer, dan Driver) beserta status verifikasi akun.

| Nama Kolom | Tipe Data | Panjang / Format | Nullable | Default Value | Constraint / Key | Keterangan Akademis |
|---|---|---|---|---|---|---|
| `id` | bigint unsigned | — | **TIDAK** | *Auto Increment* | **Primary Key** | Identitas unik pengguna |
| `name` | varchar | 100 | **TIDAK** | — | — | Nama lengkap pengguna |
| `email` | varchar | 150 | **TIDAK** | — | **UNIQUE** | Email untuk login & notifikasi |
| `email_verified_at` | timestamp | — | **YA** | `NULL` | — | Waktu verifikasi email bawaan Laravel |
| `password` | varchar | 255 | **TIDAK** | — | — | Password ter-hash (Bcrypt/Argon2) |
| `role` | enum | `admin`, `customer`, `driver` | **TIDAK** | `customer` | — | Peran pengguna dalam sistem |
| `verification_status` | enum | `unverified`, `pending`, `verified` | **TIDAK** | `unverified` | — | Status verifikasi identitas |
| `phone` | varchar | 20 | **YA** | `NULL` | — | Nomor telepon utama |
| `whatsapp_number` | varchar | 20 | **YA** | `NULL` | — | Nomor WhatsApp untuk kontak |
| `avatar` | varchar | 255 | **YA** | `NULL` | — | Path file foto profil |
| `sim_photo` | varchar | 255 | **YA** | `NULL` | — | Path file foto SIM untuk verifikasi |
| `verified_at` | timestamp | — | **YA** | `NULL` | — | Waktu akun diverifikasi oleh admin |
| `remember_token` | varchar | 100 | **YA** | `NULL` | — | Token "Remember Me" |
| `created_at` | timestamp | — | **YA** | `NULL` | — | Waktu pendaftaran akun |
| `updated_at` | timestamp | — | **YA** | `NULL` | — | Waktu pembaruan akun terakhir |

---

## 2. Tabel `cars`

Tabel `cars` menyimpan katalog kendaraan/mobil yang disewakan beserta spesifikasi fisik, kapasitas, dan status operasionalnya.

| Nama Kolom | Tipe Data | Panjang / Format | Nullable | Default Value | Constraint / Key | Keterangan Akademis |
|---|---|---|---|---|---|---|
| `id` | bigint unsigned | — | **TIDAK** | *Auto Increment* | **Primary Key** | Identitas unik kendaraan |
| `name` | varchar | 100 | **TIDAK** | — | — | Nama/seri mobil |
| `brand` | varchar | 50 | **TIDAK** | — | — | Merek kendaraan (Toyota, Honda, dll) |
| `type` | varchar | 30 | **TIDAK** | — | — | Tipe kendaraan (SUV, MPV, Sedan) |
| `year` | year | 4 | **TIDAK** | — | — | Tahun pembuatan kendaraan |
| `color` | varchar | 30 | **TIDAK** | — | — | Warna kendaraan |
| `plate_number` | varchar | 15 | **TIDAK** | — | **UNIQUE** | Nomor polisi kendaraan |
| `price_per_day` | decimal | 10,2 | **TIDAK** | — | — | Harga sewa per hari (Rp) |
| `status` | enum | `available`, `rented`, `maintenance` | **TIDAK** | `available` | — | Status operasional kendaraan |
| `image` | varchar | 255 | **YA** | `NULL` | — | Path foto utama kendaraan |
| `gallery` | text | — | **YA** | `NULL` | — | JSON array path foto galeri |
| `seats` | int | — | **TIDAK** | — | — | Kapasitas tempat duduk (kursi) |
| `luggage_capacity` | smallint unsigned | — | **YA** | `NULL` | — | Kapasitas bagasi kendaraan |
| `transmission` | enum | `Manual`, `Automatic`, `CVT` | **YA** | `NULL` | — | Jenis transmisi kendaraan |
| `fuel` | enum | `Bensin`, `Diesel`, `Hybrid`, `Listrik` | **YA** | `NULL` | — | Jenis bahan bakar |
| `fuel_capacity` | smallint unsigned | — | **YA** | `NULL` | — | Kapasitas tangki bensin (Liter) |
| `description` | text | — | **YA** | `NULL` | — | Deskripsi lengkap kendaraan |
| `created_at` | timestamp | — | **YA** | `NULL` | — | Waktu penginputan kendaraan |
| `updated_at` | timestamp | — | **YA** | `NULL` | — | Waktu pembaruan kendaraan terakhir |

---

## 3. Tabel `drivers`

Tabel `drivers` menyimpan profil pengemudi yang terhubung secara 1:1 dengan akun pengguna yang memiliki peran `driver`.

| Nama Kolom | Tipe Data | Panjang / Format | Nullable | Default Value | Constraint / Key | Keterangan Akademis |
|---|---|---|---|---|---|---|
| `id` | bigint unsigned | — | **TIDAK** | *Auto Increment* | **Primary Key** | Identitas unik driver |
| `user_id` | bigint unsigned | — | **TIDAK** | — | **Foreign Key** | Referensi ke `users.id` (`CASCADE`) |
| `license_number` | varchar | 30 | **TIDAK** | — | **UNIQUE** | Nomor SIM pengemudi |
| `status` | enum | `available`, `on_duty` | **TIDAK** | `available` | — | Status tugas driver |
| `created_at` | timestamp | — | **YA** | `NULL` | — | Waktu pendaftaran driver |
| `updated_at` | timestamp | — | **YA** | `NULL` | — | Waktu pembaruan driver terakhir |

---

## 4. Tabel `bookings`

Tabel `bookings` menyimpan transaksi penyewaan kendaraan, rincian biaya, jadwal, lokasi, status transaksi, serta data pembayaran (Midtrans & Transfer Manual).

| Nama Kolom | Tipe Data | Panjang / Format | Nullable | Default Value | Constraint / Key | Keterangan Akademis |
|---|---|---|---|---|---|---|
| `id` | bigint unsigned | — | **TIDAK** | *Auto Increment* | **Primary Key** | Identitas unik transaksi booking |
| `order_id` | varchar | 100 | **YA** | `NULL` | **UNIQUE** | Order ID unik Payment Gateway |
| `snap_token` | varchar | 255 | **YA** | `NULL` | — | Token Snap Midtrans |
| `user_id` | bigint unsigned | — | **TIDAK** | — | **Foreign Key** | Pemesan → `users.id` (`RESTRICT`) |
| `car_id` | bigint unsigned | — | **TIDAK** | — | **Foreign Key** | Mobil → `cars.id` (`RESTRICT`) |
| `driver_id` | bigint unsigned | — | **YA** | `NULL` | **Foreign Key** | Driver → `users.id` (`SET NULL`) |
| `driver_type` | varchar | 30 | **YA** | `NULL` | — | Tarif driver (`dalam_kota`/`luar_kota`) |
| `driver_fee` | decimal | 10,2 | **TIDAK** | `0.00` | — | Total biaya jasa driver |
| `start_date` | date | — | **TIDAK** | — | **Index** | Tanggal mulai sewa |
| `pickup_time` | time | — | **YA** | `NULL` | — | Jam penjemputan |
| `end_date` | date | — | **TIDAK** | — | **Index** | Tanggal selesai sewa |
| `return_time` | time | — | **YA** | `NULL` | — | Jam pengembalian |
| `total_days` | int | — | **TIDAK** | — | — | Total durasi hari sewa |
| `total_price` | decimal | 10,2 | **TIDAK** | — | — | Total harga transaksi sewa (Rp) |
| `pickup_location` | varchar | 255 | **TIDAK** | — | — | Alamat penjemputan |
| `pickup_lat` | decimal | 10,7 | **YA** | `NULL` | — | Koordinat latitude penjemputan |
| `pickup_lng` | decimal | 10,7 | **YA** | `NULL` | — | Koordinat longitude penjemputan |
| `dropoff_location` | varchar | 255 | **TIDAK** | — | — | Alamat pengantaran/pengembalian |
| `dropoff_lat` | decimal | 10,7 | **YA** | `NULL` | — | Koordinat latitude pengantaran |
| `dropoff_lng` | decimal | 10,7 | **YA** | `NULL` | — | Koordinat longitude pengantaran |
| `status` | enum | `pending`, `confirmed`, `ongoing`, `completed`, `cancelled` | **TIDAK** | `pending` | **Index** | Status progres transaksi booking |
| `payment_status` | enum | `unpaid`, `paid` | **TIDAK** | `unpaid` | **Index** | Status pelunasan pembayaran |
| `payment_proof` | varchar | 255 | **YA** | `NULL` | — | Path berkas bukti transfer manual |
| `payment_proof_uploaded_at` | timestamp | — | **YA** | `NULL` | — | Waktu upload bukti transfer manual |
| `payment_window_started_at` | timestamp | — | **YA** | `NULL` | — | Awal hitung mundur batas bayar |
| `delivery_proof` | varchar | 255 | **YA** | `NULL` | — | Path bukti pengantaran dari driver |
| `payment_type` | varchar | 30 | **YA** | `NULL` | — | Metode bayar (`bank_transfer`, `qris`) |
| `payment_channel` | varchar | 30 | **YA** | `NULL` | — | Bank/channel (`bca`, `bni`, `gopay`) |
| `transaction_status` | varchar | 30 | **YA** | `NULL` | — | Status transaksi dari Midtrans |
| `transaction_time` | timestamp | — | **YA** | `NULL` | — | Waktu transaksi dibuat di Midtrans |
| `settlement_time` | timestamp | — | **YA** | `NULL` | — | Waktu pelunasan Midtrans |
| `gross_amount` | decimal | 10,2 | **YA** | `NULL` | — | Jumlah nominal diterima Midtrans |
| `midtrans_response` | json | — | **YA** | `NULL` | — | Raw JSON callback respons Midtrans |
| `notes` | text | — | **YA** | `NULL` | — | Catatan khusus pesanan |
| `payment_notification_sent_at` | timestamp | — | **YA** | `NULL` | — | Timestamp pengiriman notifikasi |
| `created_at` | timestamp | — | **YA** | `NULL` | **Index** | Waktu pembuatan transaksi |
| `updated_at` | timestamp | — | **YA** | `NULL` | — | Waktu pembaruan transaksi terakhir |

---

## Indeks Berkelompok (*Composite Indexes*) Pada Tabel `bookings`

Untuk mengoptimalkan kinerja query pengecekan *schedule overlap* (bentrok tanggal) dan pencarian filter transaksi, berikut adalah daftar indeks yang diterapkan:

| Nama Indeks | Daftar Kolom | Tujuan Optimasi Akademis |
|---|---|---|
| `bookings_car_status_index` | `car_id`, `status` | Mempercepat pencarian status mobil per transaksi |
| `bookings_driver_status_index` | `driver_id`, `status` | Mempercepat pencarian ketersediaan tugas driver |
| `bookings_status_index` | `status` | Mempercepat filter daftar booking per status progres |
| `bookings_payment_status_index` | `payment_status` | Mempercepat filter booking belum lunas / lunas |
| `bookings_car_dates_index` | `car_id`, `start_date`, `end_date` | Mempercepat validasi ketersediaan tanggal mobil saat booking |
| `bookings_driver_dates_index` | `driver_id`, `start_date`, `end_date` | Mempercepat validasi ketersediaan jadwal tugas driver |
| `bookings_created_at_index` | `created_at` | Mempercepat sorting laporan dan hitung batas waktu pembayaran |
