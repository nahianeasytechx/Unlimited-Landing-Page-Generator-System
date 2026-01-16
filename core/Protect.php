<?php
function protectPage() {
    // Start session if not already started
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    if (!isset($_SESSION['user_id'])) {
        // Use relative path or construct absolute path with base URL
        $baseUrl = '/landing-system/';
        header('Location: ' . $baseUrl . 'auth/login');
        exit;
    }
}