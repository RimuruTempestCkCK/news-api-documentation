<?php
// api-explorer.php
$pageTitle = 'API Explorer';
$pageDescription = 'Uji endpoint NewsAPI secara real-time, bangun kueri permintaan, dan periksa respon JSON mentah.';
include_once 'includes/header.php';
?>

<!-- Header Section -->
<section class="section" style="background-color: var(--color-surface-canvas-soft); padding: var(--space-3xl) 0 var(--space-2xl) 0;">
    <div class="container">
        <div class="section-header" style="margin-bottom: var(--space-lg);">
            <span class="eyebrow" style="color: var(--color-brand-red);">Alat Developer</span>
            <h1 class="display-lg" style="font-weight: 800; text-transform: uppercase;">API Explorer Interaktif</h1>
            <p class="body-md">Bangun kueri endpoint kustom, validasi parameter secara real-time, periksa latensi respon, dan analisis objek JSON terstruktur.</p>
        </div>
    </div>
</section>

<!-- Explorer Workbench -->
<section class="section">
    <div class="container">
        <div class="split-layout" style="gap: var(--space-3xl);">
            <!-- Request Builder Left Panel -->
            <aside class="sidebar" style="width: 360px;">
                <div style="background-color: var(--color-surface-canvas-soft); padding: var(--space-xl); border-radius: var(--radius-sm); border: 1px solid #ddd; display: flex; flex-direction: column; gap: var(--space-lg);">
                    <h3 class="eyebrow" style="border-bottom: 2px solid var(--color-brand-red); padding-bottom: var(--space-xs); margin-bottom: 0;">Request Builder</h3>
                    
                    <form id="explorer-form" class="flex-column gap-md">
                        <!-- Endpoint Selector -->
                        <div class="form-group">
                            <label for="endpoint-select">Endpoint API</label>
                            <select id="endpoint-select" class="input">
                                <option value="everything">GET /everything</option>
                                <option value="top-headlines">GET /top-headlines</option>
                            </select>
                        </div>

                        <!-- Common Parameter: Query -->
                        <div class="form-group" id="group-q">
                            <label for="param-q">Kata Kunci (q)</label>
                            <input type="text" id="param-q" class="input" placeholder="contoh: apple, tesla, bitcoin">
                        </div>

                        <!-- Everything parameters -->
                        <div class="form-group param-everything" id="group-from">
                            <label for="param-from">Dari Tanggal</label>
                            <input type="date" id="param-from" class="input">
                        </div>

                        <div class="form-group param-everything" id="group-to">
                            <label for="param-to">Sampai Tanggal</label>
                            <input type="date" id="param-to" class="input">
                        </div>

                        <div class="form-group param-everything" id="group-sort">
                            <label for="param-sort">Urutkan</label>
                            <select id="param-sort" class="input">
                                <option value="publishedAt">publishedAt (terbaru)</option>
                                <option value="popularity">popularity (populer)</option>
                                <option value="relevancy">relevancy (relevan)</option>
                            </select>
                        </div>

                        <!-- Top Headlines parameters -->
                        <div class="form-group param-headlines" id="group-category" style="display: none;">
                            <label for="param-category">Kategori</label>
                            <select id="param-category" class="input">
                                <option value="">Tidak ada</option>
                                <option value="technology">technology</option>
                                <option value="business">business</option>
                                <option value="science">science</option>
                                <option value="sports">sports</option>
                                <option value="entertainment">entertainment</option>
                                <option value="health">health</option>
                            </select>
                        </div>

                        <div class="form-group param-headlines" id="group-country" style="display: none;">
                            <label for="param-country">Negara</label>
                            <select id="param-country" class="input">
                                <option value="">Tidak ada</option>
                                <option value="us">Amerika Serikat (us)</option>
                                <option value="gb">Britania Raya (gb)</option>
                                <option value="de">Jerman (de)</option>
                                <option value="au">Australia (au)</option>
                                <option value="id">Indonesia (id)</option>
                            </select>
                        </div>

                        <div class="form-group param-headlines" id="group-sources" style="display: none;">
                            <label for="param-sources">Sumber Berita</label>
                            <input type="text" id="param-sources" class="input" placeholder="contoh: techcrunch, wired">
                        </div>

                        <!-- Pagination/Limits parameters -->
                        <div class="form-group">
                            <label for="param-pagesize">Jumlah Hasil</label>
                            <input type="number" id="param-pagesize" class="input" value="5" min="1" max="100">
                        </div>

                        <div class="form-group">
                            <label for="param-page">Halaman</label>
                            <input type="number" id="param-page" class="input" value="1" min="1">
                        </div>

                        <!-- Send Button -->
                        <button type="submit" class="btn btn-primary" style="height: 50px; font-size: 16px; margin-top: var(--space-md);">
                            Kirim API Request
                        </button>
                    </form>
                </div>

                <!-- Request History Container -->
                <div style="background-color: var(--color-surface-canvas-soft); padding: var(--space-xl); border-radius: var(--radius-sm); border: 1px solid #ddd; display: flex; flex-direction: column; gap: var(--space-md); margin-top: var(--space-xl);">
                    <h3 class="eyebrow" style="margin-bottom: 0;">Riwayat Panggilan</h3>
                    <ul id="request-history" class="history-list" style="list-style: none; display: flex; flex-direction: column; gap: var(--space-xs); font-size: 13px;">
                        <li class="empty-history" style="color: var(--color-text-body); font-style: italic;">Belum ada riwayat panggilan.</li>
                    </ul>
                </div>
            </aside>

            <!-- Results Right Panel -->
            <main class="main-content flex-column gap-lg" style="flex: 1;">
                <!-- URL Request Preview -->
                <div class="flex-column gap-xs">
                    <span class="eyebrow" style="color: var(--color-text-body); font-size: 13px;">Preview URL Request</span>
                    <div class="code-block-wrapper" style="margin-bottom: 0;">
                        <button class="copy-btn">Salin</button>
                        <pre><code id="url-preview">https://newsapi.org/v2/everything?q=&apiKey=...</code></pre>
                    </div>
                </div>

                <!-- Stats, Status & Results Panel -->
                <div style="border: 1px solid #ddd; border-radius: var(--radius-sm); padding: var(--space-xl); display: flex; flex-direction: column; gap: var(--space-lg); background-color: var(--color-surface-canvas);">
                    <div class="flex-row" style="justify-content: space-between; align-items: center; border-bottom: 1px solid var(--color-surface-canvas-soft); padding-bottom: var(--space-sm); flex-wrap: wrap; gap: var(--space-sm);">
                        <h3 class="body-lg" style="font-weight: 800; text-transform: uppercase; margin: 0;">Response Viewer</h3>
                        <div class="flex-row gap-sm" style="align-items: center;">
                            <span id="response-status" class="badge badge--mute">Menunggu</span>
                            <span id="response-time" class="badge badge--mute">0ms</span>
                            <span id="response-cache" class="badge badge--mute">Bukan Cache</span>
                        </div>
                    </div>

                    <!-- JSON viewer with code-block-wrapper wrapper -->
                    <div class="code-block-wrapper" style="margin-bottom: 0;">
                        <button class="copy-btn" id="json-copy-btn">Salin</button>
                        <pre style="max-height: 480px; overflow-y: auto;"><code id="response-body" class="json-code">{
  "info": "Kirim permintaan untuk melihat respon JSON dari API."
}</code></pre>
                    </div>
                </div>
            </main>
        </div>
    </div>
