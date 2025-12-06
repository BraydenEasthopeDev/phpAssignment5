<?php
    session_start();

    // Remove session variables
    session_unset();

    // Destoy session
    session_destroy();

    // Redirect back to login page
    header("Location: login.php");
    exit;
?>