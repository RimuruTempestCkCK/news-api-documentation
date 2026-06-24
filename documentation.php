<?php
// documentation.php
$pageTitle = 'Dokumentasi API';
$pageDescription = 'Dokumentasi developer terperinci untuk mesin agregasi NewsAPI, tabel parameter, dan kode integrasi request.';
include_once 'includes/header.php';
?>

<!-- Header Section -->
<section class="section" style="background-color: var(--color-surface-canvas-soft); padding: var(--space-3xl) 0 var(--space-2xl) 0;">
    <div class="container">
        <div class="section-header" style="margin-bottom: var(--space-lg);">
            <span class="eyebrow" style="color: var(--color-brand-red);">Portal Developer</span>
            <h1 class="display-lg" style="font-weight: 800; text-transform: uppercase;">Dokumentasi API</h1>
            <p class="body-md">Panduan referensi lengkap, definisi endpoint, daftar parameter, dan template integrasi untuk tim pengembang.</p>
        </div>
    </div>
</section>

<!-- Content Section -->
<section class="section">
    <div class="container">
        <div class="split-layout">
            <!-- Sidebar Table of Contents -->
            <aside class="sidebar">
                <div style="background-color: var(--color-surface-canvas-soft); padding: var(--space-xl); border-radius: var(--radius-sm); position: sticky; top: 100px;">
                    <h3 class="eyebrow" style="margin-bottom: var(--space-md); border-bottom: 2px solid var(--color-brand-red); padding-bottom: var(--space-xs);">Daftar Isi</h3>
                    <ul style="list-style: none; display: flex; flex-direction: column; gap: var(--space-sm); font-size: 16px; font-weight: 700;">
                        <li><a href="#overview" class="doc-nav-link" style="color: var(--color-brand-red);">1. Ikhtisar Proyek</a></li>
                        <li><a href="#api-overview" class="doc-nav-link">2. Referensi API</a></li>
                        <li><a href="#endpoints" class="doc-nav-link">3. Detail Endpoint</a></li>
                        <li><a href="#responses" class="doc-nav-link">4. Format Respon</a></li>
                        <li><a href="#errors" class="doc-nav-link">5. Penanganan Error</a></li>
                        <li><a href="#examples" class="doc-nav-link">6. Integrasi Kode</a></li>
                    </ul>
                </div>
            </aside>

            <!-- Main Documentation Detail -->
            <main class="main-content" style="max-width: 900px; display: flex; flex-direction: column; gap: var(--space-3xl);">
                <!-- 1. Overview -->
                <section id="overview" style="scroll-margin-top: 100px;">
                    <h2 class="display-md" style="font-weight: 800; text-transform: uppercase; margin-bottom: var(--space-md);">1. Ikhtisar Proyek</h2>
                    <p class="body-md" style="margin-bottom: var(--space-md);">
                        Aplikasi web PHP native yang mengagregasikan data berita dari NewsAPI.org dan menyajikannya dengan antarmuka yang modern dan responsif mengikuti sistem desain brand Vodafone.
                    </p>
                    <p class="body-md" style="margin-bottom: var(--space-md);">
                        Platform kami dirancang untuk kecepatan dan stabilitas, menampilkan sistem caching backend berbasis file yang kuat, kartu grid responsif, dan proxy klien asinkron untuk menghemat kuota rate limit developer.
                    </p>
                </section>

                <hr style="border: 0; border-top: 1px solid var(--color-surface-canvas-soft);">

                <!-- 2. API Overview -->
                <section id="api-overview" style="scroll-margin-top: 100px;">
                    <h2 class="display-md" style="font-weight: 800; text-transform: uppercase; margin-bottom: var(--space-md);">2. Referensi API</h2>
                    <p class="body-md" style="margin-bottom: var(--space-lg);">
                        Di bawah ini adalah topologi jaringan integrasi kami dengan layanan NewsAPI.org.
                    </p>
                    
                    <div style="background-color: var(--color-surface-canvas-soft); padding: var(--space-lg); border-radius: var(--radius-sm); margin-bottom: var(--space-lg);">
                        <p class="body-sm" style="margin-bottom: var(--space-xs);"><strong>URL Endpoint API Dasar:</strong></p>
                        <code style="font-size: 16px; font-weight: 700; color: var(--color-brand-red);">https://newsapi.org/v2/</code>
                    </div>

                    <div style="overflow-x: auto; margin-bottom: var(--space-lg);">
                        <table class="doc-table">
                            <thead>
                                <tr>
                                    <th>Parameter</th>
                                    <th>Nilai</th>
                                    <th>Deskripsi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><strong>Base URL</strong></td>
                                    <td><code>https://newsapi.org/v2/</code></td>
                                    <td>Semua jalur sumber daya API bercabang dari root ini.</td>
                                </tr>
                                <tr>
                                    <td><strong>Autentikasi</strong></td>
                                    <td>Query Parameter API Key</td>
                                    <td>Harus menambahkan <code>&apiKey=KEY_ANDA</code> pada setiap request.</td>
                                </tr>
                                <tr>
                                    <td><strong>Batas Rate</strong></td>
                                    <td>100 Request / 24 Jam</td>
                                    <td>Batas alokasi volume maksimum untuk tingkat gratis (free tier).</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </section>

                <hr style="border: 0; border-top: 1px solid var(--color-surface-canvas-soft);">

                <!-- 3. Endpoints -->
                <section id="endpoints" style="scroll-margin-top: 100px; display: flex; flex-direction: column; gap: var(--space-2xl);">
                    <div>
                        <h2 class="display-md" style="font-weight: 800; text-transform: uppercase; margin-bottom: var(--space-md);">3. Detail Endpoint</h2>
                        <p class="body-md">Aplikasi kami berintegrasi dengan dua endpoint utama untuk mengumpulkan berita utama teknologi, otomotif, dan perusahaan.</p>
                    </div>

                    <!-- Everything -->
                    <div>
                        <span class="badge badge--primary" style="margin-bottom: var(--space-xs);">GET /everything</span>
                        <h3 class="body-lg" style="font-weight: 800; margin-bottom: var(--space-sm);">1. Endpoint Everything</h3>
                        <p class="body-md" style="margin-bottom: var(--space-md);">Mengambil artikel yang cocok dengan kata kunci tertentu di seluruh indeks berita kami.</p>
                        
                        <div class="code-block-wrapper">
                            <button class="copy-btn">Salin</button>
                            <pre><code>GET /everything?q={query}&from={date}&to={date}&sortBy={sort}&apiKey={apiKey}</code></pre>
                        </div>

                        <div style="overflow-x: auto; margin-top: var(--space-md);">
                            <table class="doc-table">
                                <thead>
                                    <tr>
                                        <th>Param</th>
                                        <th>Tipe</th>
                                        <th>Status</th>
                                        <th>Deskripsi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td><code>q</code></td>
                                        <td>String</td>
                                        <td><strong>Wajib</strong></td>
                                        <td>Kata kunci pencarian (contoh: <code>tesla</code>)</td>
                                    </tr>
                                    <tr>
                                        <td><code>from</code></td>
                                        <td>Date</td>
                                        <td>Opsional</td>
                                        <td>Filter tanggal mulai dalam format <code>YYYY-MM-DD</code></td>
                                    </tr>
                                    <tr>
                                        <td><code>to</code></td>
                                        <td>Date</td>
                                        <td>Opsional</td>
                                        <td>Filter tanggal berakhir dalam format <code>YYYY-MM-DD</code></td>
                                    </tr>
                                    <tr>
                                        <td><code>sortBy</code></td>
                                        <td>Enum</td>
                                        <td>Opsional</td>
                                        <td>Pilihan: <code>relevancy</code>, <code>popularity</code>, <code>publishedAt</code></td>
                                    </tr>
                                    <tr>
                                        <td><code>pageSize</code></td>
                                        <td>Integer</td>
                                        <td>Opsional</td>
                                        <td>Jumlah artikel yang dikembalikan per halaman (maks: 100)</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Top Headlines -->
                    <div>
                        <span class="badge badge--primary" style="margin-bottom: var(--space-xs);">GET /top-headlines</span>
                        <h3 class="body-lg" style="font-weight: 800; margin-bottom: var(--space-sm);">2. Endpoint Top Headlines</h3>
                        <p class="body-md" style="margin-bottom: var(--space-md);">Mengambil berita utama terbaru berdasarkan kategori, negara, dan sumber tertentu.</p>
                        
                        <div class="code-block-wrapper">
                            <button class="copy-btn">Salin</button>
                            <pre><code>GET /top-headlines?{country|sources}={value}&category={category}&apiKey={apiKey}</code></pre>
                        </div>

                        <div style="overflow-x: auto; margin-top: var(--space-md);">
                            <table class="doc-table">
                                <thead>
                                    <tr>
                                        <th>Param</th>
                                        <th>Tipe</th>
                                        <th>Status</th>
                                        <th>Deskripsi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td><code>country</code></td>
                                        <td>String</td>
                                        <td>Opsional</td>
                                        <td>Kode negara ISO 2 huruf (contoh: <code>us</code> atau <code>id</code>)</td>
                                    </tr>
                                    <tr>
                                        <td><code>category</code></td>
                                        <td>Enum</td>
                                        <td>Opsional</td>
                                        <td>Kategori berita: <code>business</code>, <code>technology</code>, <code>science</code>, <code>health</code>, dll.</td>
                                    </tr>
                                    <tr>
                                        <td><code>sources</code></td>
                                        <td>String</td>
                                        <td>Opsional</td>
                                        <td>ID sumber berita yang dipisahkan koma (contoh: <code>techcrunch</code>)</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </section>

                <hr style="border: 0; border-top: 1px solid var(--color-surface-canvas-soft);">

                <!-- 4. Responses -->
                <section id="responses" style="scroll-margin-top: 100px;">
                    <h2 class="display-md" style="font-weight: 800; text-transform: uppercase; margin-bottom: var(--space-md);">4. Format Respon</h2>
                    <p class="body-md" style="margin-bottom: var(--space-md);">Request yang sukses akan mengembalikan respon dalam format JSON UTF-8 standar yang berisi array metadata artikel.</p>
                    
                    <div class="code-block-wrapper">
                        <button class="copy-btn">Salin</button>
                        <pre><code>{
  "status": "ok",
  "totalResults": 1,
  "articles": [
    {
      "source": {
        "id": "source-id",
        "name": "Nama Sumber"
      },
      "author": "Nama Penulis",
      "title": "Judul Artikel",
      "description": "Ringkasan artikel...",
      "url": "https://example.com/article",
      "urlToImage": "https://example.com/image.jpg",
      "publishedAt": "2026-06-23T08:57:27Z",
      "content": "Konten lengkap artikel..."
    }
  ]
}</code></pre>
                    </div>
                </section>

                <hr style="border: 0; border-top: 1px solid var(--color-surface-canvas-soft);">

                <!-- 5. Errors -->
                <section id="errors" style="scroll-margin-top: 100px;">
                    <h2 class="display-md" style="font-weight: 800; text-transform: uppercase; margin-bottom: var(--space-md);">5. Penanganan Error</h2>
                    <p class="body-md" style="margin-bottom: var(--space-md);">Request yang gagal akan mengembalikan kode respon HTTP yang sesuai bersama dengan pesan JSON deskriptif.</p>
                    
                    <div class="code-block-wrapper" style="margin-bottom: var(--space-xl);">
                        <button class="copy-btn">Salin</button>
                        <pre><code>{
  "status": "error",
  "code": "apiKeyInvalid",
  "message": "API key Anda tidak valid atau salah"
}</code></pre>
                    </div>

                    <div style="overflow-x: auto;">
                        <table class="doc-table">
                            <thead>
                                <tr>
                                    <th>Kode Error</th>
                                    <th>Kode HTTP</th>
                                    <th>Penyebab Utama / Resolusi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><code>apiKeyInvalid</code></td>
                                    <td>401 Unauthorized</td>
                                    <td>API key hilang atau tidak valid. Periksa nilai `.env`.</td>
                                </tr>
                                <tr>
                                    <td><code>parameterInvalid</code></td>
                                    <td>400 Bad Request</td>
                                    <td>Request berisi parameter atau nilai yang dilarang.</td>
                                </tr>
                                <tr>
                                    <td><code>rateLimited</code></td>
                                    <td>429 Too Many Requests</td>
                                    <td>Batas kuota request tercapai. Aktifkan cache lokal klien & server.</td>
                                </tr>
                                <tr>
                                    <td><code>serverError</code></td>
                                    <td>500 Internal Error</td>
                                    <td>Error server hulu. Respon mock tiruan akan diaktifkan otomatis.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </section>

                <hr style="border: 0; border-top: 1px solid var(--color-surface-canvas-soft);">

                <!-- 6. Code Integration Examples -->
                <section id="examples" style="scroll-margin-top: 100px; display: flex; flex-direction: column; gap: var(--space-2xl);">
                    <div>
                        <h2 class="display-md" style="font-weight: 800; text-transform: uppercase; margin-bottom: var(--space-md);">6. Integrasi Kode</h2>
                        <p class="body-md">Integrasikan endpoint NewsAPI ke dalam arsitektur sistem Anda menggunakan adapter klien standar.</p>
                    </div>

                    <div>
                        <h3 class="body-lg" style="font-weight: 800; margin-bottom: var(--space-xs);">A. Contoh Integrasi PHP</h3>
                        <p class="body-md" style="margin-bottom: var(--space-sm);">Kueri backend menggunakan kelas pembantu asli pada server.</p>
                        
                        <div class="code-block-wrapper">
                            <button class="copy-btn">Salin</button>
                            <pre><code>&lt;?php
