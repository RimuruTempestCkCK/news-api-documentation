<?php
// includes/nav.php
$currentPage = basename($_SERVER['SCRIPT_NAME'], '.php');
?>
<nav class="navbar">
    <div class="navbar-brand">
        <a href="index.php">
            <!-- Inline SVG for the Vodafone speechmark/logo concept -->
            <svg width="40" height="40" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg" style="vertical-align: middle; margin-right: 8px;">
                <circle cx="50" cy="50" r="45" fill="#E60000"/>
                <!-- Speechmark outline -->
                <path d="M40 38C40 28 50 28 50 38C50 48 40 52 40 65H52C52 52 62 48 62 38C62 25 38 25 38 38" stroke="white" stroke-width="6" stroke-linecap="round" fill="none"/>
                <circle cx="46" cy="74" r="5" fill="white"/>
            </svg>
            <span>News<span style="color: var(--color-brand-red);">API</span></span>
        </a>
    </div>
    <button class="navbar-toggle" id="navbar-toggle" aria-label="Toggle navigation">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <line x1="3" y1="12" x2="21" y2="12"></line>
            <line x1="3" y1="6" x2="21" y2="6"></line>
            <line x1="3" y1="18" x2="21" y2="18"></line>
        </svg>
    </button>
    <ul class="navbar-menu" id="navbar-menu">
        <li><a href="index.php" class="<?php echo ($currentPage === 'index' || $currentPage === '') ? 'active' : ''; ?>">Home</a></li>
        <li><a href="articles.php" class="<?php echo ($currentPage === 'articles') ? 'active' : ''; ?>">Articles</a></li>
        <li><a href="documentation.php" class="<?php echo ($currentPage === 'documentation') ? 'active' : ''; ?>">Documentation</a></li>
        <li><a href="api-explorer.php" class="<?php echo ($currentPage === 'api-explorer') ? 'active' : ''; ?>">API Explorer</a></li>
        <li><a href="about.php" class="<?php echo ($currentPage === 'about') ? 'active' : ''; ?>">About</a></li>
    </ul>
</nav>
