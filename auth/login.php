<!DOCTYPE html>
<html>

<head>

    <title>Library Management System - Login</title>

    <link rel="stylesheet" href="../assets/css/style.css">

</head>

<body>

<div class="login-box">

<h2>
    Library Management System
</h2>

<form
    method="POST"
    action="process_login.php"
>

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

    <button type="submit">
        Login
    </button>

</form>

<br>

<a href="register.php">
    Create an account
</a>

</div>

</body>

</html>