require 'includes/config.php';
require 'includes/functions.php';

$articles = fetchNewsArticles(
    query: 'technology',
    from: date('Y-m-d', strtotime('-7 days')),
    to: date('Y-m-d'),
    sortBy: 'popularity'
);

foreach ($articles as $article) {
    echo "&lt;h2&gt;{$article['title']}&lt;/h2&gt;";
    echo "&lt;p&gt;{$article['description']}&lt;/p&gt;";
    echo "&lt;a href='{$article['url']}'&gt;Baca Selengkapnya&lt;/a&gt;";
}
?&gt;</code></pre>
                        </div>
                    </div>

                    <div>
                        <h3 class="body-lg" style="font-weight: 800; margin-bottom: var(--space-xs);">B. Contoh Integrasi JavaScript</h3>
                        <p class="body-md" style="margin-bottom: var(--space-sm);">Kueri database pencarian secara asinkron dengan fitur debounce.</p>
                        
                        <div class="code-block-wrapper">
                            <button class="copy-btn">Salin</button>
                            <pre><code>const searchInput = document.getElementById('search');

searchInput.addEventListener('input', debounce(async (e) => {
    const query = e.target.value;
    
    if (query.length < 2) return;
    
    const response = await fetch(`/api/search.php?q=${encodeURIComponent(query)}`);
    const data = await response.json();
    
    displayResults(data.articles);
}, 300));

