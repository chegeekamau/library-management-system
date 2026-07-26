<?php

session_start();

include("../includes/db.php");

$error = "";

if (isset($_POST['login'])) {

    $username = mysqli_real_escape_string(
        $conn,
        $_POST['username']
    );

    $password = $_POST['password'];

    $query = "SELECT * FROM users
              WHERE username='$username'";

    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) == 1) {

        $user = mysqli_fetch_assoc($result);

        if (password_verify($password, $user['password'])) {

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];

            header("Location: dashboard.php");

            exit();

        } else {

            $error = "Invalid username or password!";

        }

    } else {

        $error = "Invalid username or password!";

    }
}

?>

<!DOCTYPE html>
<html>

<head>

    <title>
        Library Management System - Login
    </title>

    <link rel="stylesheet" href="../assets/css/style.css">

</head>

<body>

<div class="login-box">

    <h2>
        Library Management System
    </h2>

    <form method="POST">

        <input
            type="text"
            name="username"
            placeholder="Username"
            required
        >

        <input
            type="password"
            name="password"
            placeholder="Password"
            required
        >

        <button
            type="submit"
            name="login"
        >
            Login
        </button>

        <?php if (!empty($error)): ?>

            <p class="error">
                <?php echo $error; ?>
            </p>

        <?php endif; ?>

    </form>

    <p>
        Don't have an account?
        <a href="../assets/css/register.php">
            Register here
        </a>
    </p>

</div>

</body>

</html>