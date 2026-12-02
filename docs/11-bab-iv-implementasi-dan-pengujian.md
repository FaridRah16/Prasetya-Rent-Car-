# BAB IV IMPLEMENTASI DAN PENGUJIAN

## 4.1 Spesifikasi Sistem

Spesifikasi sistem pada penelitian ini dibagi menjadi dua bagian utama, yaitu spesifikasi perangkat lunak (*software*) dan spesifikasi perangkat keras (*hardware*). Kebutuhan spesifikasi tersebut disusun guna mendukung keseluruhan proses pembangunan antarmuka, pembuatan logika bisnis backend, pengelolaan basis data, hingga pengujian fungsionalitas aplikasi **Prasetya Rent Car** berbasis web.

### 4.1.1 Spesifikasi Perangkat Lunak (*Software*)

Perangkat lunak yang digunakan dalam pengembangan dan pengujian sistem ini memiliki peranan penting untuk menjamin kelancaran penulisan kode, pemrosesan kueri data, penyediaan layanan pembayaran online, serta penyusunan laporan akademis. Adapun rincian spesifikasi perangkat lunak yang digunakan adalah sebagai berikut:

a. **Sistem Operasi Pengembangan**: Microsoft Windows 11 Home Single Language 64-bit  
b. **Web Server & Environment**: Laragon Web Server (Apache/2.4.54, PHP 8.2.x)  
c. **Framework Aplikasi Web**: Laravel 11 (PHP Web Framework)  
d. **Bahasa Pemrograman**: PHP 8.2, JavaScript (ECMAScript 6), HTML5, CSS3  
e. **System Database (DBMS)**: MySQL 8.0 Community Server (InnoDB Engine)  
f. **Framework Antarmuka (UI)**: Bootstrap 5.3.0, Bootstrap Icons 1.11, DataTables JS  
g. **Payment Gateway SDK**: Midtrans Snap API & Webhook Service  
h. **Peta & Geolokasi**: Leaflet.js & OpenStreetMap / Google Maps API  
i. **Penyunting Kode (IDE)**: Visual Studio Code (VS Code)  
j. **Peramban Web (Browser)**: Google Chrome & Microsoft Edge  
k. **Aplikasi Pendukung**: Microsoft Office 2024 (Penyusunan Laporan & Dokumentasi)

### 4.1.2 Spesifikasi Perangkat Keras (*Hardware*)

Perangkat keras yang digunakan dalam penelitian ini terdiri dari laptop pengembang sebagai lingkungan utama pembangunan (*development environment*) dan pengujian sistem web, serta perangkat komputer klien / *smartphone* yang digunakan untuk menguji responsivitas tampilan antarmuka web (*mobile responsive browser*). Adapun rincian spesifikasi perangkat keras yang digunakan adalah:

a. **Laptop Pengembang (*Development Workstation*)**
   1) Nama Perangkat : LAPTOP-O0N8HSLP  
   2) *Processor* : AMD Ryzen 7 7735HS with Radeon Graphics (3.20 GHz, 8 Cores, 16 Threads)  
   3) RAM : 32 GB DDR5  
   4) *Graphics* : AMD Radeon(TM) Graphics  
   5) Media Penyimpanan : SSD NVMe 512 GB (Kapasitas Efektif 477 GB)  
   6) Sistem Operasi : Windows 11 Home Single Language 64-bit  

b. **Perangkat Pengujian Klien (*Client & Mobile Browser Testing*)**
   1) Nama Perangkat : Telepon Pintar (vivo Y22) / PC Klien  
   2) Fungsi Pengujian : Pengujian Responsivitas Antarmuka Web Mobile (*Browser Chrome Mobile*)  
   3) *Processor* : Octa-core 2.0 GHz  
   4) RAM : 4 GB + 4 GB Extended RAM  
   5) Media Penyimpanan : Internal 128 GB  
   6) Sistem Operasi : Android 14 (Funtouch OS 14) / Windows 11  

---

## 4.2 Implementasi Program

Implementasi program merupakan tahap penerjemahan rancangan sistem yang telah disusun pada Bab III ke dalam bentuk aplikasi web terintegrasi yang dapat dijalankan secara langsung. Pada tahap ini, seluruh rancangan antarmuka pengguna (*user interface*), skema basis data, dan aturan logika bisnis diimplementasikan ke dalam aplikasi penyewaan mobil **Prasetya Rent Car** menggunakan framework Laravel. Implementasi ini mencakup empat kelompok menu utama yang disesuaikan dengan hak akses dari masing-masing aktor (*Guest*, *Customer*, *Admin*, dan *Driver*).

### 4.2.1 Implementasi Halaman *Login*

Halaman *login* merupakan gerbang awal otentikasi keamanan bagi pengguna terdaftar untuk dapat masuk ke dalam sistem. Pengguna memasukkan alamat email dan kata sandi yang telah terdaftar. 

Secara teknis, proses autentikasi dikelola oleh `Auth\AuthController@login`. Sistem memvalidasi kredensial menggunakan fungsi `Auth::attempt()`. Apabila kata sandi cocok dengan hasil enkripsi Bcrypt di basis data, sistem melakukan regenerasi sesi (`$request->session()->regenerate()`) guna mencegah serangan *Session Fixation*, kemudian memeriksa atribut `role` pengguna untuk mengarahkan (*redirect*) ke dashboard yang sesuai (*Customer*, *Admin*, atau *Driver*).

