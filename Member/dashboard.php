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

    <link rel="stylesheet" href="../assets/css/style.css">

</head>

<body>

<div class="sidebar">

    <h2>📚 Library</h2>

    <a href="dashboard.php">🏠 Dashboard</a>

    <a href="view_book.php">📖 Available Books</a>

    <a href="borrowed_books.php">📚 My Borrowed Books</a>

    <a href="../auth/logout.php">🚪 Logout</a>

</div>


<div class="main">

    <h1>Member Dashboard</h1>

    <h2>Welcome, <?php echo $_SESSION['username']; ?> 👋</h2>

    <p>
        Browse available books, borrow books and manage your reading history.
    </p>

    

    </div>

</div>

</body>
</html>