<?php
/**
 * Hospital Response Management System - configuration.
 * Edit these values to match your MySQL / MariaDB server (XAMPP defaults shown).
 * Any value can also be supplied through an environment variable.
 */
define('DB_HOST', getenv('HRMS_DB_HOST') ?: 'localhost');
define('DB_USER', getenv('HRMS_DB_USER') ?: 'root');
define('DB_PASS', getenv('HRMS_DB_PASS') ?: '');
define('DB_NAME', getenv('HRMS_DB_NAME') ?: 'hms');
define('APP_NAME', 'Hospital Response Management System');
define('APP_SHORT', 'HRMS');
define('APP_TZ', 'Asia/Kolkata');
define('EMERGENCY_PHONE', '112');
