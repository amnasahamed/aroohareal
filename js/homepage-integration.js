/**
 * Homepage Dynamic Sections Integration
 * Loads testimonials, blog preview, and gallery from backend
 */

console.log('🚀 Homepage Integration Script Starting...');

// BACKEND_URL is defined in backend-integration.js, reuse it
console.log('📡 Backend URL:', BACKEND_URL);

document.addEventListener('DOMContentLoaded', async function() {
    console.log('✅ DOM Content Loaded - Starting API calls...');
    // Load all dynamic sections
    await loadTestimonials();
    await loadRecentBlogs();
    await loadGalleryImages();
    console.log('🎉 All dynamic sections loaded!');
});

/**
 * Load Testimonials/Reviews
 */
async function loadTestimonials() {
    console.log('🔄 Loading testimonials from backend...');
    try {
        const url = `${BACKEND_URL}/testimonials.php?status=active&limit=6`;
        console.log('Fetching:', url);

        const response = await fetch(url);
        console.log('Response status:', response.status);

        const result = await response.json();
        console.log('API result:', result);

        // The API returns nested data: result.data.data (with pagination)
        const testimonials = result.success && result.data && result.data.data ? result.data.data : [];
        console.log('Extracted testimonials:', testimonials.length);

        if (testimonials.length > 0) {
            renderTestimonials(testimonials);
            console.log('✅ Testimonials loaded from backend:', testimonials.length);
        } else {
            console.log('⚠️ No testimonials found, showing default content');
        }
    } catch (error) {
        console.error('❌ Error loading testimonials:', error);
        console.log('Using static testimonials - backend may not be running');
    }
}

/**
 * Render testimonials dynamically
 */
function renderTestimonials(testimonials) {
    console.log('🎨 renderTestimonials called with', testimonials.length, 'testimonials');

    const reviewSlider = document.querySelector('.review-slider');

    if (!reviewSlider) {
        console.error('❌ Review slider container not found');
        return;
    }

    console.log('✅ Found review-slider container');

    // Don't clear content if we have no testimonials to show
    if (!testimonials || testimonials.length === 0) {
        console.warn('⚠️ No testimonials to render, keeping static content');
        return;
    }

    // First, try to create all testimonial cards
    const newCards = [];
    let errorCount = 0;

    testimonials.forEach((testimonial, index) => {
        try {
            console.log(`Creating card ${index + 1}:`, testimonial.name);
            const reviewCard = createTestimonialCard(testimonial);
            newCards.push(reviewCard);
        } catch (error) {
            console.error(`❌ Error creating testimonial card ${index + 1}:`, error, testimonial);
            errorCount++;
        }
    });

    // Only clear and replace if we successfully created some cards
    if (newCards.length > 0) {
        console.log(`✅ Successfully created ${newCards.length} cards, now replacing content...`);

        // Clear existing static content
        reviewSlider.innerHTML = '';

        // Append all new cards
        newCards.forEach(card => {
            reviewSlider.appendChild(card);
        });

        console.log(`🎉 Rendered ${newCards.length} testimonials to DOM`);

        // Reinitialize slider if using a slider library
        if (typeof $.fn.slick !== 'undefined' && $.fn.slick) {
            console.log('🔄 Refreshing slick slider...');
            try {
                $(reviewSlider).slick('refresh');
            } catch (e) {
                console.log('ℹ️ Slick slider not initialized or refresh failed');
            }
        }
    } else {
        console.error(`❌ Failed to create any testimonial cards (${errorCount} errors), keeping static content`);
    }
}

/**
 * Create testimonial card
 */
function createTestimonialCard(testimonial) {
    try {
        const col = document.createElement('div');
        col.className = 'col-md-4 reviews-list align-center';

        // Generate star rating
        const rating = Math.round(parseFloat(testimonial.rating || 5));
        let starsHtml = '';
        for (let i = 0; i < 5; i++) {
            starsHtml += `<li><i class="fa fa-star"></i></li>`;
        }

        const imageUrl = testimonial.image_url || testimonial.image || 'images/testi-default.png';
        const description = testimonial.description || testimonial.message || testimonial.review || testimonial.content || '';
        const designation = testimonial.designation || testimonial.location || '';

        console.log(`  - Image: ${imageUrl}, Desc length: ${description.length}, Designation: ${designation}`);

        col.innerHTML = `
            <div class="list-rv-detail">
                <p class="mar-0">
                    <i class="fa fa-quote-left mar-right-10"></i>${escapeHtml(description)}
                </p>
            </div>
            <div class="rev-author mar-top-40">
                <div class="rev-image">
                    <img src="${escapeHtml(imageUrl)}" alt="${escapeHtml(testimonial.name)}">
                </div>
                <div class="rev-content mar-left-20">
                    <h4 class="mar-bottom-5">${escapeHtml(testimonial.name)}</h4>
                    ${designation ? `<p class="mar-bottom-5">${escapeHtml(designation)}</p>` : ''}
                    <ul class="list-inline">
                        ${starsHtml}
                    </ul>
                </div>
            </div>
        `;

        console.log(`  ✅ Card created successfully for ${testimonial.name}`);
        return col;
    } catch (error) {
        console.error(`  ❌ Error in createTestimonialCard:`, error);
        throw error;
    }
}

/**
 * Load Recent Blog Posts
 */
