<?php

require_once "../includes/db.php";

require_once "../includes/session.php";

$username = trim($_POST['username']);

$password = $_POST['password'];

$query = "SELECT * FROM users WHERE username = ?";

$stmt = mysqli_prepare(
    $conn,
    $query
);

mysqli_stmt_bind_param(
    $stmt,
    "s",
    $username
);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) == 1) {

    $user = mysqli_fetch_assoc($result);

    if (
        password_verify(
            $password,
            $user['password']
        )
    ) {

        $_SESSION['user_id'] = $user['id'];

        $_SESSION['username'] = $user['username'];

        $_SESSION['role'] = $user['role'];

    if ($user['role'] === 'admin') {

            header("Location: ../admin/dashboard.php");

    } elseif ($user['role'] === 'member') {

            header("Location: ../Member/dashboard.php");

    } else {

         die("Unknown user role.");

    }

   exit();

    } else {

        die("Invalid username or password.");

    }

} else {

    die("Invalid username or password.");

}

?>