<?php
session_start();

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "admin") {
    header("Location: login.php");
    exit();
}
?>

<h1>Welcome Administrator</h1>
<p>Hello, <?php echo htmlspecialchars($_SESSION["username"]); ?></p>