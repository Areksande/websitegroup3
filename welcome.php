<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name  = $_POST['name'];
    $email = $_POST['email'];

    echo "<h2>Welcome!</h2>";
    echo "Your name is: " . ($name) . "<br>";
    echo "Your email is: " . ($email) . "<br>";

}
?>