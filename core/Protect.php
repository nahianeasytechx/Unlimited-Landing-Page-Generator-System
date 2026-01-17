<?php
function protectPage() {
    // Start session if not already started
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    if (!isset($_SESSION['user_id'])) {
        // Use the correct base URL
        $baseUrl = '/sites/landing-system/';
        header('Location: ' . $baseUrl . 'auth/login');
        exit;
    }
}