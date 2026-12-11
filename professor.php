<?php
session_start();

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "prof") {
    header("Location: login.php");
    exit();
}
?>

<h1>Welcome Professor</h1>
<p>Hello, <?php echo htmlspecialchars($_SESSION["username"]); ?></p>

<a href="professor_session.php">Manage Sessions</a>