/**
 * Visas Page Integration Script
 * Dynamically loads visa services from backend API
 */

const BACKEND_URL = 'http://localhost:8000/backend/api';

document.addEventListener('DOMContentLoaded', async function() {
    await loadVisas();
});

/**
 * Load visas from backend and render them
 */
async function loadVisas() {
    try {
        // Load consulate visas
        const consulateResponse = await fetch(`${BACKEND_URL}/visas.php?category=consulate`);
        const consulateResult = await consulateResponse.json();

        // Load online visas
        const onlineResponse = await fetch(`${BACKEND_URL}/visas.php?category=online`);
        const onlineResult = await onlineResponse.json();

        if (consulateResult.success && consulateResult.data) {
            renderVisas('consulate-visas', consulateResult.data, 'Consulate Visas');
            console.log('✅ Consulate visas loaded:', consulateResult.data.length);
        }

        if (onlineResult.success && onlineResult.data) {
            renderVisas('online-visas', onlineResult.data, 'Online Visas');
            console.log('✅ Online visas loaded:', onlineResult.data.length);
        }

        if (!consulateResult.success && !onlineResult.success) {
            console.log('⚠️ No visas found in backend, showing default content');
        }
    } catch (error) {
        console.error('❌ Error loading visas:', error);
        console.log('Using static content - backend may not be running');
    }
}

/**
 * Render visas dynamically
 */
function renderVisas(containerId, visas, categoryTitle) {
    const visasContainer = document.getElementById(containerId);

    if (!visasContainer) {
        console.warn(`Visa container not found with id="${containerId}"`);
        return;
    }

    // Clear existing content except the header
    const header = visasContainer.querySelector('.section-title');
    visasContainer.innerHTML = '';

    // Add back the header if it existed
    if (header) {
        visasContainer.appendChild(header);
    }

    // Create visas grid container
    const visasGrid = document.createElement('div');
    visasGrid.className = 'row visas justify-content-center';

    visas.forEach(visa => {
        const visaCard = document.createElement('div');
        visaCard.className = 'col-md-3 col-sm-6 col-xs-12';

        // Use slug for detail page link
        const detailLink = visa.slug ? `visa-details.html?visa=${visa.slug}` : '#';

        visaCard.innerHTML = `
            <a href="${detailLink}">
                <div class="td-item mar-bottom-30">
                    <div class="td-image">
                        <img src="${visa.image_url || 'images/default-flag.png'}" alt="${escapeHtml(visa.country_name)}">
                    </div>
                    <div class="td-content">
                        <h3 class="mar-0">
                            <i class="fa fa-map-marker-alt"></i> ${escapeHtml(visa.country_name)}
                        </h3>
                        ${visa.visa_type ? `<p class="mar-top-10">${escapeHtml(visa.visa_type)}</p>` : ''}
                        ${visa.processing_time ? `
                            <p class="mar-top-5" style="font-size: 12px; color: #666;">
                                <i class="far fa-clock"></i> ${escapeHtml(visa.processing_time)}
                            </p>
                        ` : ''}
                        ${visa.price && visa.price > 0 ? `
                            <p class="mar-top-5" style="font-weight: bold; color: #06b0a7;">
                                AED ${parseFloat(visa.price).toFixed(2)}
                            </p>
                        ` : ''}
                    </div>
                </div>
            </a>
        `;

        visasGrid.appendChild(visaCard);
    });

    visasContainer.appendChild(visasGrid);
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

console.log('🔧 Visas Integration Script Loaded');
console.log('Backend URL:', BACKEND_URL);
