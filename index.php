<?php

require_once "includes/session.php";

?>

<!DOCTYPE html>
<html>

<head>

    <title>
        Library Management System
    </title>

</head>

<body>

<h1>
    Library Management System
</h1>

<?php if (isset($_SESSION['user_id'])): ?>

    <p>
        Welcome,
        <?php echo $_SESSION['username']; ?>!
    </p>

    <?php if ($_SESSION['role'] === 'admin'): ?>

        <a href="admin/dashboard.php">
            Admin Dashboard
        </a>

    <?php endif; ?>

    <br><br>

    <a href="auth/logout.php">
        Logout
    </a>

<?php else: ?>

    <a href="auth/login.php">
        Login
    </a>

    <br><br>

    <a href="auth/register.php">
        Register
    </a>

<?php endif; ?>

</body>

</html>