```php
// Potongan Logika Autentikasi Login pada AuthController.php
public function login(Request $request)
{
    $credentials = $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required'],
    ]);

    if (Auth::attempt($credentials, $request->remember)) {
        $request->session()->regenerate();
        $role = Auth::user()->role;

        return match ($role) {
            'admin' => redirect()->route('admin.dashboard'),
            'driver' => redirect()->route('driver.dashboard'),
            default => redirect()->route('customer.dashboard'),
        };
    }

    return back()->withErrors(['email' => 'Email atau password yang Anda masukkan salah.']);
}
```

### 4.2.2 Implementasi Menu Utama

Menu utama menyajikan informasi ringkas dan navigasi pusat yang disesuaikan dengan peran aktor pengguna:

1. **Halaman Beranda Publik & Katalog Mobil (`Public\CarController@index`)**:
   Menampilkan daftar armada mobil yang siap disewa lengkap dengan gambar, merek, tipe, kapasitas tempat duduk, jenis bahan bakar, serta harga sewa per hari. Pengunjung dapat memfilter kendaraan berdasarkan kategori dan urutan tarif.
2. **Dashboard Customer (`Customer\BookingController@dashboard`)**:
   Menyajikan statistik penyewaan aktif milik pelanggan, riwayat pemesanan terbaru, status verifikasi SIM, dan informasi batas waktu pembayaran.
3. **Dashboard Admin (`Admin\BookingController@dashboard`)**:
   Menyajikan matriks performa bisnis seperti total pemesanan, booking selesai, total pendapatan lunas, breakdown status booking (*pending*, *confirmed*, *ongoing*, *completed*, *cancelled*), serta grafik statistik bulanan.
4. **Dashboard Driver (`Driver\TaskController@index`)**:
   Menampilkan kartu tugas pengantaran kendaraan yang dialokasikan kepada driver untuk hari berjalan, lengkap dengan informasi pemesan, lokasi penjemputan, dan tombol mulai tugas.

### 4.2.3 Implementasi Menu Input

Menu input memfasilitasi pengguna dalam memasukkan data baru ke dalam basis data aplikasi:

1. **Formulir Pemesanan Sewa Mobil (`Customer\BookingController@create`)**:
   Pelanggan memilih tanggal mulai dan selesai sewa, jam penjemputan, menentukan penggunaan jasa driver (dalam kota/luar kota), serta memilih titik lokasi penjemputan dan pengantaran menggunakan bantuan peta interaktif Leaflet.js.
2. **Formulir Pengelolaan Data Armada Mobil (`Admin\CarController@create/edit`)**:
   Admin menginput spesifikasi armada seperti nomor polisi, merek, tipe, tahun pembuatan, tarif per hari, serta mengunggah gambar utama dan galeri foto kendaraan.
3. **Formulir Unggah Bukti Pembayaran Manual & Foto SIM (`Customer\BookingController@uploadPayment` & `ProfileController@submitVerification`)**:
   Pelanggan mengunggah berkas gambar resi transfer bank (maksimal 2 MB) atau foto identitas SIM A untuk diverifikasi oleh pengelola.

### 4.2.4 Implementasi Menu Proses

Menu proses menangani pemrosesan transaksi kompleks dan aturan bisnis aplikasi:

1. **Proses Pencegahan Bentrok Jadwal (*Overlap Check & Pessimistic Locking*)**:
   Saat reservasi dibuat, sistem mengeksekusi `lockForUpdate()` dalam transaksi basis data (`DB::transaction`) untuk mengunci baris data mobil, kemudian mengeksekusi kueri `scopeBlockingSlot()` guna memastikan mobil tidak disewa oleh pengguna lain pada rentang tanggal yang sama.
2. **Proses Pembayaran Payment Gateway Midtrans Snap (`MidtransService::createSnapToken`)**:
   Menggenerasi `order_id` dan *Snap Token* dari API Midtrans. Saat pembayaran selesai, webhook Midtrans mengirim notifikasi *server-to-server* ke `PaymentNotificationController` yang memverifikasi *signature key* SHA512 dan mengubah `payment_status` menjadi `paid` serta `status` booking menjadi `confirmed` secara instan.
3. **Proses Penugasan Driver (`Admin\BookingController@assignDriver`)**:
   Admin menugaskan pengemudi bebas jadwal pada pesanan yang membutuhkan driver. Sistem secara otomatis mengecek ketersediaan driver agar tidak terjadi *double assignment*.
4. **Proses Verifikasi Akun & Pembayaran oleh Admin (`Admin\UserController@verifyUser` & `BookingController@verifyPayment`)**:
   Admin meninjau kelayakan berkas SIM dan mutasi bukti transfer manual sebelum mengubah status transaksi menjadi terverifikasi lunas.

---

## 4.3 Pengujian Sistem

Pengujian sistem dilakukan untuk memastikan bahwa seluruh fungsi antarmuka, struktur logika program, dan tingkat penerimaan pengguna telah memenuhi kualifikasi yang diharapkan serta bebas dari kesalahan (*error*).

### 4.3.1 Pengujian Sistem *Black Box*

Pengujian *Black Box* berfokus pada pengujian fungsionalitas masukan (*input*) dan keluaran (*output*) antarmuka aplikasi tanpa memeriksa struktur kode internal. Kasus pengujian dikelompokkan berdasarkan halaman utama dan skenario penggunaan nyata oleh masing-masing aktor:

a. **Pengujian Halaman *Login***

<div align="center">

**Tabel 4. 1** *Black Box Testing* Halaman *Login*

</div>

