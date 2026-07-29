<?php
include("../includes/db.php");

if (!isset($_GET['id'])) {
    header("Location: manage_book.php");
    exit();
}

$id = $_GET['id'];

// Check if the book is currently borrowed
$check = mysqli_query($conn,
"SELECT * FROM borrowed_books
 WHERE book_id='$id'
 AND return_date IS NULL");

if (mysqli_num_rows($check) > 0) {

    // Someone still has this book
    header("Location: manage_book.php?error=borrowed");
    exit();
}

// Delete all returned borrowing records for this book
mysqli_query($conn,
"DELETE FROM borrowed_books WHERE book_id='$id'");

// Now delete the book
mysqli_query($conn,
"DELETE FROM books WHERE id='$id'");

// Redirect back
header("Location: manage_book.php?success=deleted");
exit();
?>