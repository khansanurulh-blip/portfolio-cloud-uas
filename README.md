# Portfolio Cloud UAS

Aplikasi website personal portfolio berbasis PHP yang dikemas menggunakan Docker dengan MariaDB sebagai database untuk menyimpan pesan dari formulir kontak.

Proyek ini dibuat untuk memenuhi tugas akhir mata kuliah Cloud Computing.

## 1. Deskripsi Proyek

Portfolio Cloud merupakan website personal yang menampilkan profil, informasi tentang pemilik website, portofolio, serta formulir kontak.

Website dilengkapi dengan backend PHP dan database MariaDB. Pesan yang dikirimkan melalui formulir kontak akan divalidasi dan disimpan ke dalam database.

Aplikasi dikemas dalam satu Docker image yang mencakup website, Apache, PHP, dan MariaDB sesuai ketentuan tugas.

## 2. Fitur Website

- Halaman Home untuk memperkenalkan pemilik portfolio.
- Halaman About untuk menampilkan informasi dan kemampuan.
- Halaman Portfolio untuk menampilkan karya atau proyek.
- Halaman Contact yang menyediakan formulir pengiriman pesan.
- Validasi input formulir dan perlindungan CSRF.
- Penyimpanan pesan kontak ke database MariaDB.

## 3. Teknologi yang Digunakan

| Teknologi | Kegunaan |
|---|---|
| HTML | Struktur halaman website |
| CSS | Tampilan dan desain website |
| JavaScript | Interaksi pada website |
| PHP 8.4 | Backend aplikasi |
| Apache | Web server |
| MariaDB | Database penyimpanan pesan |
| Docker | Pengemasan aplikasi |
| Supervisor | Menjalankan Apache dan MariaDB dalam satu container |
| GitHub Actions | Otomatisasi build dan pengujian Docker image |
| Docker Hub | Penyimpanan Docker image |

## 4. Arsitektur Sistem

Aplikasi menggunakan pendekatan single-container, yaitu website dan database berada dalam satu Docker image.

Komponen sistem terdiri dari:

1. Apache sebagai web server.
2. PHP sebagai pemroses aplikasi dan formulir kontak.
3. MariaDB sebagai database.
4. Supervisor untuk mengelola proses Apache dan MariaDB.
5. Docker untuk mengemas seluruh komponen ke dalam satu image.

Database dan tabel kontak dibuat secara otomatis ketika container pertama kali dijalankan.

## 5. Repository dan Docker Image

**GitHub Repository**

https://github.com/khansanurulh-blip/portfolio-cloud-uas

**Docker Hub Repository**

https://hub.docker.com/r/pointk/portfolio-cloud

**Docker Image**

`pointk/portfolio-cloud:latest`

## 6. Cara Menjalankan Aplikasi

Pastikan Docker sudah terpasang pada perangkat yang digunakan.

### Langkah 1 — Mengunduh Docker Image

```bash
docker pull pointk/portfolio-cloud:latest
```

### Langkah 2 — Menjalankan Container

```bash
docker run -d --name portfolio-cloud -p 8080:80 -v portfolio-cloud-data:/var/lib/mysql pointk/portfolio-cloud:latest
```

Docker akan membuat volume bernama `portfolio-cloud-data` secara otomatis untuk menyimpan data database.

### Langkah 3 — Membuka Website

Buka browser dan akses:

http://localhost:8080

Website dapat digunakan setelah container berhasil berjalan.

## 7. GitHub Actions

Proyek ini menggunakan GitHub Actions untuk mengotomatisasi proses pengelolaan Docker image.

Terdapat dua workflow:

**Build and Push Docker Image**

Workflow ini berjalan secara otomatis ketika terdapat perubahan yang di-push ke branch `main`. Prosesnya membangun Docker image dan mengunggahnya ke Docker Hub.

**Test Docker Image**

Workflow ini dijalankan secara manual untuk menguji Docker image yang sudah dipublikasikan.

Pengujian mencakup:
- Pengunduhan Docker image.
- Menjalankan Docker container.
- Memastikan website dapat diakses.
- Memastikan MariaDB dapat dijalankan.
- Menguji pengiriman formulir kontak.
- Memastikan pesan berhasil disimpan ke database.

## 8. Hasil Pengujian

Pengujian Docker image melalui GitHub Actions telah berhasil dilakukan.

Hasil pengujian terakhir:

- Build Docker image: Berhasil.
- Push Docker image ke Docker Hub: Berhasil.
- Menjalankan container: Berhasil.
- Akses website: Berhasil.
- Koneksi MariaDB: Berhasil.
- Pengiriman formulir kontak dan penyimpanan data: Berhasil.

## 9. Catatan

Proyek ini menggunakan satu Docker image yang memuat aplikasi website dan database MariaDB sesuai kebutuhan tugas akhir Cloud Computing.

Docker image tersedia secara publik melalui Docker Hub dan dapat dijalankan menggunakan Docker tanpa perlu melakukan konfigurasi database secara manual.