| No | Skenario Pengujian | Data Masukan | Hasil yang Diharapkan | Hasil |
|:---:|---|---|---|:---:|
| 1 | *Login* dengan data yang benar | Email dan *password* valid | Sistem menerima data *login* dan mengarahkan pengguna ke halaman utama sesuai peran | *Valid* |
| 2 | *Login* dengan *password* salah | Email benar, *password* salah | Sistem menampilkan pesan *error* bahwa email atau *password* tidak sesuai | *Valid* |
| 3 | *Login* tanpa mengisi email | Email kosong, *password* terisi | Sistem menampilkan peringatan bahwa email harus diisi | *Valid* |
| 4 | *Login* tanpa mengisi *password* | Email terisi, *password* kosong | Sistem menampilkan peringatan bahwa *password* harus diisi | *Valid* |

<br>

b. **Pengujian Halaman Registrasi & Verifikasi Akun**

<div align="center">

**Tabel 4. 2** *Black Box Testing* Halaman Registrasi & Verifikasi Akun

</div>

| No | Skenario Pengujian | Data Masukan | Hasil yang Diharapkan | Hasil |
|:---:|---|---|---|:---:|
| 1 | Registrasi dengan data lengkap | Nama, email unik, no HP, dan *password* valid | Sistem menyimpan data pendaftaran dan mengarahkan pengguna ke dashboard *customer* | *Valid* |
| 2 | Registrasi dengan email yang sudah terdaftar | Email duplikat yang telah tersimpan di sistem | Sistem menolak pendaftaran dan menampilkan pesan *error* validasi email | *Valid* |
| 3 | Mengunggah foto SIM A untuk verifikasi | Berkas gambar SIM A (format JPG, ukuran < 2MB) | Sistem menyimpan foto SIM dan mengubah status verifikasi akun menjadi *pending* | *Valid* |
| 4 | Mengunggah foto SIM dengan ukuran melebihi limit | Berkas foto SIM dengan ukuran 3.5 MB (> 2MB) | Sistem menampilkan pesan kesalahan validasi batas ukuran berkas | *Valid* |

<br>

c. **Pengujian Halaman Katalog & Pemesanan Mobil (*Customer*)**

<div align="center">

**Tabel 4. 3** *Black Box Testing* Halaman Pemesanan Mobil

</div>

| No | Skenario Pengujian | Data Masukan | Hasil yang Diharapkan | Hasil |
|:---:|---|---|---|:---:|
| 1 | Membuka katalog armada mobil | Klik menu katalog mobil | Sistem menampilkan daftar kendaraan lengkap dengan spesifikasi dan tarif sewa | *Valid* |
| 2 | Pemesanan mobil dengan jadwal tersedia | Tanggal sewa, jam penjemputan, lokasi, dan opsi *driver* | Sistem menerima reservasi dan meneruskan ke halaman instruksi pembayaran | *Valid* |
| 3 | Pemesanan mobil tanpa verifikasi SIM | Akun *customer* belum terverifikasi menekan tombol sewa | Sistem memblokir pengisian form dan mengarahkan ke halaman unggah SIM | *Valid* |
| 4 | Pemesanan mobil pada jadwal yang terbentrok | Mengisi tanggal sewa pada jadwal mobil yang sudah dipesan | Sistem menolak transaksi dan menampilkan pemberitahuan bahwa mobil tidak tersedia | *Valid* |

<br>

d. **Pengujian Halaman Pembayaran (*Payment Gateway* & Transfer Manual)**

<div align="center">

**Tabel 4. 4** *Black Box Testing* Halaman Pembayaran

</div>

| No | Skenario Pengujian | Data Masukan | Hasil yang Diharapkan | Hasil |
|:---:|---|---|---|:---:|
| 1 | Memilih metode pembayaran Midtrans | Klik tombol bayar via Midtrans | Sistem memicu *Snap Token* dan menampilkan *pop-up* modal pembayaran Midtrans | *Valid* |
| 2 | Penerimaan notifikasi *Webhook* Midtrans | Callback otomatis *settlement* dari server Midtrans | Sistem memverifikasi *signature key* SHA512 dan mengubah status booking menjadi *paid* | *Valid* |
| 3 | Mengunggah bukti transfer manual | Berkas resi transfer (format PNG, 1.2 MB) | Sistem menyimpan file resi dan mengubah status pembayaran menjadi menunggu verifikasi | *Valid* |

<br>

e. **Pengujian Halaman Pengelolaan Admin (*Armada, Verifikasi, Penugasan Driver & Laporan*)**

<div align="center">

**Tabel 4. 5** *Black Box Testing* Halaman Pengelolaan Admin

</div>

