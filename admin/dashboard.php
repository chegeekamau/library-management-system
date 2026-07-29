<?php

require_once "../includes/auth.php";

requireAdmin();

?>

<!DOCTYPE html>
<html>

<head>

    <title>Admin Dashboard</title>

    <link rel="stylesheet" href="../assets/css/style.css">

</head>

<body>

<div class="sidebar">

    <h2>📚 Library</h2>

    <a href="dashboard.php">🏠 Dashboard</a>

    <a href="add_book.php">➕ Add Book</a>

    <a href="manage_book.php">📖 Manage Books</a>

    <a href="../auth/logout.php">🚪 Logout</a>

</div>

<div class="main">

<div class="card">

<h1>Admin Dashboard</h1>

<h2>Welcome, <?php echo $_SESSION['username']; ?> 👋</h2>

<p>Manage your library using the menu on the left.</p>



</div>

</div>

</div>

</body>

</html>~~~~