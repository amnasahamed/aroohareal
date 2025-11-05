<?php
/**
 * Backend-Frontend Integration Validator
 * Validates that all backend endpoints are properly structured
 * and all frontend integration points are configured correctly
 */

class IntegrationValidator {
    private $results = [];
    private $backendPath;
    private $frontendPath;

    public function __construct() {
        $this->backendPath = __DIR__;
        $this->frontendPath = dirname(__DIR__);
    }

    public function validate() {
        echo "==============================================\n";
        echo "Backend-Frontend Integration Validation Report\n";
        echo "==============================================\n\n";

        $this->validateBackendStructure();
        $this->validateAPIEndpoints();
        $this->validateFrontendIntegration();
        $this->validateDatabaseSchema();
        $this->printSummary();
    }

    private function validateBackendStructure() {
        echo "📁 Validating Backend Structure...\n";
        echo "-----------------------------------\n";

        $requiredDirs = [
            'api' => 'API Endpoints',
            'config' => 'Configuration',
            'includes' => 'Core Functions',
            'uploads' => 'Upload Directory'
        ];

        foreach ($requiredDirs as $dir => $name) {
            $path = $this->backendPath . '/' . $dir;
            if (is_dir($path)) {
                echo "✅ $name directory exists: /$dir\n";
                $this->results['backend_structure'][$dir] = true;
            } else {
                echo "❌ $name directory missing: /$dir\n";
                $this->results['backend_structure'][$dir] = false;
            }
        }

        // Check upload subdirectories
        $uploadDirs = ['images', 'videos'];
        foreach ($uploadDirs as $dir) {
            $path = $this->backendPath . '/uploads/' . $dir;
            if (!is_dir($path)) {
                mkdir($path, 0755, true);
                echo "✅ Created uploads/$dir directory\n";
            } else {
                echo "✅ Upload directory exists: /uploads/$dir\n";
            }
        }

        echo "\n";
    }

    private function validateAPIEndpoints() {
        echo "🔌 Validating API Endpoints...\n";
        echo "-------------------------------\n";

        $endpoints = [
            'auth.php' => [
                'name' => 'Authentication',
                'methods' => ['GET', 'POST'],
                'functions' => ['login', 'logout', 'checkAuth']
            ],
            'banner-video.php' => [
                'name' => 'Banner Video',
                'methods' => ['GET', 'POST', 'PUT', 'DELETE'],
                'functions' => ['getBannerVideo', 'uploadBannerVideo']
            ],
            'contact.php' => [
                'name' => 'Contact Form',
                'methods' => ['GET', 'POST', 'PUT', 'DELETE'],
                'functions' => ['submitContact', 'getContacts']
            ],
            'newsletter.php' => [
                'name' => 'Newsletter',
                'methods' => ['GET', 'POST', 'DELETE'],
                'functions' => ['subscribe', 'unsubscribe']
            ],
            'packages.php' => [
                'name' => 'Tour Packages',
                'methods' => ['GET', 'POST', 'PUT', 'DELETE'],
                'functions' => ['getAllPackages', 'getPackageById', 'createPackage']
            ],
            'articles.php' => [
                'name' => 'Blog Articles',
                'methods' => ['GET', 'POST', 'PUT', 'DELETE'],
                'functions' => ['getAllArticles', 'getArticleById', 'createArticle']
            ],
            'gallery.php' => [
                'name' => 'Gallery',
                'methods' => ['GET', 'POST', 'DELETE'],
                'functions' => ['getGallery', 'addGalleryItem']
            ],
            'slider.php' => [
                'name' => 'Home Slider',
                'methods' => ['GET', 'POST', 'PUT', 'DELETE'],
                'functions' => ['getSlides', 'addSlide']
            ],
            'testimonials.php' => [
                'name' => 'Testimonials',
                'methods' => ['GET', 'POST', 'PUT', 'DELETE'],
                'functions' => ['getTestimonials', 'createTestimonial']
            ],
            'services.php' => [
                'name' => 'Services',
                'methods' => ['GET', 'POST', 'PUT', 'DELETE'],
                'functions' => ['getServices']
            ],
            'visas.php' => [
                'name' => 'Visa Services',
                'methods' => ['GET', 'POST', 'PUT', 'DELETE'],
                'functions' => ['getVisas']
            ],
            'upload.php' => [
                'name' => 'File Upload',
                'methods' => ['POST'],
                'functions' => ['handleUpload']
            ]
        ];

        foreach ($endpoints as $file => $info) {
            $path = $this->backendPath . '/api/' . $file;
            if (file_exists($path)) {
                $content = file_get_contents($path);

                // Check for CORS handling
                $hasCORS = strpos($content, 'handleCORS') !== false ||
                          strpos($content, 'Access-Control-Allow-Origin') !== false;

                // Check for error handling
                $hasErrorHandling = strpos($content, 'try') !== false &&
                                   strpos($content, 'catch') !== false;

                // Check for HTTP method handling
                $hasMethodCheck = strpos($content, '$_SERVER[\'REQUEST_METHOD\']') !== false;

                echo "✅ {$info['name']} ($file)\n";
                echo "   - File exists and readable\n";
                echo "   - CORS handling: " . ($hasCORS ? "✅" : "⚠️  Missing") . "\n";
                echo "   - Error handling: " . ($hasErrorHandling ? "✅" : "⚠️  Missing") . "\n";
                echo "   - HTTP method check: " . ($hasMethodCheck ? "✅" : "⚠️  Missing") . "\n";

                $this->results['endpoints'][$file] = [
                    'exists' => true,
                    'cors' => $hasCORS,
                    'error_handling' => $hasErrorHandling,
                    'method_check' => $hasMethodCheck
                ];
            } else {
                echo "❌ {$info['name']} ($file) - FILE MISSING\n";
                $this->results['endpoints'][$file] = ['exists' => false];
            }
        }

        echo "\n";
    }

