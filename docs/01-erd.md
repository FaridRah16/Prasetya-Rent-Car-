# 3.2.1 Entity Relationship Diagram (ERD)

Entity Relationship Diagram (ERD) menggambarkan struktur logis basis data aplikasi **Prasetya Rent Car**, yang mencakup entitas inti, atribut, kunci utama (*Primary Key*), kunci tamu (*Foreign Key*), kardinalitas, serta aturan keterhubungan (*optionality*) antar entitas.

> **Catatan Akademis & Domain Sistem:**
> 1. Domain basis data aplikasi terdiri dari **4 entitas utama**: `USERS`, `CARS`, `DRIVERS`, dan `BOOKINGS`. Entitas `Review` telah dihapus secara permanen dari skema sistem (tabel `reviews` di-drop via migration).
> 2. Tabel pendukung bawaan framework Laravel (`sessions`, `password_reset_tokens`, `cache`, `jobs`) tidak dimasukkan ke dalam ERD karena merupakan tabel utilitas teknis framework dan bukan bagian dari domain bisnis aplikasi.
> 3. Kunci tamu `bookings.driver_id` mereferensikan **`users.id`** (bukan `drivers.id`), karena penugasan driver dilakukan langsung terhadap akun pengguna yang memiliki peran (*role*) `driver`. Profil spesifik driver dikelola tersendiri pada entitas `DRIVERS` yang terhubung ke `USERS` via `drivers.user_id`.

```mermaid
erDiagram
    USERS ||--o{ BOOKINGS : "membuat (user_id)"
    USERS ||--o| DRIVERS : "memiliki profil (user_id)"
    USERS ||--o{ BOOKINGS : "ditugaskan sbg driver (driver_id)"
    CARS  ||--o{ BOOKINGS : "disewa pada (car_id)"

    USERS {
        bigint id PK "Auto Increment"
        string name "len 100"
        string email UK "len 150"
        timestamp email_verified_at "nullable"
        string password "len 255"
        enum role "admin|customer|driver — default customer"
        enum verification_status "unverified|pending|verified — default unverified"
        string phone "nullable, len 20"
        string whatsapp_number "nullable, len 20"
        string avatar "nullable, len 255"
        string sim_photo "nullable, len 255 — foto SIM"
        timestamp verified_at "nullable"
        string remember_token "nullable, len 100"
        timestamp created_at "nullable"
        timestamp updated_at "nullable"
    }

    CARS {
        bigint id PK "Auto Increment"
        string name "len 100"
        string brand "len 50"
        string type "len 30"
        year year "Tahun produksi"
        string color "len 30"
        string plate_number UK "len 15 — nomor polisi"
        decimal price_per_day "10,2"
        enum status "available|rented|maintenance — default available"
        string image "nullable, len 255"
        text gallery "nullable, cast array"
        int seats "Jumlah kursi"
        smallint luggage_capacity "nullable — kapasitas bagasi"
        enum transmission "Manual|Automatic|CVT — nullable"
        enum fuel "Bensin|Diesel|Hybrid|Listrik — nullable"
        smallint fuel_capacity "nullable — liter bensin"
        text description "nullable"
        timestamp created_at "nullable"
        timestamp updated_at "nullable"
    }

    DRIVERS {
        bigint id PK "Auto Increment"
        bigint user_id FK "-> users.id (CASCADE)"
        string license_number UK "len 30 — nomor SIM"
        enum status "available|on_duty — default available"
        timestamp created_at "nullable"
        timestamp updated_at "nullable"
    }

    BOOKINGS {
        bigint id PK "Auto Increment"
        string order_id UK "nullable, len 100 — order ID Midtrans"
        string snap_token "nullable, len 255 — token Snap Midtrans"
        bigint user_id FK "-> users.id (RESTRICT)"
        bigint car_id FK "-> cars.id (RESTRICT)"
        bigint driver_id FK "-> users.id (SET NULL, nullable)"
        string driver_type "nullable, len 30 — dalam_kota|luar_kota"
        decimal driver_fee "10,2 — default 0"
        date start_date "Tanggal mulai sewa"
        time pickup_time "nullable — jam penjemputan"
        date end_date "Tanggal selesai sewa"
        time return_time "nullable — jam pengembalian"
        int total_days "Total hari sewa"
        decimal total_price "10,2 — total biaya"
        string pickup_location "len 255 — alamat jemput"
        decimal pickup_lat "10,7 nullable — lat jemput"
        decimal pickup_lng "10,7 nullable — lng jemput"
        string dropoff_location "len 255 — alamat antar"
        decimal dropoff_lat "10,7 nullable — lat antar"
        decimal dropoff_lng "10,7 nullable — lng antar"
        enum status "pending|confirmed|ongoing|completed|cancelled"
        enum payment_status "unpaid|paid — default unpaid"
        string payment_proof "nullable, len 255 — bukti transfer manual"
        timestamp payment_proof_uploaded_at "nullable — waktu upload bukti"
        timestamp payment_window_started_at "nullable — awal countdown bayar"
        string delivery_proof "nullable, len 255 — bukti antar driver"
        string payment_type "nullable, len 30 — bank_transfer|gopay|qris"
        string payment_channel "nullable, len 30 — bca|bni|gopay|qris"
        string transaction_status "nullable, len 30 — status transaksi Midtrans"
        timestamp transaction_time "nullable"
        timestamp settlement_time "nullable"
        decimal gross_amount "10,2 nullable"
        json midtrans_response "nullable — raw callback JSON"
        text notes "nullable — catatan khusus"
        timestamp payment_notification_sent_at "nullable"
        timestamp created_at "nullable"
        timestamp updated_at "nullable"
    }
```

