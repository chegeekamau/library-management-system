<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: ../auth/login.php");
    exit();
}

if ($_SESSION['role'] != "member") {
    die("Access Denied!");
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Member Dashboard</title>
</head>

<body>

<h2>Welcome, <?php echo $_SESSION['username']; ?></h2>

<p>Member Dashboard</p>

<hr>

<ul>

    <li>
        <a href="view_book.php">View Available Books</a>
    </li>

    <li>
        <a href="borrowed_books.php">My Borrowed Books</a>
    </li>

    <li>
        <a href="../logout.php">Logout</a>
    </li>

</ul>

</body>
</html>