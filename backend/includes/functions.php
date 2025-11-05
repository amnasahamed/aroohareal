<?php
/**
 * Helper Functions
 */

/**
 * Sanitize input data
 */
function sanitize($data) {
    if (is_array($data)) {
        return array_map('sanitize', $data);
    }
    return htmlspecialchars(strip_tags(trim($data)), ENT_QUOTES, 'UTF-8');
}

/**
 * Validate email
 */
function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

/**
 * Generate slug from string
 */
function generateSlug($string) {
    $string = strtolower(trim($string));
    $string = preg_replace('/[^a-z0-9-]/', '-', $string);
    $string = preg_replace('/-+/', '-', $string);
    return trim($string, '-');
}

/**
 * JSON Response
 */
function jsonResponse($data, $statusCode = 200) {
    http_response_code($statusCode);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

/**
 * Error Response
 */
function errorResponse($message, $statusCode = 400) {
    jsonResponse(['error' => $message], $statusCode);
}

/**
 * Success Response
 */
function successResponse($data, $message = 'Success') {
    jsonResponse(['success' => true, 'message' => $message, 'data' => $data]);
}

/**
 * Handle CORS
 */
function handleCORS() {
    $origin = $_SERVER['HTTP_ORIGIN'] ?? '';
    $allowedOrigins = CORS_ALLOWED_ORIGINS;

    // Check if origin is allowed
    if (in_array('*', $allowedOrigins)) {
        header('Access-Control-Allow-Origin: *');
    } elseif (in_array($origin, $allowedOrigins)) {
        header('Access-Control-Allow-Origin: ' . $origin);
        header('Vary: Origin');
    } else {
        // Origin not allowed - still allow request but don't set CORS headers
        // This lets the browser block the cross-origin request
    }

    header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With');
    header('Access-Control-Allow-Credentials: true');
    header('Access-Control-Max-Age: 86400');

    if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
        http_response_code(200);
        exit;
    }
}

/**
 * Rate Limiting
 * Limits requests per IP address
 */
function checkRateLimit($identifier = null) {
    if (!RATE_LIMIT_ENABLED) {
        return true;
    }

    // Use IP address if no identifier provided
    $identifier = $identifier ?? $_SERVER['REMOTE_ADDR'];
    $key = 'rate_limit_' . md5($identifier);

    // Start session if not already started
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    $now = time();
    $windowStart = $now - RATE_LIMIT_WINDOW;

    // Initialize or get existing rate limit data
    if (!isset($_SESSION[$key])) {
        $_SESSION[$key] = [];
    }

    // Remove old requests outside the time window
    $_SESSION[$key] = array_filter($_SESSION[$key], function($timestamp) use ($windowStart) {
        return $timestamp > $windowStart;
    });

    // Check if limit exceeded
    if (count($_SESSION[$key]) >= RATE_LIMIT_MAX_REQUESTS) {
        errorResponse('Too many requests. Please try again later.', 429);
        return false;
    }

    // Add current request timestamp
    $_SESSION[$key][] = $now;

    return true;
}

/**
 * Get request method
 */
function getRequestMethod() {
    return $_SERVER['REQUEST_METHOD'];
}

/**
 * Get JSON input
 */
function getJsonInput() {
    return json_decode(file_get_contents('php://input'), true) ?? [];
}

/**
 * Image dimension requirements for different sections
 */
