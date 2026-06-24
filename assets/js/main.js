/* assets/js/main.js */

document.addEventListener('DOMContentLoaded', () => {
    // 1. Mobile Menu Toggler
    const toggleBtn = document.getElementById('navbar-toggle');
    const menu = document.getElementById('navbar-menu');

    if (toggleBtn && menu) {
        toggleBtn.addEventListener('click', () => {
            menu.classList.toggle('open');
            // Toggle active animation or icon if desired
        });
    }

    // Close menu when clicking outside on mobile
    document.addEventListener('click', (e) => {
        if (menu && menu.classList.contains('open') && toggleBtn && !toggleBtn.contains(e.target) && !menu.contains(e.target)) {
            menu.classList.remove('open');
        }
    });

    // 2. Setup Copy to Clipboard for all code snippets
    document.querySelectorAll('.code-block-wrapper').forEach(wrapper => {
        const copyBtn = wrapper.querySelector('.copy-btn');
        const codeEl = wrapper.querySelector('pre code') || wrapper.querySelector('pre');
        
        if (copyBtn && codeEl) {
            copyBtn.addEventListener('click', () => {
                const text = codeEl.innerText.trim();
                if (typeof DOMUtils !== 'undefined' && DOMUtils.copyToClipboard) {
                    DOMUtils.copyToClipboard(text, copyBtn);
                } else {
                    navigator.clipboard.writeText(text).then(() => {
                        const origText = copyBtn.innerText;
                        copyBtn.innerText = 'Copied!';
                        setTimeout(() => copyBtn.innerText = origText, 2000);
                    });
                }
            });
        }
    });
});
