<?php
session_start();

// TEMPORARY: force admin access for testing
$_SESSION['role'] = 'admin';
?>