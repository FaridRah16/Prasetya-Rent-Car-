# Spesifikasi Database

Spesifikasi basis data (kamus data) aplikasi **Prasetya Rent Car** berdasarkan
[Logical Record Structure](09-logical-record-structure.md) dan file migration. Tiap
tabel dirinci: nama, primary key, foreign key, dan daftar field beserta tipe,
panjang, null, dan keterangan.

## Informasi Umum

| Properti | Nilai |
|----------|-------|
| Nama Database | `prasetya_rentcar` |
| DBMS | MySQL / MariaDB |
| Storage Engine | InnoDB (mendukung foreign key) |
| Character Set | `utf8mb4` |
| Collation | `utf8mb4_unicode_ci` |
| Jumlah Tabel Domain | 4 (`users`, `cars`, `drivers`, `bookings`) |
| Pola Primary Key | Surrogate key `id` `BIGINT UNSIGNED AUTO_INCREMENT` |
| Timestamps | `created_at`, `updated_at` (nullable) di semua tabel |

---

## 1. Tabel `users`

- **Primary Key:** `id`
- **Foreign Key:** —
- **Unique:** `email`
- **Fungsi:** menyimpan akun pengguna (admin, customer, driver) sekaligus data verifikasi.

| No | Field | Tipe | Panjang | Null | Default | Key | Keterangan |
|----|-------|------|---------|------|---------|-----|------------|
| 1 | id | bigint unsigned | — | Tidak | auto | PK | Identitas user |
| 2 | name | varchar | 255 | Tidak | — | | Nama lengkap |
| 3 | email | varchar | 255 | Tidak | — | UQ | Email login |
| 4 | email_verified_at | timestamp | — | Ya | NULL | | Verifikasi email (bawaan Laravel) |
| 5 | password | varchar | 255 | Tidak | — | | Hash password |
| 6 | role | enum | admin/customer/driver | Tidak | customer | | Peran pengguna |
| 7 | verification_status | enum | unverified/pending/verified | Tidak | unverified | | Status verifikasi akun |
| 8 | phone | varchar | 255 | Ya | NULL | | Nomor telepon |
| 9 | whatsapp_number | varchar | 20 | Ya | NULL | | Nomor WhatsApp |
| 10 | avatar | varchar | 255 | Ya | NULL | | Path foto profil |
| 11 | sim_photo | varchar | 255 | Ya | NULL | | Path foto SIM (verifikasi) |
| 12 | verified_at | timestamp | — | Ya | NULL | | Waktu diverifikasi admin |
| 13 | remember_token | varchar | 100 | Ya | NULL | | Token "remember me" |
| 14 | created_at | timestamp | — | Ya | NULL | | Waktu dibuat |
| 15 | updated_at | timestamp | — | Ya | NULL | | Waktu diperbarui |

---

## 2. Tabel `cars`

- **Primary Key:** `id`
- **Foreign Key:** —
- **Unique:** `plate_number`
- **Fungsi:** data mobil yang disewakan.

| No | Field | Tipe | Panjang | Null | Default | Key | Keterangan |
|----|-------|------|---------|------|---------|-----|------------|
| 1 | id | bigint unsigned | — | Tidak | auto | PK | Identitas mobil |
| 2 | name | varchar | 255 | Tidak | — | | Nama mobil |
| 3 | brand | varchar | 255 | Tidak | — | | Merek |
| 4 | type | varchar | 255 | Tidak | — | | Jenis (SUV, MPV, dll) |
| 5 | year | year | — | Tidak | — | | Tahun produksi |
| 6 | color | varchar | 255 | Tidak | — | | Warna |
| 7 | plate_number | varchar | 255 | Tidak | — | UQ | Plat nomor |
| 8 | price_per_day | decimal | 10,2 | Tidak | — | | Harga sewa per hari |
| 9 | status | enum | available/rented/maintenance | Tidak | available | | Status mobil |
| 10 | image | varchar | 255 | Ya | NULL | | Foto utama |
| 11 | gallery | text | — | Ya | NULL | | JSON array path foto (cast array) |
| 12 | seats | int | — | Tidak | — | | Jumlah kursi |
| 13 | luggage_capacity | smallint unsigned | — | Ya | NULL | | Kapasitas bagasi |
| 14 | transmission | enum | Manual/Automatic/CVT | Ya | NULL | | Jenis transmisi |
| 15 | fuel | enum | Bensin/Diesel/Hybrid/Listrik | Ya | NULL | | Bahan bakar |
| 16 | fuel_capacity | smallint unsigned | — | Ya | NULL | | Kapasitas bensin dalam liter |
| 17 | description | text | — | Ya | NULL | | Deskripsi |
| 18 | created_at | timestamp | — | Ya | NULL | | Waktu dibuat |
| 19 | updated_at | timestamp | — | Ya | NULL | | Waktu diperbarui |

