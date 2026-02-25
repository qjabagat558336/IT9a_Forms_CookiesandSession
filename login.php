<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if (isset($_SESSION['users'][$username]) && $_SESSION['users'][$username]['password'] === $password) {
        $_SESSION['loggedin'] = true;
        $_SESSION['username'] = $username;

        setcookie("username", $username, time() + (86400 * 30), "/");

        header("Location: dashboard.php");
        exit;
    } else {
        echo "<p style='color:red;'>Invalid login credentials.</p>";
    }
}
?>
<h2>Food Management System - Login</h2>
<form method="POST" action="login.php">
    Username: <input type="text" name="username" value="<?php echo $_COOKIE['username'] ?? ''; ?>"><br>
    Password: <input type="password" name="password"><br>
    <input type="submit" value="Login">
</form>