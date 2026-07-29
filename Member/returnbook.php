<?php
session_start();
include("../includes/db.php");

if (isset($_GET['success']) && $_GET['success'] == "returned") {
    echo "<div style='background:#d4edda;color:#155724;padding:10px;border:1px solid #c3e6cb;margin-bottom:15px;border-radius:5px;'>
            ✅ Book returned successfully!
          </div>";
}


if (!isset($_SESSION['username'])) {
    die("Please login first.");
}

$username = $_SESSION['username'];

$sql = "SELECT borrowed_books.id AS borrow_id,
               books.title,
               books.author,
               borrowed_books.borrow_date
        FROM borrowed_books
        JOIN books ON borrowed_books.book_id = books.id
        WHERE borrowed_books.borrower_name = '$username'
        AND borrowed_books.return_date IS NULL";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Return Book</title>
</head>
<body>

<h2>My Borrowed Books</h2>

<table border="1" cellpadding="10">
<tr>
    <th>Title</th>
    <th>Author</th>
    <th>Borrow Date</th>
    <th>Action</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)) { ?>

<tr>
    <td><?php echo $row['title']; ?></td>
    <td><?php echo $row['author']; ?></td>
    <td><?php echo $row['borrow_date']; ?></td>

    <td>
        <form action="process_return.php" method="POST">
            <input type="hidden" name="borrow_id"
                   value="<?php echo $row['borrow_id']; ?>">

            <button type="submit"
            onclick="return confirm('Return this book?')">
            Return
            </button>
        </form>
    </td>
</tr>

<?php } ?>

</table>
<br><br>

<a href="view_book.php">← Back to View Books</a>
</body>
</html>