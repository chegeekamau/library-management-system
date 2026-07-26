<?php

session_start();

include("includes/db.php");

if (!isset($_SESSION['username'])) {

    header("Location: login.php");

    exit();

}

if ($_SESSION['role'] != 'admin') {

    die("Access denied. Only admins can add books.");

}

$message = "";

if (isset($_POST['add_book'])) {

    $title = mysqli_real_escape_string(
        $conn,
        $_POST['title']
    );

    $author = mysqli_real_escape_string(
        $conn,
        $_POST['author']
    );

    $isbn = mysqli_real_escape_string(
        $conn,
        $_POST['isbn']
    );

    $number_of_copies = intval(
        $_POST['number_of_copies']
    );

    if (
        empty($title) ||
        empty($author) ||
        empty($isbn) ||
        $number_of_copies <= 0
    ) {

        $message = "Please fill in all fields correctly.";

    } else {

        $check_query = "SELECT * FROM books
                        WHERE isbn='$isbn'";

        $check_result = mysqli_query(
            $conn,
            $check_query
        );

        if (mysqli_num_rows($check_result) > 0) {

            $message = "A book with this ISBN already exists.";

        } else {

            $query = "INSERT INTO books
                      (title, author, isbn, number_of_copies)
                      VALUES
                      ('$title',
                       '$author',
                       '$isbn',
                       '$number_of_copies')";

            if (mysqli_query($conn, $query)) {

                $message = "Book added successfully!";

            } else {

                $message = "Error adding book: "
                         . mysqli_error($conn);

            }
        }
    }
}

?>

<!DOCTYPE html>
<html>

<head>

    <title>
        Add Book
    </title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

<div class="dashboard">

    <h2>
        Add New Book
    </h2>

    <?php if (!empty($message)): ?>

        <p class="message">
            <?php echo $message; ?>
        </p>

    <?php endif; ?>

    <form method="POST">

        <input
            type="text"
            name="title"
            placeholder="Book Title"
            required
        >

        <input
            type="text"
            name="author"
            placeholder="Author"
            required
        >

        <input
            type="text"
            name="isbn"
            placeholder="ISBN"
            required
        >

        <input
            type="number"
            name="number_of_copies"
            placeholder="Number of Copies"
            min="1"
            required
        >

        <button
            type="submit"
            name="add_book"
        >
            Add Book
        </button>

    </form>

    <br>

    <a href="dashboard.php">
        Back to Dashboard
    </a>

</div>

</body>

</html>