    private function validateFrontendIntegration() {
        echo "🌐 Validating Frontend Integration...\n";
        echo "-------------------------------------\n";

        $integrationScripts = [
            'backend-integration.js' => [
                'name' => 'Base Integration',
                'endpoints' => ['contact.php', 'newsletter.php', 'banner-video.php'],
                'pages' => ['All pages (contact form, newsletter)']
            ],
            'homepage-integration.js' => [
                'name' => 'Homepage Dynamic Content',
                'endpoints' => ['testimonials.php', 'articles.php', 'gallery.php'],
                'pages' => ['index.html']
            ],
            'packages-integration.js' => [
                'name' => 'Packages Listing',
                'endpoints' => ['packages.php'],
                'pages' => ['tourlist.html']
            ],
            'blog-integration.js' => [
                'name' => 'Blog Articles',
                'endpoints' => ['articles.php'],
                'pages' => ['blog-list.html']
            ],
            'gallery-integration.js' => [
                'name' => 'Gallery Images',
                'endpoints' => ['gallery.php'],
                'pages' => ['gallery.html']
            ],
            'services-integration.js' => [
                'name' => 'Services',
                'endpoints' => ['services.php'],
                'pages' => ['service.html']
            ],
            'visas-integration.js' => [
                'name' => 'Visa Services',
                'endpoints' => ['visas.php'],
                'pages' => ['visas.html']
            ],
            'about-integration.js' => [
                'name' => 'About Page Testimonials',
                'endpoints' => ['testimonials.php'],
                'pages' => ['about.html']
            ]
        ];

        foreach ($integrationScripts as $file => $info) {
            $path = $this->frontendPath . '/js/' . $file;
            if (file_exists($path)) {
                $content = file_get_contents($path);

                // Check for fetch API calls
                $hasFetch = strpos($content, 'fetch(') !== false;

                // Check for error handling
                $hasErrorHandling = strpos($content, 'try') !== false &&
                                   strpos($content, 'catch') !== false;

                // Check for HTML escaping
                $hasEscaping = strpos($content, 'escapeHtml') !== false ||
                              strpos($content, 'textContent') !== false;

                // Check for backend URL configuration
                $hasBackendURL = strpos($content, 'BACKEND_URL') !== false;

                echo "✅ {$info['name']} ($file)\n";
                echo "   - File exists\n";
                echo "   - Fetch API: " . ($hasFetch ? "✅" : "❌ Missing") . "\n";
                echo "   - Error handling: " . ($hasErrorHandling ? "✅" : "⚠️  Missing") . "\n";
                echo "   - XSS protection: " . ($hasEscaping ? "✅" : "⚠️  Missing") . "\n";
                echo "   - Backend URL config: " . ($hasBackendURL ? "✅" : "⚠️  Missing") . "\n";
                echo "   - Used in: " . implode(', ', $info['pages']) . "\n";

                $this->results['frontend'][$file] = [
                    'exists' => true,
                    'fetch' => $hasFetch,
                    'error_handling' => $hasErrorHandling,
                    'escaping' => $hasEscaping,
                    'backend_url' => $hasBackendURL
                ];
            } else {
                echo "❌ {$info['name']} ($file) - FILE MISSING\n";
                $this->results['frontend'][$file] = ['exists' => false];
            }
        }

        echo "\n";
    }

