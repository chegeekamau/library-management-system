<?php

require_once "../includes/auth.php";

requireAdmin();

?>

<!DOCTYPE html>
<html>

<head>

    <title>Add Book</title>

</head>

<body>

<h2>
    Add New Book
</h2>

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

<a href="dashboard.php">
    Back to Dashboard
</a>
<br><br>

<a href="manage_book.php">
    View Books
</a>
</body>

</html>