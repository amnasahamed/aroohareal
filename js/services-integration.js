/**
 * Services Page Integration Script
 * Dynamically loads services from backend API
 */

const BACKEND_URL = 'http://localhost:8000/backend/api';

document.addEventListener('DOMContentLoaded', async function() {
    await loadServices();
});

/**
 * Load services from backend and render them
 */
async function loadServices() {
    try {
        const response = await fetch(`${BACKEND_URL}/services.php`);
        const result = await response.json();

        if (result.success && result.data && result.data.length > 0) {
            renderServices(result.data);
            console.log('✅ Services loaded from backend:', result.data.length);
        } else {
            console.log('⚠️ No services found in backend, showing default content');
        }
    } catch (error) {
        console.error('❌ Error loading services:', error);
        console.log('Using static content - backend may not be running');
    }
}

/**
 * Render services dynamically
 */
function renderServices(services) {
    const servicesContainer = document.getElementById('dynamic-services');

    if (!servicesContainer) {
        console.warn('Services container not found with id="dynamic-services"');
        return;
    }

    // Clear existing content
    servicesContainer.innerHTML = '';

    // Create two rows: first 4 services, then remaining centered
    const firstFour = services.slice(0, 4);
    const remaining = services.slice(4);

    // First Row - 4 Items
    if (firstFour.length > 0) {
        const firstRow = document.createElement('div');
        firstRow.className = 'row';

        firstFour.forEach(service => {
            const serviceHtml = `
                <div class="col-md-3 col-sm-6 col-xs-12">
                    <div class="why-us-item text-center">
                        <div class="why-us-icon">
                            <i class="${service.icon_class || 'flaticon-location-pin'}"></i>
                        </div>
                        <div class="why-us-content">
                            <h4>${escapeHtml(service.title)}</h4>
                            <p class="mar-0">${escapeHtml(service.short_description || service.description)}</p>
                        </div>
                    </div>
                </div>
            `;
            firstRow.innerHTML += serviceHtml;
        });

        servicesContainer.appendChild(firstRow);
    }

    // Second Row - Remaining items centered
    if (remaining.length > 0) {
        const secondRow = document.createElement('div');
        secondRow.className = 'row justify-content-center mar-top-30';

        remaining.forEach(service => {
            const serviceHtml = `
                <div class="col-md-4 col-sm-6 col-xs-12">
                    <div class="why-us-item text-center">
                        <div class="why-us-icon">
                            <i class="${service.icon_class || 'flaticon-location-pin'}"></i>
                        </div>
                        <div class="why-us-content">
                            <h4>${escapeHtml(service.title)}</h4>
                            <p class="mar-0">${escapeHtml(service.short_description || service.description)}</p>
                        </div>
                    </div>
                </div>
            `;
            secondRow.innerHTML += serviceHtml;
        });

        servicesContainer.appendChild(secondRow);
    }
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

console.log('🔧 Services Integration Script Loaded');
console.log('Backend URL:', BACKEND_URL);
