/**
 * Blog/Articles Integration Script
 * Dynamically loads blog articles from backend API
 */

console.log('🚀 Blog Integration Script Starting...');

// BACKEND_URL should be defined in backend-integration.js if loaded
// If not available, define it here
if (typeof BACKEND_URL === 'undefined') {
    var BACKEND_URL = 'http://localhost:8000/backend/api';
}

document.addEventListener('DOMContentLoaded', async function() {
    console.log('✅ DOM Loaded - Loading articles...');
    await loadArticles();
});

/**
 * Load articles from backend and render them
 */
async function loadArticles() {
    try {
        console.log('🔄 Fetching articles from API...');
        const response = await fetch(`${BACKEND_URL}/articles.php?status=active`);
        const result = await response.json();

        console.log('📦 API Response:', result);

        // Handle pagination structure: result.data.data
        const articles = result.success && result.data && result.data.data
            ? result.data.data
            : (result.data || []);

        console.log(`✅ Extracted ${articles.length} articles`);

        if (articles.length > 0) {
            renderArticles(articles);
            console.log('✅ Articles rendered successfully');
        } else {
            console.log('⚠️ No articles found in backend, showing default content');
        }
    } catch (error) {
        console.error('❌ Error loading articles:', error);
        console.log('Using static content - backend may not be running');
    }
}

/**
 * Render articles dynamically
 */
function renderArticles(articles) {
    const articlesContainer = document.getElementById('dynamic-articles');

    if (!articlesContainer) {
        console.warn('Articles container not found with id="dynamic-articles"');
        return;
    }

    // Clear existing content
    articlesContainer.innerHTML = '';

    // Create article cards with alternating layout
    articles.forEach((article, index) => {
        const articleCard = createArticleCard(article, index);
        articlesContainer.appendChild(articleCard);
    });
}

/**
 * Create a single article card element (alternating layout)
 */
function createArticleCard(article, index) {
    const blogDiv = document.createElement('div');
    blogDiv.className = 'blog-full mar-bottom-30';

    // Format date
    const date = new Date(article.created_at);
    const day = date.getDate().toString().padStart(2, '0');
    const month = date.toLocaleDateString('en-US', { month: 'short' });
    const year = date.getFullYear();

    // Create detail page link
    const detailLink = `blog-single.php?slug=${article.slug}`;

    // Get image URL
    const imageUrl = article.image || article.featured_image || 'images/destination1.jpg';

    // Extract first 150 characters of content or use description
    let excerpt = article.description || '';
    if (!excerpt && article.content) {
        // Strip HTML tags and get first 150 chars
        const tempDiv = document.createElement('div');
        tempDiv.innerHTML = article.content;
        excerpt = (tempDiv.textContent || tempDiv.innerText || '').substring(0, 200) + '...';
    }

    // Alternate layout: even index = image left, odd index = image right
    const imageOnLeft = index % 2 === 0;

    const imageColumn = `
        <div class="col-md-4 col-sm-4 col-xs-12 blog-height">
            <div class="blog-image">
                <a href="${detailLink}" style="background-image: url(${escapeHtml(imageUrl)});"></a>
                <div class="b-date"><a href="#" class="white"><strong>${day}</strong> ${month} ${year}</a></div>
            </div>
        </div>
    `;

    const contentColumn = `
        <div class="col-md-8 col-sm-8 col-xs-12">
            <div class="blog-content">
                <h3 class="blog-title"><a href="${detailLink}">${escapeHtml(article.title)}</a></h3>
                <p>${escapeHtml(excerpt)}</p>
                <div class="para-content">
                    <span class="mar-right-20"><a href="${detailLink}"><i class="fa fa-user mar-right-5"></i> ${escapeHtml(article.author || 'Admin')}</a></span>
                    <span><a href="${detailLink}"><i class="fa fa-calendar mar-right-5"></i> ${month} ${day}, ${year}</a></span>
                </div>
            </div>
        </div>
    `;

    blogDiv.innerHTML = `
        <div class="row">
            ${imageOnLeft ? imageColumn + contentColumn : contentColumn + imageColumn}
        </div>
    `;

    return blogDiv;
}

/**
 * Escape HTML to prevent XSS
 */
function escapeHtml(text) {
    if (!text) return '';
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

console.log('🔧 Blog Integration Script Loaded');
console.log('Backend URL:', BACKEND_URL);