---

## 3. Tabel `drivers`

- **Primary Key:** `id`
- **Foreign Key:** `user_id` → `users.id` (ON DELETE CASCADE)
- **Unique:** `license_number`
- **Fungsi:** profil driver, terhubung 1:1 ke akun user berperan `driver`.

| No | Field | Tipe | Panjang | Null | Default | Key | Keterangan |
|----|-------|------|---------|------|---------|-----|------------|
| 1 | id | bigint unsigned | — | Tidak | auto | PK | Identitas driver |
| 2 | user_id | bigint unsigned | — | Tidak | — | FK | → `users.id` (cascade) |
| 3 | license_number | varchar | 255 | Tidak | — | UQ | Nomor SIM |
| 4 | status | enum | available/on_duty | Tidak | available | | Status driver |
| 5 | created_at | timestamp | — | Ya | NULL | | Waktu dibuat |
| 6 | updated_at | timestamp | — | Ya | NULL | | Waktu diperbarui |

---

## 4. Tabel `bookings`

- **Primary Key:** `id`
- **Unique:** `order_id`
- **Foreign Key:** `user_id` → `users.id` (**RESTRICT**), `car_id` → `cars.id` (**RESTRICT**), `driver_id` → `users.id` (SET NULL)
- **Fungsi:** transaksi penyewaan mobil sekaligus data pembayaran (Midtrans / transfer manual).

