<?php

require_once "../includes/auth.php";

require_once "../includes/db.php";

//requireAdmin();

$title = trim($_POST['title']);

$author = trim($_POST['author']);

$isbn = trim($_POST['isbn']);

$number_of_copies = intval(
    $_POST['number_of_copies']
);

if (
    empty($title) ||
    empty($author) ||
    empty($isbn) ||
    $number_of_copies <= 0
) {

    die("Please provide valid book information.");

}

$check_query = "SELECT id FROM books WHERE isbn = ?";

$check_stmt = mysqli_prepare(
    $conn,
    $check_query
);

mysqli_stmt_bind_param(
    $check_stmt,
    "s",
    $isbn
);

mysqli_stmt_execute($check_stmt);

$check_result = mysqli_stmt_get_result(
    $check_stmt
);

if (mysqli_num_rows($check_result) > 0) {

    die("A book with this ISBN already exists.");

}

$query = "INSERT INTO books
          (title, author, isbn, number_of_copies)
          VALUES (?, ?, ?, ?)";

$stmt = mysqli_prepare(
    $conn,
    $query
);

mysqli_stmt_bind_param(
    $stmt,
    "sssi",
    $title,
    $author,
    $isbn,
    $number_of_copies
);

if (mysqli_stmt_execute($stmt)) {

    echo "Book added successfully!";

    echo "<br><br>";

    echo "<a href='add_book.php'>";
    echo "Add another book";
    echo "</a>";

    echo "<br><br>";

    echo "<a href='dashboard.php'>";
    echo "Back to dashboard";
    echo "</a>";

} else {

    echo "Error adding book: "
       . mysqli_error($conn);

}

?>