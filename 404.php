<?php
// 404.php
$pageTitle = 'Halaman Tidak Ditemukan';
$pageDescription = 'Halaman yang Anda minta tidak dapat ditemukan di platform dokumentasi berita ini.';
include_once 'includes/header.php';
?>

<!-- 404 Banner Section -->
<section class="hero-band-red" style="min-height: 450px;">
    <div class="hero-content">
        <span class="eyebrow" style="color: var(--color-surface-canvas); border: 2px solid var(--color-surface-canvas); padding: var(--space-xs) var(--space-md); border-radius: var(--radius-sm); font-weight: 800;">Error 404</span>
        <h1 class="display-hero" style="font-size: 110px; line-height: 100px; text-transform: uppercase;">TIDAK DITEMUKAN</h1>
        <p class="body-lg" style="max-width: 550px;">URL yang Anda minta tidak dapat diselesaikan. Halaman ini mungkin telah dipindahkan, dihapus, atau sedang tidak tersedia untuk sementara waktu.</p>
        <div style="margin-top: var(--space-lg);">
            <a href="index.php" class="btn btn-outline-light">Kembali ke Beranda</a>
        </div>
    </div>
</section>

<!-- Troubleshooting Guidelines -->
<section class="section">
    <div class="container" style="max-width: 800px; text-align: center;">
        <h2 class="display-md" style="font-size: 32px; font-weight: 800; margin-bottom: var(--space-md);">Mencari sesuatu yang lain?</h2>
        <p class="body-md" style="color: var(--color-text-body); margin-bottom: var(--space-xl);">
            Jika Anda seorang developer yang mencari skema endpoint tertentu, silakan periksa dokumentasi kami. Jika Anda ingin menguji kueri secara interaktif, silakan coba API Explorer.
        </p>
        <div class="flex-row gap-md" style="justify-content: center; flex-wrap: wrap;">
            <a href="documentation.php" class="btn btn-outline-dark" style="height: 50px; font-size: 16px;">Referensi API</a>
            <a href="api-explorer.php" class="btn btn-outline-dark" style="height: 50px; font-size: 16px;">Coba API Explorer</a>
        </div>
    </div>
</section>

<?php
include_once 'includes/footer.php';
?>
