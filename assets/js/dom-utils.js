/* assets/js/dom-utils.js */

const DOMUtils = (() => {
    /**
     * Debounce helper function
     */
    const debounce = (func, delay) => {
        let timeoutId;
        return (...args) => {
            clearTimeout(timeoutId);
            timeoutId = setTimeout(() => func(...args), delay);
        };
    };

    /**
     * Copy text to clipboard
     */
    const copyToClipboard = async (text, buttonElement) => {
        try {
            await navigator.clipboard.writeText(text);
            const originalText = buttonElement.innerText;
            buttonElement.innerText = 'Copied!';
            buttonElement.style.backgroundColor = 'var(--color-brand-red)';
            buttonElement.style.color = '#FFFFFF';
            buttonElement.style.borderColor = 'var(--color-brand-red)';
            
            setTimeout(() => {
                buttonElement.innerText = originalText;
                buttonElement.style.backgroundColor = '';
                buttonElement.style.color = '';
                buttonElement.style.borderColor = '';
            }, 2000);
        } catch (err) {
            console.error('Failed to copy text: ', err);
        }
    };

    /**
     * Format ISO date to relative time string (e.g. 2 hours ago)
     */
    const timeAgo = (dateString) => {
        const date = new Date(dateString);
        if (isNaN(date.getTime())) return 'recently';
        
        const now = new Date();
        const seconds = Math.floor((now - date) / 1000);
        
        if (seconds < 60) return 'just now';
        
        const minutes = Math.floor(seconds / 60);
        if (minutes < 60) return `${minutes} minute${minutes === 1 ? '' : 's'} ago`;
        
        const hours = Math.floor(minutes / 60);
        if (hours < 24) return `${hours} hour${hours === 1 ? '' : 's'} ago`;
        
        const days = Math.floor(hours / 24);
        if (days < 30) return `${days} day${days === 1 ? '' : 's'} ago`;
        
        return date.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
    };

    /**
     * Generate HTML for an article card
     */
    const createArticleCard = (article, category = 'News') => {
        const imageUrl = article.urlToImage || 'https://images.unsplash.com/photo-1504711434969-e33886168f5c?w=800&auto=format&fit=crop&q=60';
        const sourceName = article.source && article.source.name ? article.source.name : 'Unknown Source';
        const formattedTime = timeAgo(article.publishedAt);
        
        return `
            <article class="article-card">
                <div class="article-card__image-container">
                    <img src="${imageUrl}" alt="${escapeHTML(article.title)}" class="article-card__image" loading="lazy" onerror="this.src='https://images.unsplash.com/photo-1504711434969-e33886168f5c?w=800&auto=format&fit=crop&q=60'">
                </div>
                <div class="badge badge--primary article-card__badge">${escapeHTML(category)}</div>
                <h2 class="article-card__title" title="${escapeHTML(article.title)}">${escapeHTML(article.title)}</h2>
                <p class="article-card__body">${escapeHTML(article.description || 'No description available.')}</p>
                <footer class="article-card__meta">
                    <span class="body-sm-strong source-name">${escapeHTML(sourceName)}</span>
                    <time class="caption" datetime="${article.publishedAt}">${formattedTime}</time>
                </footer>
                <a href="${article.url}" target="_blank" rel="noopener noreferrer" class="btn btn-outline-dark">Read More</a>
            </article>
        `;
    };

    /**
     * Escapes HTML to prevent XSS
     */
    const escapeHTML = (str) => {
        if (!str) return '';
        return str.replace(/[&<>'"]/g, 
            tag => ({
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                "'": '&#39;',
                '"': '&quot;'
            }[tag] || tag)
        );
    };

    return {
        debounce,
        copyToClipboard,
        timeAgo,
        createArticleCard,
        escapeHTML
    };
})();
