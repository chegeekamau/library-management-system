<?php
session_start();

include("../includes/db.php");

// Fetch all books
$sql = "SELECT * FROM books";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>

<head>

    <title>View Books</title>

    <link rel="stylesheet" href="../assets/css/style.css">

</head>

<body>

<div class="sidebar">

    <h2>📚 Library</h2>

    <a href="dashboard.php">🏠 Dashboard</a>

    <a href="view_book.php">📖 Available Books</a>

    <a href="borrowed_books.php">📚 My Borrowed Books</a>

    <a href="../auth/logout.php">🚪 Logout</a>

</div>


<div class="main">

    <div class="card">

        <h1>Available Books</h1>

        <?php
        if (isset($_GET['success']) && $_GET['success'] == "borrowed") {
            echo "<p style='color:green;font-weight:bold;'>Book borrowed successfully!</p>";
        }
        ?>

        <table>

            <thead>

                <tr>

                    <th>ID</th>

                    <th>Title</th>

                    <th>Author</th>

                    <th>ISBN</th>

                    <th>Available Copies</th>

                    <th>Action</th>

                </tr>

            </thead>

            <tbody>

            <?php while($row = mysqli_fetch_assoc($result)) { ?>

                <tr>

                    <td><?php echo $row['id']; ?></td>

                    <td><?php echo $row['title']; ?></td>

                    <td><?php echo $row['author']; ?></td>

                    <td><?php echo $row['isbn']; ?></td>

                    <td><?php echo $row['number_of_copies']; ?></td>

                    <td>

                        <?php if($row['number_of_copies'] > 0) { ?>

                            <form action="process_borrow.php" method="POST">

                                <input
                                    type="hidden"
                                    name="book_id"
                                    value="<?php echo $row['id']; ?>"
                                >

                                <button
                                    class="borrow"
                                    type="submit"
                                    onclick="return confirm('Borrow this book?')">

                                    Borrow

                                </button>

                            </form>

                        <?php } else { ?>

                            <span class="disabled">

                                Unavailable

                            </span>

                        <?php } ?>

                    </td>

                </tr>

            <?php } ?>

            </tbody>

        </table>

    </div>

</div>

</body>

</html>