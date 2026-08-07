# 3.3.4 Class Diagram

Class Diagram menggambarkan struktur statis sistem yang terdiri dari kelas-kelas aplikasi (**Model Eloquent**, **Controller**, **Service**, dan **Middleware**), beserta atribut, method, tipe visibilitas, hubungan asosiasi, serta pewarisan (*inheritance*).

---

## 1. Class Diagram Model (Domain Entity)

```mermaid
classDiagram
    class User {
        +int id
        +string name
        +string email
        +string password
        +string role
        +string verification_status
        +string phone
        +string whatsapp_number
        +string avatar
        +string sim_photo
        +datetime verified_at
        +bookings() HasMany
        +driver() HasOne
        +bookingsAsDriver() HasMany
        +isAdmin() bool
        +isCustomer() bool
        +isDriver() bool
        +isVerified() bool
        +isPendingVerification() bool
        +isUnverified() bool
    }

    class Car {
        +int id
        +string name
        +string brand
        +string type
        +year year
        +string color
        +string plate_number
        +decimal price_per_day
        +string status
        +string image
        +array gallery
        +int seats
        +int luggage_capacity
        +string transmission
        +string fuel
        +int fuel_capacity
        +string description
        +bookings() HasMany
        +activeBooking() HasOne
        +isAvailable() bool
        +isRented() bool
        +isMaintenance() bool
        +scopeAvailable(query)
        +getImageUrlAttribute() string
        +getGalleryUrlsAttribute() array
    }

    class Driver {
        +int id
        +int user_id
        +string license_number
        +string status
        +user() BelongsTo
        +bookings() HasMany
        +isAvailable() bool
        +isOnDuty() bool
        +scopeAvailable(query)
    }

    class Booking {
        +int id
        +string order_id
        +string snap_token
        +int user_id
        +int car_id
        +int driver_id
        +string driver_type
        +decimal driver_fee
        +date start_date
        +time pickup_time
        +date end_date
        +time return_time
        +int total_days
        +decimal total_price
        +string pickup_location
        +decimal pickup_lat
        +decimal pickup_lng
        +string dropoff_location
        +decimal dropoff_lat
        +decimal dropoff_lng
        +string status
        +string payment_status
        +string payment_proof
        +datetime payment_proof_uploaded_at
        +datetime payment_window_started_at
        +string delivery_proof
        +string payment_type
        +string payment_channel
        +string transaction_status
        +datetime transaction_time
        +datetime settlement_time
        +decimal gross_amount
        +json midtrans_response
        +string notes
        +user() BelongsTo
        +car() BelongsTo
        +driver() BelongsTo
        +releaseResources() void
        +isPending() bool
        +isConfirmed() bool
        +isOngoing() bool
        +isCompleted() bool
        +isCancelled() bool
        +isPaid() bool
        +isUnpaid() bool
        +scopePending(query)
        +scopeConfirmed(query)
        +scopeOngoing(query)
        +scopeBlockingSlot(query)
        +pickupDateTime() Carbon
        +paymentDeadline() Carbon
        +isPaymentExpired() bool
        +getPaymentProofUrlAttribute() string
    }

    User "1" --> "0..*" Booking : user_id (pemesan)
    User "1" --> "0..1" Driver : user_id (profil)
    User "1" --> "0..*" Booking : driver_id (tugas driver)
    Car "1" --> "0..*" Booking : car_id (mobil disewa)
    Driver "*" --> "1" User : user_id (belongsTo)
```

---

## 2. Class Diagram Controller & Hierarchy

```mermaid
classDiagram
    class BaseController {
        <<abstract>>
    }

    class AuthController {
        +showLoginForm()
        +login(Request)
        +showRegisterForm()
        +register(Request)
        +logout(Request)
        +showForgotPasswordForm()
        +sendResetLink(Request)
        +showResetForm(token)
        +resetPassword(Request)
    }

    class AdminBookingController {
        +index(Request)
        +show(id)
        +updateStatus(Request, id)
        +assignDriver(Request, id)
        +verifyPayment(id)
        +rejectPayment(Request, id)
    }

    class CustomerBookingController {
        +index()
        +create(Request)
        +store(Request)
        +show(id)
        +uploadPayment(Request, id)
        +cancel(id)
    }

    class CustomerPaymentController {
        +show(bookingId)
        +regenerateToken(bookingId)
        +finish(Request, bookingId)
        +unfinish(Request, bookingId)
        +error(Request, bookingId)
        +checkStatus(bookingId)
    }

    class DriverTaskController {
        +index()
        +history()
        +show(id)
        +startTask(id)
        +completeTask(Request, id)
    }

    class PaymentNotificationController {
        +handle(Request)
    }

    BaseController <|-- AuthController
    BaseController <|-- AdminBookingController
    BaseController <|-- CustomerBookingController
    BaseController <|-- CustomerPaymentController
    BaseController <|-- DriverTaskController
    BaseController <|-- PaymentNotificationController
```

---

## 3. Class Diagram Service & Relasi Ketergantungan

```mermaid
classDiagram
    class MidtransService {
        <<service>>
        +configure()$ void
        +createSnapToken(Booking, bool forceNew)$ string
        +handleNotification(array payload)$ array
        +verifySignature(string orderId, string statusCode, string grossAmount, string serverKey)$ string
    }

    class ExpirePendingBookings {
        <<command>>
        +signature: string = "bookings:expire-pending"
        +handle() int
    }

    class RoleMiddleware {
        +handle(Request, Closure, string role) Response
    }

    CustomerPaymentController ..> MidtransService : Menggunakan Snap Token API
    PaymentNotificationController ..> MidtransService : Memproses Webhook Notification
    MidtransService ..> Booking : Mengubah status transaksi & payment
    ExpirePendingBookings ..> Booking : Membatalkan booking kedaluwarsa
    RoleMiddleware ..> User : Memeriksa hak akses role pengguna
```

---

## Penjelasan Akademis Arsitektur Class

1. **Arsitektur Model View Controller (MVC)**:
   - Seluruh Controller mewarisi (*inherits*) `App\Http\Controllers\Controller` dasar Laravel.
   - Kelas `MidtransService` diisolasi sebagai pemisah logika bisnis (*Service Layer*) untuk menangani komunikasi HTTP dengan Midtrans Payment Gateway API.

2. **Keamanan & Proteksi Atribut Model**:
   - Model `User` membatasi masukan (*Mass Assignment Protection*) dengan menyembunyikan properti sensitif seperti `password` dan `remember_token` dari `$hidden`.
   - Properti `role` dan `verification_status` sengaja dilarang dimasukkan melalui input formulir bebas untuk mencegah penipuan otorisasi (*Privilege Escalation*).

3. **Integritas Relasi Eloquent**:
   - Menggunakan tipe pengembalian resmi Laravel (`HasMany`, `HasOne`, `BelongsTo`) yang menjamin konsistensi query kueri ORM.