async function loadRecentBlogs() {
    try {
        const response = await fetch(`${BACKEND_URL}/articles.php?status=active&limit=6`);
        const result = await response.json();

        if (result.success && result.data) {
            const articles = result.data.data || result.data;
            if (articles.length > 0) {
                renderBlogPreviews(articles);
                console.log('✅ Blog articles loaded from backend:', articles.length);
            }
        } else {
            console.log('⚠️ No blog articles found, showing default content');
        }
    } catch (error) {
        console.error('❌ Error loading blog articles:', error);
        console.log('Using static blog content - backend may not be running');
    }
}

/**
 * Render blog preview section
 */
function renderBlogPreviews(articles) {
    const blogMain = document.querySelector('.blog-main .row');

    if (!blogMain) {
        console.warn('Blog main container not found');
        return;
    }

    // Clear existing content
    blogMain.innerHTML = '';

    // Show up to 6 articles in grid layout (2 cols x 3 rows)
    const displayArticles = articles.slice(0, 6);

    displayArticles.forEach((article, index) => {
        const blogCard = createBlogPreviewCard(article, index);
        blogMain.appendChild(blogCard);
    });
}

/**
 * Create blog preview card
 */
function createBlogPreviewCard(article, index) {
    const col = document.createElement('div');
    col.className = 'col-md-4 col-sm-6 col-xs-12';

    // Format date
    const date = new Date(article.created_at);
    const formattedDate = date.toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'short',
        day: 'numeric'
    });

    const imageUrl = article.image || 'images/trending2.jpg';
    const detailLink = `blog-single.php?slug=${article.slug}`;

    // Extract excerpt from description or content
    let excerpt = article.description || '';
    if (!excerpt && article.content) {
        const tempDiv = document.createElement('div');
        tempDiv.innerHTML = article.content;
        excerpt = (tempDiv.textContent || '').substring(0, 100) + '...';
    }

    // Alternate between image top and content top
    const hasImageTop = index % 2 === 0;

    col.innerHTML = `
        <div class="row">
            ${hasImageTop ? `
            <div class="col-xs-12 mar-bottom-25">
                <div class="grid">
                    <div class="grid-item grid-item1">
                        <div class="grid-image">
                            <a href="${detailLink}">
                                <img src="${escapeHtml(imageUrl)}" alt="${escapeHtml(article.title)}"
                                     style="width: 100%; height: 200px; object-fit: cover;">
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xs-12">
                <div class="grid">
                    <div class="grid-item">
                        <div class="gridblog-content">
                            <div class="date mar-bottom-15">
                                <i class="flaticon flaticon-calendar"></i> ${formattedDate}
                            </div>
                            <h3><a href="${detailLink}">${escapeHtml(article.title)}</a></h3>
                            <p>${escapeHtml(excerpt)}</p>
                            <a href="${detailLink}" class="biz-btn biz-btn1">Read More</a>
                        </div>
                    </div>
                </div>
            </div>
            ` : `
            <div class="col-xs-12 mar-bottom-25">
                <div class="grid">
                    <div class="grid-item">
                        <div class="gridblog-content">
                            <div class="date mar-bottom-15">
                                <i class="flaticon flaticon-calendar"></i> ${formattedDate}
                            </div>
                            <h3><a href="${detailLink}">${escapeHtml(article.title)}</a></h3>
                            <p>${escapeHtml(excerpt)}</p>
                            <a href="${detailLink}" class="biz-btn biz-btn1">Read More</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xs-12">
                <div class="grid">
                    <div class="grid-item grid-item1">
                        <div class="grid-image">
                            <a href="${detailLink}">
                                <img src="${escapeHtml(imageUrl)}" alt="${escapeHtml(article.title)}"
                                     style="width: 100%; height: 200px; object-fit: cover;">
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            `}
        </div>
    `;

    return col;
}

/**
 * Load Gallery Images for Instagram Section
 */
async function loadGalleryImages() {
    try {
        const response = await fetch(`${BACKEND_URL}/gallery.php?status=active&limit=12`);
        const result = await response.json();

        // The API returns nested data: result.data.data (with pagination)
        const images = result.success && result.data && result.data.data ? result.data.data : [];

        if (images.length > 0) {
            renderGalleryImages(images);
            console.log('✅ Gallery images loaded from backend:', images.length);
        } else {
            console.log('⚠️ No gallery images found, showing default content');
        }
    } catch (error) {
        console.error('❌ Error loading gallery:', error);
        console.log('Using static gallery images - backend may not be running');
    }
}

/**
 * Render gallery images
 */
function renderGalleryImages(images) {
    const attractSlider = document.querySelector('.attract-slider');

    if (!attractSlider) {
        console.warn('Attract slider container not found');
        return;
    }

    // Clear existing static content
    attractSlider.innerHTML = '';

    // Show up to 8 images
    const displayImages = images.slice(0, 8);

    displayImages.forEach(image => {
        const imageCard = createGalleryImageCard(image);
        attractSlider.appendChild(imageCard);
    });

    // Reinitialize slider if needed
    if (typeof $.fn.slick !== 'undefined') {
        $(attractSlider).slick('refresh');
    }
}

/**
 * Create gallery image card
 */
function createGalleryImageCard(image) {
    const col = document.createElement('div');
    col.className = 'col-md-3 col-sm-6 col-xs-12';

    const imageUrl = image.image_url || image.filename || image.image || 'images/default-gallery.jpg';

    col.innerHTML = `
        <div class="insta-image">
            <a href="${escapeHtml(imageUrl)}">
                <img src="${escapeHtml(imageUrl)}" alt="${escapeHtml(image.title || 'Gallery Image')}"
                     style="width: 100%; height: 250px; object-fit: cover;">
            </a>
        </div>
    `;

    return col;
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

console.log('🏠 Homepage Integration Script Loaded');
console.log('Backend URL:', BACKEND_URL);
