<?php
/**
 * Admin Paneli - Logout
 */

session_start();

require_once __DIR__ . '/loader.php';
require_once __DIR__ . '/controllers/AuthController.php';

$authController = new AuthController(null);
$authController->logout();
?>
