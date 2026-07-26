<?php
include('../includes/db.php');

$id = $_GET['id'];

// Delete query
mysqli_query($conn, "DELETE FROM books WHERE id=$id");

// Redirect back
header("Location: manage_books.php");
exit();
?>