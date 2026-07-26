<?php
include('../includes/db.php');
?>

<h2>Manage Books</h2>

<table border="1" cellpadding="10">
    <tr>
        <th>Title</th>
        <th>Author</th>
        <th>ISBN</th>
        <th>Copies</th>
        <th>Action</th>
    </tr>

<?php
$query = "SELECT * FROM books";
$result = mysqli_query($conn, $query);

while ($row = mysqli_fetch_assoc($result)) {
?>
    <tr>
        <td><?php echo $row['title']; ?></td>
        <td><?php echo $row['author']; ?></td>
        <td><?php echo $row['isbn']; ?></td>
        <td><?php echo $row['number_of_copies']; ?></td>
        <td>
            <a href="edit_book.php?id=<?php echo $row['id']; ?>">Edit</a>
            <a href="delete_book.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure you want to delete this book?')">Delete</a>
        </td>
    </tr>
<?php
}
?>

</table>