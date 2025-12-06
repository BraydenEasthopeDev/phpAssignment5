<?php
    // doUpdateUser.php
    // Reads the form
    // If password is NOT empty, re-hashes and updates it 
    // If password is empty, leaves it unchanged
    // Updates username and background for that user
    // Redirects back to manageUsers.php

    // Include functions and start session
    require_once "functions.php";
    session_start();

    // Only allow logged-in users to access this page
    if(empty($_SESSION['Authenticated'])) {
        header('Location: notAuthorized.php?reason=notLoggedIn');
        exit;
    }

    // Checks to see if any form data is missing
    if (!isset($_POST['userID'], $_POST['user'], $_POST['backgroundImage'])) {
        die("Missing form data.");
    }

    // Extract incoming form data
    $userID = (int)$_POST['userID'];
    $user   = trim($_POST['user']);
    $bgID   = (int)$_POST['backgroundImage'];
    $pass   = $_POST['pass'] ?? '';

    // Database Connection
    $dblink = connectDB();

    // Case 1: A new password was provided. Update all fields
    if ($pass !== '') {
        // Hash the new password
        $passHash = password_hash($pass, PASSWORD_DEFAULT);

        // SQL statement updates username, hashed password, and background
        $sql = "UPDATE authentication SET user = ?, pass = ?, backgroundImage = ? WHERE userID = ?";

        $stmt = $dblink->prepare($sql);
        $stmt->bind_param("ssii", $user, $passHash, $bgID, $userID);
    } else {
        // Case 2: Password field was left blank. Only update username and background
        $sql = "UPDATE authentication SET user = ?, backgroundImage = ? WHERE userID = ?";

        $stmt = $dblink->prepare($sql);
        $stmt->bind_param("sii", $user, $bgID, $userID);
    }

    // Execute update and redirect
    if ($stmt->execute()) {
        $_SESSION['backgroundImage'] = $bgID;
        // Send user back to the user management page
        header("Location: manageUsers.php");
        exit;
    } else {
        // Display database error incase update fails
        die("Error updating user: " . $dblink->error);
    }
?>