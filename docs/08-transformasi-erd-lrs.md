# 3.2.2 Transformasi ERD ke Logical Record Structure (LRS)

Transformasi ERD ke Logical Record Structure (LRS) menjelaskan proses akademis pengubahan model konseptual basis data (*Entity Relationship Diagram*) menjadi struktur data logis (*Logical Record Structure*) berdasarkan aturan pemetaan relasi relasional baku.

---

## 1. Aturan Baku Transformasi ERD ke LRS

Transformasi dilakukan berdasarkan derajat relasi antar entitas:

| No | Jenis / Derajat Relasi | Aturan Transformasi LRS | Penerapan pada Aplikasi Prasetya Rent Car |
|---|---|---|---|
| 1 | **One to One (1:1)** | Kunci Utama (*Primary Key*) salah satu entitas dimasukkan sebagai Kunci Tamu (*Foreign Key*) pada entitas yang keberadaannya tergantung. | Relasi `USERS` ke `DRIVERS`: Kolom `id` dari `USERS` dimasukkan sebagai `user_id` (FK) pada entitas `DRIVERS`. |
| 2 | **One to Many (1:N)** | Kunci Utama (*Primary Key*) entitas di sisi **One** (1) dimasukkan sebagai Kunci Tamu (*Foreign Key*) pada entitas di sisi **Many** (N). | Relasi `USERS` → `BOOKINGS` (`user_id`), `CARS` → `BOOKINGS` (`car_id`), dan `USERS` → `BOOKINGS` (`driver_id`). |
| 3 | **Many to Many (M:N)** | Dibentuk record/tabel baru (junction table) yang memuat kumpulan Primary Key kedua entitas sebagai Foreign Key. | **Tidak Ada**. Sistem tidak memiliki relasi M:N, sehingga tidak ada tabel junction baru yang dibentuk. |

---

## 2. Diagram Alur Proses Transformasi (Mermaid Flowchart)

```mermaid
flowchart LR
    subgraph Conceptual_ERD["Model Konseptual (ERD)"]
        E1[Entitas USERS]
        E2[Entitas CARS]
        E3[Entitas DRIVERS]
        E4[Entitas BOOKINGS]
    end

    subgraph Transformation_Rules["Aturan Transformasi Pemetaan"]
        R1["1:1 -> Foreign Key user_id pada DRIVERS"]
        R2["1:N -> Foreign Key user_id pada BOOKINGS"]
        R3["1:N -> Foreign Key car_id pada BOOKINGS"]
        R4["1:N -> Foreign Key driver_id pada BOOKINGS"]
    end

    subgraph Logical_LRS["Model Logis (LRS)"]
        L1[Record USERS]
        L2[Record CARS]
        L3[Record DRIVERS]
        L4[Record BOOKINGS]
    end

    E1 --> R1 & R2 & R4
    E2 --> R3
    E3 --> R1
    E4 --> R2 & R3 & R4

    R1 --> L3
    R2 --> L4
    R3 --> L4
    R4 --> L4
```

---

## 3. Rincian Pemetaan Atribut Khusus

1. **Atribut Multivalue (Galeri Foto)**:
   - Atribut `gallery` pada mobil disimpan dalam bentuk struktur **JSON Array** pada kolom tunggal `cars.gallery` (menggunakan Eloquent Casting `array`), sehingga tidak memerlukan tabel relasi baru.
2. **Kunci Tamu Penugasan Driver (`bookings.driver_id`)**:
   - Kolom `driver_id` pada entitas `BOOKINGS` mereferensikan secara langsung kolom **`users.id`** (akun pengguna ber-role `driver`), bukan `drivers.id`. Hal ini memudahkan autentikasi dan penugasan langsung dari panel Admin.
3. **Penyimpanan Berkas Media (PII & Transaksi)**:
   - Berkas fisik seperti foto SIM (`sim_photo`), bukti transfer (`payment_proof`), dan bukti pengantaran (`delivery_proof`) tidak disimpan sebagai BLOB di basis data, melainkan hanya menyimpan string **Path Berkas** ke storage privat server.
