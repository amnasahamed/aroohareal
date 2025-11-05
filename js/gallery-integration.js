/**
 * Gallery Page Integration Script
 * Dynamically loads gallery images from backend API
 */

console.log('🚀 Gallery Integration Script Starting...');

// BACKEND_URL should be defined in backend-integration.js if loaded
// If not available, define it here
if (typeof BACKEND_URL === 'undefined') {
    var BACKEND_URL = 'http://localhost:8000/backend/api';
}

document.addEventListener('DOMContentLoaded', async function() {
    console.log('✅ DOM Loaded - Loading gallery images...');
    await loadGalleryImages();
});

/**
 * Load gallery images from backend
 */
async function loadGalleryImages() {
    try {
        console.log('🔄 Fetching gallery images from API...');
        const response = await fetch(`${BACKEND_URL}/gallery.php?status=active`);
        const result = await response.json();

        console.log('📦 Gallery API Response:', result);

        // The API returns nested data: result.data.data (with pagination)
        const images = result.success && result.data && result.data.data ? result.data.data : [];

        console.log(`✅ Extracted ${images.length} gallery images`);

        if (images.length > 0) {
            renderGallery(images);
            console.log('✅ Gallery images rendered successfully');
        } else {
            console.log('⚠️ No gallery images found in backend, showing default content');
        }
    } catch (error) {
        console.error('❌ Error loading gallery:', error);
        console.log('Using static content - backend may not be running');
    }
}

/**
 * Render gallery images dynamically
 */
function renderGallery(images) {
    const galleryContainer = document.querySelector('.gallery .blog-main');

    if (!galleryContainer) {
        console.warn('Gallery container not found with class="blog-main"');
        return;
    }

    // Clear existing content
    galleryContainer.innerHTML = '';

    // Create gallery items
    images.forEach(image => {
        const galleryItem = createGalleryItem(image);
        galleryContainer.appendChild(galleryItem);
    });

    // Reinitialize lightbox if using lightbox library
    if (typeof lightbox !== 'undefined') {
        lightbox.option({
            'resizeDuration': 200,
            'wrapAround': true
        });
    }
}

/**
 * Create a single gallery item element
 */
function createGalleryItem(image) {
    const col = document.createElement('div');
    col.className = 'col-md-4 col-xs-12 mansonry-item';

    // Get image URL - check multiple possible field names
    const imageUrl = image.image_url || image.filename || image.image || 'images/gallery/default.jpg';
    const title = image.title || image.caption || 'Gallery Image';
    const description = image.description || image.caption || title;

    col.innerHTML = `
        <div class="gallery-item">
            <div class="gallery-image">
                <img src="${escapeHtml(imageUrl)}" alt="${escapeHtml(title)}"
                     style="width: 100%; height: 300px; object-fit: cover;">
            </div>
            <div class="gallery-content">
                <ul>
                    <li>
                        <a href="${escapeHtml(imageUrl)}"
                           data-lightbox="gallery"
                           data-title="${escapeHtml(description)}">
                            <i class="fa fa-eye"></i>
                        </a>
                    </li>
                </ul>
            </div>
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

console.log('🖼️ Gallery Integration Script Loaded');
console.log('Backend URL:', BACKEND_URL);
