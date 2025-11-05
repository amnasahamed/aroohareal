<?php
/**
 * Services API Endpoint
 * GET /backend/api/services.php - Get all active services
 */

require_once '../config/config.php';
require_once '../includes/db.php';
require_once '../includes/functions.php';

handleCORS();

$dbConfig = require BASE_PATH . '/config/database.php';
$prefix = $dbConfig['prefix'];

try {
    $services = db()->fetchAll("SELECT * FROM {$prefix}services WHERE status = 'active' ORDER BY created_at ASC");
    successResponse($services, 'Services retrieved successfully');
} catch (Exception $e) {
    errorResponse('Failed to retrieve services', 500);
}