---

## Penjelasan Relasi Entitas

| Relasi Entitas | Kardinalitas | Foreign Key | Aturan Integrity (*On Delete*) | Penjelasan Akademis |
|---|---|---|---|---|
| **USERS → BOOKINGS** *(Pemesan)* | **1 : N** | `bookings.user_id` | **`ON DELETE RESTRICT`** | Satu pengguna (*Customer*) dapat melakukan banyak pemesanan kendaraan. Aturan `RESTRICT` menjamin data histori transaksi tidak hilang dan pengguna tidak bisa dihapus jika memiliki transaksi aktif. |
| **USERS → DRIVERS** *(Profil)* | **1 : 1** | `drivers.user_id` | **`ON DELETE CASCADE`** | Pengguna yang berperan sebagai driver memiliki tepat 1 profil driver. Jika akun pengguna dihapus, profil driver terkait otomatis terhapus (`CASCADE`). |
| **USERS → BOOKINGS** *(Driver)* | **1 : N** | `bookings.driver_id` | **`ON DELETE SET NULL`** | Satu akun driver dapat ditugaskan pada banyak transaksi booking. Jika akun driver dihapus, kolom `driver_id` pada transaksi terkait diisi `NULL` tanpa menghapus histori booking. |
| **CARS → BOOKINGS** | **1 : N** | `bookings.car_id` | **`ON DELETE RESTRICT`** | Satu unit mobil dapat disewa dalam banyak transaksi booking berurutan. Aturan `RESTRICT` mencegah penghapusan unit mobil yang memiliki riwayat sewa. |

---

## Catatan Atribut Khusus Skema Basis Data

1. **Integrasi Midtrans Payment Gateway**:
   - `order_id`: Kode unik transaksi pembayaran dengan format `BOOKING-{id}-{timestamp}-{rand}`.
   - `snap_token`: Token autentikasi halaman Snap Midtrans.
   - `transaction_status`: Status pembayaran real-time dari callback webhook Midtrans (`settlement`, `pending`, `expire`, `cancel`, `deny`).

2. **Skema Pembayaran Manual & Windowing**:
   - `payment_proof_uploaded_at`: Penanda waktu saat bukti transfer manual diunggah oleh customer untuk diproses review admin.
   - `payment_window_started_at`: Timestamp acuan countdown batas waktu pembayaran. Jika admin menolak bukti transfer, timestamp ini di-reset ke `now()` untuk memberikan jendela pembayaran baru.

3. **Komputasi Tarif & Audit Driver**:
   - `driver_type` & `driver_fee`: Menyimpan jenis pilihan lokasi (`dalam_kota` / `luar_kota`) dan total biaya driver secara permanen pada transaksi booking agar nilai transaksi tidak berubah jika tarif global diubah di kemudian hari.
