<?php

require_once "../includes/db.php";
$message = "";

if (isset($_POST['register'])) {

    $username = trim($_POST['username']);

    $password = $_POST['password'];

    $confirm_password = $_POST['confirm_password'];

    if ($password !== $confirm_password) {

        $message = "Passwords do not match.";

    } else {

        $check_query = "SELECT id FROM users WHERE username = ?";

        $check_stmt = mysqli_prepare(
            $conn,
            $check_query
        );

        mysqli_stmt_bind_param(
            $check_stmt,
            "s",
            $username
        );

        mysqli_stmt_execute($check_stmt);

        $check_result = mysqli_stmt_get_result(
            $check_stmt
        );

        if (mysqli_num_rows($check_result) > 0) {

            $message = "Username already exists.";

        } else {

            $hashed_password = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            $query = "INSERT INTO users
                      (username, password, role)
                      VALUES (?, ?, 'member')";

            $stmt = mysqli_prepare(
                $conn,
                $query
            );

            mysqli_stmt_bind_param(
                $stmt,
                "ss",
                $username,
                $hashed_password
            );

            if (mysqli_stmt_execute($stmt)) {

                $message = "Registration successful. You can now login.";

            } else {

                $message = "Registration failed.";

            }

            mysqli_stmt_close($stmt);
        }

        mysqli_stmt_close($check_stmt);
    }
}

?>

<!DOCTYPE html>
<html>

<head>

    <title>Register</title>

    <link rel="stylesheet" href="../assets/css/style.css">

</head>

<body>

<div class="login-box">

<h2>Create Account</h2>

<p>
    <?php echo $message; ?>
</p>

<form method="POST">

    <input
        type="text"
        name="username"
        placeholder="Username"
        required
    >

    <br><br>

    <input
        type="password"
        name="password"
        placeholder="Password"
        required
    >

    <br><br>

    <input
        type="password"
        name="confirm_password"
        placeholder="Confirm Password"
        required
    >

    <br><br>

    <button
        type="submit"
        name="register"
    >
        Register
    </button>

</form>

<br>

<a href="login.php">
    Already have an account? Login
</a>

</div>

</body>

</html>