<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data securely
    $username = htmlspecialchars($_POST['username']);
    $fathername = htmlspecialchars($_POST['fathername']);
    $mothername = htmlspecialchars($_POST['mothername']);
    $password = htmlspecialchars($_POST['password']);

    // Output success message
    echo "<div class='message'>";
    echo "<h2>Login Successful!</h2>";
    echo "<p>Welcome, <strong>$username</strong></p>";
    echo "<p>Your Father's Name is: <strong>$fathername</strong></p>";
    echo "<p>Your Mother's Name is: <strong>$mothername</strong></p>";
    echo "<p>Your Username is: <strong>$username</strong></p>";
    echo "<p>Your Password is: <strong>$password</strong></p>";
    echo "</div>";
} else {
    // Redirect if accessed directly
    header("Location: index.html");
    exit();
}
?>
