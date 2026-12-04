# Sistem Pencatatan dan Pemantauan Pesanan Produksi Tenun Sutra
Proyek Akhir Rekayasa Perangkat Lunak — Program Studi Informatika, Fakultas Teknik, Universitas Siliwangi (2026).
Mitra: **Rumah Tenun Sutra Sabilulungan**.

Aplikasi web untuk mencatat pesanan, mengelola desain dan revisi, memantau produksi, dan mencetak laporan.
Tiga peran: **pengelola**, **pembeli**, **pengrajin**.

## Teknologi
PHP native · MySQL · HTML/CSS/JS · Bootstrap 5 · XAMPP · VS Code

## Struktur
```
sabilulungan/
├── app/            # kode aplikasi (halaman PHP)
│   ├── uploads/    # berkas unggahan (tidak masuk Git)
│   ├── config.sample.php
│   └── inc.php     # koneksi DB, helper, layout
├── database/       # skema + data awal (sabilulungan.sql)
├── docs/diagram/   # use case, class, sequence, ERD, sitemap, flow graph
└── README.md
```

## Cara menjalankan
1. Install XAMPP, lalu start **Apache** dan **MySQL**.
2. Clone repo ke `C:\xampp\htdocs\`:  `git clone <url-repo> sabilulungan`
3. Buka phpMyAdmin → Import `database/sabilulungan.sql`.
4. Salin `app/config.sample.php` menjadi `app/config.php`, sesuaikan jika perlu.
5. Buka `http://localhost/sabilulungan/app/login.php`

## Akun demo (password: `password`)
| Username | Peran |
|---|---|
| admin | Pengelola |
| pembeli1 | Pembeli |
| pengrajin1 | Pengrajin |
| nonaktif1 | Akun nonaktif (uji login) |

## Fitur (KF-01 s.d. KF-11)
Login & verifikasi akun · katalog · desain custom · pemesanan · status pesanan · kelola pesanan · desain & revisi · pemantauan produksi · detail motif · update produksi · laporan cetak.

## Tim
Luthfiyyah Rama Sausan - 257006111177
Raisya Zahra Salsabila - 257006111179
Renata Putri - 257006111181
Salsa Billa Setiawan Putri - 257006111183
Nita Rismayani - 257006111185
