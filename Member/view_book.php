<?php
session_start();
// Database connection
include("../includes/db.php");



if (isset($_GET['success']) && $_GET['success'] == "borrowed") {
    echo "<div class='alert alert-success'>Book borrowed successfully!</div>";
}


// Fetch all books
$sql = "SELECT * FROM books";
$result = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>
<html>
<head>
    <title>View Books</title>

</head>

<body>

<h2>Available Books</h2>

<table>

<tr>

<th>ID</th>
<th>Title</th>
<th>Author</th>
<th>ISBN</th>
<th>Available Copies</th>
<th>Action</th>

</tr>

<?php

while($row=mysqli_fetch_assoc($result))
{

?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['title']; ?></td>

<td><?php echo $row['author']; ?></td>

<td><?php echo $row['isbn']; ?></td>

<td><?php echo $row['copies']; ?></td>

<td>

<?php

if($row['copies']>0)
{

?>

<form action="process_borrow.php" method="POST">
    <input type="hidden" name="book_id" value="<?php echo $row['id']; ?>">
    <button type="submit"
        onclick="return confirm('Borrow this book?')">
        Borrow
    </button>
</form>
<?php

}
else{

?>

<span class="disabled">

Unavailable

</span>

<?php

}

?>

</td>

</tr>

<?php

}

?>

</table>

</body>
</html>