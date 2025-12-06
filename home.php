<?php
    // Include functions and start session
    require_once "functions.php";
    session_start();

    // Only allow logged-in users to access this page
    if (empty($_SESSION['Authenticated'])) {
        header('Location: notAuthorized.php?reason=notLoggedIn');
        exit;
    }

    // Get user's background image
    $bgID = $_SESSION['backgroundImage'] ?? 1;
    // Convert background ID into filepath
    $bgPath = getBackgroundPath($bgID);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Home</title>

    <!-- Apply background image -->
    <style>
        body {
            background-image: url('<?php echo htmlspecialchars($bgPath, ENT_QUOTES); ?>');
            background-size: cover;
            background-repeat: no-repeat;
            background-attachment: fixed;
        }
    </style>
</head>
<body>
    <!-- Header showing who is logged in-->
    <?php require "siteHeader.php"; ?>

    <!-- Welcome message -->
    <h1>Welcome, <?php echo htmlspecialchars($_SESSION['user']); ?></h1>
    <p>This is the home page with the background image you chose.</p>

    <!-- Logout Button -->
    <form method="post" action="logout.php" style="margin-top: 20px;">
        <button type="submit">Log Out</button>
    </form>

    <!-- Manage Users Button -->
    <p><a href="manageUsers.php">Manage Users</a></p>
</body>
<html>