/* assets/js/cache.js */

const ClientCache = (() => {
    /**
     * Get data from local storage cache if not expired
     */
    const get = (key) => {
        const cached = localStorage.getItem(key);
        if (!cached) return null;
        try {
            const parsed = JSON.parse(cached);
            if (Date.now() > parsed.expires) {
                localStorage.removeItem(key);
                return null;
            }
            return parsed.data;
        } catch (e) {
            return null;
        }
    };

    /**
     * Save data to local storage cache with a TTL (default 15 minutes)
     */
    const set = (key, data, ttlMs = 900000) => {
        const expires = Date.now() + ttlMs;
        try {
            localStorage.setItem(key, JSON.stringify({ data, expires }));
        } catch (e) {
            console.warn('LocalStorage cache full or disabled: ', e);
        }
    };

    /**
     * Clear all cached items starting with a specific prefix or all keys
     */
    const clear = (prefix = '') => {
        if (!prefix) {
            localStorage.clear();
            return;
        }
        for (let i = localStorage.length - 1; i >= 0; i--) {
            const key = localStorage.key(i);
            if (key && key.startsWith(prefix)) {
                localStorage.removeItem(key);
            }
        }
    };

    return {
        get,
        set,
        clear
    };
})();