</section>

<!-- Specific styling for explorer pages -->
<style>
.history-list li.history-item {
    padding: var(--space-sm);
    border-radius: var(--radius-sm);
    background-color: var(--color-surface-canvas);
    border: 1px solid #ddd;
    cursor: pointer;
    font-family: Consolas, Monaco, monospace;
    transition: all 0.2s;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}
.history-list li.history-item:hover {
    border-color: var(--color-brand-red);
    background-color: var(--color-surface-canvas-soft);
}
.badge-green {
    background-color: #2e7d32 !important;
    color: white !important;
}
.badge-red {
    background-color: var(--color-brand-red) !important;
    color: white !important;
}
.json-code {
    font-family: Consolas, Monaco, 'Andale Mono', monospace;
    font-size: 13px !important;
    display: block;
}
</style>

<!-- Live interactive JS Logic for Builder -->
<script>
document.addEventListener('DOMContentLoaded', () => {
    // DOM elements
    const form = document.getElementById('explorer-form');
    const endpointSelect = document.getElementById('endpoint-select');
    const urlPreview = document.getElementById('url-preview');
    
    // Inputs
    const paramQ = document.getElementById('param-q');
    const paramFrom = document.getElementById('param-from');
    const paramTo = document.getElementById('param-to');
    const paramSort = document.getElementById('param-sort');
    const paramCategory = document.getElementById('param-category');
    const paramCountry = document.getElementById('param-country');
    const paramSources = document.getElementById('param-sources');
    const paramPageSize = document.getElementById('param-pagesize');
    const paramPage = document.getElementById('param-page');

    // Outputs
    const responseStatus = document.getElementById('response-status');
    const responseTime = document.getElementById('response-time');
    const responseCache = document.getElementById('response-cache');
    const responseBody = document.getElementById('response-body');
    const historyList = document.getElementById('request-history');

    // State
    let history = [];

    // Toggling parameters based on endpoint choice
    endpointSelect.addEventListener('change', () => {
        const value = endpointSelect.value;
        if (value === 'everything') {
            document.querySelectorAll('.param-everything').forEach(el => el.style.display = 'flex');
            document.querySelectorAll('.param-headlines').forEach(el => el.style.display = 'none');
        } else {
            document.querySelectorAll('.param-everything').forEach(el => el.style.display = 'none');
            document.querySelectorAll('.param-headlines').forEach(el => el.style.display = 'flex');
        }
        updateURLPreview();
    });

    // Event listeners to inputs for live validation and URL previews
    const inputElements = [
        paramQ, paramFrom, paramTo, paramSort, paramCategory, 
        paramCountry, paramSources, paramPageSize, paramPage
    ];
    
    inputElements.forEach(input => {
        input.addEventListener('input', updateURLPreview);
        input.addEventListener('change', updateURLPreview);
    });

    // Real-time URL preview generator
    function updateURLPreview() {
        const endpoint = endpointSelect.value;
        const base = `https://newsapi.org/v2/${endpoint}`;
        const params = [];

        validateInputs();

        if (paramQ.value.trim() !== '') {
            params.push(`q=${encodeURIComponent(paramQ.value.trim())}`);
        }

        if (endpoint === 'everything') {
            if (paramFrom.value !== '') params.push(`from=${paramFrom.value}`);
            if (paramTo.value !== '') params.push(`to=${paramTo.value}`);
            if (paramSort.value !== '') params.push(`sortBy=${paramSort.value}`);
        } else {
            if (paramCategory.value !== '') params.push(`category=${paramCategory.value}`);
            if (paramCountry.value !== '') params.push(`country=${paramCountry.value}`);
            if (paramSources.value.trim() !== '') params.push(`sources=${encodeURIComponent(paramSources.value.trim())}`);
        }

        if (paramPageSize.value !== '') params.push(`pageSize=${paramPageSize.value}`);
        if (paramPage.value !== '') params.push(`page=${paramPage.value}`);

        // Masking API key
        params.push('apiKey=8d0f54c62010434782406a60095201bd');

        urlPreview.textContent = `${base}?${params.join('&')}`;
    }

    // Input validator
    function validateInputs() {
        const endpoint = endpointSelect.value;
        
        if (endpoint === 'everything' && paramQ.value.trim() === '') {
            paramQ.style.borderColor = 'orange';
            paramQ.setAttribute('title', 'Rekomendasi: Masukkan kata kunci untuk pencarian.');
        } else {
            paramQ.style.borderColor = '';
            paramQ.removeAttribute('title');
        }

        if (endpoint === 'top-headlines') {
            if (paramSources.value.trim() !== '') {
                paramCategory.setAttribute('disabled', 'true');
                paramCountry.setAttribute('disabled', 'true');
                paramCategory.style.opacity = '0.5';
                paramCountry.style.opacity = '0.5';
            } else {
                paramCategory.removeAttribute('disabled');
                paramCountry.removeAttribute('disabled');
                paramCategory.style.opacity = '1';
                paramCountry.style.opacity = '1';
            }
        }
    }

    form.addEventListener('submit', async (e) => {
        e.preventDefault();

        const endpoint = endpointSelect.value;
        const params = { endpoint };

        if (paramQ.value.trim() !== '') params.q = paramQ.value.trim();
        params.pageSize = paramPageSize.value;
        params.page = paramPage.value;

        if (endpoint === 'everything') {
            if (paramFrom.value !== '') params.from = paramFrom.value;
            if (paramTo.value !== '') params.to = paramTo.value;
            if (paramSort.value !== '') params.sortBy = paramSort.value;
        } else {
            if (paramCategory.value !== '') params.category = paramCategory.value;
            if (paramCountry.value !== '') params.country = paramCountry.value;
            if (paramSources.value.trim() !== '') params.sources = paramSources.value.trim();
        }

        responseStatus.textContent = 'PROSES';
        responseStatus.className = 'badge badge--mute';
        responseBody.textContent = 'Memuat payload respon...';
        
        const startTime = performance.now();

        try {
            const queryStr = new URLSearchParams(params).toString();
            const response = await fetch(`api/fetch-articles.php?${queryStr}`);
            const endTime = performance.now();
            const duration = Math.round(endTime - startTime);

            responseTime.textContent = `${duration}ms`;

            if (!response.ok) {
                const textErr = await response.text();
                throw new Error(textErr || `HTTP error! status: ${response.status}`);
            }

            const data = await response.json();

            if (data.status === 'ok') {
                responseStatus.textContent = '200 OK';
                responseStatus.className = 'badge badge-green';
            } else {
                responseStatus.textContent = 'API ERROR';
                responseStatus.className = 'badge badge-red';
            }

            if (data.is_mocked) {
                responseCache.textContent = 'Respon Mock';
                responseCache.className = 'badge badge-red';
            } else {
                responseCache.textContent = 'Koneksi Live';
                responseCache.className = 'badge badge-green';
            }

            responseBody.textContent = JSON.stringify(data, null, 2);

            addToHistory(endpoint, params);

        } catch (error) {
            responseStatus.textContent = '500 ERROR';
            responseStatus.className = 'badge badge-red';
            responseCache.textContent = 'Gagal';
            responseBody.textContent = JSON.stringify({
                status: 'error',
                code: 'clientConnectionFailed',
                message: error.message
            }, null, 2);
        }
    });

    function addToHistory(endpoint, params) {
        const paramStr = paramQ.value.trim() || params.category || params.sources || 'Default';
        const label = `${endpoint.toUpperCase()}: ${paramStr}`;
        
        if (history.length > 0 && history[0].label === label) return;

        const historyItem = {
            label,
            endpoint,
            params: JSON.parse(JSON.stringify(params))
        };

        history.unshift(historyItem);
        if (history.length > 5) history.pop();

        renderHistory();
    }

    function renderHistory() {
        if (history.length === 0) return;
        
        historyList.innerHTML = history.map((item, idx) => `
            <li class="history-item" data-idx="${idx}">${DOMUtils.escapeHTML(item.label)}</li>
        `).join('');

        historyList.querySelectorAll('.history-item').forEach(el => {
            el.addEventListener('click', () => {
                const idx = parseInt(el.getAttribute('data-idx'));
                loadHistoryItem(history[idx]);
            });
        });
    }

    function loadHistoryItem(item) {
        endpointSelect.value = item.endpoint;
        endpointSelect.dispatchEvent(new Event('change'));

        paramQ.value = item.params.q || '';
        paramPageSize.value = item.params.pageSize || '5';
        paramPage.value = item.params.page || '1';

        if (item.endpoint === 'everything') {
            paramFrom.value = item.params.from || '';
            paramTo.value = item.params.to || '';
            paramSort.value = item.params.sortBy || 'publishedAt';
        } else {
            paramCategory.value = item.params.category || '';
            paramCountry.value = item.params.country || '';
            paramSources.value = item.params.sources || '';
        }

        updateURLPreview();
    }

    updateURLPreview();
});
</script>

<?php
include_once 'includes/footer.php';
?>
