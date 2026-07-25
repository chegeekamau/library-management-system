<?php

session_start();

include("includes/db.php");

if (!isset($_SESSION['username'])) {

    header("Location: login.php");

    exit();

}

$username = $_SESSION['username'];

$role = $_SESSION['role'];

?>

<!DOCTYPE html>
<html>

<head>

    <title>
        Library Dashboard
    </title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

<div class="dashboard">

    <h1>
        Library Management System
    </h1>

    <h2>
        Welcome, <?php echo $username; ?>!
    </h2>

    <p>
        Your role:
        <strong>
            <?php echo strtoupper($role); ?>
        </strong>
    </p>

    <?php if ($role == 'admin'): ?>

        <h3>
            Admin Panel
        </h3>

        <a href="add_book.php">
            Add Book
        </a>

        <br><br>

        <a href="edit_book.php">
            Edit Book
        </a>

        <br><br>

        <a href="delete_book.php">
            Delete Book
        </a>

        <br><br>

        <a href="view_book.php">
            View Books
        </a>

    <?php else: ?>

        <h3>
            Member Panel
        </h3>

        <a href="view_book.php">
            View Books
        </a>

        <br><br>

        <a href="borrow_book.php">
            Borrow Book
        </a>

        <br><br>

        <a href="return_book.php">
            Return Book
        </a>

    <?php endif; ?>

    <br><br>

    <a href="logout.php">
        Logout
    </a>

</div>

</body>

</html>