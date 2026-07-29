<?php
require_once "includes/session.php";
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Library Management System</title>

    <link rel="stylesheet" href="assets/css/style.css">

</head>

<body>

<?php if(isset($_SESSION['user_id'])): ?>

<div class="sidebar">

    <h2>📚 Library</h2>

    <?php if($_SESSION['role'] == "admin"): ?>

        <a href="admin/dashboard.php">🏠 Dashboard</a>

        <a href="admin/add_book.php">➕ Add Book</a>

        <a href="admin/manage_book.php">📖 Manage Books</a>

    <?php else: ?>

        <a href="Member/dashboard.php">🏠 Dashboard</a>

        <a href="Member/view_book.php">📚 View Books</a>

        <a href="Member/borrowed_books.php">📖 My Borrowed Books</a>

    <?php endif; ?>

    <a href="auth/logout.php">🚪 Logout</a>

</div>

<div class="main">

    <h1>Library Management System</h1>

    <h2>Welcome, <?php echo $_SESSION['username']; ?> 👋</h2>

    <p>
        Manage books, members and borrowing records from one centralized platform.
    </p>

    <div class="dashboard">

        <div class="dashboard-card">

            <h3>📚 Books</h3>

            <p>Manage your library collection.</p>

        </div>

        <div class="dashboard-card">

            <h3>👥 Members</h3>

            <p>Keep track of registered users.</p>

        </div>

        <div class="dashboard-card">

            <h3>🔄 Borrow & Return</h3>

            <p>Monitor borrowed and returned books.</p>

        </div>

    </div>

</div>

<?php else: ?>

<div class="login-box">

    <h1>📚 Library Management System</h1>

    <p style="margin-bottom:20px;">
        Welcome! Please login or create an account.
    </p>

    <a class="borrow" href="auth/login.php">Login</a>

    <br><br>

    <a class="edit" href="auth/register.php">Create Account</a>

</div>

<?php endif; ?>

</body>

</html>