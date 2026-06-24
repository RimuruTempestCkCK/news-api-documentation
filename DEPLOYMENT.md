# Instruksi Penyebaran (Deployment)

Ikuti alur kerja penyebaran berikut untuk merilis dan mengunci konfigurasi aplikasi Dokumentasi NewsAPI pada web server produksi.

## Prasyarat Server
- Instance web server (Apache HTTP Server atau Nginx).
- PHP 7.4 atau lebih tinggi dengan modul `curl` yang aktif.
- Hak akses baca/tulis pada folder `/logs` dan `/cache`.
- Sertifikat SSL aktif (protokol HTTPS wajib).

## Alur Kerja Setup
1. **Sinkronisasi Repositori:**
   Salin konten repositori ke dalam folder root dokumen Anda:
   ```bash
   scp -r news-api-documentation/ user@server:/var/www/html/
   ```

2. **Hak Akses File:**
   Ubah hak akses direktori untuk mengamankan file konfigurasi dan membiarkan direktori cache/log dapat ditulis:
   ```bash
   chmod 755 logs/ cache/
   chmod 644 .env
   chmod 644 .htaccess
   ```

3. **Konfigurasi VirtualHost:**
   - **Untuk Apache:**
     Aktifkan modul rewrite: `a2enmod rewrite` dan atur konfigurasi direktori:
     ```apache
     <VirtualHost *:80>
         ServerName newsapi.example.com
         DocumentRoot /var/www/html/news-api-documentation
         
         <Directory /var/www/html/news-api-documentation>
             AllowOverride All
             Require all granted
         </Directory>
     </VirtualHost>
     ```
   - **Untuk Nginx:**
     Implementasikan aturan penulisan ulang URL:
     ```nginx
     server {
         listen 80;
         server_name newsapi.example.com;
         root /var/www/html/news-api-documentation;
         
         index index.php;
         
         location / {
             try_files $uri $uri.php?$args;
         }
         
         location ~ \.php$ {
             fastcgi_pass unix:/var/run/php-fpm.sock;
             fastcgi_index index.php;
             include fastcgi_params;
         }
     }
     ```

4. **Konfigurasi SSL (Certbot):**
   ```bash
   certbot certonly --webroot -w /var/www/html/news-api-documentation -d newsapi.example.com
   ```

5. **Konfigurasi Environment:**
   Buat berkas `.env` di server produksi:
   ```env
   API_KEY=8d0f54c62010434782406a60095201bd
   API_BASE_URL=https://newsapi.org/v2/
   SITE_NAME="NewsAPI Documentation"
   SITE_DESCRIPTION="Kumpulan berita pilihan dari berbagai sumber global terpercaya"
   SITE_URL=https://newsapi.example.com
   ENVIRONMENT=production
   ```

6. **Restart Web Server:**
   ```bash
   sudo systemctl restart apache2
   # atau
   sudo systemctl restart nginx
   ```
