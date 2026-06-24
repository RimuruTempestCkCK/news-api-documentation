<?php
// about.php
$pageTitle = 'Tentang & Kontak';
$pageDescription = 'Informasi tentang proyek agregasi PHP NewsAPI.org, arsitektur kepatuhan desain, dan dukungan kontak.';
include_once 'includes/header.php';
?>

<!-- Header Section -->
<section class="section" style="background-color: var(--color-surface-canvas-soft); padding: var(--space-3xl) 0 var(--space-2xl) 0;">
    <div class="container">
        <div class="section-header" style="margin-bottom: var(--space-lg);">
            <span class="eyebrow" style="color: var(--color-brand-red);">Tentang Proyek</span>
            <h1 class="display-lg" style="font-weight: 800; text-transform: uppercase;">Ikhtisar Platform & Dukungan</h1>
            <p class="body-md">Pelajari tentang teknologi sistem, integrasi token desain, manajemen cache, dan kirimkan masukan Anda.</p>
        </div>
    </div>
</section>

<!-- About Section and Form -->
<section class="section">
    <div class="container">
        <div class="split-layout" style="gap: var(--space-3xl);">
            <!-- About Content left -->
            <main class="main-content flex-column gap-xl" style="flex: 1;">
                <div>
                    <h3 class="body-lg" style="font-weight: 800; margin-bottom: var(--space-sm); border-bottom: 2px solid var(--color-brand-red); padding-bottom: var(--space-xs); display: inline-block;">Arsitektur Teknologi</h3>
                    <p class="body-md" style="margin-bottom: var(--space-sm);">
                        Aplikasi web ini mengumpulkan berita dari 30.000+ saluran media teratas menggunakan endpoint dari NewsAPI.org. Aplikasi ini dirancang menggunakan struktur PHP native khusus (tanpa framework eksternal) untuk memaksimalkan kecepatan pemuatan halaman dan efisiensi memori.
                    </p>
                    <ul class="about-tech-list" style="margin-left: var(--space-xl); margin-bottom: var(--space-md); display: flex; flex-direction: column; gap: var(--space-xs); font-size: 16px; font-weight: 700;">
                        <li>Cache Server Berbasis File (TTL cache 900 detik untuk menghindari limit rate API)</li>
                        <li>Cache Klien Berbasis LocalStorage (Untuk memproses request UI berfrekuensi tinggi)</li>
                        <li>Sistem Logger Panggilan API & Penanganan Error yang Kuat</li>
                        <li>Struktur CSS BEM (Variables, Components, Layouts, Responsive)</li>
                    </ul>
                </div>

                <div>
                    <h3 class="body-lg" style="font-weight: 800; margin-bottom: var(--space-sm); border-bottom: 2px solid var(--color-brand-red); padding-bottom: var(--space-xs); display: inline-block;">Kepatuhan Desain Vodafone</h3>
                    <p class="body-md">
                        Antarmuka mengimplementasikan panduan gaya resmi Vodafone secara ketat. Tipografi menggunakan font <strong>Inter</strong> yang bersih. Warna berpusat pada warna merah menyala <strong>Vodafone Red</strong> (<code>#E60000</code>), latar belakang netral <strong>Canvas</strong>, dan tata letak gelap <strong>Ink</strong> (<code>#25282B</code>). Tombol, elemen interaktif, kartu berita, dan kolom input mematuhi standar border-radius (6px dan bentuk pill) untuk konsistensi estetika yang lengkap.
                    </p>
                </div>
            </main>

            <!-- Contact/Support form right -->
            <aside class="sidebar" style="width: 420px;">
                <div style="background-color: var(--color-surface-canvas-soft); padding: var(--space-xl); border-radius: var(--radius-sm); border: 1px solid #ddd;">
                    <h3 class="eyebrow" style="border-bottom: 2px solid var(--color-brand-red); padding-bottom: var(--space-xs); margin-bottom: var(--space-lg);">Hubungi Dukungan</h3>
                    
                    <form id="contact-form" class="flex-column gap-md">
                        <div class="form-group">
                            <label for="contact-name">Nama Lengkap</label>
                            <input type="text" id="contact-name" class="input" placeholder="Masukkan nama Anda" required>
                        </div>

                        <div class="form-group">
                            <label for="contact-email">Alamat Email</label>
                            <input type="email" id="contact-email" class="input" placeholder="nama@domain.com" required>
                        </div>

                        <div class="form-group">
                            <label for="contact-subject">Subjek</label>
                            <select id="contact-subject" class="input" required>
                                <option value="general">Pertanyaan Umum</option>
                                <option value="technical">Dukungan Teknis</option>
                                <option value="feedback">Masukan / Saran</option>
                                <option value="license">Lisensi API</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="contact-message">Pesan</label>
                            <textarea id="contact-message" class="input" placeholder="Tuliskan pesan Anda di sini..." style="min-height: 120px; font-family: var(--font-family); resize: vertical;" required></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary" style="height: 50px; font-size: 16px; margin-top: var(--space-md);">
                            Kirim Pesan
                        </button>
                    </form>

                    <!-- Success Feedback Panel -->
                    <div id="contact-success" class="flex-center flex-column gap-md" style="display: none; padding: var(--space-xl) 0; text-align: center;">
                        <svg width="60" height="60" viewBox="0 0 24 24" fill="none" stroke="var(--color-brand-red)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                            <polyline points="22 4 12 14.01 9 11.01"></polyline>
                        </svg>
                        <h4 class="body-lg" style="font-weight: 800; color: var(--color-text-ink);">Pesan Terkirim!</h4>
                        <p class="caption">Terima kasih telah menghubungi kami. Tim dukungan developer kami akan segera meninjau pesan Anda.</p>
                        <button id="contact-reset" class="btn btn-outline-dark" style="height: 40px; font-size: 14px;">Kirim Pesan Lain</button>
                    </div>
                </div>
            </aside>
        </div>
    </div>
</section>

<!-- Simple Frontend Contact Validation -->
<script>
document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('contact-form');
    const successPanel = document.getElementById('contact-success');
    const resetBtn = document.getElementById('contact-reset');

    if (form && successPanel && resetBtn) {
        form.addEventListener('submit', (e) => {
            e.preventDefault();
            if (form.checkValidity()) {
                form.style.display = 'none';
                successPanel.style.display = 'flex';
                form.reset();
            }
        });

        resetBtn.addEventListener('click', () => {
            successPanel.style.display = 'none';
            form.style.display = 'flex';
        });
    }
});
</script>

<?php
include_once 'includes/footer.php';
?>
