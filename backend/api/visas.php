<?php
/**
 * Visas API Endpoint
 * GET /backend/api/visas.php - Get all active visa services
 * Optional parameter: ?category=consulate or ?category=online
 */

require_once '../config/config.php';
require_once '../includes/db.php';
require_once '../includes/functions.php';

handleCORS();

$dbConfig = require BASE_PATH . '/config/database.php';
$prefix = $dbConfig['prefix'];

try {
    $category = $_GET['category'] ?? null;

    if ($category && in_array($category, ['consulate', 'online'])) {
        $visas = db()->fetchAll(
            "SELECT * FROM {$prefix}visas WHERE status = 'active' AND category = ? ORDER BY display_order ASC, country_name ASC",
            [$category]
        );
    } else {
        $visas = db()->fetchAll(
            "SELECT * FROM {$prefix}visas WHERE status = 'active' ORDER BY category, display_order ASC, country_name ASC"
        );
    }

    successResponse($visas, 'Visa services retrieved successfully');
} catch (Exception $e) {
    errorResponse('Failed to retrieve visa services', 500);
}
