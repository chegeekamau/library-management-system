<?php
session_start();
include("../includes/db.php");

if (!isset($_POST['borrow_id'])) {
    die("Invalid request.");
}

$borrow_id = $_POST['borrow_id'];
$return_date = date("Y-m-d");

// Find the borrowed record
$sql = "SELECT * FROM borrowed_books WHERE id = '$borrow_id'";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) == 0) {
    die("Borrow record not found.");
}

$borrow = mysqli_fetch_assoc($result);
$book_id = $borrow['book_id'];

// Update borrowed_books table
$updateBorrow = "UPDATE borrowed_books
                 SET return_date = '$return_date',
                     status = 'Returned'
                 WHERE id = '$borrow_id'";

if (!mysqli_query($conn, $updateBorrow)) {
    die("Error updating borrowed book: " . mysqli_error($conn));
}

// Get current number of copies
$getBook = "SELECT copies FROM books WHERE id = '$book_id'";
$bookResult = mysqli_query($conn, $getBook);
$book = mysqli_fetch_assoc($bookResult);

$newCopies = $book['copies'] + 1;

// Update book copies
$updateBook = "UPDATE books
               SET copies = '$newCopies'
               WHERE id = '$book_id'";

if (!mysqli_query($conn, $updateBook)) {
    die("Error updating book copies: " . mysqli_error($conn));
}

// Redirect back
header("Location: borrowed_books.php?success=returned");
exit();
?>