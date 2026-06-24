<?php
// articles.php
$pageTitle = 'Artikel';
$pageDescription = 'Cari dan filter artikel terbaru dari sumber global menggunakan kontrol pencarian khusus kami.';
include_once 'includes/header.php';
?>

<!-- Header Section -->
<section class="section" style="background-color: var(--color-surface-canvas-soft); padding: var(--space-3xl) 0 var(--space-2xl) 0;">
    <div class="container">
        <div class="section-header" style="margin-bottom: var(--space-lg);">
            <span class="eyebrow" style="color: var(--color-brand-red);">Pusat Pencarian</span>
            <h1 class="display-lg" style="font-weight: 800; text-transform: uppercase;">Jelajahi Database Berita</h1>
            <p class="body-md">Kueri endpoint Everything dan Top Headlines menggunakan kata kunci, kategori, dan parameter khusus.</p>
        </div>
    </div>
</section>

<!-- Filter and Results Section -->
<section class="section">
    <div class="container">
        <div class="split-layout">
            <!-- Sidebar Filters -->
            <aside class="sidebar">
                <form id="search-form" class="flex-column gap-xl" style="background-color: var(--color-surface-canvas-soft); padding: var(--space-xl); border-radius: var(--radius-sm); position: sticky; top: 100px;">
                    <h3 class="eyebrow" style="margin-bottom: var(--space-sm); border-bottom: 2px solid var(--color-brand-red); padding-bottom: var(--space-xs);">Filter Kueri</h3>
                    
                    <div class="form-group" style="position: relative;">
                        <label for="search">Kata Kunci</label>
                        <input type="text" id="search" class="input" placeholder="contoh: apple, 5g, hardware..." autocomplete="off">
                        <!-- Autocomplete Suggestions Dropdown -->
                        <div id="autocomplete-suggestions" class="autocomplete-dropdown" style="display: none; position: absolute; top: 80px; left: 0; right: 0; background: var(--color-surface-canvas); border: 1px solid var(--color-surface-ink); border-radius: var(--radius-sm); z-index: 100; box-shadow: 0 4px 12px rgba(0,0,0,0.1); max-height: 200px; overflow-y: auto;">
                            <!-- Autocomplete dinamis -->
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="category-filter">Fokus Kategori</label>
                        <select id="category-filter" class="input">
                            <option value="">Semua Kategori</option>
                            <option value="technology">Teknologi</option>
                            <option value="business">Bisnis</option>
                            <option value="science">Sains</option>
                            <option value="sports">Olahraga</option>
                            <option value="entertainment">Hiburan</option>
                            <option value="health">Kesehatan</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="sort-by">Urutkan Hasil Berdasarkan</label>
                        <select id="sort-by" class="input">
                            <option value="publishedAt">Tanggal Rilis</option>
                            <option value="popularity">Popularitas</option>
                            <option value="relevancy">Relevansi</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary" style="height: 50px; font-size: 16px;">
                        Cari Database
                    </button>
                </form>
            </aside>

            <!-- Results Grid -->
            <main class="main-content flex-column gap-lg">
                <!-- Search Performance / Analytics Metrics -->
                <div class="flex-row" style="justify-content: space-between; align-items: center; border-bottom: 1px solid var(--color-surface-canvas-soft); padding-bottom: var(--space-sm);">
                    <span id="total-count" class="body-sm-strong" style="color: var(--color-text-body);">Menemukan 0 hasil</span>
                    <span class="badge badge--mute">NewsAPI.org Live Proxy</span>
                </div>

                <!-- Error message panel -->
                <div id="error-message" style="display: none; padding: var(--space-lg); background-color: rgba(230, 0, 0, 0.05); border-left: 4px solid var(--color-brand-red); color: var(--color-brand-red); border-radius: var(--radius-sm); font-weight: 700;">
                    <!-- Pesan error di sini -->
                </div>

                <!-- Main loader -->
                <div id="loading-indicator" class="flex-center" style="padding: var(--space-3xl) 0;">
                    <div class="spinner" style="border: 4px solid var(--color-text-mute); border-top: 4px solid var(--color-brand-red); border-radius: var(--radius-full); width: 50px; height: 50px; animation: spin 1s linear infinite;"></div>
                </div>

                <!-- Grid of Articles -->
                <div id="article-container" class="article-grid">
                    <!-- Kartu berita di sini -->
                </div>

                <!-- Pagination navigation -->
                <div id="pagination" class="flex-center gap-sm" style="margin-top: var(--space-2xl); flex-wrap: wrap;">
                    <!-- Tombol paginasi dinamis -->
                </div>
            </main>
        </div>
    </div>
</section>

<!-- CSS Autocomplete layout overrides -->
<style>
.autocomplete-dropdown div {
    padding: var(--space-md) var(--space-lg);
    cursor: pointer;
    font-size: 14px;
    font-weight: 700;
    transition: background 0.2s;
}
.autocomplete-dropdown div:hover {
    background-color: var(--color-surface-canvas-soft);
    color: var(--color-brand-red);
}
@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}
.pagination-btn {
    height: 50px !important;
    font-size: 16px !important;
    padding: 0 var(--space-xl) !important;
}
.pagination-btn[disabled] {
    opacity: 0.4;
    cursor: not-allowed;
}
.pagination-btn-num.btn-primary {
    box-shadow: none !important;
}
</style>

<?php
include_once 'includes/footer.php';
?>
