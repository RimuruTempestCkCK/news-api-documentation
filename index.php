<?php
// index.php
$pageTitle = 'Beranda';
$pageDescription = 'Kumpulan berita utama yang didukung oleh NewsAPI.org dan dirancang di bawah panduan Vodafone Design System.';
include_once 'includes/header.php';

// Ambil artikel unggulan untuk bagian atas (biasanya berita utama teknologi)
$featuredArticles = fetchNewsArticles(query: 'technology', pageSize: 3);
?>

<!-- Hero Banner -->
<section class="hero-band-dark">
    <div class="hero-content">
        <span class="eyebrow" style="color: var(--color-brand-red); letter-spacing: 2px;">Agregator Berita</span>
        <h1 class="display-hero">TETAP TERINFORMASI</h1>
        <p class="body-lg">Akses berita dari 30.000+ sumber global teratas secara real-time, dibangun dengan token desain merek premium Vodafone.</p>
        <div class="flex-row gap-md" style="margin-top: var(--space-md); flex-wrap: wrap; justify-content: center;">
            <a href="articles.php" class="btn btn-primary">Telusuri Artikel</a>
            <a href="api-explorer.php" class="btn btn-outline-light">API Explorer</a>
        </div>
    </div>
</section>

<!-- Featured News Section -->
<section class="section">
    <div class="container">
        <div class="section-header">
            <span class="eyebrow" style="color: var(--color-brand-red);">Pilihan Editor</span>
            <h2 class="display-lg">Berita Utama Unggulan</h2>
            <p class="body-md">Kisah-kisah terhangat pilihan dari sektor teknologi dan inovasi global.</p>
        </div>

        <div class="article-grid">
            <?php if (!empty($featuredArticles)): ?>
                <?php foreach ($featuredArticles as $article): ?>
                    <?php 
                        $imageUrl = !empty($article['urlToImage']) ? $article['urlToImage'] : 'https://images.unsplash.com/photo-1504711434969-e33886168f5c?w=800&auto=format&fit=crop&q=60';
                        $sourceName = isset($article['source']['name']) ? $article['source']['name'] : 'Berita';
                        $pubTime = isset($article['publishedAt']) ? timeAgo($article['publishedAt']) : 'baru saja';
                    ?>
                    <article class="article-card">
                        <div class="article-card__image-container">
                            <img src="<?php echo htmlspecialchars($imageUrl); ?>" 
                                 alt="<?php echo htmlspecialchars($article['title']); ?>" 
                                 class="article-card__image" 
                                 loading="lazy"
                                 onerror="this.src='https://images.unsplash.com/photo-1504711434969-e33886168f5c?w=800&auto=format&fit=crop&q=60'">
                        </div>
                        <div class="badge badge--primary article-card__badge">Unggulan</div>
                        <h2 class="article-card__title" title="<?php echo htmlspecialchars($article['title']); ?>"><?php echo htmlspecialchars($article['title']); ?></h2>
                        <p class="article-card__body"><?php echo htmlspecialchars($article['description'] ?? 'Deskripsi tidak tersedia.'); ?></p>
                        <footer class="article-card__meta">
                            <span class="body-sm-strong source-name"><?php echo htmlspecialchars($sourceName); ?></span>
                            <time class="caption"><?php echo htmlspecialchars($pubTime); ?></time>
                        </footer>
                        <a href="<?php echo htmlspecialchars($article['url']); ?>" target="_blank" rel="noopener noreferrer" class="btn btn-outline-dark">Baca Selengkapnya</a>
                    </article>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="no-results flex-center flex-column gap-md" style="grid-column: 1 / -1; padding: var(--space-3xl) 0;">
                    <p class="body-md">Tidak dapat mengambil berita utama unggulan. Periksa konektivitas API atau konfigurasi key Anda.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Category Focus Section (AJAX tabbed explorer) -->
<section class="section" style="background-color: var(--color-surface-canvas-soft);">
    <div class="container">
        <div class="section-header">
            <span class="eyebrow" style="color: var(--color-brand-red);">Saluran Pilihan</span>
            <h2 class="display-lg">Topik dalam Fokus</h2>
            <p class="body-md">Jelajahi berita terbaru di berbagai topik pilihan dengan pemuatan super cepat menggunakan cache lokal.</p>
        </div>
        
        <div class="flex-row gap-sm" style="margin-bottom: var(--space-2xl); flex-wrap: wrap; justify-content: flex-start;">
            <button class="btn btn-primary category-tab" data-query="apple">Apple Inc.</button>
            <button class="btn btn-outline-dark category-tab" data-query="tesla">Tesla Motors</button>
            <button class="btn btn-outline-dark category-tab" data-query="vodafone">Vodafone</button>
            <button class="btn btn-outline-dark category-tab" data-query="technology">Teknologi Umum</button>
        </div>

        <!-- Loading Spinner for Categories -->
        <div id="cat-loading" class="flex-center" style="display: none; padding: var(--space-3xl) 0;">
            <div class="spinner" style="border: 4px solid var(--color-text-mute); border-top: 4px solid var(--color-brand-red); border-radius: var(--radius-full); width: 40px; height: 40px; animation: spin 1s linear infinite;"></div>
        </div>

        <div id="homepage-category-grid" class="article-grid">
            <!-- Dimuat dinamis via JavaScript -->
        </div>
    </div>
