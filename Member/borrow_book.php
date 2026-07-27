<?php
session_start();
include("../includes/db.php");

if (!isset($_GET['id'])) {
    die("Book not found.");
}

$id = $_GET['id'];

$sql = "SELECT * FROM books WHERE id = '$id'";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) == 0) {
    die("Book not found.");
}

$book = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Borrow Book</title>
</head>
<body>

<h2>Borrow Book</h2>

<p><strong>Title:</strong> <?php echo $book['title']; ?></p>

<p><strong>Author:</strong> <?php echo $book['author']; ?></p>

<p><strong>ISBN:</strong> <?php echo $book['isbn']; ?></p>

<p><strong>Available Copies:</strong> <?php echo $book['copies']; ?></p>

<form action="process_borrow.php" method="POST">

    <input type="hidden" name="book_id" value="<?php echo $book['id']; ?>">

    <input type="submit" value="Confirm Borrow">

</form>

<p>
    <a href="view_books.php">Cancel</a>
</p>

</body>
</html>