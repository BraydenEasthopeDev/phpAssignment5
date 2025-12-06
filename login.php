<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Log In</title>
</head>
<body>
    <h1>Log In</h1>

    <form method="post" action="doLogin.php">
        <!-- Username -->
        <label for="user">Username:</label>
        <input type="text" id="user" name="user" required><br>
        <!-- Password -->
        <label for="pass">Password:</label>
        <input type="password" id="pass" name="pass" required></input><br>
        <!-- Log In button / Submit -->
        <input type="submit" value="Log In">
    </form>

    <!-- Create account redirect -->
    <p>Don't have an account? <a href="createAccount.php">Create one here!</a></p>
</body>
</html>