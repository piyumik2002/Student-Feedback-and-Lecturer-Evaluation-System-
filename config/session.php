<?php
// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Check user type
function getUserType() {
    return $_SESSION['user_type'] ?? null;
}

// Check if user is admin
function isAdmin() {
    return getUserType() === 'admin';
}

// Check if user is lecturer
function isLecturer() {
    return getUserType() === 'lecturer';
}

// Check if user is student
function isStudent() {
    return getUserType() === 'student';
}

// Require login
function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: ../index.php');
        exit();
    }
}

// Require specific user type
function requireUserType($type) {
    requireLogin();
    if (getUserType() !== $type) {
        header('Location: ../dashboard.php');
        exit();
    }
}

// Get current user ID
function getCurrentUserId() {
    return $_SESSION['user_id'] ?? null;
}

// Get current username
function getCurrentUsername() {
    return $_SESSION['username'] ?? null;
}

// Get current user full name
function getCurrentUserFullName() {
    return $_SESSION['full_name'] ?? null;
}
?>
