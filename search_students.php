<?php
// Implemented by: Bourezg Ibrahim ilyas

session_start();

// Check if the user is a professor
if (!isset($_SESSION["user_id"]) ||
    !isset($_SESSION["role"]) ||
    $_SESSION["role"] != "prof") {

    http_response_code(403);
    exit("Access denied");
}

// Connect to database
$dbLocalhost = mysqli_connect("localhost", "root", "")
    or die("Could not connect: " . mysqli_error($dbLocalhost));

mysqli_select_db($dbLocalhost, "attendance")
    or die("Could not find database: " . mysqli_error($dbLocalhost));

// Get search value
$search = "";

if (isset($_GET["search"])) {
    $search = mysqli_real_escape_string(
        $dbLocalhost,
        $_GET["search"]
    );
}

// Search for students
$query = "SELECT username, email FROM user_account
          WHERE role='student'
          AND username LIKE '%$search%'
          ORDER BY username";

$dbRecords = mysqli_query($dbLocalhost, $query)
    or die("Problem reading table: " . mysqli_error($dbLocalhost));

if (mysqli_num_rows($dbRecords) > 0) {

    echo "<table border='1' cellpadding='8'>";
    echo "<tr><th>Username</th><th>Email</th></tr>";

    while ($row = mysqli_fetch_assoc($dbRecords)) {

        echo "<tr>";
        echo "<td>" . htmlspecialchars($row["username"]) . "</td>";
        echo "<td>" . htmlspecialchars($row["email"]) . "</td>";
        echo "</tr>";

    }

    echo "</table>";

}
else {
    echo "No students found.";
}

mysqli_close($dbLocalhost);
?>