</section>

<!-- About CTA Section -->
<section class="section">
    <div class="container">
        <div class="split-layout" style="align-items: center; gap: var(--space-3xl);">
            <div class="main-content">
                <span class="eyebrow" style="color: var(--color-brand-red);">Layanan Terintegrasi</span>
                <h2 class="display-lg" style="margin-bottom: var(--space-md);">Explorer Interaktif & Dokumentasi API</h2>
                <p class="body-md" style="color: var(--color-text-body); margin-bottom: var(--space-lg);">
                    Aplikasi kami menyediakan integrasi penuh untuk developer. Gunakan Request Builder interaktif untuk memeriksa respon JSON mentah dari backend NewsAPI dan pelajari template request teknis dalam PHP, JavaScript, dan cURL.
                </p>
                <div class="flex-row gap-md" style="flex-wrap: wrap;">
                    <a href="documentation.php" class="btn btn-outline-dark">Telusuri Dokumentasi</a>
                    <a href="api-explorer.php" class="btn btn-primary">Coba API Explorer</a>
                </div>
            </div>
            <div class="sidebar flex-center" style="background-color: var(--color-surface-ink); padding: var(--space-3xl); border-radius: var(--radius-sm); color: var(--color-text-on-dark); min-height: 250px;">
                <div style="text-align: center;">
                    <svg width="80" height="80" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg" style="margin-bottom: var(--space-md); filter: drop-shadow(0 4px 8px rgba(0,0,0,0.3));">
                        <circle cx="50" cy="50" r="45" fill="#E60000"/>
                        <path d="M40 38C40 28 50 28 50 38C50 48 40 52 40 65H52C52 52 62 48 62 38C62 25 38 25 38 38" stroke="white" stroke-width="6" stroke-linecap="round" fill="none"/>
                        <circle cx="46" cy="74" r="5" fill="white"/>
                    </svg>
                    <h3 class="display-md" style="font-size: 28px; margin-bottom: var(--space-xs); font-weight: 800;">NewsAPI</h3>
                    <p class="caption" style="color: var(--color-text-mute); text-transform: uppercase; letter-spacing: 1px;">Platform Kepatuhan</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CSS Keyframes for Spinner -->
<style>
@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}
</style>

<!-- Page-specific Client logic for Category Tabs -->
<script>
document.addEventListener('DOMContentLoaded', () => {
    const tabs = document.querySelectorAll('.category-tab');
    const grid = document.getElementById('homepage-category-grid');
    const loading = document.getElementById('cat-loading');

    const loadCategory = async (query) => {
        if (!grid || !loading) return;
        
        grid.style.opacity = '0.3';
        loading.style.display = 'flex';

        try {
            const data = await APIHandler.searchArticles(query, 1, 'publishedAt');
            loading.style.display = 'none';
            grid.style.opacity = '1';

            if (data.status === 'ok' && data.articles.length > 0) {
                const items = data.articles.slice(0, 3);
                grid.innerHTML = items.map(article => {
                    return DOMUtils.createArticleCard(article, query.toUpperCase());
                }).join('');
            } else {
                grid.innerHTML = `<p class="body-md" style="grid-column: 1/-1; text-align: center;">Tidak ada artikel terbaru untuk topik ini.</p>`;
            }
        } catch (error) {
            console.error('Error loading homepage category:', error);
            loading.style.display = 'none';
            grid.style.opacity = '1';
            grid.innerHTML = `<p class="body-md" style="grid-column: 1/-1; text-align: center; color: var(--color-brand-red);">Gagal memuat artikel.</p>`;
        }
    };

    tabs.forEach(tab => {
        tab.addEventListener('click', (e) => {
            tabs.forEach(t => {
                t.classList.remove('btn-primary');
                t.classList.add('btn-outline-dark');
            });
            tab.classList.remove('btn-outline-dark');
            tab.classList.add('btn-primary');

            const query = tab.getAttribute('data-query');
            loadCategory(query);
        });
    });

    // Load initial tab (Apple)
    loadCategory('apple');
});
</script>

<?php
include_once 'includes/footer.php';
?>
