<?php
define('APP_NAME',        'ClinicDesk');
define('BASE_URL',        'http://localhost/clinicdesk');
define('ITEMS_PER_PAGE',  10);
define('MAX_AVATAR_SIZE', 1 * 1024 * 1024);
define('MAX_PDF_SIZE',    3 * 1024 * 1024);
define('UPLOAD_AVATARS',       __DIR__ . '/../public/uploads/avatars/');
define('UPLOAD_DOCTOR_PHOTOS', __DIR__ . '/../public/uploads/doctor_photos/');
define('UPLOAD_PRESCRIPTIONS', __DIR__ . '/../public/uploads/prescriptions/');
define('APP_ENV', 'development');
if (APP_ENV === 'development') { ini_set('display_errors', 1); error_reporting(E_ALL); }
else { ini_set('display_errors', 0); error_reporting(0); }
date_default_timezone_set('Asia/Jerusalem');
