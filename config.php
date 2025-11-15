<?php
// Configuration file for Public API List

// Site Configuration
define('SITE_NAME', 'Public API List');
define('SITE_URL', 'http://localhost');
define('SITE_DESCRIPTION', 'Discover thousands of free APIs for your next project');

// Paths
define('BASE_PATH', __DIR__);
define('DATA_PATH', BASE_PATH . '/data');

// Database file (JSON)
define('API_DATA_FILE', DATA_PATH . '/apis.json');

// Pagination
define('ITEMS_PER_PAGE', 12);

// SEO Settings
define('DEFAULT_META_TITLE', 'Public API List - Discover Free APIs');
define('DEFAULT_META_DESCRIPTION', 'Browse and discover thousands of free APIs across multiple categories. Find the perfect API for your next project.');
define('DEFAULT_META_KEYWORDS', 'free apis, public apis, api directory, api list, rest api, web apis');

// Error Reporting (disable in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Timezone
date_default_timezone_set('UTC');
?>