function getImageDimensionRequirements() {
    return [
        'banner_video' => [
            'width' => 1920,
            'height' => 1080,
            'min_width' => 1280,
            'min_height' => 720,
            'ratio' => '16:9',
            'description' => 'Full HD video for homepage banner (1920x1080 or 1280x720)',
            'file_type' => 'video'
        ],
        'home_slider' => [
            'width' => 1920,
            'height' => 1080,
            'min_width' => 1600,
            'min_height' => 900,
            'ratio' => '16:9',
            'description' => 'Full-width banner slider image (1920x1080 recommended, minimum 1600x900)'
        ],
        'gallery' => [
            'width' => 800,
            'height' => 800,
            'min_width' => 600,
            'min_height' => 600,
            'ratio' => '1:1 or 2:3',
            'description' => 'Gallery images - Square (800x800) or Portrait (866x1300)',
            'allow_portrait' => true,
            'portrait_width' => 866,
            'portrait_height' => 1300
        ],
        'testimonial' => [
            'width' => 300,
            'height' => 300,
            'min_width' => 200,
            'min_height' => 200,
            'ratio' => '1:1',
            'description' => 'Square profile image (300x300 recommended, minimum 200x200)',
            'strict' => true
        ],
        'package_highlight' => [
            'width' => 866,
            'height' => 1300,
            'min_width' => 600,
            'min_height' => 900,
            'ratio' => '2:3',
            'description' => 'Portrait-oriented highlight image (866x1300 recommended)',
            'allow_landscape' => true
        ],
        'article_featured' => [
            'width' => 800,
            'height' => 600,
            'min_width' => 600,
            'min_height' => 450,
            'ratio' => '4:3',
            'description' => 'Blog article featured image (800x600 recommended, minimum 600x450)'
        ],
        'article_banner' => [
            'width' => 1920,
            'height' => 600,
            'min_width' => 1600,
            'min_height' => 500,
            'ratio' => '16:5',
            'description' => 'Blog article banner image (1920x600 recommended, minimum 1600x500)'
        ],
        'package_main' => [
            'width' => 800,
            'height' => 600,
            'min_width' => 600,
            'min_height' => 450,
            'ratio' => '4:3',
            'description' => 'Package main card image (800x600 recommended, minimum 600x450)'
        ],
        'package_gallery' => [
            'width' => 1200,
            'height' => 800,
            'min_width' => 800,
            'min_height' => 600,
            'ratio' => '3:2',
            'description' => 'Package gallery image (1200x800 recommended, minimum 800x600)'
        ]
    ];
}

/**
 * Validate image dimensions
 */
function validateImageDimensions($file, $section) {
    $requirements = getImageDimensionRequirements();

    if (!isset($requirements[$section])) {
        return ['valid' => true]; // No specific requirements
    }

    $req = $requirements[$section];
    $imageInfo = getimagesize($file['tmp_name']);

    if (!$imageInfo) {
        return ['valid' => false, 'error' => 'Could not read image dimensions'];
    }

    list($width, $height) = $imageInfo;

    // Check if it's a portrait gallery image
    if ($section === 'gallery' && isset($req['allow_portrait']) && $req['allow_portrait']) {
        $isPortrait = ($width === $req['portrait_width'] && $height === $req['portrait_height']) ||
                     ($width >= $req['min_width'] && $height >= $req['portrait_height'] * 0.9);
        $isSquare = ($width === $req['width'] && $height === $req['height']) ||
                   ($width >= $req['min_width'] && $height >= $req['min_height']);

        if ($isPortrait || $isSquare) {
            return ['valid' => true, 'width' => $width, 'height' => $height];
        }
    }

    // Check if strict validation is required
    if (isset($req['strict']) && $req['strict']) {
        if ($width < $req['min_width'] || $height < $req['min_height']) {
            return [
                'valid' => false,
                'error' => "Image dimensions {$width}x{$height} do not meet minimum requirements: {$req['min_width']}x{$req['min_height']}px. {$req['description']}",
                'required' => $req
            ];
        }
    }

    // Standard validation for other types
    if ($width < $req['min_width'] || $height < $req['min_height']) {
        return [
            'valid' => false,
            'error' => "Image too small. Current: {$width}x{$height}px. Required: minimum {$req['min_width']}x{$req['min_height']}px. {$req['description']}",
            'required' => $req
        ];
    }

    // Check if dimensions are reasonable (not too large)
    $maxWidth = $req['width'] * 2;
    $maxHeight = $req['height'] * 2;
    if ($width > $maxWidth || $height > $maxHeight) {
        return [
            'valid' => false,
            'error' => "Image too large. Current: {$width}x{$height}px. Maximum: {$maxWidth}x{$maxHeight}px. Please resize your image.",
            'required' => $req
        ];
    }

    return ['valid' => true, 'width' => $width, 'height' => $height];
}

/**
 * Upload file handler with dimension validation
 */
function uploadFile($file, $type = 'image', $section = null) {
    if (!isset($file) || $file['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'error' => 'File upload error'];
    }

    // Validate file size
    if ($file['size'] > MAX_FILE_SIZE) {
        return ['success' => false, 'error' => 'File size exceeds limit (' . (MAX_FILE_SIZE / 1024 / 1024) . 'MB)'];
    }

    // Validate file type
    $allowedTypes = $type === 'video' ? ALLOWED_VIDEO_TYPES : ALLOWED_IMAGE_TYPES;
    if (!in_array($file['type'], $allowedTypes)) {
        return ['success' => false, 'error' => 'Invalid file type. Allowed: ' . implode(', ', $allowedTypes)];
    }

    // Validate image dimensions if section is specified
    if ($type === 'image' && $section !== null) {
        $dimensionCheck = validateImageDimensions($file, $section);
        if (!$dimensionCheck['valid']) {
            return ['success' => false, 'error' => $dimensionCheck['error'], 'requirements' => $dimensionCheck['required'] ?? null];
        }
    }

    // Generate unique filename
    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = uniqid() . '_' . time() . '.' . $extension;

    // Determine upload directory
    $uploadDir = $type === 'video' ? UPLOAD_PATH . 'videos/' : UPLOAD_PATH . 'images/';
    $uploadPath = $uploadDir . $filename;

    // Ensure directory exists
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    // Move uploaded file
    if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
        $url = UPLOAD_URL . ($type === 'video' ? 'videos/' : 'images/') . $filename;
        return ['success' => true, 'filename' => $filename, 'url' => $url];
    }

    return ['success' => false, 'error' => 'Failed to move uploaded file'];
}

