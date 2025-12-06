<?php
    // Include functions and start session
    require_once "functions.php";
    session_start();

    // Only allow logged-in users to access this page
    if(empty($_SESSION['Authenticated'])) {
        header('Location: notAuthorized.php?reason=notLoggedIn');
        exit;
    }

    // Check to see if a user ID was provided
    if (!isset($_POST['userID'])) {
        die("No user ID specified.");
    }

    // Cast user ID to an INT
    $userID = (int)$_POST['userID'];

    // Database Connection
    $dblink = connectDB();

    // Prepare SQL statement to delete the user record
    $sql = "DELETE FROM authentication where userID = ?";
    $stmt = $dblink->prepare($sql);
    $stmt->bind_param("i", $userID);

    // Execute teh delete action
    if ($stmt->execute()) {
        // Once deleted, redirect back to user management page
        header("Location: manageUsers.php");
        exit;
    } else {
        // If the deletion fails, output an error message
        die("Error deleting user: " . $dblink->error);
    }
?>