# Aplikasi Web PHP NewsAPI.org

Aplikasi web PHP native ringan yang mengumpulkan data berita dari NewsAPI.org dan menampilkannya dalam antarmuka responsif berdasarkan Vodafone Design System.

## Fitur
- **Agregasi Berita Multi-Sumber:** Mengambil artikel tentang topik tertentu (Apple, Tesla) dan berita utama teknologi secara real-time.
- **API Explorer Interaktif:** Lembar kerja developer untuk membangun request kustom, memvalidasi input, memeriksa waktu respon, dan melihat payload JSON mentah.
- **Portal Dokumentasi Developer:** Panduan referensi lengkap, definisi endpoint, tabel deskripsi error, dan template integrasi kode.
- **Caching Performa Optimal:** Sistem caching dua lapis (File Cache di sisi server dan LocalStorage Cache di sisi klien) untuk mencegah pembatasan rate limit.
- **Kepatuhan Panduan Merek Vodafone:** Dirancang dengan struktur CSS BEM yang bersih, font Inter, token warna HSL, dan tombol tinggi 60px yang elegan.

## Struktur Proyek
```
news-api-documentation/
├── index.php                 # Halaman beranda dengan hero dan artikel unggulan
├── articles.php              # Halaman pencarian dan daftar berita
├── documentation.php         # Halaman dokumentasi API untuk developer
├── api-explorer.php          # Alat pengujian API interaktif
├── about.php                 # Halaman tentang proyek dan formulir kontak
├── 404.php                   # Halaman kesalahan rute 404
├── assets/
│   ├── css/                  # Stylesheet variabel, komponen, layout, dan responsif
│   └── js/                   # Script utama, pencarian, handler API, cache, dan DOM utils
├── includes/                 # Config, cache server, fungsi agregasi, header & footer
└── api/                      # Endpoint backend proxy untuk fetch, pencarian, dan autocomplete
```

## Pengaturan & Cara Menjalankan
1. Pastikan Anda telah menginstal **PHP 7.4+**.
2. Pastikan file `.env` diisi dengan kredensial API Anda.
3. Jalankan server internal PHP:
   ```bash
   php -S localhost:8000
   ```
4. Akses portal web di `http://localhost:8000`.

## Lisensi
MIT License