/**
 * Get proper image URL for display
 * Handles both relative paths and full URLs
 */
function getImageUrl($path) {
    if (empty($path)) {
        return '';
    }

    // If already a full URL (http:// or https://), return as-is
    if (preg_match('/^https?:\/\//', $path)) {
        return $path;
    }

    // If relative path, add leading slash from web root
    if (strpos($path, '/') !== 0) {
        return '/' . $path;
    }

    return $path;
}

/**
 * Delete file
 */
function deleteFile($filename, $type = 'image') {
    $dir = $type === 'video' ? UPLOAD_PATH . 'videos/' : UPLOAD_PATH . 'images/';
    $filepath = $dir . $filename;

    if (file_exists($filepath)) {
        return unlink($filepath);
    }
    return false;
}

/**
 * Paginate results
 */
function paginate($table, $page = 1, $perPage = ITEMS_PER_PAGE, $where = '1=1', $params = []) {
    $offset = ($page - 1) * $perPage;

    $config = require BASE_PATH . '/config/database.php';
    $prefix = $config['prefix'];

    // Get total count
    $countSql = "SELECT COUNT(*) as total FROM {$prefix}{$table} WHERE {$where}";
    $count = db()->fetchOne($countSql, $params);
    $total = $count['total'];

    // Get paginated data
    $sql = "SELECT * FROM {$prefix}{$table} WHERE {$where} LIMIT {$perPage} OFFSET {$offset}";
    $data = db()->fetchAll($sql, $params);

    return [
        'data' => $data,
        'pagination' => [
            'total' => $total,
            'per_page' => $perPage,
            'current_page' => $page,
            'last_page' => ceil($total / $perPage),
            'from' => $offset + 1,
            'to' => min($offset + $perPage, $total)
        ]
    ];
}

/**
 * Generate CSRF Token
 */
function generateCSRFToken() {
    if (!isset($_SESSION[CSRF_TOKEN_NAME])) {
        $_SESSION[CSRF_TOKEN_NAME] = bin2hex(random_bytes(32));
    }
    return $_SESSION[CSRF_TOKEN_NAME];
}

/**
 * Verify CSRF Token
 */
function verifyCSRFToken($token) {
    return isset($_SESSION[CSRF_TOKEN_NAME]) && hash_equals($_SESSION[CSRF_TOKEN_NAME], $token);
}

/**
 * Check if user is logged in
 */
function isLoggedIn() {
    // Check session timeout
    if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
        if (isset($_SESSION['login_time'])) {
            if (time() - $_SESSION['login_time'] > SESSION_TIMEOUT) {
                // Session expired
                session_unset();
                session_destroy();
                return false;
            }
            // Refresh login time
            $_SESSION['login_time'] = time();
        }
        return true;
    }
    return false;
}

/**
 * Require login
 */
function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: /backend/admin/login.php');
        exit;
    }
}

/**
 * Validate required fields
 */
function validateRequired($data, $required) {
    $missing = [];
    foreach ($required as $field) {
        if (!isset($data[$field]) || trim($data[$field]) === '') {
            $missing[] = ucfirst(str_replace('_', ' ', $field));
        }
    }

    if (!empty($missing)) {
        errorResponse(implode(', ', $missing) . ' ' . (count($missing) > 1 ? 'are' : 'is') . ' required');
        return false;
    }

    return true;
}

/**
 * Validate numeric field
 */
function validateNumeric($value, $fieldName, $min = null, $max = null) {
    if (!is_numeric($value)) {
        errorResponse(ucfirst($fieldName) . ' must be a number');
        return false;
    }

    $value = floatval($value);

    if ($min !== null && $value < $min) {
        errorResponse(ucfirst($fieldName) . ' must be at least ' . $min);
        return false;
    }

    if ($max !== null && $value > $max) {
        errorResponse(ucfirst($fieldName) . ' must be at most ' . $max);
        return false;
    }

    return true;
}
