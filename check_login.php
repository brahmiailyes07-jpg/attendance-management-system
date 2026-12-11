<?php
// Project: Attendance Management System
// Implemented by: Brahmia Ilyes

// Connect to database
$dbLocalhost = mysqli_connect("localhost", "root", "")
    or die("Could not connect: " . mysqli_error($dbLocalhost));

mysqli_select_db($dbLocalhost, "attendance")
    or die("Could not find database: " . mysqli_error($dbLocalhost));

// Get form data
$username = mysqli_real_escape_string($dbLocalhost, $_POST["username"]);
$password = $_POST["password"];

// Search for the user
$query = "SELECT * FROM user_account WHERE username='$username'";

$dbRecords = mysqli_query($dbLocalhost, $query)
    or die("Problem reading table: " . mysqli_error($dbLocalhost));

$row = mysqli_fetch_assoc($dbRecords);

// Check username and password
if ($row && password_verify($password, $row["password"])) {

    // Start session
    session_start();

    // Regenerate session ID
    session_regenerate_id(true);

    // Store user information
    $_SESSION["user_id"] = $row["user_id"];
    $_SESSION["username"] = $row["username"];
    $_SESSION["role"] = $row["role"];

    // Redirect according to role
    if ($row["role"] == "student") {
        header("Location: student.php");
    }
    else if ($row["role"] == "prof") {
        header("Location: professor.php");
    }
    else if ($row["role"] == "admin") {
        header("Location: admin.php");
    }

    exit();

}
else {
    echo "<h3>Incorrect username or password!</h3>";
    echo "<a href='login.php'>Try again</a>";
}

mysqli_close($dbLocalhost);
?>