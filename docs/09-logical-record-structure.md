# 3.2.3 Logical Record Structure (LRS)

Logical Record Structure (LRS) menggambarkan struktur logis basis data hasil transformasi ERD. Setiap entitas direpresentasikan sebagai **record** lengkap dengan atribut, penanda **Primary Key (PK)**, **Foreign Key (FK)**, **Unique Key (UK)**, serta kardinalitas relasi antar record.

---

## 1. Visualisasi Logical Record Structure (Mermaid Diagram)

```mermaid
erDiagram
    users ||--o| drivers  : "user_id (CASCADE)"
    users ||--o{ bookings : "user_id (RESTRICT)"
    users ||--o{ bookings : "driver_id (SET NULL)"
    cars  ||--o{ bookings : "car_id (RESTRICT)"

    users {
        bigint id PK
        varchar name "len 100"
        varchar email UK "len 150"
        timestamp email_verified_at
        varchar password "len 255"
        enum role
        enum verification_status
        varchar phone "len 20"
        varchar whatsapp_number "len 20"
        varchar avatar "len 255"
        varchar sim_photo "len 255"
        timestamp verified_at
        varchar remember_token "len 100"
        timestamp created_at
        timestamp updated_at
    }

    cars {
        bigint id PK
        varchar name "len 100"
        varchar brand "len 50"
        varchar type "len 30"
        year year
        varchar color "len 30"
        varchar plate_number UK "len 15"
        decimal price_per_day "10,2"
        enum status
        varchar image "len 255"
        text gallery
        int seats
        smallint luggage_capacity
        enum transmission
        enum fuel
        smallint fuel_capacity
        text description
        timestamp created_at
        timestamp updated_at
    }

    drivers {
        bigint id PK
        bigint user_id FK
        varchar license_number UK "len 30"
        enum status
        timestamp created_at
        timestamp updated_at
    }

    bookings {
        bigint id PK
        varchar order_id UK "len 100"
        varchar snap_token "len 255"
        bigint user_id FK
        bigint car_id FK
        bigint driver_id FK
        varchar driver_type "len 30"
        decimal driver_fee "10,2"
        date start_date
        time pickup_time
        date end_date
        time return_time
        int total_days
        decimal total_price "10,2"
        varchar pickup_location "len 255"
        decimal pickup_lat "10,7"
        decimal pickup_lng "10,7"
        varchar dropoff_location "len 255"
        decimal dropoff_lat "10,7"
        decimal dropoff_lng "10,7"
        enum status
        enum payment_status
        varchar payment_proof "len 255"
        timestamp payment_proof_uploaded_at
        timestamp payment_window_started_at
        varchar delivery_proof "len 255"
        varchar payment_type "len 30"
        varchar payment_channel "len 30"
        varchar transaction_status "len 30"
        timestamp transaction_time
        timestamp settlement_time
        decimal gross_amount "10,2"
        json midtrans_response
        text notes
        timestamp payment_notification_sent_at
        timestamp created_at
        timestamp updated_at
    }
```

---

## 2. Tabel Ringkasan Kunci Record Basis Data

| Nama Record | Primary Key (PK) | Unique Key (UK) | Foreign Key (FK) | Tabel Acuan Referensi |
|---|---|---|---|---|
| **users** | `id` | `email` | — | — |
| **cars** | `id` | `plate_number` | — | — |
| **drivers** | `id` | `license_number` | `user_id` | `users.id` (`ON DELETE CASCADE`) |
| **bookings** | `id` | `order_id` | `user_id`, `car_id`, `driver_id` | `users.id`, `cars.id`, `users.id` |
