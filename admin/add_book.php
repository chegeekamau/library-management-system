<?php

require_once "../includes/auth.php";

requireAdmin();

?>

<!DOCTYPE html>
<html>

<head>

    <title>Add Book</title>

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


<?php
if (isset($_GET['error']) && $_GET['error'] == "isbn") {
    echo "<div class='error-message'>❌ A book with this ISBN already exists.</div>";
}
?>

<h1>Add New Book</h1>

<form
    method="POST"
    action="save_book.php"
>

    <label>
        Book Title
    </label>

    <br>

    <input
        type="text"
        name="title"
        required
    >

    <br><br>

    <label>
        Author
    </label>

    <br>

    <input
        type="text"
        name="author"
        required
    >

    <br><br>

    <label>
        ISBN
    </label>

    <br>

    <input
        type="text"
        name="isbn"
        required
    >

    <br><br>

    <label>
        Number of Copies
    </label>

    <br>

    <input
        type="number"
        name="number_of_copies"
        min="1"
        required
    >

    <br><br>

    <button type="submit">
        Add Book
    </button>

</form>

<br>




</div>

</div>

</body>

</html>