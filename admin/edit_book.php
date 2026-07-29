<?php
include('../includes/db.php');

if (!isset($_GET['id'])) {
    echo "No book selected";
    exit();
}

$id = $_GET['id'];

$query = "SELECT * FROM books WHERE id = $id";
$result = mysqli_query($conn, $query);

if (!$result || mysqli_num_rows($result) == 0) {
    echo "Book not found";
    exit();
}

$book = mysqli_fetch_assoc($result);
?>


<link rel="stylesheet" href="../assets/css/style.css">

<div class="container">

<h2>Edit Book</h2>

<form action="update_book.php" method="POST">

    <input type="hidden" name="id" value="<?php echo $book['id']; ?>">

    <label>Title:</label><br>
    <input type="text" name="title" value="<?php echo $book['title']; ?>" required><br><br>

    <label>Author:</label><br>
    <input type="text" name="author" value="<?php echo $book['author']; ?>" required><br><br>

    <label>ISBN:</label><br>
    <input type="text" name="isbn" value="<?php echo $book['isbn']; ?>" required><br><br>

    <label>Number of Copies:</label><br>
    <input type="number" name="number_of_copies" value="<?php echo $book['number_of_copies']; ?>" required><br><br>

    <button type="submit">Update Book</button>

</form>
</div>