| No | Field | Tipe | Panjang | Null | Default | Key | Keterangan |
|----|-------|------|---------|------|---------|-----|------------|
| 1 | id | bigint unsigned | — | Tidak | auto | PK | Identitas booking |
| 2 | order_id | varchar | 255 | Ya | NULL | UQ | Order id Midtrans (`BOOKING-{id}-{ts}-{rand}`) |
| 3 | snap_token | varchar | 255 | Ya | NULL | | Token Snap Midtrans |
| 4 | user_id | bigint unsigned | — | Tidak | — | FK | Pemesan → `users.id` (restrict) |
| 5 | car_id | bigint unsigned | — | Tidak | — | FK | Mobil → `cars.id` (restrict) |
| 6 | driver_id | bigint unsigned | — | Ya | NULL | FK | Driver → `users.id` (set null) |
| 7 | driver_type | varchar | 255 | Ya | NULL | | Jenis tarif driver (`dalam_kota` / `luar_kota`) |
| 8 | driver_fee | decimal | 10,2 | Tidak | 0 | | Total biaya driver |
| 9 | start_date | date | — | Tidak | — | | Tanggal mulai sewa |
| 10 | pickup_time | time | — | Ya | NULL | | Jam penjemputan |
| 11 | end_date | date | — | Tidak | — | | Tanggal selesai sewa |
| 12 | return_time | time | — | Ya | NULL | | Jam pengembalian |
| 13 | total_days | int | — | Tidak | — | | Total hari (ceil jam/24, min 1) |
| 14 | total_price | decimal | 10,2 | Tidak | — | | `(total_days × price_per_day) + driver_fee` |
| 15 | pickup_location | varchar | 255 | Tidak | — | | Lokasi penjemputan |
| 16 | pickup_lat | decimal | 10,7 | Ya | NULL | | Koordinat lat penjemputan |
| 17 | pickup_lng | decimal | 10,7 | Ya | NULL | | Koordinat lng penjemputan |
| 18 | dropoff_location | varchar | 255 | Tidak | — | | Lokasi pengantaran |
| 19 | dropoff_lat | decimal | 10,7 | Ya | NULL | | Koordinat lat pengantaran |
| 20 | dropoff_lng | decimal | 10,7 | Ya | NULL | | Koordinat lng pengantaran |
| 21 | status | enum | pending/confirmed/ongoing/completed/cancelled | Tidak | pending | | Status booking |
| 22 | payment_status | enum | unpaid/paid | Tidak | unpaid | | Status pembayaran |
| 23 | payment_proof | varchar | 255 | Ya | NULL | | Path bukti transfer manual |
| 24 | payment_proof_uploaded_at | timestamp | — | Ya | NULL | | Waktu bukti manual masuk review admin |
| 25 | payment_window_started_at | timestamp | — | Ya | NULL | | Awal countdown pembayaran |
| 26 | delivery_proof | varchar | 255 | Ya | NULL | | Path bukti pengantaran (driver) |
| 27 | payment_type | varchar | 255 | Ya | NULL | | Tipe pembayaran Midtrans (bank_transfer, gopay, qris) |
| 28 | payment_channel | varchar | 255 | Ya | NULL | | Channel pembayaran (bca, bni, gopay, qris) |
| 29 | transaction_status | varchar | 255 | Ya | NULL | | Status transaksi dari Midtrans |
| 30 | transaction_time | timestamp | — | Ya | NULL | | Waktu transaksi dibuat di Midtrans |
| 31 | settlement_time | timestamp | — | Ya | NULL | | Waktu settlement (pembayaran selesai) |
| 32 | gross_amount | decimal | 10,2 | Ya | NULL | | Gross amount diterima Midtrans (rekonsiliasi) |
| 33 | midtrans_response | json | — | Ya | NULL | | Raw JSON callback Midtrans (audit trail) |
| 34 | notes | text | — | Ya | NULL | | Catatan |
| 35 | created_at | timestamp | — | Ya | NULL | | Waktu dibuat |
| 36 | updated_at | timestamp | — | Ya | NULL | | Waktu diperbarui |

### Index `bookings`

| Nama | Kolom | Tujuan |
|------|-------|--------|
| `bookings_car_status_index` | `car_id`, `status` | Cek slot mobil per status |
| `bookings_driver_status_index` | `driver_id`, `status` | Cek slot driver per status |
| `bookings_status_index` | `status` | Filter daftar booking |
| `bookings_payment_status_index` | `payment_status` | Filter status pembayaran |
| `bookings_car_dates_index` | `car_id`, `start_date`, `end_date` | Pengecekan overlap mobil |
| `bookings_driver_dates_index` | `driver_id`, `start_date`, `end_date` | Pengecekan overlap driver |
| `bookings_created_at_index` | `created_at` | Fallback filter payment window |

> Auto-expire memakai `COALESCE(payment_window_started_at, created_at)` dan mengecualikan
> booking yang `payment_proof_uploaded_at` sudah terisi.

> Tabel `reviews` sudah **dihapus** dari skema (migration `2026_06_21_140000`).

---

## Tabel Pendukung Framework

Tabel berikut dibuat Laravel namun bukan bagian domain bisnis:

| Tabel | Primary Key | Fungsi |
|-------|-------------|--------|
| `password_reset_tokens` | `email` | Token reset password |
| `sessions` | `id` | Penyimpanan session (driver `database`) |
| `cache`, `cache_locks` | `key` | Cache driver database |
| `jobs` | `id` | Antrian job |
| `job_batches` | `id` | Batch job |
| `failed_jobs` | `id` | Job gagal |

> Keterangan: `UQ` = Unique, `PK` = Primary Key, `FK` = Foreign Key. Kolom `Panjang`
> diisi panjang karakter (varchar), presisi,skala (decimal), atau daftar nilai (enum)
> sesuai konteks.
