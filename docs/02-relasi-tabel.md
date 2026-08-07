# Relasi Tabel & Aturan Integritas

Dokumen ini memetakan relasi antar tabel sebagaimana didefinisikan pada tingkat basis data (skema *Foreign Key* pada migration) dan tingkat aplikasi (relasi ORM Eloquent `hasMany`, `hasOne`, `belongsTo` pada class Model Laravel).

---

## Diagram Relasi Grafis (Graph)

```mermaid
graph TD
    USERS[("users")]
    CARS[("cars")]
    DRIVERS[("drivers")]
    BOOKINGS[("bookings")]

    USERS -->|"hasOne · drivers.user_id"| DRIVERS
    USERS -->|"hasMany · bookings.user_id"| BOOKINGS
    USERS -->|"hasMany (bookingsAsDriver) · bookings.driver_id"| BOOKINGS
    CARS -->|"hasMany · bookings.car_id"| BOOKINGS

    DRIVERS -.->|"belongsTo · user_id"| USERS
    BOOKINGS -.->|"belongsTo (user) · user_id"| USERS
    BOOKINGS -.->|"belongsTo (car) · car_id"| CARS
    BOOKINGS -.->|"belongsTo (driver) · driver_id"| USERS

    classDef tbl fill:#e0f2fe,stroke:#0284c7,stroke-width:1.5px,color:#0f172a;
    class USERS,CARS,DRIVERS,BOOKINGS tbl;
```

> **Keterangan Diagram:**
> - **Garis Penuh (`-->`)**: Relasi entitas utama ke entitas anak (*hasOne* / *hasMany*).
> - **Garis Putus-Putus (`-.->`)**: Relasi pembalikan entitas anak ke entitas utama (*belongsTo*).

---

## Pemetaan Relasi Model Eloquent Laravel

### 1. Model `App\Models\User`
| Nama Method | Tipe Relasi | Target Model | Foreign Key | Keterangan Akademis |
|---|---|---|---|---|
| `bookings()` | `hasMany` | `Booking` | `user_id` | Menghubungkan pengguna dengan seluruh riwayat transaksi sewa yang dipesan. |
| `driver()` | `hasOne` | `Driver` | `user_id` | Menghubungkan pengguna berperan `driver` dengan profil spesifik driver miliknya. |
| `bookingsAsDriver()` | `hasMany` | `Booking` | `driver_id` | Menghubungkan akun driver dengan seluruh tugas booking yang ditugaskan kepadanya. |

### 2. Model `App\Models\Car`
| Nama Method | Tipe Relasi | Target Model | Foreign Key | Keterangan Akademis |
|---|---|---|---|---|
| `bookings()` | `hasMany` | `Booking` | `car_id` | Menghubungkan unit mobil dengan seluruh transaksi sewa yang melibatkan mobil tersebut. |
| `activeBooking()` | `hasOne` | `Booking` | `car_id` | Menghubungkan unit mobil dengan booking yang sedang aktif (`ongoing`) untuk menentukan status ketersediaan. |

### 3. Model `App\Models\Driver`
| Nama Method | Tipe Relasi | Target Model | Foreign Key | Keterangan Akademis |
|---|---|---|---|---|
| `user()` | `belongsTo` | `User` | `user_id` | Mengakses data utama akun pengguna pemilik profil driver. |
| `bookings()` | `hasMany` | `Booking` | `driver_id` | Mengakses daftar booking tempat driver ini ditugaskan via `user_id`. |

### 4. Model `App\Models\Booking`
| Nama Method | Tipe Relasi | Target Model | Foreign Key | Keterangan Akademis |
|---|---|---|---|---|
| `user()` | `belongsTo` | `User` | `user_id` | Mengakses data pemesan (*Customer*) dari transaksi ini. |
| `car()` | `belongsTo` | `Car` | `car_id` | Mengakses unit mobil yang disewa dalam transaksi ini. |
| `driver()` | `belongsTo` | `User` | `driver_id` | Mengakses data akun driver yang ditugaskan (jika menggunakan driver). |

---

## Aturan Integritas Referensial (*On Delete Constraint*)

```mermaid
graph LR
    A[Hapus User] -->|ON DELETE CASCADE| B[Hapus Profil Driver]
    A -->|ON DELETE RESTRICT| C[Ditolak Jika Punya Booking]
    A -->|ON DELETE SET NULL| E[driver_id Booking Diisi NULL]
    F[Hapus Car] -->|ON DELETE RESTRICT| G[Ditolak Jika Punya Booking]
```

### Penjelasan Akademis Aturan Integritas
1. **`ON DELETE RESTRICT` pada `bookings.user_id` & `bookings.car_id`**:
   - Menjamin bahwa akun pengguna atau unit mobil yang memiliki histori transaksi sewa **tidak dapat dihapus** dari basis data. Hal ini melindungi integritas laporan keuangan dan jejak audit transaksi.
2. **`ON DELETE CASCADE` pada `drivers.user_id`**:
   - Jika akun pengguna ber-role `driver` dihapus oleh Admin, maka record profil driver pada tabel `drivers` akan otomatis ikut terhapus.
3. **`ON DELETE SET NULL` pada `bookings.driver_id`**:
   - Jika akun driver dihapus, kolom `driver_id` pada transaksi sewa terkait akan diisi `NULL`, sehingga data transaksi tetap aman dan histori rental tidak rusak.
