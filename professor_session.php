<?php
// Implemented by: Bouldjennet Zakaria

session_start();

// Check professor authentication
if (!isset($_SESSION["user_id"]) ||
    !isset($_SESSION["role"])) {

    header("Location: login.php");
    exit();
}

// Check professor role
if ($_SESSION["role"] != "prof") {

    echo "Access Denied!";
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Professor Session</title>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

</head>

<body>

    <h1>Professor Session Management</h1>

    <p>
        Welcome,
        <?php echo htmlspecialchars($_SESSION["username"]); ?>
    </p>

    <hr>

    <h2>Search for Students</h2>

    <label>Enter student username:</label>

    <input type="text" id="search" placeholder="Search student...">

    <br><br>

    <div id="results">
        Start typing to search for students.
    </div>

    <script>

    $(document).ready(function() {

        $("#search").keyup(function() {

            var search = $(this).val();

            $.get("search_students.php",
                {search: search},
                function(data) {

                    $("#results").html(data);

                }
            );

        });

    });

    </script>

</body>
</html>