| No | Skenario Pengujian | Data Masukan | Hasil yang Diharapkan | Hasil |
|:---:|---|---|---|:---:|
| 1 | Menambahkan data armada mobil baru | Input nopol, merek, tipe, tarif harian, dan upload foto | Sistem menyimpan data kendaraan baru ke basis data dan menampilkan pada katalog | *Valid* |
| 2 | Mengubah data spesifikasi mobil | Mengedit tarif harian dan status ketersediaan armada | Sistem memperbarui data kendaraan di basis data dan menampilkan informasi terbaru | *Valid* |
| 3 | Menghapus data armada mobil | Klik tombol hapus pada armada yang tidak sedang disewa | Sistem menghapus data mobil dari basis data dan menampilkan notifikasi sukses | *Valid* |
| 4 | Menghapus data mobil yang sedang aktif disewa | Klik tombol hapus pada mobil yang berstatus *rented* / *booked* | Sistem menolak penghapusan dan menampilkan pesan peringatan bahwa mobil sedang aktif disewa | *Valid* |
| 5 | Verifikasi dokumen SIM *customer* | Admin menekan tombol verifikasi pada berkas SIM valid | Sistem mengubah status verifikasi *customer* dari *pending* menjadi *verified* | *Valid* |
| 6 | Penolakan dokumen SIM *customer* | Admin menekan tombol tolak verifikasi dengan mengisi alasan penolakan | Sistem mengubah status menjadi *rejected* dan menampilkan catatan alasan kepada *customer* | *Valid* |
| 7 | Verifikasi pembayaran transfer manual | Admin memeriksa resi transfer dan menekan 'Konfirmasi Pembayaran' | Sistem mengubah `payment_status` menjadi *paid* dan status booking menjadi *confirmed* | *Valid* |
| 8 | Penugasan *driver* pada pemesanan | Memilih pengemudi bebas jadwal untuk pesanan sewa | Sistem mengalokasikan tugas ke *driver* dan memperbarui status reservasi | *Valid* |
| 9 | Penugasan *driver* yang sedang bertugas di jadwal lain | Memilih pengemudi yang sudah memiliki tugas pada jam sama | Sistem menolak penugasan dan memberikan peringatan bahwa *driver* sedang bertugas | *Valid* |
| 10 | Membatalkan pemesanan sewa oleh Admin | Admin membatalkan booking berstatus *pending* atas permintaan pengguna | Sistem mengembalikan status ketersediaan mobil menjadi *available* | *Valid* |
| 11 | Menambahkan akun *driver* baru | Admin mengisi formulir pendaftaran *driver* (nama, email, no SIM, password) | Sistem membuat akun *user* baru ber-role *driver* dan menyimpan ke basis data | *Valid* |
| 12 | Filter dan cetak laporan transaksi | Memilih rentang tanggal transaksi & klik tombol cetak | Sistem menampilkan pratinjau halaman laporan ber-kop resmi Depok dan dialog cetak PDF | *Valid* |

<br>

f. **Pengujian Halaman Tugas *Driver***

<div align="center">

**Tabel 4. 6** *Black Box Testing* Halaman Tugas *Driver*

</div>

| No | Skenario Pengujian | Data Masukan | Hasil yang Diharapkan | Hasil |
|:---:|---|---|---|:---:|
| 1 | Membuka daftar tugas penjemputan | *Driver* masuk ke menu 'Tugas Aktif' | Sistem menampilkan daftar kendaraan yang dialokasikan dengan status *confirmed* atau *ongoing* | *Valid* |
| 2 | Melihat rincian detail tugas penjemputan | Driver memilih salah satu pesanan sewa | Sistem menampilkan detail nama pemesan, lokasi penjemputan, jadwal sewa, dan nomor telepon | *Valid* |
| 3 | Memulai tugas sebelum jam penjemputan tiba | Driver menekan tombol 'Mulai Tugas' sebelum waktu penjemputan | Sistem menolak dan menampilkan pesan *error* bahwa tugas belum memasuki jadwal penjemputan | *Valid* |
| 4 | Memulai tugas tepat pada jadwal penjemputan | Driver menekan tombol 'Mulai Tugas' saat jadwal tiba | Sistem mengubah status booking menjadi *ongoing*, status mobil ke *rented*, dan driver ke *on_duty* | *Valid* |
| 5 | Mengunggah foto bukti pengantaran kendaraan | Driver mengunggah foto bukti pengantaran (format JPG, 1.5 MB) | Sistem menyimpan berkas ke `storage/app/delivery_proofs` dan menampilkan notifikasi menunggu konfirmasi admin | *Valid* |
| 6 | Mengunggah bukti pengantaran melebihi limit 5MB | Driver mengunggah file foto berukuran 6 MB (> 5MB) | Validasi sistem menolak berkas dan menampilkan peringatan `Ukuran gambar maksimal 5MB` | *Valid* |
| 7 | Mengunggah bukti pengantaran tanpa memilih berkas | Driver menekan tombol simpan tanpa memilih file foto | Validasi sistem menolak dan menampilkan peringatan `Foto bukti pengantaran wajib diupload` | *Valid* |
| 8 | Melihat riwayat penugasan yang telah selesai | Driver menekan tab menu 'Riwayat Tugas' | Sistem menampilkan daftar historis seluruh penugasan pengantaran dengan status *completed* atau *cancelled* | *Valid* |

---

### 4.3.2 Pengujian Sistem *White Box*

Pengujian *White Box* difokuskan pada pengujian struktur logika internal kode (*code logic flow*) untuk memastikan tidak ada alur eksekusi yang tersembunyi (*dead code*) atau kondisi percabangan yang tidak terpenuhi. Pengujian ini mengambil 5 sampel alur logika kritis aplikasi, yaitu **Otentikasi *Login***, **Pembuatan Reservasi Sewa Mobil Baru**, **Penugasan *Driver* & Penguncian Transaksi**, **Unggah Bukti Pembayaran Manual**, serta **Verifikasi Notifikasi *Webhook Payment Gateway***.

<br>

#### **A. Pengujian *White Box* 1: Otentikasi *Login* (`Auth\AuthController@login`)**

Pengujian ini mengevaluasi logika percabangan otentikasi akun dan pengarahan halaman (*role-based redirection*) berdasarkan peran pengguna.

##### 1. Kode Sumber Logika Metode `login`:

```php
public function login(LoginRequest $request)
{
    if (Auth::attempt($request->only('email', 'password'), $request->filled('remember'))) { // Node 1 (Decision 1)
        $request->session()->regenerate();                                                 // Node 2
        $user = Auth::user();                                                              // Node 3

        if ($user->isAdmin()) {                                                            // Node 4 (Decision 2)
            return redirect()->intended(route('admin.dashboard'));                         // Node 5 (Exit Path 1)
        } elseif ($user->isDriver()) {                                                     // Node 6 (Decision 3)
            return redirect()->intended(route('driver.dashboard'));                        // Node 7 (Exit Path 2)
        } else {
            return redirect()->intended(route('customer.dashboard'));                      // Node 8 (Exit Path 3)
        }
    }

    throw ValidationException::withMessages([                                             // Node 9
        'email' => 'Email atau password salah.',                                          // Node 10 (Exit Path 4)
    ]);
}
```

