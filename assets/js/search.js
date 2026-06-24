/* assets/js/search.js */

const SearchManager = (() => {
    // Search state
    const state = {
        query: '',
        category: '',
        sortBy: 'publishedAt',
        page: 1,
        pageSize: 6, // Tampilkan 6 artikel per halaman agar grid terlihat rapi
        totalResults: 0
    };

    // DOM selectors
    let elements = {};

    const init = () => {
        elements = {
            searchForm: document.getElementById('search-form'),
            searchInput: document.getElementById('search'),
            categoryFilter: document.getElementById('category-filter'),
            sortByFilter: document.getElementById('sort-by'),
            articleContainer: document.getElementById('article-container'),
            totalCount: document.getElementById('total-count'),
            pagination: document.getElementById('pagination'),
            autocompleteContainer: document.getElementById('autocomplete-suggestions'),
            loadingIndicator: document.getElementById('loading-indicator'),
            errorMessage: document.getElementById('error-message')
        };

        if (!elements.articleContainer) return;

        setupEventListeners();
        loadResults();
    };

    const setupEventListeners = () => {
        if (elements.searchInput) {
            elements.searchInput.addEventListener('input', DOMUtils.debounce(async (e) => {
                const query = e.target.value.trim();
                await handleAutocomplete(query);
            }, 300));

            document.addEventListener('click', (e) => {
                if (elements.autocompleteContainer && !elements.searchInput.contains(e.target) && !elements.autocompleteContainer.contains(e.target)) {
                    elements.autocompleteContainer.style.display = 'none';
                }
            });
        }

        if (elements.searchForm) {
            elements.searchForm.addEventListener('submit', (e) => {
                e.preventDefault();
                state.query = elements.searchInput.value.trim();
                state.page = 1;
                if (elements.autocompleteContainer) elements.autocompleteContainer.style.display = 'none';
                loadResults();
            });
        }

        if (elements.categoryFilter) {
            elements.categoryFilter.addEventListener('change', (e) => {
                state.category = e.target.value;
                state.page = 1;
                loadResults();
            });
        }

        if (elements.sortByFilter) {
            elements.sortByFilter.addEventListener('change', (e) => {
                state.sortBy = e.target.value;
                state.page = 1;
                loadResults();
            });
        }
    };

    const handleAutocomplete = async (query) => {
        if (!elements.autocompleteContainer) return;

        if (query.length < 2) {
            elements.autocompleteContainer.style.display = 'none';
            return;
        }

        const suggestions = await APIHandler.getAutocomplete(query);
        if (suggestions.length === 0) {
            elements.autocompleteContainer.style.display = 'none';
            return;
        }

        elements.autocompleteContainer.innerHTML = suggestions.map(item => `
            <div class="autocomplete-item" data-value="${item.value}">${DOMUtils.escapeHTML(item.text)}</div>
        `).join('');

        elements.autocompleteContainer.style.display = 'block';

        elements.autocompleteContainer.querySelectorAll('.autocomplete-item').forEach(item => {
            item.addEventListener('click', () => {
                elements.searchInput.value = item.textContent;
                state.query = item.getAttribute('data-value');
                state.page = 1;
                elements.autocompleteContainer.style.display = 'none';
                loadResults();
            });
        });
    };

    const showLoading = (show) => {
        if (elements.loadingIndicator) {
            elements.loadingIndicator.style.display = show ? 'flex' : 'none';
        }
        if (show && elements.articleContainer) {
            elements.articleContainer.style.opacity = '0.5';
        } else if (elements.articleContainer) {
            elements.articleContainer.style.opacity = '1';
        }
    };

    const showError = (message) => {
        if (elements.errorMessage) {
            elements.errorMessage.textContent = message;
            elements.errorMessage.style.display = 'block';
        }
        if (elements.articleContainer) {
            elements.articleContainer.innerHTML = '';
        }
        showLoading(false);
    };

    const loadResults = async () => {
        showLoading(true);
        if (elements.errorMessage) elements.errorMessage.style.display = 'none';

        try {
            const data = await APIHandler.searchArticles(state.query, state.page, state.sortBy, state.category);
            showLoading(false);

            if (data.status === 'ok') {
                state.totalResults = data.totalResults;
                displayResults(data.articles);
                displayPagination();
                updateMeta(data);
            } else {
                showError(data.message || 'Terjadi kesalahan saat memuat artikel.');
            }
        } catch (error) {
            showError('Kesalahan jaringan. Gagal memuat artikel.');
        }
    };

    const displayResults = (articles) => {
        if (!elements.articleContainer) return;

        if (!articles || articles.length === 0) {
            elements.articleContainer.innerHTML = `
                <div class="no-results flex-center flex-column gap-md" style="grid-column: 1 / -1; padding: var(--space-3xl) 0;">
                    <svg width="60" height="60" viewBox="0 0 24 24" fill="none" stroke="var(--color-text-mute)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="8"></circle>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                    </svg>
                    <h3 class="display-md" style="font-size: 24px; font-weight: 700;">Artikel tidak ditemukan</h3>
                    <p class="body-md">Coba sesuaikan kata kunci pencarian atau filter Anda.</p>
                </div>
            `;
            return;
        }

        elements.articleContainer.innerHTML = articles.map(article => {
            let badgeCategory = state.category || 'Berita';
            if (article.source && article.source.name) {
                if (article.title.toLowerCase().includes('apple')) {
                    badgeCategory = 'Apple';
                } else if (article.title.toLowerCase().includes('tesla')) {
                    badgeCategory = 'Tesla';
                } else if (article.title.toLowerCase().includes('vodafone') || article.title.toLowerCase().includes('5g')) {
                    badgeCategory = 'Vodafone';
                }
            }
            return DOMUtils.createArticleCard(article, badgeCategory);
        }).join('');
    };

    const updateMeta = (data) => {
        if (elements.totalCount) {
            let metricText = `Menemukan ${state.totalResults} hasil`;
            if (data._duration) {
                metricText += ` dalam ${data._duration}ms`;
            }
            if (data.is_mocked) {
                metricText += ` (Mode Cache Offline - ${data.mock_reason || 'Batas Kuota Gratis'})`;
            }
            elements.totalCount.textContent = metricText;
        }
    };

    const displayPagination = () => {
        if (!elements.pagination) return;

        const totalPages = Math.ceil(Math.min(state.totalResults, 100) / state.pageSize);
        if (totalPages <= 1) {
            elements.pagination.innerHTML = '';
            return;
        }

        let html = '';
        
        // Tombol Sebelumnya
        html += `
            <button class="btn btn-outline-dark pagination-btn" ${state.page === 1 ? 'disabled' : ''} data-page="${state.page - 1}">
                Sebelumnya
            </button>
        `;

        // Angka Halaman
        for (let i = 1; i <= totalPages; i++) {
            if (i === 1 || i === totalPages || (i >= state.page - 1 && i <= state.page + 1)) {
                html += `
                    <button class="btn ${state.page === i ? 'btn-primary' : 'btn-outline-dark'} pagination-btn-num" data-page="${i}" style="width: 50px; height: 50px; padding: 0; border-radius: var(--radius-full);">
                        ${i}
                    </button>
                `;
            } else if (i === state.page - 2 || i === state.page + 2) {
                html += `<span style="padding: 0 var(--space-xs); font-weight: 700;">...</span>`;
            }
        }

        // Tombol Berikutnya
        html += `
            <button class="btn btn-outline-dark pagination-btn" ${state.page === totalPages ? 'disabled' : ''} data-page="${state.page + 1}">
                Berikutnya
            </button>
        `;

        elements.pagination.innerHTML = html;

        elements.pagination.querySelectorAll('button').forEach(btn => {
            if (btn.hasAttribute('disabled')) return;
            btn.addEventListener('click', () => {
                state.page = parseInt(btn.getAttribute('data-page'));
                loadResults();
                window.scrollTo({
                    top: elements.searchForm.offsetTop - 100,
                    behavior: 'smooth'
                });
            });
        });
    };

    return {
        init
    };
})();

document.addEventListener('DOMContentLoaded', SearchManager.init);
