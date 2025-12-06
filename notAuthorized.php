<?php
    // Start the session
    session_start();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Access Denied</title>
</head>
<body>
    <!-- <script>
        // Display Warning
        alert("You must be logged in to view this page.");
        window.location.href = "login.php";
    </script> -->

    <!-- Page content -->
    <h2>Access Denied</h2>
    <p>You must be logged in to view this page.</p>

    <!-- Button that redirects the user to the login page -->
    <button onclick="window.location.href='login.php'">Go to Login</button>
</body>
</html>