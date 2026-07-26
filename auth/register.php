<?php

include("includes/db.php");

$message = "";

if (isset($_POST['register'])) {

    $username = mysqli_real_escape_string(
        $conn,
        $_POST['username']
    );

    $password = $_POST['password'];

    $confirm_password = $_POST['confirm_password'];

    // Check whether passwords match
    if ($password != $confirm_password) {

        $message = "Passwords do not match!";

    } else {

        // Check if username already exists
        $check_query = "SELECT * FROM users
                        WHERE username='$username'";

        $check_result = mysqli_query(
            $conn,
            $check_query
        );

        if (mysqli_num_rows($check_result) > 0) {

            $message = "Username already exists!";

        } else {

            // Securely hash the password
            $hashed_password = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            // New users are members by default
            $query = "INSERT INTO users
                      (username, password, role)
                      VALUES
                      ('$username',
                       '$hashed_password',
                       'member')";

            if (mysqli_query($conn, $query)) {

                $message = "Registration successful! You can now login.";

            } else {

                $message = "Registration failed: "
                         . mysqli_error($conn);

            }
        }
    }
}

?>

<!DOCTYPE html>
<html>

<head>

    <title>
        Library Management System - Register
    </title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

<div class="login-box">

    <h2>
        Create Account
    </h2>

    <?php if (!empty($message)): ?>

        <p class="message">
            <?php echo $message; ?>
        </p>

    <?php endif; ?>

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

        <input
            type="password"
            name="confirm_password"
            placeholder="Confirm Password"
            required
        >

        <button
            type="submit"
            name="register"
        >
            Register
        </button>

    </form>

    <p>
        Already have an account?

        <a href="login.php">
            Login here
        </a>
    </p>

</div>

</body>

</html>