<?php
/**
 * Security Helper Functions
 * Centralized security functions untuk input validation & CSRF protection
 */

// ============================================
// CSRF TOKEN MANAGEMENT
// ============================================

/**
 * Generate CSRF Token
 * Dipanggil di session_start() untuk membuat token unik
 */
function generateCSRFToken() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Verify CSRF Token
 * Verify token dari POST request
 */
function verifyCSRFToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Output CSRF hidden input
 * Untuk di-embed dalam form HTML
 */
function csrfField() {
    $token = generateCSRFToken();
    return '<input type="hidden" name="csrf_token" value="' . htmlspecialchars($token) . '">';
}

// ============================================
// INPUT VALIDATION & SANITIZATION
// ============================================

/**
 * Sanitize username input
 * - Remove special characters
 * - Trim whitespace
 * - Validate length
 */
function sanitizeUsername($username) {
    $username = trim($username);
    // Alphanumeric + underscore + dash only
    if (!preg_match('/^[a-zA-Z0-9_-]{3,50}$/', $username)) {
        return false;
    }
    return $username;
}

/**
 * Validate password strength
 * - Minimum 8 characters
 * - Must contain letters and numbers
 */
function validatePassword($password) {
    if (strlen($password) < 8 || strlen($password) > 128) {
        return false;
    }
    // Must have at least one letter and one number
    if (!preg_match('/^(?=.*[A-Za-z])(?=.*\d)/', $password)) {
        return false;
    }
    return true;
}

/**
 * Sanitize general text input
 * - Trim whitespace
 * - Remove potentially dangerous characters
 */
function sanitizeInput($input) {
    $input = trim($input);
    $input = stripslashes($input);
    $input = htmlspecialchars($input, ENT_QUOTES, 'UTF-8');
    return $input;
}

// ============================================
// DATABASE SECURITY (Prepared Statements)
// ============================================

/**
 * Check if username exists (using prepared statements)
 */
function usernameExists($conn, $username) {
    $stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
    if (!$stmt) {
        throw new Exception("Database error: " . $conn->error);
    }
    
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    $exists = $result->num_rows > 0;
    $stmt->close();
    
    return $exists;
}

/**
 * Create new user (using prepared statements)
 */
function createUser($conn, $username, $password) {
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    
    $stmt = $conn->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
    if (!$stmt) {
        throw new Exception("Database error: " . $conn->error);
    }
    
    $stmt->bind_param("ss", $username, $hashedPassword);
    if (!$stmt->execute()) {
        throw new Exception("Error creating user: " . $stmt->error);
    }
    
    $stmt->close();
    return true;
}

/**
 * Get user by username (using prepared statements)
 */
function getUserByUsername($conn, $username) {
    $stmt = $conn->prepare("SELECT id, username, password, role FROM users WHERE username = ?");
    if (!$stmt) {
        throw new Exception("Database error: " . $conn->error);
    }
    
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    $stmt->close();
    
    return $user;
}

/**
 * Verify user password
 */
function verifyUserPassword($password, $hashedPassword) {
    return password_verify($password, $hashedPassword);
}

?>
