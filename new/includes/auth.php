<?php
session_start();

// Check login status
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// allow single role
function requireRole($role) {
    if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== $role) {
        header('Location: uauthorized.php');
        exit;
    }
}
// allow multiple roles
function requireRoles($roles = []) {
    if (!isset($_SESSION['user_role']) || !in_array($_SESSION['user_role'], $roles)) {
        header('Location: uauthorized.php');
        exit;
    }
}
?>