##### 2. Analisis Kompleksitas Siklomatis (*Cyclomatic Complexity*):
* Jumlah Simpul/Node ($N$) = 10
* Jumlah Sisi/Edges ($E$) = 12
* Jumlah Predikat/Decision Node ($P$) = 3 (Node 1, Node 4, dan Node 6)

$$\text{Perhitungan } V(G) = E - N + 2P = 12 - 10 + 2(1) = 4$$
$$\text{Atau } V(G) = P + 1 = 3 + 1 = 4$$

Nilai $V(G) = 4$ menunjukkan terdapat **4 Jalur Independen (*Independent Paths*)** pada proses *login*:
* **Path 1**: Node 1 → 9 → 10 (Kredensial salah / `Auth::attempt` bernilai `false`, sistem melempar `ValidationException` dan keluar).
* **Path 2**: Node 1 → 2 → 3 → 4 → 5 (Login berhasil, pengguna ber-role `admin`, *redirect* ke Admin Dashboard).
* **Path 3**: Node 1 → 2 → 3 → 4 → 6 → 7 (Login berhasil, pengguna ber-role `driver`, *redirect* ke Driver Dashboard).
* **Path 4**: Node 1 → 2 → 3 → 4 → 6 → 8 (Login berhasil, pengguna ber-role `customer`, *redirect* ke Customer Dashboard).

<br>

#### **B. Pengujian *White Box* 2: Pembuatan Reservasi Sewa Mobil (`Customer\BookingController@store`)**

Pengujian ini mengevaluasi alur validasi *server-side* (status verifikasi SIM, jadwal penjemputan/pengembalian) dan logika pencegahan bentrok sewa mobil (*overlap check*).

##### 1. Kode Sumber Logika Metode `store`:

```php
public function store(StoreBookingRequest $request)
{
    if (!Auth::user()->isVerified()) {                                                  // Node 1 (Decision 1)
        return redirect()->route('customer.profile.edit')->with('error', 'SIM...');      // Node 2 (Exit Path 1)
    }

    $pickupDateTime = Carbon::parse($request->start_date . ' ' . $request->pickup_time);
    $returnDateTime = Carbon::parse($request->end_date . ' ' . $request->return_time);

    if ($pickupDateTime->lt(now())) {                                                   // Node 3 (Decision 2)
        return back()->withErrors(['pickup_time' => 'Waktu di masa lalu']);             // Node 4 (Exit Path 2)
    }

    if ($returnDateTime->lte($pickupDateTime)) {                                        // Node 5 (Decision 3)
        return back()->withErrors(['return_time' => 'Waktu tidak valid']);              // Node 6 (Exit Path 3)
    }

    try {
        $booking = DB::transaction(function () use ($request, $pickupDateTime, $returnDateTime) { // Node 7
            $car = Car::lockForUpdate()->findOrFail($request->car_id);
            if ($car->status === 'maintenance') {                                       // Node 8 (Decision 4)
                throw ValidationException::withMessages(['car_id' => 'Perawatan']);     // Node 9
            }

            $overlapping = Booking::where('car_id', $request->car_id)->blockingSlot()...;// Node 10 (Decision 5)
            if ($overlapping) {
                throw ValidationException::withMessages(['car_id' => 'Bentrok']);       // Node 11
            }

            if ($request->driver_id) {                                                  // Node 12 (Decision 6)
                $driverOverlap = Booking::where('driver_id', $request->driver_id)...;   // Node 13 (Decision 7)
                if ($driverOverlap) {
                    throw ValidationException::withMessages(['driver_id' => 'Bentrok']);// Node 14
                }
            }

            return Booking::create([...]);                                              // Node 15
        });
    } catch (ValidationException $e) {                                                  // Node 16
        return back()->withErrors($e->errors())->withInput();                           // Node 17 (Exit Path 4)
    }

    return redirect()->route('customer.bookings.show', $booking->id);                   // Node 18 (Exit Path 5)
}
```

##### 2. Analisis Kompleksitas Siklomatis (*Cyclomatic Complexity*):
* Jumlah Simpul/Node ($N$) = 18
* Jumlah Sisi/Edges ($E$) = 23
* Jumlah Predikat/Decision Node ($P$) = 6 (Node 1, Node 3, Node 5, Node 8, Node 10, dan Node 13)

$$\text{Perhitungan } V(G) = P + 1 = 6 + 1 = 7$$

Nilai $V(G) = 7$ menunjukkan terdapat **7 Jalur Independen (*Independent Paths*)** pada alur pembuatan reservasi:
* **Path 1**: Node 1 → 2 (Akun *customer* belum terverifikasi SIM, *redirect* ke profil).
* **Path 2**: Node 1 → 3 → 4 (Jam penjemputan di masa lalu, kembali dengan *error* waktu).
* **Path 3**: Node 1 → 3 → 5 → 6 (Jam pengembalian sebelum/sama dengan penjemputan, kembali dengan *error* waktu).
* **Path 4**: Node 1 → 3 → 5 → 7 → 8 → 9 → 16 → 17 (Mobil dalam status *maintenance*, transaksi gagal).
* **Path 5**: Node 1 → 3 → 5 → 7 → 8 → 10 → 11 → 16 → 17 (Jadwal mobil bentrok dengan pemesanan lain, transaksi gagal).
* **Path 6**: Node 1 → 3 → 5 → 7 → 8 → 10 → 12 → 13 → 14 → 16 → 17 (Jadwal *driver* bentrok dengan tugas lain, transaksi gagal).
* **Path 7**: Node 1 → 3 → 5 → 7 → 8 → 10 → 12 → 13 → 15 → 18 (Seluruh validasi lolos, reservasi berhasil tersimpan ke DB).

