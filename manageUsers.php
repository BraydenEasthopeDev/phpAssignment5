<?php
    // Include functions and start session
    require_once "functions.php";
    session_start();

    // Only allow logged-in users to access this page
    if(empty($_SESSION['Authenticated'])) {
        header('Location: notAuthorized.php?reason=notLoggedIn');
        exit;
    }

    // Database Connection
    $dblink = connectDB();

    // Database Query
    $sql = "SELECT userID, user, backgroundImage FROM authentication ORDER BY user";
    $result = $dblink->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Users</title>
</head>
<body>
    <!-- Header -->
    <?php require "siteHeader.php"; ?>

    <h1>Manage Users</h1>

    <!-- Table of all registered users -->
    <table border="1" cellpadding="5">
        <tr>
            <th>ID</th>
            <th>Username</th>
            <th>Background</th>
            <th>Actions</th>
        </tr>

        <!-- Loop through each row returned by the database query -->
        <?php while($row = $result->fetch_assoc()): ?>
            <tr>
                <!-- User ID -->
                <td><?php echo (int)$row['userID']; ?></td>

                <!-- Username -->
                <td><?php echo htmlspecialchars($row['user'], ENT_QUOTES); ?></td>

                <!-- Background ID -->
                <td><?php echo (int)$row['backgroundImage']; ?></td>

                <!-- Actions Edit & Delete -->
                <td>
                    <!-- Link to Edit -->
                    <a href="editUser.php?userID=<?php echo (int)$row['userID']; ?>">Edit</a>

                    <!-- Don't show the delete button for themselves -->
                    <?php if ((int)$row['userID'] !== (int)$_SESSION['userID']): ?>
                    <!-- Delete User -->
                    <form method="post" action="deleteUser.php" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this user?');">
                        <input type="hidden" name="userID" value="<?php echo (int)$row['userID']; ?>">
                        <button type="submit">Delete</button>
                    </form>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>

    <!-- Navigation to Home page -->
    <p><a href="home.php">Back to Home</a></p>
</body>
</html>