function debounce(func, delay) {
    let timeoutId;
    return (...args) => {
        clearTimeout(timeoutId);
        timeoutId = setTimeout(() => func(...args), delay);
    };
}</code></pre>
                        </div>
                    </div>

                    <div>
                        <h3 class="body-lg" style="font-weight: 800; margin-bottom: var(--space-xs);">C. Contoh cURL (Terminal / Shell)</h3>
                        <p class="body-md" style="margin-bottom: var(--space-sm);">Lakukan kueri mentah langsung dari command line terminal.</p>
                        
                        <div class="code-block-wrapper">
                            <button class="copy-btn">Salin</button>
                            <pre><code>curl "https://newsapi.org/v2/everything?q=technology&from=2026-06-23&sortBy=popularity&apiKey=API_KEY_ANDA"</code></pre>
                        </div>
                    </div>
                </section>
            </main>
        </div>
    </div>
</section>

<!-- Custom Styling for documentation page elements -->
<style>
.doc-nav-link {
    display: block;
    padding: var(--space-xs) 0;
    color: var(--color-text-body);
    transition: color 0.2s ease;
}
.doc-nav-link:hover {
    color: var(--color-brand-red);
}
.doc-table {
    width: 100%;
    border-collapse: collapse;
    margin: var(--space-md) 0;
    font-size: 16px;
    text-align: left;
}
.doc-table th, .doc-table td {
    padding: var(--space-md);
    border-bottom: 1px solid var(--color-surface-canvas-soft);
}
.doc-table th {
    background-color: var(--color-surface-canvas-soft);
    font-weight: 700;
}
.doc-table code {
    background-color: var(--color-surface-canvas-soft);
    padding: 2px 6px;
    border-radius: var(--radius-sm);
    color: var(--color-brand-red);
    font-size: 14px;
}
</style>

<!-- JS for Table of Contents dynamic highlight on scroll -->
<script>
document.addEventListener('DOMContentLoaded', () => {
    const links = document.querySelectorAll('.doc-nav-link');
    const sections = document.querySelectorAll('main section');

    const makeActive = () => {
        let fromTop = window.scrollY + 150;
        
        sections.forEach(sec => {
            if (sec.offsetTop <= fromTop && sec.offsetTop + sec.offsetHeight > fromTop) {
                links.forEach(link => {
                    link.style.color = '';
                    if (link.getAttribute('href') === '#' + sec.getAttribute('id')) {
                        link.style.color = 'var(--color-brand-red)';
                    }
                });
            }
        });
    };

    window.addEventListener('scroll', makeActive);
});
</script>

<?php
include_once 'includes/footer.php';
?>
