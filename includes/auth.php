<?php

/**
 * Authentication Check Helper
 * Used to verify if user is logged in before loading pages
 */

function requireLogin()
{
    if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
        header('Location: ' . APP_URL . '/public/login.php');
        exit;
    }
}

function requireAdmin()
{
    if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
        header('Location: ' . APP_URL . '/public/login.php');
        exit;
    }

    if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
        header('Location: ' . APP_URL . '/public/index.php');
        exit;
    }
}

function isLoggedIn()
{
    return isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true;
}

function isAdmin()
{
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

function getCurrentUser()
{
    if (isLoggedIn()) {
        return [
            'username' => $_SESSION['username'] ?? null,
            'user_id' => $_SESSION['user_id'] ?? null,
            'role' => $_SESSION['role'] ?? 'user'
        ];
    }
    return null;
}
