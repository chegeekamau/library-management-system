<?php
session_start();

// TEMPORARY: force admin access for testing
$_SESSION['role'] = 'admin';

// ✅ ADD THIS FUNCTION
function requireAdmin() {
    if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
        header("Location: ../auth/login.php");
        exit();
    }
}?>