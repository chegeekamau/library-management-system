<?php
session_start();
include("../includes/db.php");

if (!isset($_POST['book_id'])) {
    die("Invalid request.");
}

$book_id = $_POST['book_id'];
$borrower_name = $_SESSION['username'];
$borrow_date = date("Y-m-d");

// Check if the book exists
$sql = "SELECT * FROM books WHERE id = '$book_id'";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) == 0) {
    die("Book not found.");
}

$book = mysqli_fetch_assoc($result);

// Check available copies
if ($book['copies'] <= 0) {
    die("Sorry, this book is currently unavailable.");
}

// Check if the user has already borrowed this book and not returned it
$check = "SELECT * FROM borrowed_books
          WHERE book_id = '$book_id'
          AND borrower_name = '$borrower_name'
          AND return_date IS NULL";

$checkResult = mysqli_query($conn, $check);

if (mysqli_num_rows($checkResult) > 0) {
    die("You have already borrowed this book. Please return it before borrowing again.");
}


// Record the borrowing
$insert = "INSERT INTO borrowed_books
(book_id, borrower_name, borrow_date)
VALUES
('$book_id', '$borrower_name', '$borrow_date')";

mysqli_query($conn, $insert);

// Reduce available copies
$newCopies = $book['copies'] - 1;

$update = "UPDATE books
SET copies = '$newCopies'
WHERE id = '$book_id'";

mysqli_query($conn, $update);

// Return to book list
header("Location: view_book.php?success=borrowed");
exit();
?>