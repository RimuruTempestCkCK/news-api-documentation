# NewsAPI.org PHP Web Application
## Complete Project Documentation

**Project Version:** 1.0.0  
**Last Updated:** June 24, 2026  
**API Service:** NewsAPI.org  
**API Key:** `8d0f54c62010434782406a60095201bd`

---

## Table of Contents

1. [Project Overview](#project-overview)
2. [API Documentation](#api-documentation)
3. [Vodafone Design System](#vodafone-design-system)
4. [Project Structure](#project-structure)
5. [Installation & Setup](#installation--setup)
6. [Core Components](#core-components)
7. [Pages Guide](#pages-guide)
8. [Development Guidelines](#development-guidelines)
9. [Responsive Breakpoints](#responsive-breakpoints)
10. [Deployment Instructions](#deployment-instructions)

---

## Project Overview

### Purpose
A native PHP web application that aggregates news data from NewsAPI.org and presents it with a modern, responsive interface following the Vodafone brand design system. This documentation site serves dual purposes:
- Display curated news articles from multiple sources
- Provide an interactive API explorer for developers
- Educational documentation on API integration

### Technology Stack
- **Backend:** PHP 7.4+ (Native, no framework)
- **Frontend:** HTML5, CSS3, Vanilla JavaScript
- **Data Source:** NewsAPI.org v2
- **Caching:** File-based cache system
- **Deployment:** Apache/Nginx with mod_rewrite

### Key Features
- Multi-source news aggregation (Apple, Tesla, Tech Headlines)
- Responsive design (Mobile-first, 4 breakpoints)
- Interactive API explorer
- Caching system for performance optimization
- Comprehensive API documentation
- Brand-compliant component library

---

## API Documentation

### NewsAPI.org Overview

**Base URL:** `https://newsapi.org/v2/`  
**Authentication:** API Key in query parameter  
**Rate Limit:** 100 requests per 24 hours (free tier)

### Endpoints Used

#### 1. Everything Endpoint
Retrieve articles matching specified criteria across a date range.

```
GET /everything?q={query}&from={date}&to={date}&sortBy={sort}&apiKey={apiKey}
```

**Parameters:**
- `q` (required): Search query keyword(s)
- `from` (optional): Start date (YYYY-MM-DD)
- `to` (optional): End date (YYYY-MM-DD)
- `sortBy` (optional): `relevancy`, `popularity`, `publishedAt`
- `apiKey` (required): Your API key
- `pageSize` (optional): Number of results (max 100)
- `page` (optional): Page number for pagination

**Example Requests:**

```
https://newsapi.org/v2/everything?q=apple&from=2026-06-23&to=2026-06-23&sortBy=popularity&apiKey=8d0f54c62010434782406a60095201bd
```
Returns: 1,613 articles about Apple from June 23, 2026

```
https://newsapi.org/v2/everything?q=tesla&from=2026-05-24&sortBy=publishedAt&apiKey=8d0f54c62010434782406a60095201bd
```
Returns: 2,666 articles about Tesla from the last month

#### 2. Top Headlines Endpoint
Retrieve breaking news headlines from multiple sources.

```
GET /top-headlines?{country|sources}={value}&category={category}&apiKey={apiKey}
```

**Parameters:**
- `country` (optional): 2-letter ISO 3166-1 country code (e.g., `us`)
- `sources` (optional): Comma-separated list of source IDs
- `category` (optional): `business`, `entertainment`, `general`, `health`, `science`, `sports`, `technology`
- `q` (optional): Search terms
- `apiKey` (required): Your API key

**Example Requests:**

```
https://newsapi.org/v2/top-headlines?country=us&category=business&apiKey=8d0f54c62010434782406a60095201bd
```
Returns: 34 US business headlines

```
https://newsapi.org/v2/top-headlines?sources=techcrunch&apiKey=8d0f54c62010434782406a60095201bd
```
Returns: 10 TechCrunch headlines

#### 3. Domain Filtering
Retrieve articles from specific news domains.

```
GET /everything?domains={domain}&apiKey={apiKey}
```

**Example Request:**

```
https://newsapi.org/v2/everything?domains=wsj.com&apiKey=8d0f54c62010434782406a60095201bd
```
Returns: 9 Wall Street Journal articles

### Response Format

All endpoints return JSON with the following structure:

```json
{
  "status": "ok|error",
  "totalResults": 1234,
  "articles": [
    {
      "source": {
        "id": "source-id",
        "name": "Source Name"
      },
      "author": "Author Name",
      "title": "Article Title",
      "description": "Article summary...",
      "url": "https://example.com/article",
      "urlToImage": "https://example.com/image.jpg",
      "publishedAt": "2026-06-23T08:57:27Z",
      "content": "Full article content..."
    }
  ]
}
```

### Error Handling

Common error responses:

```json
{
  "status": "error",
  "code": "apiKeyInvalid",
  "message": "Your API key is invalid or incorrect"
}
```

**Common Codes:**
- `apiKeyInvalid`: API key is missing or invalid
- `parameterInvalid`: Invalid parameter in request
- `rateLimited`: Rate limit exceeded
- `serverError`: NewsAPI server error (temporary)

---

## Vodafone Design System

### Color Palette

| Token | Color Name | Hex Value | Usage |
|-------|-----------|-----------|-------|
| Brand | Vodafone Red | `#E60000` | Primary CTA, accents, brand elements |
| Surface | Canvas | `#FFFFFF` | Default light background |
| Surface | Canvas Soft | `#F2F2F2` | Badges, table headers, subtle backgrounds |
| Surface | Ink | `#25282B` | Dark hero bands, nav, footer |
| Text | Ink | `#25282B` | Headings, body text on light surfaces |
| Text | Body | `#7E7E7E` | Secondary text, captions, metadata |
| Text | Mute | `#BEBEBE` | Placeholder, footer links, low priority |
| Text | On Dark | `#FFFFFF` | All text on Ink surfaces |

### Typography

**Font Family:** Inter (open-source substitute for Vodafone's proprietary display sans)

**Scale:**

| Role | Size | Line Height | Weight | Letter Spacing | Case | Usage |
|------|------|------------|--------|-----------------|------|-------|
| display-hero | 144px | 114px | 800 | -1px | UPPER | Page title hero |
| display-xl | 90px | 84px | 800 | -1px | UPPER | Large section headlines |
| display-lg | 48px | 52px | 300 | — | — | Section headline |
| display-md | 40px | 44px | 300 | — | — | Content heading |
| eyebrow | 16px | 24px | 800 | — | UPPER | Label/metadata |
| body-lg | 22px | 24px | 400 | — | — | Lead paragraph |
| body-md | 18px | 28px | 400 | — | — | Default paragraph |
| body-sm | 16px | 20px | 400 | — | — | Compact nav, list items |
| caption | 14px | 16px | 400 | — | — | Fine print |

### Spacing Scale

Base unit: **4px**

| Token | Value | Usage |
|-------|-------|-------|
| xs | 4px | Inline gaps |
| sm | 8px | Component padding |
| md | 12px | Card internal spacing |
| lg | 16px | Card interior padding |
| xl | 20px | Component spacing |
| 2xl | 24px | Section spacing |
| 3xl | 32px | Section gutters |

### Border Radius

| Token | Value | Usage |
|-------|-------|-------|
| none | 0px | No radius |
| sm | 6px | Cards, inputs, images |
| pill-md | 32px | Medium pill buttons |
| pill-lg | 60px | CTA pill buttons |
| full | 9999px | Circular elements |

### Button Variants

**Height:** 60px (all variants)  
**Border Radius:** 60px (pill shape)

1. **button-primary**
   - Background: Vodafone Red (#E60000)
   - Text: White (#FFFFFF)
   - Font: body-md (18px, w400)
   - Hover: Darker red or opacity change

2. **button-outline-red**
   - Border: 1px Vodafone Red
   - Background: Transparent
   - Text: Vodafone Red
   - Hover: Light red background

3. **button-outline-dark**
   - Border: 1px Ink
   - Background: Transparent
   - Text: Ink
   - Hover: Light ink background

4. **button-icon-circular**
   - Width/Height: 60px
   - Border Radius: 9999px (full)
   - Background: Vodafone Red
   - Icon: Center-aligned

### Component Patterns

**Cards:**
- Border Radius: 6px
- Padding: 16px internal
- Background: Canvas or Canvas Soft
- Border: None (depth from layout)
- Image ratio: 16:9 (if applicable)

**Inputs:**
- Border Radius: 6px
- Border: 1px Ink
- Padding: 12px / 16px (vertical/horizontal)
- Font: body-sm
- Placeholder Color: Mute

**Navigation Bar:**
- Background: Ink (#25282B)
- Height: 60-80px
- Text Color: On Dark (white)
- Logo/Brand: 40-48px width

**Footer:**
- Background: Ink (#25282B)
- Text Color: On Dark (white)
- Link Color: Mute, hover: On Dark
- Padding: 3xl (32px) vertical

---

## Project Structure

```
news-api-documentation/
├── index.php                 # Homepage with hero and featured articles
├── articles.php              # News listing/search page
├── documentation.php         # API documentation page
├── api-explorer.php          # Interactive API testing tool
├── about.php                 # About/contact page
├── 404.php                   # 404 error page
│
├── assets/
│   ├── css/
│   │   ├── variables.css     # CSS custom properties for design tokens
│   │   ├── base.css          # Reset, global styles, typography
│   │   ├── components.css    # Button, card, badge styles
│   │   ├── layout.css        # Grid, flexbox, responsive layouts
│   │   ├── responsive.css    # Media queries and breakpoint styles
│   │   └── main.css          # Primary stylesheet (imports all above)
│   │
│   ├── js/
│   │   ├── main.js           # App initialization
│   │   ├── api-handler.js    # NewsAPI communication
│   │   ├── dom-utils.js      # DOM manipulation utilities
│   │   ├── cache.js          # Client-side caching logic
│   │   └── search.js         # Search and filter functionality
│   │
│   └── images/
│       ├── logo.svg          # Vodafone-style logo
│       ├── speechmark.svg    # Brand speechmark icon
│       ├── favicon.ico
│       └── icons/            # UI icons (hamburger, close, search, etc.)
│
├── includes/
│   ├── config.php            # API key, constants, environment setup
│   ├── functions.php         # Helper functions (API calls, formatting, etc.)
│   ├── header.php            # Navigation and header component
│   ├── footer.php            # Footer component
│   ├── nav.php               # Navigation logic
│   ├── cache.php             # Server-side caching system
│   └── error-handler.php     # Error logging and handling
│
├── api/
│   ├── fetch-articles.php    # API endpoint handler
│   ├── search.php            # Search endpoint
│   └── autocomplete.php      # Autocomplete suggestions
│
├── logs/
│   ├── error.log             # Error logging
│   └── api-calls.log         # API call logging
│
├── cache/                    # Cached API responses
│   └── .gitkeep
│
├── .env                      # Environment variables (NOT in git)
├── .gitignore                # Git ignore rules
├── .htaccess                 # Apache rewrite rules
├── README.md                 # Project README
├── DEVELOPMENT.md            # Development setup guide
└── DEPLOYMENT.md             # Deployment instructions
```

---

## Installation & Setup

### Prerequisites

- PHP 7.4 or higher
- Web server (Apache with mod_rewrite or Nginx)
- cURL extension enabled
- Write permissions for `/logs` and `/cache` directories
- Internet connection for NewsAPI.org

### Step 1: Clone/Download Project

```bash
git clone <repository-url>
cd news-api-documentation
```

### Step 2: Configure Environment

Create `.env` file:

```env
API_KEY=8d0f54c62010434782406a60095201bd
API_BASE_URL=https://newsapi.org/v2/
SITE_NAME=NewsAPI Documentation
SITE_DESCRIPTION=Curated news from top global sources
SITE_URL=http://localhost:8000
ENVIRONMENT=development
```

### Step 3: Set File Permissions

```bash
chmod 755 logs/
chmod 755 cache/
chmod 644 .env
```

### Step 4: Create Required Directories

```bash
mkdir -p logs cache
touch logs/error.log
```

### Step 5: Apache Configuration (.htaccess)

```apache
<IfModule mod_rewrite.c>
    RewriteEngine On
    RewriteBase /
    
    # Remove .php extension
    RewriteCond %{REQUEST_FILENAME} !-f
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteRule ^(.*)$ $1.php [L,QSA]
    
    # Block direct access to includes
    RewriteRule ^includes/ - [F]
    RewriteRule ^api/ - [F]
</IfModule>
```

### Step 6: Start Development Server

```bash
# PHP built-in server (development only)
php -S localhost:8000

# Or use Apache/Nginx
# Configure VirtualHost and restart web server
```

Visit: `http://localhost:8000`

---

## Core Components

### 1. Navigation Component

**File:** `includes/nav.php`

```php
<nav class="navbar">
    <div class="navbar-brand">
        <a href="/">NewsAPI</a>
    </div>
    <ul class="navbar-menu">
        <li><a href="/">Home</a></li>
        <li><a href="/articles">Articles</a></li>
        <li><a href="/documentation">Documentation</a></li>
        <li><a href="/api-explorer">API Explorer</a></li>
    </ul>
</nav>
```

**Styles:**
- Background: Ink (#25282B)
- Text: On Dark (white)
- Height: 60px
- Fixed positioning on mobile, relative on desktop

### 2. Hero Banner

**Element Class:** `.hero-band-dark` or `.hero-band-red`

```html
<section class="hero-band-dark">
    <div class="hero-content">
        <h1 class="display-hero">Stay Informed</h1>
        <p class="body-lg">Access news from 30,000+ sources in real-time</p>
        <button class="btn btn-primary">Get Started</button>
    </div>
</section>
```

**Styles:**
- Dark band: Background Ink (#25282B), text On Dark (white)
- Red band: Background Vodafone Red (#E60000), text white
- Padding: 3xl (32px) vertical, 3xl horizontal
- Hero headline: display-hero (144px, w800, uppercase)

### 3. Article Card

**Element Class:** `.article-card`

```html
<article class="article-card">
    <img src="..." alt="..." class="article-card__image">
    <div class="article-card__badge">Technology</div>
    <h2 class="article-card__title">Article Title</h2>
    <p class="article-card__body">Article summary...</p>
    <footer class="article-card__meta">
        <span class="body-sm-strong">Source Name</span>
        <time class="caption">2 hours ago</time>
    </footer>
    <a href="..." class="btn btn-outline-dark">Read More</a>
</article>
```

**Grid Layout:**
- Mobile: 1 column
- Tablet: 2 columns
- Desktop: 2-3 columns
- Gap: lg (16px)

### 4. Badge/Chip Component

**Element Class:** `.badge` or `.chip`

```html
<span class="badge badge--primary">Technology</span>
<span class="badge badge--mute">June 23, 2026</span>
```

**Styles:**
- Padding: xs (4px) / sm (8px)
- Border Radius: full (9999px)
- Font: body-sm-strong (16px, w700)
- Background: Canvas Soft (#F2F2F2)
- Text: Ink

### 5. Form Input

**Element Class:** `.form-group` / `.input`

```html
<div class="form-group">
    <label for="search">Search Articles</label>
    <input 
        type="text" 
        id="search" 
        class="input" 
        placeholder="Enter keywords..."
    >
</div>
```

**Styles:**
- Border: 1px Ink
- Border Radius: sm (6px)
- Padding: md (12px) / lg (16px)
- Font: body-sm (16px)
- Focus: Blue outline or border color change

---

## Pages Guide

### 1. Homepage (`index.php`)

**Sections:**
1. Navigation header
2. Hero banner (display-hero headline)
3. Featured articles grid (2-3 columns)
4. Category section (Apple, Tesla, Tech)
5. About/CTA section
6. Footer

**Features:**
- Responsive hero headline (scales from 144px desktop to 64px mobile)
- Lazy loading images
- Category filters
- "Load More" pagination

### 2. Articles Page (`articles.php`)

**Sections:**
1. Navigation header
2. Search/filter bar
3. Article list (2-column grid)
4. Pagination controls
5. Footer

**Features:**
- Search by keyword
- Filter by category/source
- Sort by date/popularity
- Infinite scroll or pagination
- Article count display

### 3. Documentation Page (`documentation.php`)

**Sections:**
1. API overview
2. Endpoint documentation
3. Request/response examples
4. Error handling guide
5. Rate limits and best practices
6. Code examples (cURL, JavaScript, PHP)

**Content:**
- Interactive tables
- Code syntax highlighting
- Copy-to-clipboard buttons
- Live status indicators

### 4. API Explorer (`api-explorer.php`)

**Features:**
1. Request builder
   - Endpoint selector
   - Parameter inputs
   - Live validation
2. Request preview (JSON)
3. Live response viewer
4. Response statistics
5. Error messaging
6. Request history

**Interactions:**
- Real-time request preview
- One-click "Send Request"
- JSON pretty-print
- Response time tracking

---

## Development Guidelines

### PHP Code Style

**Variables & Functions:**
```php
$apiKey = getenv('API_KEY');

function fetchNewsArticles($query, $from, $to) {
    // Fetch and return articles
}
```

**Error Handling:**
```php
try {
    $response = fetchFromAPI($endpoint);
    return $response;
} catch (Exception $e) {
    logError($e->getMessage());
    return ['error' => 'Failed to fetch data'];
}
```

### CSS Architecture

**File Organization:**
- `variables.css`: Design tokens (colors, spacing, typography)
- `base.css`: Resets, global styles, body text
- `components.css`: Reusable UI components (buttons, cards, badges)
- `layout.css`: Grid systems, flexbox patterns
- `responsive.css`: Media queries for all breakpoints

**Naming Convention (BEM):**
```css
.article-card { }
.article-card__image { }
.article-card__title { }
.article-card--featured { }
```

### JavaScript Best Practices

**Module Pattern:**
```javascript
const APIHandler = (() => {
    const fetchArticles = async (query) => {
        // Fetch logic
    };
    
    return { fetchArticles };
})();
```

**Event Listeners:**
```javascript
document.addEventListener('DOMContentLoaded', () => {
    // Initialize components
});
```

---

## Responsive Breakpoints

### Mobile (< 600px)
- Single column layout
- Hero headline: 64-80px
- Navigation: Hamburger menu
- Button: Full width
- Padding: sm/md (8-12px)

### Tablet (600px - 1023px)
- 2-column article grid
- Hero headline: 90-110px
- Navigation: Visible menu items
- Padding: md/lg (12-16px)

### Desktop (1024px - 1399px)
- 2-3 column article grid
- Hero headline: 126-144px
- Full navigation bar
- Padding: lg/xl (16-20px)

### Ultra-wide (≥ 1400px)
- Container max-width: 1400px
- Centered layout with equal margins
- Full-width color bands
- Article grid: 3 columns

### CSS Media Queries

```css
/* Mobile-first approach */
.article-grid {
    display: grid;
    grid-template-columns: 1fr; /* 1 column */
}

@media (min-width: 600px) {
    .article-grid {
        grid-template-columns: repeat(2, 1fr); /* 2 columns */
    }
}

@media (min-width: 1024px) {
    .article-grid {
        grid-template-columns: repeat(3, 1fr); /* 3 columns */
    }
}
```

---

## Deployment Instructions

### Hosting Requirements
- PHP 7.4+ support
- Apache with mod_rewrite OR Nginx with URL rewriting
- HTTPS support (recommended)
- 512MB+ disk space

### Deployment Steps

1. **Upload Files**
   ```bash
   scp -r news-api-documentation/ user@server:/var/www/html/
   ```

2. **SSH Into Server**
   ```bash
   ssh user@server
   cd /var/www/html/news-api-documentation
   ```

3. **Set Permissions**
   ```bash
   chmod 755 logs/ cache/
   chmod 644 .env
   chmod 644 .htaccess
   ```

4. **Configure Web Server**
   
   **For Apache:**
   ```apache
   <VirtualHost *:80>
       ServerName newsapi.example.com
       DocumentRoot /var/www/html/news-api-documentation
       
       <Directory /var/www/html/news-api-documentation>
           AllowOverride All
           Require all granted
       </Directory>
   </VirtualHost>
   ```

   **For Nginx:**
   ```nginx
   server {
       listen 80;
       server_name newsapi.example.com;
       root /var/www/html/news-api-documentation;
       
       index index.php;
       
       location / {
           try_files $uri $uri.php?$args;
       }
       
       location ~ \.php$ {
           fastcgi_pass unix:/var/run/php-fpm.sock;
           fastcgi_index index.php;
           include fastcgi_params;
       }
   }
   ```

5. **Install SSL Certificate (Let's Encrypt)**
   ```bash
   certbot certonly --webroot -w /var/www/html/news-api-documentation -d newsapi.example.com
   ```

6. **Update Environment Variables**
   ```bash
   nano .env
   # Update SITE_URL to production domain
   ```

7. **Restart Web Server**
   ```bash
   sudo systemctl restart apache2
   # OR
   sudo systemctl restart nginx
   ```

8. **Monitor**
   ```bash
   tail -f logs/error.log
   tail -f logs/api-calls.log
   ```

---

## API Integration Examples

### PHP - Fetch Latest Articles

```php
<?php
require 'includes/config.php';
require 'includes/functions.php';

$articles = fetchNewsArticles(
    query: 'technology',
    from: date('Y-m-d', strtotime('-7 days')),
    to: date('Y-m-d'),
    sortBy: 'popularity'
);

foreach ($articles as $article) {
    echo "<h2>{$article['title']}</h2>";
    echo "<p>{$article['description']}</p>";
    echo "<a href='{$article['url']}'>Read More</a>";
}
?>
```

### JavaScript - Real-time Search

```javascript
const searchInput = document.getElementById('search');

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
}
```

### cURL - Direct API Call

```bash
curl "https://newsapi.org/v2/everything?q=technology&from=2026-06-23&sortBy=popularity&apiKey=YOUR_API_KEY"
```

---

## Troubleshooting

### Issue: "API Key is Invalid"
- **Solution:** Check `.env` file has correct API key from NewsAPI.org dashboard

### Issue: Pages not loading (.php extension showing)
- **Solution:** Enable Apache mod_rewrite: `a2enmod rewrite` and restart Apache

### Issue: Cache files not being created
- **Solution:** Check permissions: `chmod 755 cache/ logs/`

### Issue: Images not loading
- **Solution:** Verify `urlToImage` field in API response; some sources may not provide images

### Issue: Slow API responses
- **Solution:** Implement caching; check NewsAPI.org rate limits; verify internet connection

---

## Testing Checklist

- [ ] All pages load without errors
- [ ] Responsive design works on mobile/tablet/desktop
- [ ] Navigation menu functions on all devices
- [ ] Article cards display correctly
- [ ] Search functionality works
- [ ] API explorer sends valid requests
- [ ] Pagination works correctly
- [ ] Images load properly
- [ ] Forms validate input
- [ ] Error pages display gracefully
- [ ] Performance acceptable (< 2s load time)
- [ ] Accessibility standards met (WCAG 2.1)

---

## Future Enhancements

- [ ] User authentication system
- [ ] Bookmarked articles feature
- [ ] Email newsletter subscription
- [ ] Advanced filtering and saved searches
- [ ] Dark mode toggle
- [ ] Multi-language support
- [ ] Mobile app (React Native/Flutter)
- [ ] Admin dashboard for content curation
- [ ] Analytics and traffic tracking
- [ ] PWA support for offline reading

---

## Support & Contact

**GitHub Issues:** [Project Repository]  
**Email:** support@newsapi-documentation.com  
**Documentation:** This file + `/documentation.php`  
**API Support:** [NewsAPI.org Support](https://newsapi.org/support)

---

## License

MIT License - Feel free to use, modify, and distribute this project.

---

**Last Updated:** June 24, 2026  
**Maintained by:** Development Team  
**Status:** Active Development