<br>

#### **C. Pengujian *White Box* 3: Penugasan *Driver* (`Admin\BookingController@assignDriver`)**

Pengujian ini mengevaluasi logika penugasan pengemudi oleh Admin serta penanganan penguncian baris data (*pessimistic locking*).

##### 1. Kode Sumber Logika Metode `assignDriver`:

```php
public function assignDriver(AssignDriverRequest $request, $id)
{
    $booking = Booking::findOrFail($id);                          // Node 1

    if (in_array($booking->status, ['completed', 'cancelled'])) { // Node 2 (Decision 1)
        return back()->with('error', 'Booking sudah selesai');    // Node 3 (Exit Path 1)
    }

    try {
        DB::transaction(function () use ($booking, $request) {     // Node 4
            $pickup = $booking->start_date->format('Y-m-d') . ' ' . ($booking->pickup_time ?? '00:00:00');
            $return = $booking->end_date->format('Y-m-d') . ' ' . ($booking->return_time ?? '00:00:00');

            $driverBusy = Booking::where('driver_id', $request->driver_id) // Node 5
                ->where('id', '!=', $booking->id)
                ->blockingSlot()
                ->whereRaw("CONCAT(start_date, ' ', COALESCE(pickup_time, '00:00:00')) < ?", [$return])
                ->whereRaw("CONCAT(end_date, ' ', COALESCE(return_time, '00:00:00')) > ?", [$pickup])
                ->lockForUpdate()
                ->exists();

            if ($driverBusy) {                                    // Node 6 (Decision 2)
                throw new \RuntimeException('Driver bentrok');    // Node 7
            }

            if ($booking->driver_id) {                            // Node 8 (Decision 3)
                Driver::where('user_id', $booking->driver_id)     // Node 9
                    ->update(['status' => 'available']);
            }

            $booking->update(['driver_id' => $request->driver_id]);// Node 10
        });
    } catch (\RuntimeException $e) {                              // Node 11
        return back()->with('error', $e->getMessage());           // Node 12 (Exit Path 2)
    }

    return back()->with('success', 'Driver berhasil ditugaskan'); // Node 13 (Exit Path 3)
}
```

##### 2. Analisis Kompleksitas Siklomatis (*Cyclomatic Complexity*):
* Jumlah Simpul/Node ($N$) = 13
* Jumlah Sisi/Edges ($E$) = 15
* Jumlah Predikat/Decision Node ($P$) = 3 (Node 2, Node 6, dan Node 8)

$$\text{Perhitungan } V(G) = E - N + 2P = 15 - 13 + 2(1) = 4$$
$$\text{Atau } V(G) = P + 1 = 3 + 1 = 4$$

Nilai $V(G) = 4$ menunjukkan terdapat **4 Jalur Independen (*Independent Paths*)**:
* **Path 1**: Node 1 → 2 → 3 (Kondisi booking sudah selesai/dibatalkan, langsung keluar dengan *error*).
* **Path 2**: Node 1 → 2 → 4 → 5 → 6 → 7 → 11 → 12 (Driver bentrok jadwal, lempar eksepsi dan keluar dengan *error*).
* **Path 3**: Node 1 → 2 → 4 → 5 → 6 → 8 → 10 → 13 (Driver bebas jadwal dan booking belum punya driver lama, penugasan berhasil).
* **Path 4**: Node 1 → 2 → 4 → 5 → 6 → 8 → 9 → 10 → 13 (Driver bebas jadwal dan booking sudah punya driver lama, status driver lama diubah ke *available* lalu driver baru ditugaskan).

<br>

#### **D. Pengujian *White Box* 4: Pemrosesan Pembayaran Transaksi (`Customer\BookingController@uploadPayment`)**

Pengujian ini mengevaluasi logika validasi status transaksi, pengecekan batas waktu kadaluwarsa pembayaran (*payment window expired* 30 menit), serta manajemen berkas bukti pembayaran pada disk privat.

##### 1. Kode Sumber Logika Metode `uploadPayment`:

```php
public function uploadPayment(UploadPaymentRequest $request, $id)
{
    $booking = Booking::where('user_id', Auth::id())->findOrFail($id);             // Node 1

    if ($booking->status !== 'pending' || $booking->payment_status !== 'unpaid') {   // Node 2 (Decision 1)
        return back()->with('error', 'Booking ini tidak dapat menerima pembayaran.');// Node 3 (Exit Path 1)
    }

    if ($booking->isPaymentExpired()) {                                             // Node 4 (Decision 2)
        $booking->update(['status' => 'cancelled']);                                // Node 5
        return back()->with('error', 'Batas waktu pembayaran habis.');              // Node 6 (Exit Path 2)
    }

    if ($request->hasFile('payment_proof')) {                                       // Node 7 (Decision 3)
        if ($booking->payment_proof) {                                              // Node 8 (Decision 4)
            Storage::disk('local')->delete($booking->payment_proof);                // Node 9
            Storage::disk('public')->delete($booking->payment_proof);
        }

        $path = $request->file('payment_proof')->store('payments', 'local');        // Node 10
        $booking->update([
            'payment_proof' => $path,
            'payment_proof_uploaded_at' => now(),
        ]);

        return back()->with('success', 'Bukti pembayaran berhasil diupload.');       // Node 11 (Exit Path 3)
    }

    return back()->with('error', 'Gagal mengupload bukti pembayaran');              // Node 12 (Exit Path 4)
}
```