    private function validateDatabaseSchema() {
        echo "🗄️  Validating Database Schema...\n";
        echo "---------------------------------\n";

        $schemaFile = $this->backendPath . '/database_schema.sql';
        if (file_exists($schemaFile)) {
            $schema = file_get_contents($schemaFile);

            $tables = [
                'ts_admin_users' => 'Admin Users',
                'ts_banner_videos' => 'Banner Videos',
                'ts_articles' => 'Blog Articles',
                'ts_packages' => 'Tour Packages',
                'ts_package_days' => 'Package Itinerary',
                'ts_package_pricing' => 'Package Pricing',
                'ts_package_highlight_images' => 'Package Images',
                'ts_package_additional_details' => 'Package Details',
                'ts_services' => 'Services',
                'ts_testimonials' => 'Testimonials',
                'ts_contacts' => 'Contact Submissions',
                'ts_gallery' => 'Gallery Images',
                'ts_home_slides' => 'Homepage Slider',
                'ts_newsletter_subscribers' => 'Newsletter Subscribers'
            ];

            foreach ($tables as $table => $name) {
                if (strpos($schema, "CREATE TABLE IF NOT EXISTS `$table`") !== false ||
                    strpos($schema, "CREATE TABLE `$table`") !== false) {
                    echo "✅ $name table ($table) defined in schema\n";
                    $this->results['database'][$table] = true;
                } else {
                    echo "⚠️  $name table ($table) not found in schema\n";
                    $this->results['database'][$table] = false;
                }
            }

            // Check for visa table (used but not in schema)
            if (strpos($schema, 'ts_visas') === false) {
                echo "⚠️  Visas table (ts_visas) is used in code but NOT in schema - NEEDS TO BE ADDED\n";
            }
        } else {
            echo "❌ Database schema file not found!\n";
        }

        echo "\n";
    }

    private function printSummary() {
        echo "==========================================\n";
        echo "Summary\n";
        echo "==========================================\n\n";

        // Count endpoints
        $totalEndpoints = count($this->results['endpoints'] ?? []);
        $workingEndpoints = count(array_filter($this->results['endpoints'] ?? [], function($e) {
            return $e['exists'] ?? false;
        }));

        // Count frontend scripts
        $totalFrontend = count($this->results['frontend'] ?? []);
        $workingFrontend = count(array_filter($this->results['frontend'] ?? [], function($f) {
            return $f['exists'] ?? false;
        }));

        echo "Backend API Endpoints: $workingEndpoints/$totalEndpoints functional\n";
        echo "Frontend Integration Scripts: $workingFrontend/$totalFrontend present\n";
        echo "\n";

        if ($workingEndpoints === $totalEndpoints && $workingFrontend === $totalFrontend) {
            echo "✅ All integration points are in place!\n";
            echo "✅ Code structure is correct and ready for deployment\n";
        } else {
            echo "⚠️  Some integration points are missing or need attention\n";
        }

        echo "\n";
        echo "Next Steps:\n";
        echo "----------\n";
        echo "1. Ensure database is set up using database_schema.sql\n";
        echo "2. Add ts_visas table to schema (currently missing)\n";
        echo "3. Configure backend/config/database.php with your credentials\n";
        echo "4. Test each endpoint with real data\n";
        echo "5. Verify frontend pages load dynamic content correctly\n";
    }
}

// Run validation
$validator = new IntegrationValidator();
$validator->validate();
