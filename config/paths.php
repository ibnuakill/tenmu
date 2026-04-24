<?php

/**
 * Application Constants & Paths
 * Define all application paths and constants
 */

// Get the application root directory
define('APP_ROOT', dirname(dirname(__FILE__)));
define('APP_CONFIG', APP_ROOT . '/config');
define('APP_INCLUDES', APP_ROOT . '/includes');
define('APP_PUBLIC', APP_ROOT . '/public');
define('APP_ADMIN', APP_ROOT . '/admin');
define('APP_CSS', APP_ROOT . '/css');
define('APP_JS', APP_ROOT . '/js');
define('APP_IMG', APP_ROOT . '/img');

// Application URLs
define('APP_URL', 'http://localhost/elrasil1');
define('APP_NAME', 'TenMu');
define('APP_VERSION', '1.0.0');

// Upload settings
define('UPLOAD_DIR', APP_IMG . '/uploads/');
define('MAX_UPLOAD_SIZE', 5 * 1024 * 1024); // 5MB
define('ALLOWED_EXTENSIONS', ['jpg', 'jpeg', 'png', 'gif']);

// Session settings
define('SESSION_TIMEOUT', 3600); // 1 hour
define('REMEMBER_ME_DURATION', 604800); // 7 days

// Pagination
define('ITEMS_PER_PAGE', 10);

// Timezone
date_default_timezone_set('Asia/Jakarta');
