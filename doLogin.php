<?php
    // Include functions and start session
    require_once "functions.php";
    session_start();

    // If username or password are missing, send them back to the login screen
    if (!isset($_POST['user'], $_POST['pass'])) {
        header('Location: login.php');
        exit;
    }

    // Connect to database, read the submitted username and password
    $dblink = connectDB();
    $user = $_POST['user'];
    $pass = $_POST['pass'];

    // Look up the user in the database
    $sql = "SELECT userID, user, pass, backgroundImage FROM authentication WHERE user = ?";

    $stmt = $dblink->prepare($sql);
    $stmt->bind_param("s", $user);
    $stmt->execute();
    $result = $stmt->get_result();

    // Authentication Check
    if ($row = $result->fetch_assoc()) {

        // Verify entered password matches hashed password
        if (password_verify($pass, $row['pass'])) {
            // Store session variables
            $_SESSION['Authenticated']      = true;
            $_SESSION['userID']             = $row['userID'];
            $_SESSION['user']               = $row['user'];
            $_SESSION['backgroundImage']    = (int)$row['backgroundImage'];

            // Redirect authenticated user to home page
            header('Location: home.php');
            exit;
        }
    }

    // If the code reaches this piont the authentication has failed. This can be either Username doesn't exist OR password doesn't match
    session_unset();
    session_destroy();
    header('Location: login.php', true, 403);
    exit;
?>