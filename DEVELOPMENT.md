# Panduan Pengembangan (Development)

Dokumen ini menjelaskan arsitektur standar, konvensi penataan gaya, dan spesifikasi codebase untuk memodifikasi portal dokumentasi NewsAPI.

## Panduan Teknologi
- **Versi PHP:** PHP 7.4+ Native. Tidak menggunakan package eksternal atau dependensi composer.
- **Teknologi Frontend:** HTML5 Native, CSS Custom Properties (Variabel CSS) modern, dan JavaScript Vanilla ES6 standar.
- **Koneksi Hulu:** Endpoint NewsAPI.org Everything dan Top Headlines v2.

## Aturan Penulisan Kode
### Gaya Penulisan PHP
- Gunakan struktur pengetikan yang ketat (*strict typing*).
- Ikuti standar konvensi pengkodean PSR-12.
- Bungkus integrasi jaringan eksternal dengan blok `try...catch` yang kuat dan catat output log menggunakan `logError()` atau `logAPICall()`.

### Gaya Penulisan CSS (Arsitektur BEM)
- Hindari penyesuaian gaya inline atau utilitas ad-hoc. Tempatkan kode CSS pada file komponen masing-masing:
  - `variables.css` untuk warna sistem, skala spasi, dan skala tipografi.
  - `components.css` untuk komponen modular (tombol, input, kartu berita, badge, panel).
  - `layout.css` untuk pembagian halaman utama, grid, split layout, dan kontainer.
  - `responsive.css` untuk gaya viewport breakpoint dan kueri media.
- Struktur kelas mengikuti standar format BEM:
  ```css
  .article-card { }
  .article-card__image { }
  .article-card__title { }
  .article-card--featured { }
  ```

### Standar Modul JavaScript
- Pertahankan penutupan IIFE mandiri untuk mencegah tabrakan cakupan global (contoh: `DOMUtils`, `ClientCache`, `APIHandler`, `SearchManager`).
- Ikat pendengar DOM di dalam deklarasi `DOMContentLoaded`.

## Strategi Caching
- **Cache Server:** Semua panggilan cURL backend diindeks berdasarkan kueri permintaan dan disimpan di direktori `/cache` selama 15 menit (`900` detik).
- **Cache Klien:** Kueri JS memeriksa penyimpanan lokal (*localStorage*) terlebih dahulu sebelum memanggil proxy API PHP untuk mengoptimalkan performa.

## Checklist Validasi & Linting
- [ ] Tidak ada log error PHP saat halaman dimuat.
- [ ] Layout responsif menyesuaikan hingga lebar layar minimal 320px.
- [ ] Kolom input memvalidasi kelayakan data sebelum mengirim request API.
