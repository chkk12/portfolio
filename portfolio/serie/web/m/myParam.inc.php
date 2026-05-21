<?php
$portfolioConfig = dirname(__DIR__, 3) . '/config.php';

if (file_exists($portfolioConfig)) {
    require_once $portfolioConfig;
}

define('SERIE_DB_HOST', defined('DB_HOST') ? DB_HOST : 'localhost');
define('SERIE_DB_NAME', defined('DB_NAME') ? DB_NAME : 'serie');
define('SERIE_DB_USER', defined('DB_USER') ? DB_USER : 'root');
define('SERIE_DB_PASS', defined('DB_PASS') ? DB_PASS : '');
define('SERIE_DB_PORT', defined('DB_PORT') ? DB_PORT : 3306);
