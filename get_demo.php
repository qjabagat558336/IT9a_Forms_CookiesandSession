<?php
if (isset($_GET['item'])) {
    echo "<h3>GET Data Received:</h3>";
    echo "<pre>";
    print_r($_GET);
    echo "</pre>";
}
?>
<a href="get_demo.php?item=Apple&quantity=10">Click me to send GET data</a>