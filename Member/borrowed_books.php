<?php
session_start();
include("../includes/db.php");

if (!isset($_SESSION['username'])) {
    header("Location: ../auth/login.php");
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

    <?php
if (isset($_GET['success']) && $_GET['success'] == "returned") {
    echo "<div class='success-message'>✅ Book returned successfully!</div>";
}
?>

        <h1>My Borrowed Books</h1>

        <table>

            <thead>

                <tr>

                    <th>Title</th>

                    <th>Author</th>

                    <th>Borrow Date</th>

                    <th>Return Date</th>

                    <th>Status</th>

                </tr>

            </thead>

            <tbody>

            <?php while($row = mysqli_fetch_assoc($result)) { ?>

                <tr>

                    <td><?php echo $row['title']; ?></td>

                    <td><?php echo $row['author']; ?></td>

                    <td><?php echo $row['borrow_date']; ?></td>

                    <td>

                        <?php
                        if($row['return_date'] == NULL){
                            echo "Not Returned";
                        } else {
                            echo $row['return_date'];
                        }
                        ?>

                    </td>

                    <td>

                        <?php if($row['return_date'] == NULL){ ?>

                            <form action="process_return.php" method="POST">

                                <input
                                    type="hidden"
                                    name="borrow_id"
                                    value="<?php echo $row['id']; ?>">

                                <button
                                    class="borrow"
                                    type="submit"
                                    onclick="return confirm('Are you sure you want to return this book?')">

                                    Return

                                </button>

                            </form>

                        <?php } else { ?>

                            <span style="color:green;font-weight:bold;">
                                Returned
                            </span>

                        <?php } ?>

                    </td>

                </tr>

            <?php } ?>

            </tbody>

        </table>

        <br>

       
    </div>

</div>

</body>

</html>