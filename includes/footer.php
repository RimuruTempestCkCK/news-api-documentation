<?php
// includes/footer.php
?>
    </div> <!-- .content-wrapper -->

    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-top">
                    <div class="footer-brand">
                        <div class="brand-logo">
                            <!-- SVG Speechmark inline -->
                            <svg width="30" height="30" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <circle cx="50" cy="50" r="45" fill="#E60000"/>
                                <path d="M40 38C40 28 50 28 50 38C50 48 40 52 40 65H52C52 52 62 48 62 38C62 25 38 25 38 38" stroke="white" stroke-width="6" stroke-linecap="round" fill="none"/>
                                <circle cx="46" cy="74" r="5" fill="white"/>
                            </svg>
                            <span>News<span style="color: var(--color-brand-red);">API</span></span>
                        </div>
                        <p>Aggregating and delivering global headlines using clean APIs and compliant brand architecture.</p>
                    </div>
                    <div class="footer-links-grid">
                        <div class="footer-links-column">
                            <h4>Resources</h4>
                            <ul>
                                <li><a href="documentation.php">Documentation</a></li>
                                <li><a href="api-explorer.php">API Explorer</a></li>
                                <li><a href="about.php">About Project</a></li>
                            </ul>
                        </div>
                        <div class="footer-links-column">
                            <h4>External</h4>
                            <ul>
                                <li><a href="https://newsapi.org" target="_blank" rel="noopener">NewsAPI.org</a></li>
                                <li><a href="https://newsapi.org/docs" target="_blank" rel="noopener">API Docs</a></li>
                                <li><a href="https://newsapi.org/register" target="_blank" rel="noopener">Get API Key</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="footer-bottom">
                    <p>&copy; <?php echo date('Y'); ?> NewsAPI Documentation. All rights reserved.</p>
                    <p>Designed with Vodafone Brand Design Tokens.</p>
                </div>
            </div>
        </div>
    </footer>

    <!-- JavaScript Files -->
    <script src="assets/js/dom-utils.js"></script>
    <script src="assets/js/cache.js"></script>
    <script src="assets/js/api-handler.js"></script>
    <script src="assets/js/search.js"></script>
    <script src="assets/js/main.js"></script>
</body>
</html>
