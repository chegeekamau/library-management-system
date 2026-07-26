<?php
include('../includes/db.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $id = $_POST['id'];
    $title = $_POST['title'];
    $author = $_POST['author'];
    $isbn = $_POST['isbn'];
    $copies = $_POST['number_of_copies'];

    $query = "UPDATE books 
              SET title='$title',
                  author='$author',
                  isbn='$isbn',
                  number_of_copies='$copies'
              WHERE id=$id";

    if (mysqli_query($conn, $query)) {
        header("Location: manage_books.php");
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>