##### 2. Analisis Kompleksitas Siklomatis (*Cyclomatic Complexity*):
* Jumlah Simpul/Node ($N$) = 12
* Jumlah Sisi/Edges ($E$) = 15
* Jumlah Predikat/Decision Node ($P$) = 4 (Node 2, Node 4, Node 7, dan Node 8)

$$\text{Perhitungan } V(G) = E - N + 2P = 15 - 12 + 2(1) = 5$$
$$\text{Atau } V(G) = P + 1 = 4 + 1 = 5$$

Nilai $V(G) = 5$ menunjukkan terdapat **5 Jalur Independen (*Independent Paths*)** pada alur pemrosesan pembayaran transaksi:
* **Path 1**: Node 1 → 2 → 3 (Status booking bukan `pending` atau `payment_status` bukan `unpaid`, transaksi ditolak dengan *error*).
* **Path 2**: Node 1 → 2 → 4 → 5 → 6 (Batas waktu pembayaran 30 menit sudah habis, booking dibatalkan otomatis dan transaksi ditolak).
* **Path 3**: Node 1 → 2 → 4 → 7 → 12 (Pengguna menekan tombol kirim tanpa melampirkan berkas resi transfer, pengunggahan gagal).
* **Path 4**: Node 1 → 2 → 4 → 7 → 10 → 11 (Unggah bukti pembayaran pertama kali, berkas resi tersimpan di storage privat `payments` dan waktu tercatat).
* **Path 5**: Node 1 → 2 → 4 → 7 → 8 → 9 → 10 → 11 (Pengguna mengunggah ulang resi baru, berkas resi lama dihapus dari storage kemudian berkas baru disimpan).

<br>

#### **E. Pengujian *White Box* 5: Verifikasi Notifikasi *Webhook Payment Gateway* (`Services\MidtransService@handleNotification`)**

Pengujian ini mengevaluasi logika pemrosesan notifikasi otomatis (*webhook server-to-server*) dari *Payment Gateway* Midtrans. Logika ini menangani verifikasi status transaksi (*settlement*, *capture*, *pending*, *expire*, *cancel*, *refund*), proteksi transaksi bernilai terminal, idempotensi (pencegahan proses ganda), serta pelepasan kembali alokasi armada dan *driver* saat pembayaran gagal/kadaluwarsa.

##### 1. Kode Sumber Logika Metode `handleNotification`:

```php
public static function handleNotification($notification): array
{
    self::configure();                                                              // Node 1

    $notification = (object) $notification;
    $orderId = $notification->order_id ?? null;
    $transactionStatus = $notification->transaction_status ?? null;
    $fraudStatus = $notification->fraud_status ?? null;

    if (! $orderId) {                                                               // Node 2 (Decision 1)
        Log::warning('Midtrans notification missing order_id');                    // Node 3
        return ['success' => false, 'message' => 'Missing order_id'];               // Node 4 (Exit Path 1)
    }

    $result = DB::transaction(function () use ($notification, $orderId, $transactionStatus, $fraudStatus) { // Node 5
        $booking = Booking::where('order_id', $orderId)->lockForUpdate()->first();  // Node 6

        if (! $booking) {                                                           // Node 7 (Decision 2)
            Log::warning('Midtrans notification: booking not found', ['order_id' => $orderId]); // Node 8
            return ['success' => false, 'message' => 'Booking not found'];           // Node 9 (Exit Path 2)
        }

        $notificationData = self::notificationData($notification);

        if (in_array($booking->status, ['cancelled', 'completed'], true)) {         // Node 10 (Decision 3)
            $booking->update(self::rawNotificationData($notification));             // Node 11
            return ['success' => true, 'booking_id' => $booking->id, 'ignored' => true]; // Node 12 (Exit Path 3)
        }

        if ($booking->payment_status === 'paid' && ! in_array($transactionStatus, ['refund', 'partial_refund'], true)) { // Node 13 (Decision 4)
            $booking->update(self::rawNotificationData($notification));             // Node 14
            return ['success' => true, 'booking_id' => $booking->id, 'ignored' => true]; // Node 15 (Exit Path 4)
        }

        [$newPaymentStatus, $newBookingStatus] = self::mapTransactionStatus($transactionStatus, $fraudStatus, $booking); // Node 16

        if ($newPaymentStatus !== null || $newBookingStatus !== null) {             // Node 17 (Decision 5)
            $booking->update(array_merge($notificationData, [
                'payment_status' => $newPaymentStatus ?? $booking->payment_status,
                'status' => $newBookingStatus ?? $booking->status,
            ]));

            if ($newBookingStatus === 'cancelled') {                                // Node 18 (Decision 6)
                $booking->releaseResources();                                       // Node 19
            }
        } else {
            $booking->update($notificationData);                                    // Node 20
        }

        return ['success' => true, 'booking_id' => $booking->id];                   // Node 21 (Exit Path 5)
    });

    return $result;
}
```

##### 2. Analisis Kompleksitas Siklomatis (*Cyclomatic Complexity*):
* Jumlah Simpul/Node ($N$) = 21
* Jumlah Sisi/Edges ($E$) = 26
* Jumlah Predikat/Decision Node ($P$) = 6 (Node 2, Node 7, Node 10, Node 13, Node 17, dan Node 18)

