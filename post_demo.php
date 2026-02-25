<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    echo "<h3>POST Data Received:</h3>";
    echo "<pre>";
    print_r($_POST);
    echo "</pre>";
}
?>
<h2>Add Food Item</h2>
<form method="POST" action="post_demo.php">
    Food Name: <input type="text" name="food"><br>
    Quantity: <input type="number" name="quantity"><br>
    <input type="submit" value="Add Food">
</form>