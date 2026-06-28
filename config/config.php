<?php


if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


define('BASE_URL', 'http://localhost/helpdesk-tiket-it/');


define('UPLOAD_PATH', __DIR__ . '/../public/uploads/lampiran/');

define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_USERNAME', 'email_kamu@gmail.com');
define('SMTP_PASSWORD', 'app_password_google');
define('SMTP_PORT', 587);
define('SMTP_FROM_NAME', 'Helpdesk Tiket IT');


error_reporting(E_ALL);
ini_set('display_errors', 1);