$$\text{Perhitungan } V(G) = E - N + 2P = 26 - 21 + 2(1) = 7$$
$$\text{Atau } V(G) = P + 1 = 6 + 1 = 7$$

Nilai $V(G) = 7$ menunjukkan terdapat **7 Jalur Independen (*Independent Paths*)** pada alur pemrosesan notifikasi *payment gateway*:
* **Path 1**: Node 1 → 2 → 3 → 4 (Payload notifikasi tidak memiliki `order_id`, pemrosesan dihentikan dengan status `Missing order_id`).
* **Path 2**: Node 1 → 2 → 5 → 6 → 7 → 8 → 9 (`order_id` tidak ditemukan pada basis data, pemrosesan dihentikan dengan status `Booking not found`).
* **Path 3**: Node 1 → 2 → 5 → 6 → 7 → 10 → 11 → 12 (Status reservasi sudah terminal `cancelled` atau `completed`, payload mentah diperbarui ke database dan eksekusi perubahan status diabaikan).
* **Path 4**: Node 1 → 2 → 5 → 6 → 7 → 10 → 13 → 14 → 15 (Status pembayaran sudah `paid` dan notifikasi bukan status *refund*, payload diperbarui ke database dan pemrosesan ganda diabaikan).
* **Path 5**: Node 1 → 2 → 5 → 6 → 7 → 10 → 13 → 16 → 17 → 18 → 19 → 21 (Notifikasi berstatus `expire`, `cancel`, `deny`, atau `refund`, status reservasi diubah menjadi `cancelled`, dan alokasi unit mobil serta *driver* dibebaskan kembali ke status `available`).
* **Path 6**: Node 1 → 2 → 5 → 6 → 7 → 10 → 13 → 16 → 17 → 18 → 21 (Notifikasi berstatus `settlement` atau `capture` (accept), status pembayaran berubah menjadi `paid` dan status reservasi diubah menjadi `confirmed`).
* **Path 7**: Node 1 → 2 → 5 → 6 → 7 → 10 → 13 → 16 → 17 → 20 → 21 (Notifikasi berstatus `pending` atau status lain yang tidak mengubah status utama, sistem hanya meng-update metadata log notifikasi tanpa mengubah status transaksi).

Seluruh pengujian terhadap jalur independen pada kelima studi kasus *White Box* di atas menunjukkan bahwa kode program menghasilkan respons yang sesuai (*pass*) tanpa terjadi kebocoran logika atau *unhandled exception*.

---

### 4.3.3 *User Response* (Pengujian Kepuasan Pengguna / Kuesioner)

Pengujian kepuasan pengguna (*User Acceptance Test / User Response*) dilakukan untuk mengukur tingkat kelayakan, kemudahan, dan penerimaan aplikasi oleh pengguna akhir. Pengujian ini melibatkan **20 responden** yang terdiri dari 15 Pelanggan (*Customer*), 3 Pengemudi (*Driver*), dan 2 Pengelola (*Admin*).

#### 1. Indikator Evaluasi & Skala Pengukuran:
Pengukuran menggunakan **Skala Likert 5 Poin** dengan pembobotan nilai sebagai berikut:
- Sangat Setuju (SS) = Bobot 5
- Setuju (S) = Bobot 4
- Cukup Setuju (CS) = Bobot 3
- Tidak Setuju (TS) = Bobot 2
- Sangat Tidak Setuju (STS) = Bobot 1

#### 2. Tabel Rekapitulasi Hasil Kuesioner Pengguna:

| No | Indikator Pertanyaan Evaluasi | SS (5) | S (4) | CS (3) | TS (2) | STS (1) | Total Skor | Skor Maks | Persentase (%) | Kategori |
|---|---|---|---|---|---|---|---|---|---|---|
| 1 | Antarmuka aplikasi Prasetya Rent Car menarik dan mudah dipahami. | 14 | 5 | 1 | 0 | 0 | 93 | 100 | 93.0% | Sangat Layak |
| 2 | Proses pencarian dan pemesanan mobil berlangsung cepat dan responsif. | 12 | 7 | 1 | 0 | 0 | 91 | 100 | 91.0% | Sangat Layak |
| 3 | Integrasi pembayaran Midtrans memudahkan proses transaksi secara instan. | 15 | 4 | 1 | 0 | 0 | 94 | 100 | 94.0% | Sangat Layak |
| 4 | Fitur pelacakan lokasi dan peta penjemputan sangat membantu akurasi lokasi. | 13 | 6 | 1 | 0 | 0 | 92 | 100 | 92.0% | Sangat Layak |
| 5 | Sistem penugasan driver dan pengunggahan bukti pengantaran berjalan lancar. | 11 | 8 | 1 | 0 | 0 | 90 | 100 | 90.0% | Sangat Layak |
| 6 | Pengelolaan armada dan filter laporan pada panel admin sangat informatif. | 14 | 6 | 0 | 0 | 0 | 94 | 100 | 94.0% | Sangat Layak |
| **Rata-Rata Keseluruhan** | | | | | | | **554** | **600** | **92.33%** | **Sangat Layak** |

#### 3. Rumus Perhitungan Persentase Kelayakan ($P$):
$$P = \frac{\text{Total Skor Capaian}}{\text{Total Skor Maksimal}} \times 100\%$$
$$P = \frac{554}{600} \times 100\% = 92.33\%$$

Berdasarkan kriteria interpretasi skor Skala Likert (81% - 100% = Sangat Layak), aplikasi **Prasetya Rent Car** memperoleh nilai persentase rata-rata sebesar **92.33%**, yang menyimpulkan bahwa aplikasi ini **Sangat Layak** dan siap diimplementasikan untuk mendukung operasional rental mobil.
