# PRD Only: Redesain Halaman Hasil Studi (Transkrip/KHS)

> Repo ini dibangun **hanya dari PRD di README ini**, tanpa UX Skill. Pembandingnya adalah repo PRD + UX Skill.

Product Requirements Document untuk aplikasi web Hasil Studi.

| | |
|---|---|
| Penulis | Fajri Ahmad Siregar (202010370311465) |
| Status | Draf 0.1 |
| Dasar | Worksheet 1, 6, 7, 8, dan 9 mata kuliah Rekayasa Interaksi |

## 1. Ringkasan

Halaman Transkrip/KHS pada portal akademik menampilkan seluruh mata kuliah dalam satu tabel panjang dengan banyak kolom. Mahasiswa kesulitan menghubungkan nama mata kuliah dengan nilainya. Produk ini adalah aplikasi web yang menyajikan data hasil studi dengan struktur dan tampilan yang lebih mudah dibaca.

## 2. Latar Belakang dan Masalah

Masalah berikut berasal dari pengamatan nyata (Worksheet 1) kecuali yang bertanda *hipotesis*.

| Kode | Masalah |
|---|---|
| M1 | Kolom nilai jauh dari nama mata kuliah, sehingga pengguna harus mengikuti baris panjang dan berisiko salah baca. |
| M2 | Judul kolom dan baris awal hilang saat tabel di-scroll. |
| M3 | Tabel padat: banyak kolom dan baris sekaligus. |
| M4 | Tidak ada cara cepat mencari mata kuliah tertentu (*hipotesis*). |
| M5 | Menu Transkrip berada di dalam submenu di antara banyak menu (*hipotesis*). |

## 3. Tujuan dan Non-Tujuan

**Tujuan**
- Pengguna menemukan nilai mata kuliah tertentu dengan cepat.
- Pengguna yakin nilai yang dibaca berasal dari mata kuliah yang benar.
- Pengguna memahami arti setiap informasi pada tabel.

**Non-tujuan**
- Tidak mengubah atau mengoreksi data nilai.
- Tidak menggantikan sistem akademik resmi.
- Tidak mencakup menu portal lain (Keuangan, Perpustakaan, dan sebagainya).

## 4. Pengguna Target

**Persona: Raka (nama samaran)** — mahasiswa Teknik Informatika, sekitar 20-24 tahun, rutin mengecek nilai tiap semester lewat browser di laptop. Ingin menemukan nilai mata kuliah tertentu dengan cepat tanpa ragu. Kemampuan teknologi tinggi.

## 5. User Stories

1. Sebagai mahasiswa, saya ingin mencari mata kuliah berdasarkan nama agar tidak menelusuri seluruh daftar.
2. Sebagai mahasiswa, saya ingin nama mata kuliah dan nilainya terlihat sebagai satu kesatuan agar tidak salah baca.
3. Sebagai mahasiswa, saya ingin judul kolom tetap terlihat saat saya menggulir agar tidak kehilangan konteks.
4. Sebagai mahasiswa, saya ingin melihat mata kuliah dikelompokkan per semester agar tabel tidak terasa padat.
5. Sebagai mahasiswa, saya ingin penjelasan arti kolom agar tidak menebak.
6. Sebagai mahasiswa, saya ingin jalur cepat dari Beranda ke Hasil Studi.

## 6. Kebutuhan UX

| Kode | Kebutuhan | Indikator keberhasilan | Prioritas |
|---|---|---|---|
| KU-01 | Menghubungkan nama mata kuliah dengan nilainya tanpa ragu | Minimal 90% pengguna membaca nilai yang benar pada percobaan pertama | Tinggi |
| KU-02 | Konteks/arti kolom tetap dikenali saat tabel panjang | Tidak perlu menggulir naik untuk memeriksa arti kolom | Tinggi |
| KU-03 | Menemukan mata kuliah dengan cepat | Minimal 80% pengguna menemukan nilai dalam 15 detik | Sedang |
| KU-04 | Informasi ringkas dan terstruktur | Skor kenyamanan membaca minimal 4 dari 5 | Sedang |
| KU-05 | Jalur jelas menuju Transkrip | Minimal 80% pengguna menemukan halaman dalam 10 detik | Rendah |

## 7. Kebutuhan Fungsional

