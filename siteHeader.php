<?php
    // siteHeader.php
    // This file creates a resuable header for all the other main pages

    // Include functions
    require_once "functions.php";

    // Ensure a session is active so session variables can be used
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    // Retrieve the username from the session or default if missing
    $username   = $_SESSION['user'] ?? 'Not Logged in';

    // Retrieve the user's selected background ID, or a default of 1
    $bgID       = $_SESSION['backgroundImage'] ?? 1;

    // Convert the background ID to a usable file path
    $bgPath     = getBackgroundPath((int)$bgID);
?>
<style>
    /* Apply user backround image to the entire page */
    body {
        background-image: url('<?php echo htmlspecialchars($bgPath, ENT_QUOTES); ?>');
        background-size: cover;       /* Scale background to fill screen */
        background-repeat: no-repeat; /* Do not tile the image */
        background-attachment: fixed; /* Keep image fixed on scroll */
    }
    /* Header styling */
    header.site-header {
        padding: 10px;
        border-bottom: 3px solid #ccc;
        margin-bottom: 15px;
        font-family: Arial, sans-serif;
    }
    /* Display logged-in username with bold styling */
    header.site-header span.user {
        font-weight: bold;
    }
</style>

<!-- Header Display -->
<header class="site-header">
    <span>Logged in as: <span class="user">
        <?php echo htmlspecialchars($username, ENT_QUOTES); ?>
    </span></span>
</header>