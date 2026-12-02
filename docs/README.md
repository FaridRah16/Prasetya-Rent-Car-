# Dokumentasi Perancangan Sistem Bab III — Prasetya Rent Car

Dokumentasi lengkap perancangan sistem, basis data, dan diagram UML untuk aplikasi **Prasetya Rent Car** (Laravel 12). Seluruh dokumentasi diselaraskan 100% dengan *source code* dan skema database aplikasi.

---

## Ringkasan Perancangan Sistem

Aplikasi penyewaan mobil berbasis web yang dibangun menggunakan framework **Laravel 12** (PHP 8.3), MySQL, dan **Midtrans Snap Payment Gateway**.

### Aktor Utama & Hak Akses
| Aktor | Peran & Hak Akses Utama |
|---|---|
| **Admin** | Pengelola penuh armada mobil, pengguna/driver, verifikasi SIM, verifikasi transfer manual, penugasan driver, dan laporan transaksi. |
| **Customer** | Pelanggan terautentikasi yang melakukan pencarian mobil, pengajuan verifikasi SIM, pemesanan (booking), dan pembayaran. |
| **Driver** | Pengemudi terautentikasi yang melihat daftar tugas penjemputan, mengawali perjalanan, dan mengunggah foto bukti pengantaran. |

---

## Daftar Berkas Dokumentasi Bab III Skripsi

| No | Nama Berkas | Isi & Penjelasan Dokumen |
|---|---|---|
| 1 | [01-erd.md](01-erd.md) | **3.2.1 Entity Relationship Diagram (ERD)** — Diagram entitas, PK, FK, kardinalitas, dan optionality. |
| 2 | [02-relasi-tabel.md](02-relasi-tabel.md) | **3.2.1 Penjelasan Relasi & Integritas** — Pemetaan relasi Eloquent (`hasMany`, `belongsTo`) & ON DELETE. |
| 3 | [03-struktur-tabel.md](03-struktur-tabel.md) | **Struktur Detail Tabel Basis Data** — Rincian tipe data, panjang kolom, dan indeks composite. |
| 4 | [04-use-case-diagram.md](04-use-case-diagram.md) | **3.3.1 Use Case Diagram** — Identifikasi 5 aktor, diagram use case, include, extend, dan pemetaan rute. |
| 5 | [05-activity-diagram.md](05-activity-diagram.md) | **3.3.2 Activity Diagram** — Diagram alur kerja aktivitas (Login, SIM Verification, Booking, Midtrans, Driver Task). |
| 6 | [06-sequence-diagram.md](06-sequence-diagram.md) | **3.3.3 Sequence Diagram** — Diagram kronologis pertukaran pesan (Controller, Model, Database, Midtrans API). |
| 7 | [07-class-diagram.md](07-class-diagram.md) | **3.3.4 Class Diagram** — Diagram kelas Model, Controller, Service, dan Middleware. |
| 8 | [08-transformasi-erd-lrs.md](08-transformasi-erd-lrs.md) | **3.2.2 Transformasi ERD ke LRS** — Aturan dan flowchart transformasi konseptual ke logis. |
| 9 | [09-logical-record-structure.md](09-logical-record-structure.md) | **3.2.3 Logical Record Structure (LRS)** — Diagram LRS lengkap dengan penanda PK dan FK. |
| 10 | [10-spesifikasi-database.md](10-spesifikasi-database.md) | **3.2.4 Normalisasi & 3.2.5 Spesifikasi Basis Data** — Normalisasi 1NF-3NF dan kamus data lengkap. |
| 11 | [11-bab-iv-implementasi-dan-pengujian.md](11-bab-iv-implementasi-dan-pengujian.md) | **BAB IV Implementasi dan Pengujian** — Spesifikasi Perangkat (HW/SW), Implementasi Program, dan Pengujian (Black Box, White Box, Likert Scale). |