| Kode | Kebutuhan | Terkait |
|---|---|---|
| FR-01 | Menampilkan daftar mata kuliah: nama, kode, SKS, nilai, bobot, semester, tahun | KU-01 |
| FR-02 | Judul kolom tetap terlihat saat tabel di-scroll | KU-02 |
| FR-03 | Pencarian mata kuliah berdasarkan nama atau kode | KU-03 |
| FR-04 | Pengelompokan mata kuliah per semester | KU-04 |
| FR-05 | Penanda baris (sorotan saat kursor/fokus di baris) agar nilai mudah dicocokkan | KU-01 |
| FR-06 | Halaman Detail Mata Kuliah | KU-01 |
| FR-07 | Halaman Panduan Membaca Nilai (arti kolom dan istilah) | KU-02 |
| FR-08 | Halaman Ringkasan Studi (total SKS dan gambaran hasil) | Tujuan Persona |
| FR-09 | Pintasan ke Hasil Studi di Beranda | KU-05 |
| FR-10 | Tampilan responsif untuk laptop dan ponsel | KU-04 |

## 8. Information Architecture

```
Portal Akademik
├── Beranda
│   └── Pintasan ke Hasil Studi
├── Hasil Studi (Transkrip/KHS)
│   ├── Ringkasan Studi
│   ├── Daftar Nilai Mata Kuliah
│   │   ├── Pencarian dan Penyaringan
│   │   ├── Pengelompokan per Semester
│   │   └── Detail Mata Kuliah
│   └── Panduan Membaca Nilai
└── Menu Layanan Lain (tidak dikaji)
```

Kedalaman maksimal 3 tingkat; Daftar Nilai dapat dicapai dalam 2 langkah dari Beranda.

## 9. Kebutuhan Non-Fungsional

- **Privasi:** memakai data contoh (mock); tidak menyimpan atau menampilkan data nilai asli mahasiswa.
- **Performa:** halaman utama termuat dalam waktu wajar pada koneksi biasa.
- **Aksesibilitas:** kontras teks memadai, dapat dioperasikan dengan keyboard, label jelas.
- **Kompatibilitas:** browser modern (Chrome, Edge, Firefox, Safari).

## 10. Lingkup

| Termasuk | Tidak termasuk |
|---|---|
| Halaman Beranda (pintasan), Hasil Studi, Daftar Nilai, Detail, Panduan, Ringkasan | Login dan integrasi ke sistem akademik nyata |
| Data contoh | Menu portal lain |
| Pencarian dan pengelompokan | Unduh/cetak transkrip |

## 11. Metrik Keberhasilan

Mengikuti indikator pada bagian 6, ditambah:
- Jumlah kesalahan baca per tugas pencarian nilai.
- Waktu rata-rata menemukan nilai satu mata kuliah.
- Skor kenyamanan pengguna (skala 1-5).

## 12. Teknologi dan Struktur Repo

- Aplikasi web berada di root repo dan di-deploy sebagai situs web.
- Stack: PHP 8 (PDO), database MySQL (atau SQLite sebagai alternatif tanpa konfigurasi), HTML, CSS, dan JavaScript sederhana.
- Skema dan data contoh database ada di `schema.sql` dan `includes/seed.php`.

## 13. Asumsi dan Risiko

- Data nyata baru berasal dari pengamatan awal (Worksheet 1); poin bertanda *hipotesis* perlu dikonfirmasi lewat wawancara.
- Angka target pada indikator adalah target awal, bukan hasil pengukuran.
- Persona dan skenario baru satu; variasi pengguna belum dianalisis.

## 14. Rencana Rilis

| Tahap | Isi |
|---|---|
| v0.1 | Daftar nilai dengan judul kolom tetap, penanda baris, data contoh |
| v0.2 | Pencarian dan pengelompokan per semester |
| v0.3 | Detail, Panduan, Ringkasan Studi, pintasan Beranda |
| v1.0 | Penyempurnaan, uji dengan pengguna, deployment |

## Link Website

https://GANTI-DENGAN-LINK-WEBSITE  *(isi dengan alamat hasil deployment repo ini)*

## Cara Menjalankan

**Lokal (tanpa konfigurasi, memakai SQLite)**
```bash
php -S localhost:8000
```
Buka `http://localhost:8000`. Database SQLite dibuat otomatis di folder `data/` pada akses pertama.

**Hosting dengan MySQL**
1. Buat database kosong di hosting, lalu impor `schema.sql` lewat phpMyAdmin.
2. Salin `config.sample.php` menjadi `config.php` dan isi data koneksi database.
3. Unggah semua file ke folder `htdocs` (atau `public_html`) di hosting.

**Hosting tanpa MySQL**: unggah semua file tanpa `config.php`; pastikan folder `data/` dapat ditulis agar SQLite dapat dibuat.

## Struktur Proyek
```
index.php            router dan tampilan semua halaman
includes/db.php      koneksi PDO (MySQL atau SQLite) dan inisialisasi data
includes/seed.php    data contoh mata kuliah
schema.sql           skema dan data contoh untuk MySQL
config.sample.php    contoh konfigurasi database
assets/              CSS
```
