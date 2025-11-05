/**
 * Frontend Configuration
 * Automatically detects environment and sets backend URL
 */

// Detect environment based on hostname
const HOSTNAME = window.location.hostname;
const IS_LOCAL = HOSTNAME === 'localhost' || HOSTNAME === '127.0.0.1';
const IS_PRODUCTION = !IS_LOCAL && HOSTNAME.includes('aroohaleisure.com');

// Configuration object
const Config = {
    // Backend API URL
    BACKEND_URL: (() => {
        if (IS_LOCAL) {
            return 'http://localhost:8000/backend/api';
        } else if (IS_PRODUCTION) {
            return window.location.origin + '/backend/api';
        } else {
            // Development/staging environment
            return window.location.origin + '/backend/api';
        }
    })(),

    // Environment
    ENV: IS_LOCAL ? 'local' : (IS_PRODUCTION ? 'production' : 'development'),

    // Feature flags
    DEBUG: !IS_PRODUCTION,

    // API timeout
    API_TIMEOUT: 10000, // 10 seconds

    // Retry configuration
    RETRY_ATTEMPTS: 3,
    RETRY_DELAY: 1000, // 1 second

    // Loading delay (to show loading state)
    MIN_LOADING_TIME: 500, // 500ms
};

// Log configuration in debug mode
if (Config.DEBUG) {
    console.log('%c🔧 Frontend Configuration', 'background: #222; color: #bada55; font-size: 16px; padding: 8px;');
    console.log('Environment:', Config.ENV);
    console.log('Backend URL:', Config.BACKEND_URL);
    console.log('Hostname:', HOSTNAME);
}

// Freeze configuration to prevent modifications
Object.freeze(Config);

// Export for use in other scripts
window.Config = Config;
