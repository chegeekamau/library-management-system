<?php

require_once "../includes/auth.php";

requireAdmin();

?>

<!DOCTYPE html>
<html>

<head>

    <title>Admin Dashboard</title>

</head>

<body>

<h1>
    Admin Dashboard
</h1>

<p>
    Welcome,
    <?php echo $_SESSION['username']; ?>!
</p>

<a href="add_book.php">
    Add New Book
</a>git

<br><br>

<a href="../auth/logout.php">
    Logout
</a>

</body>

</html>~~~~