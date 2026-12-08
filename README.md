# RoadResQ Web

Sistem informasi pelaporan dan monitoring kerusakan infrastruktur publik (jalan, jembatan, drainase, trotoar, penerangan jalan umum, dan fasilitas umum). Project ini dibuat untuk UAP Praktikum Cloud Computing, dengan fokus pada pengemasan aplikasi menggunakan Docker dan Docker Compose.

Kelompok 1:

| Nama | NPM |
|---|---|
| Zahra Ayu Azizah | 2417051007 |
| Indriyani Talitha Putri | 2417051013 |
| Fiki Sulistiawan | 2417051030 |
| Bachtiar Nugraha | 2417051058 |
| Achira Desya Lucy | 2417051069 |

## Gambaran aplikasi

Masyarakat membuat laporan kerusakan lengkap dengan koordinat dan foto. Pegawai Dinas menugaskan satu atau beberapa Pengawas Lapangan ke laporan itu. Pengawas Lapangan memverifikasi, mengubah urgensi, memperbarui status sampai selesai, dan mengunggah foto penyelesaian. Laporan yang sudah diverifikasi bisa dilihat publik tanpa login. Super Admin mengurus akun, kategori, konfigurasi, arsip, dan rekap agregat.

| Role | Yang bisa dilakukan |
|---|---|
| Pengunjung publik | Melihat daftar dan detail laporan yang sudah diverifikasi (tanpa login) |
| Masyarakat | Daftar akun, buat laporan (koordinat wajib, maks. 15 foto JPEG/WebP 1 MB), lihat riwayat, batalkan sebelum diverifikasi, notifikasi |
| Pengawas Lapangan | Hanya laporan yang ditugaskan: verifikasi/tolak, ubah urgensi dengan alasan, update status, foto penyelesaian, ekspor PDF/XLSX |
| Pegawai Dinas | Daftar global, tugaskan beberapa pengawas sekaligus, akhiri penugasan, ekspor PDF/XLSX seluruh laporan |
| Super Admin | Kelola akun dan role, kategori, konfigurasi wilayah, arsip/pulihkan laporan, rekap agregat sistem |

Teknologi: Laravel 13 (PHP 8.3), Blade + Tailwind CSS, PostgreSQL 16, Nginx, Mailpit (SMTP untuk demo email).

## Arsitektur container

Gambar diagram ada di `docs/arsitektur.png` (sumber draw.io: `docs/arsitektur.drawio`).

![Arsitektur container](docs/arsitektur.png)

Alurnya: browser mengakses Nginx di port 8080. Nginx menyajikan file statis sendiri dan meneruskan request PHP ke container app lewat FastCGI port 9000. Laravel di container app membaca dan menulis data ke PostgreSQL, dan mengirim email notifikasi ke Mailpit lewat SMTP port 1025. Data database disimpan di volume `db-data`, sedangkan foto laporan dan APP_KEY disimpan di volume `app-storage`.

Semua container ada di satu network `roadresq-net`, jadi antar-container cukup memanggil nama service (`app`, `db`, `mailpit`).

| Service | Image | Fungsi |
|---|---|---|
| web | `roadresq-web:1.0` (build, target `web`) | Nginx, menyajikan file statis dan meneruskan request PHP ke app |
| app | `roadresq-app:1.0` (build, target `app`) | Laravel di PHP-FPM, menjalankan migrasi dan seeder saat start |
| db | `postgres:16-alpine` | Database |
| mailpit | `axllent/mailpit` | Menangkap email notifikasi supaya bisa dilihat saat demo |

## Menjalankan aplikasi

Prasyarat: Docker Desktop (Windows/Mac) atau Docker Engine + Docker Compose v2 (Linux).

```bash
git clone <url-repo-ini> roadresq
cd roadresq
docker compose up -d --build
```

Build pertama butuh beberapa menit (download image dan dependency). Cek status:

```bash
docker compose ps
docker compose logs -f app     # tunggu sampai muncul "[entrypoint] RoadResQ siap"
```

Buka:

- Aplikasi: http://localhost:8080
- Mailpit (kotak masuk email demo): http://localhost:8025

