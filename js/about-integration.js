/**
 * About Page - Testimonials Integration
 * Loads testimonials from backend and displays in "Our Happy Customers" section
 */

console.log('🚀 About Page Integration Starting...');

// Backend URL - reuse from backend-integration.js if available
if (typeof BACKEND_URL === 'undefined') {
    var BACKEND_URL = 'http://localhost:8000/backend/api';
}

console.log('📡 Backend URL:', BACKEND_URL);

document.addEventListener('DOMContentLoaded', async function() {
    console.log('✅ DOM Content Loaded - Loading testimonials for about page...');
    await loadTestimonialsForAbout();
});

/**
 * Escape HTML to prevent XSS attacks
 */
function escapeHtml(text) {
    if (!text) return '';
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

/**
 * Load Testimonials for About Page
 */
async function loadTestimonialsForAbout() {
    console.log('🔄 Loading testimonials from backend for about page...');

    try {
        const url = `${BACKEND_URL}/testimonials.php?status=active`;
        console.log('Fetching:', url);

        const response = await fetch(url);
        console.log('Response status:', response.status);

        if (!response.ok) {
            throw new Error(`HTTP ${response.status}`);
        }

        const result = await response.json();
        console.log('API result:', result);

        // Extract testimonials from nested structure
        const testimonials = result.success && result.data && result.data.data
            ? result.data.data
            : [];

        console.log(`Extracted ${testimonials.length} testimonials`);

        if (testimonials.length > 0) {
            renderTestimonialsAbout(testimonials);
            console.log('✅ Testimonials rendered on about page');
        } else {
            console.log('⚠️ No testimonials found, keeping static content');
        }
    } catch (error) {
        console.error('❌ Error loading testimonials:', error);
        console.log('Keeping static testimonials - backend may not be running');
    }
}

/**
 * Render Testimonials for About Page
 * Structure: .testimonial-slider container with .ts-item elements
 */
function renderTestimonialsAbout(testimonials) {
    const slider = document.querySelector('.testimonial-slider');

    if (!slider) {
        console.error('❌ Testimonial slider container not found');
        return;
    }

    console.log('Rendering testimonials into .testimonial-slider...');

    // Clear existing items
    slider.innerHTML = '';

    // Create testimonial items
    testimonials.forEach((testimonial, index) => {
        try {
            const item = createTestimonialItem(testimonial);
            slider.appendChild(item);
            console.log(`✅ Rendered testimonial ${index + 1}: ${testimonial.name}`);
        } catch (error) {
            console.error(`Error rendering testimonial ${index + 1}:`, error);
        }
    });

    // Reinitialize slider if using Owl Carousel or similar
    if (typeof $.fn.owlCarousel !== 'undefined' && slider.classList.contains('testimonial-slider')) {
        console.log('Reinitializing Owl Carousel for testimonials...');
        $(slider).owlCarousel('destroy');
        $(slider).owlCarousel({
            items: 3,
            loop: true,
            margin: 30,
            nav: true,
            dots: false,
            autoplay: true,
            autoplayTimeout: 5000,
            responsive: {
                0: { items: 1 },
                600: { items: 2 },
                1000: { items: 3 }
            }
        });
    }
}

/**
 * Create a single testimonial item element
 * Matches the structure in about.html
 */
function createTestimonialItem(testimonial) {
    const col = document.createElement('div');
    col.className = 'ts-item col-md-4';

    // Get image URL - handle both relative paths and full URLs
    const imageUrl = testimonial.image_url.startsWith('http')
        ? testimonial.image_url
        : '/' + testimonial.image_url.replace(/^\//, '');

    // Generate star rating HTML
    const fullStars = parseInt(testimonial.rating) || 5;
    const emptyStars = 5 - fullStars;
    let starsHtml = '';
    for (let i = 0; i < fullStars; i++) {
        starsHtml += '<li><i class="fa fa-star"></i></li>';
    }
    for (let i = 0; i < emptyStars; i++) {
        starsHtml += '<li><i class="fa fa-star-o"></i></li>';
    }

    // Truncate description for preview
    const shortText = testimonial.description.length > 150
        ? testimonial.description.substring(0, 150) + '...'
        : testimonial.description;

    // Escape user data to prevent XSS
    const safeName = escapeHtml(testimonial.name);
    const safeDesignation = escapeHtml(testimonial.designation || '');
    const safeDescription = escapeHtml(shortText);
    const safeImageUrl = escapeHtml(imageUrl);

    col.innerHTML = `
        <div class="ts-image">
            <img src="${safeImageUrl}" alt="${safeName}">
        </div>
        <div class="ts-content">
            <h4 class="mar-bottom-5">${safeName}</h4>
            <p class="mar-bottom-5">${safeDesignation}</p>
            <ul class="list-inline">
                ${starsHtml}
            </ul>
            <div class="testimonial-text">
                <p class="short-text">${safeDescription}</p>
            </div>
        </div>
    `;

    return col;
}

console.log('✅ About page integration script loaded');
