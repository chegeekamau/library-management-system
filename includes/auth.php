<?php

require_once __DIR__ . "/session.php";

function requireLogin()
{
    if (!isset($_SESSION['user_id'])) {

        header("Location: ../auth/login.php");

        exit();

    }
}

function requireAdmin()
{
    requireLogin();

    if ($_SESSION['role'] !== 'admin') {

        die("Access denied. Admins only.");

    }
}

?>