/* assets/js/api-handler.js */

const APIHandler = (() => {
    /**
     * Fetch news articles using fetch-articles API proxy
     */
    const fetchArticles = async (params = {}) => {
        const queryStr = new URLSearchParams(params).toString();
        const cacheKey = `articles_${queryStr}`;

        const cached = ClientCache.get(cacheKey);
        if (cached) {
            console.log('Serving from client cache:', cacheKey);
            return cached;
        }

        const url = `api/fetch-articles.php?${queryStr}`;
        const startTime = performance.now();
        
        try {
            const response = await fetch(url);
            const endTime = performance.now();
            const duration = Math.round(endTime - startTime);

            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }

            const data = await response.json();
            // Store request duration in response for UI metrics
            data._duration = duration;

            if (data.status === 'ok') {
                // Cache successful responses
                ClientCache.set(cacheKey, data);
            }
            return data;
        } catch (error) {
            console.error('API fetch failed:', error);
            throw error;
        }
    };

    /**
     * Search articles using search API proxy
     */
    const searchArticles = async (query = '', page = 1, sortBy = 'publishedAt', category = '') => {
        const params = { q: query, page, sortBy, category };
        const queryStr = new URLSearchParams(params).toString();
        const cacheKey = `search_${queryStr}`;

        const cached = ClientCache.get(cacheKey);
        if (cached) {
            console.log('Serving search from client cache:', cacheKey);
            return cached;
        }

        const url = `api/search.php?${queryStr}`;
        const startTime = performance.now();

        try {
            const response = await fetch(url);
            const endTime = performance.now();
            const duration = Math.round(endTime - startTime);

            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }

            const data = await response.json();
            data._duration = duration;

            if (data.status === 'ok') {
                ClientCache.set(cacheKey, data);
            }
            return data;
        } catch (error) {
            console.error('Search query failed:', error);
            throw error;
        }
    };

    /**
     * Get autocomplete suggestions
     */
    const getAutocomplete = async (query = '') => {
        if (!query || query.trim().length < 2) return [];
        
        const url = `api/autocomplete.php?q=${encodeURIComponent(query)}`;
        try {
            const response = await fetch(url);
            if (!response.ok) return [];
            return await response.json();
        } catch (error) {
            console.error('Autocomplete fetch failed:', error);
            return [];
        }
    };

    return {
        fetchArticles,
        searchArticles,
        getAutocomplete
    };
})();
