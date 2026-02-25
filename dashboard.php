<?php
session_start();
print_r($_SESSION);

if (!isset($_SESSION['loggedin'])) {
    header("Location: login.php");
    exit;
}

echo "<h1>Welcome, " . $_SESSION['username'] . "!</h1>";
echo "<p>This is your Food Management Dashboard.</p>";
echo "<ul>
        <li>Track your food inventory</li>
        <li>Monitor expiration dates</li>
        <li>Plan meals</li>
      </ul>";
echo "<a href='logout.php'>Logout</a>";
?>