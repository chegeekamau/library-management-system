<?php
session_start();
include('../includes/db.php');
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Books</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

<!-- Sidebar -->
<div class="sidebar">

    <h2>📚 Library</h2>

    <a href="dashboard.php">🏠 Dashboard</a>

    <a href="add_book.php">➕ Add Book</a>

    <a href="manage_book.php">📖 Manage Books</a>

    <a href="../auth/logout.php">🚪 Logout</a>

</div>

<!-- Main Content -->
<div class="main">

<div class="card">

<?php

if (isset($_GET['success'])) {

    if ($_GET['success'] == "added") {
        echo "<div class='success-message'>✅ Book added successfully!</div>";
    }

    if ($_GET['success'] == "deleted") {
        echo "<div class='success-message'>🗑️ Book deleted successfully!</div>";
    }
}

if (isset($_GET['error']) && $_GET['error'] == "borrowed") {
    echo "<div class='error-message'>❌ You cannot delete this book because it is currently borrowed.</div>";
}

?>
<h1>Manage Books</h1>

<table>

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

while($row = mysqli_fetch_assoc($result))
{
?>

<tr>

    <td><?php echo $row['title']; ?></td>

    <td><?php echo $row['author']; ?></td>

    <td><?php echo $row['isbn']; ?></td>

    <td><?php echo $row['number_of_copies']; ?></td>

    <td>

        <a class="edit-btn"
        href="edit_book.php?id=<?php echo $row['id']; ?>">
        Edit
        </a>

        <a class="delete-btn"
        href="delete_book.php?id=<?php echo $row['id']; ?>"
        onclick="return confirm('Delete this book?')">
        Delete
        </a>

    </td>

</tr>

<?php
}
?>

</table>

</div>

</div>

</body>

</html>