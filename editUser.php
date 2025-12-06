<?php
    // Include functions and start session
    require_once "functions.php";
    session_start();

    // Only allow logged-in users to access this page
    if(empty($_SESSION['Authenticated'])) {
        header('Location: notAuthorized.php?reason=notLoggedIn');
        exit;
    }

    // Making sure a user ID was specified
    if(!isset($_GET['userID'])) {
        die("No user ID provided.");
    }

    // Cast incoming value to an INT
    $userID = (int)$_GET['userID'];

    // Database Connection
    $dblink = connectDB();

    // Fetch user data for editing
    $sql = "SELECT userID, user, backgroundImage FROM authentication WHERE userID = ?";
    $stmt = $dblink->prepare($sql);
    $stmt->bind_param("i", $userID);
    $stmt->execute();
    $result = $stmt->get_result();

    // If no matching user was found stop the script
    if (!$row = $result->fetch_assoc()) {
        die("User not found");
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit User</title>
</head>
<body>
    <!-- Header -->
    <?php require "siteHeader.php"; ?>

    <h1>Edit User</h1>

    <!-- Edit User Form -->
    <form method="post" action="doUpdateUser.php">
        <!-- Hidden form ensures we know which user is being updated -->
        <input type="hidden" name="userID" value="<?php echo (int)$row['userID']; ?>">
        
        <!-- Username -->
        <label for="user">Username:</label>
        <input type="text" id="user" name="user" value="<?php echo htmlspecialchars($row['user'], ENT_QUOTES); ?>" required><br>

        <!-- Password -->
        <label for="pass">New Password (leave blank to keep current):</label>
        <input type="password" id="pass" name="pass"><br>

        <!-- Background Image -->
        <label for="backgroundImage">Background:</label>
        <select id="backgroundImage" name="backgroundImage">
            <option value="1" <?php if ($row['backgroundImage'] == 1) echo 'selected'; ?>>Blue</option>
            <option value="2" <?php if ($row['backgroundImage'] == 2) echo 'selected'; ?>>Purple</option>
            <option value="3" <?php if ($row['backgroundImage'] == 3) echo 'selected'; ?>>Orange</option>
        </select><br><br>

        <!-- Submit Button -->
        <button type="submit">Save Changes</button>
    </form>

    <!-- Navigation back to the user management page -->
    <p><a href="manageUsers.php">Back to User Management</a></p>
</body>
</html>