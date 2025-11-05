/**
 * Tour Packages Listing Integration Script
 * Dynamically loads tour packages from backend API
 * Uses Config.js for environment-based URLs
 */

// Get backend URL from config (loaded via config.js)
const BACKEND_URL = window.Config ? window.Config.BACKEND_URL : 'http://localhost:8000/backend/api';

document.addEventListener('DOMContentLoaded', async function() {
    await loadPackages();
});

/**
 * Load packages from backend and render them
 */
async function loadPackages() {
    try {
        const response = await fetch(`${BACKEND_URL}/packages.php?status=active`);
        const result = await response.json();

        // The API returns nested data: result.data.data
        const packages = result.success && result.data && result.data.data ? result.data.data : [];

        if (packages.length > 0) {
            renderPackages(packages);
            console.log('✅ Packages loaded from backend:', packages.length);
        } else {
            console.log('⚠️ No packages found in backend, showing default content');
        }
    } catch (error) {
        console.error('❌ Error loading packages:', error);
        console.log('Using static content - backend may not be running');
    }
}

/**
 * Render packages dynamically
 */
function renderPackages(packages) {
    const packagesContainer = document.getElementById('dynamic-packages');

    if (!packagesContainer) {
        console.warn('Packages container not found with id="dynamic-packages"');
        return;
    }

    // Clear existing content
    packagesContainer.innerHTML = '';

    // Create package cards
    packages.forEach(pkg => {
        const packageCard = createPackageCard(pkg);
        packagesContainer.appendChild(packageCard);
    });
}

/**
 * Create a single package card element
 */
function createPackageCard(pkg) {
    const col = document.createElement('div');
    col.className = 'col-md-4 col-sm-6 col-xs-12 mar-bottom-30';

    // Get pricing info
    const price = pkg.price || (pkg.pricing && pkg.pricing.adult_price) || 0;
    const formattedPrice = parseFloat(price).toFixed(2);

    // Generate star rating HTML
    const fullStars = Math.floor(pkg.rating || 5);
    const hasHalfStar = (pkg.rating || 5) % 1 !== 0;
    let starsHtml = '';

    for (let i = 0; i < fullStars; i++) {
        starsHtml += '<span class="fa fa-star checked"></span>';
    }
    if (hasHalfStar) {
        starsHtml += '<span class="fa fa-star-half checked"></span>';
    }
    for (let i = fullStars + (hasHalfStar ? 1 : 0); i < 5; i++) {
        starsHtml += '<span class="fa fa-star"></span>';
    }

    // Create detail page link
    const detailLink = `package-detail.php?slug=${pkg.slug}`;

    // Get image URL - prioritize main_image from database
    const imageUrl = pkg.main_image || pkg.image_url || 'images/default-package.jpg';

    col.innerHTML = `
        <div class="trend-item">
            ${pkg.discount ? `<div class="ribbon ribbon-top-left"><span>${pkg.discount}% OFF</span></div>` : ''}
            <div class="trend-image">
                <img src="${escapeHtml(imageUrl)}" alt="${escapeHtml(pkg.name)}">
                <div class="trend-price">
                    ${pkg.sub_heading ? `<p>${escapeHtml(pkg.sub_heading)}</p>` : ''}
                    <p class="price">From <span>AED ${formattedPrice}</span></p>
                </div>
            </div>
            <div class="trend-content">
                <p><i class="flaticon-location-pin"></i> ${escapeHtml(pkg.location || 'Multiple Destinations')}</p>
                <h4><a href="${detailLink}">${escapeHtml(pkg.name)}</a></h4>
                <div class="rating mar-bottom-15">
                    ${starsHtml}
                </div>
                <span class="mar-left-5">${pkg.reviews || 0} Reviews</span>
                <p class="mar-0">
                    <i class="fa fa-clock-o" aria-hidden="true"></i>
                    ${pkg.days || 0} days ${pkg.nights ? '& ' + pkg.nights + ' nights' : ''}
                </p>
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

if (window.Config && window.Config.DEBUG) {
    console.log('🔧 Packages Integration Script Loaded');
    console.log('Backend URL:', BACKEND_URL);
}
