<?php
session_start();
include("../includes/db.php");

if (!isset($_SESSION['username'])) {
    header("Location: ../login.php");
    exit();
}

$borrower = $_SESSION['username'];

$sql = "SELECT borrowed_books.*, books.title, books.author
        FROM borrowed_books
        INNER JOIN books
        ON borrowed_books.book_id = books.id
        WHERE borrowed_books.borrower_name = '$borrower'
        ORDER BY borrowed_books.borrow_date DESC";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Borrowed Books</title>
</head>
<body>

<h2>My Borrowed Books</h2>

<table border="1" cellpadding="10">
    <tr>
        <th>Title</th>
        <th>Author</th>
        <th>Borrow Date</th>
        <th>Return Date</th>
        <th>Status</th>
    </tr>

<?php while($row = mysqli_fetch_assoc($result)) { ?>

<tr>

<td><?php echo $row['title']; ?></td>

<td><?php echo $row['author']; ?></td>

<td><?php echo $row['borrow_date']; ?></td>

<td>
<?php
echo $row['return_date'] ? $row['return_date'] : "Not Returned";
?>
</td>

<td>
<?php
if ($row['return_date'] == NULL) {
?>
    <form action="process_return.php" method="POST">
        <input type="hidden" name="borrow_id"
               value="<?php echo $row['id']; ?>">

        <button type="submit"
        onclick="return confirm('Are you sure you want to return this book?')">
            Return
        </button>
    </form>
<?php
} else {
    echo "Returned";
}
?>
</td>

</tr>

<?php } ?>

</table>

<br>

<a href="view_book.php">← Back to View Books</a>

</body>
</html>