Tidak perlu membuat file `.env`. Kalau mau mengganti port, password database, atau SMTP, salin `.env.docker.example` menjadi `.env` lalu ubah nilainya.

### Akun demo

Semua password: `password`

| Role | Email |
|---|---|
| Super Admin | admin@roadresq.test |
| Pegawai Dinas | dinas@roadresq.test |
| Pengawas Lapangan | pengawas1@roadresq.test, pengawas2@roadresq.test, pengawas3@roadresq.test |
| Masyarakat | warga@roadresq.test (atau daftar akun baru) |

Seeder juga membuat 3 laporan contoh supaya halaman tidak kosong. Matikan dengan `SEED_DEMO_REPORTS=false`.

### Perintah yang sering dipakai

```bash
docker compose ps                      # status container
docker compose logs -f app             # log Laravel
docker compose stop                    # hentikan container (data aman)
docker compose start                   # jalankan lagi
docker compose down                    # hapus container, volume tetap ada
docker compose down -v                 # hapus container + volume (data hilang)
docker compose exec app php artisan migrate:status
docker compose exec db psql -U roadresq -d roadresq
```

## Isi konfigurasi Docker

| File | Isi |
|---|---|
| `Dockerfile` | Multi-stage: `vendor` (Composer), `assets` (Node, build Tailwind/Vite), `app` (PHP-FPM + ekstensi pdo_pgsql, gd, zip, intl, opcache), `web` (Nginx + file public) |
| `compose.yaml` | 4 service, healthcheck, `depends_on` dengan kondisi healthy, 2 named volume, 1 network |
| `docker/nginx/default.conf` | Konfigurasi Nginx, `fastcgi_pass app:9000`, batas upload 20 MB |
| `docker/php/roadresq.ini` | Batas upload PHP, opcache, zona waktu |
| `docker/php/entrypoint.sh` | Buat APP_KEY sekali (disimpan di volume), tunggu database, migrate, seed, cache config/route/view, lalu jalankan php-fpm |
| `.dockerignore` | Supaya `vendor`, `node_modules`, `.env`, dan file lain tidak ikut ke build context |

Urutan saat `docker compose up -d --build`:

1. Image `app` dan `web` di-build dari Dockerfile yang sama dengan target berbeda.
2. Container `db` jalan dan menunggu sampai healthcheck `pg_isready` lolos.
3. Container `app` jalan, entrypoint menjalankan migrasi dan seeder, lalu php-fpm.
4. Setelah `app` healthy, container `web` (Nginx) jalan dan membuka port 8080.

## Persistensi dan backup

Data database ada di volume `db-data`, foto ada di volume `app-storage`. Keduanya tetap ada walaupun container dihapus dengan `docker compose down` atau dibuat ulang dengan `--build`.

```bash
sh scripts/backup.sh                                       # hasil di folder backups/
sh scripts/restore.sh backups/db-XXXX.sql backups/storage-XXXX.tar.gz
```

## Menjalankan test

Test fitur (hak akses, alur status, validasi foto, ekspor) bisa dijalankan tanpa Docker kalau PHP 8.3 dan Composer terpasang:

```bash
composer install
cp .env.example .env && php artisan key:generate
php artisan test
```

## Catatan

- Nama wilayah, batas wilayah, dan penyedia peta masih placeholder sesuai PRD. Lokasi disimpan sebagai latitude/longitude, jadi tidak terikat ke penyedia peta tertentu. Nilainya bisa diganti di halaman Konfigurasi (Super Admin) atau lewat environment variable.
- Foto tidak disajikan langsung oleh Nginx, tapi lewat Laravel, supaya foto laporan yang belum diverifikasi tidak bisa dibuka publik.
- Kalau email gagal terkirim, perubahan status tetap tersimpan. Kegagalan dicatat dan bisa dikirim ulang dari halaman Rekap (Super Admin).
- Pengguna Windows: file `.sh` sudah diatur memakai line ending LF lewat `.gitattributes`. Kalau container `app` gagal start dengan pesan `no such file or directory`, pastikan `docker/php/entrypoint.sh` tidak berubah menjadi CRLF.
