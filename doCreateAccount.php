<?php
    require_once "functions.php";
    session_start();

    // Checking to see if we got everything we need
    if (!isset($_POST['user'], $_POST['pass'], $_POST['pass2'], $_POST['backgroundImage'])) {
        header('Location: createAccount.php?error=' . urlencode('Missing form data.'));
        exit;
    }

    // Getting form data from post
    $user = trim($_POST['user']);
    $pass = $_POST['pass'];
    $pass2 = $_POST['pass2'];
    $bgID = (int)$_POST['backgroundImage'];

    // Check if the passwords match
    if ($pass !== $pass2) {
        header('Location: createAccount.php?error=' . urlencode('Passwords do not match.'));
        exit;
    }

    // See if they provided a valid username
    if ($user === '' || strlen($user) > 50) {
        header('Location: createAccount.php?error=' . urlencode('Invalid username.'));
        exit;
    }

    // Password hashing
    $passHash = password_hash($pass, PASSWORD_DEFAULT);

    // Connect to the database
    $dblink = connectDB();

    // Check to see if the username specified already exists
    $sql = "SELECT user FROM authentication WHERE user = ?";
    $stmt = $dblink->prepare($sql);
    $stmt->bind_param("s", $user);

    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        header("Location: createAccount.php?error=" . urlencode("That username is already taken."));
        exit;
    }

    // Insert the new user
    $sql = "INSERT INTO authentication (user, pass, backgroundImage) VALUES (?, ?, ?)";
    $stmt = $dblink->prepare($sql);
    $stmt->bind_param("ssi", $user, $passHash, $bgID);

    if ($stmt->execute()) {
        // Get new userID
        $newUserID = $stmt->insert_id;

        // Log the user in 
        $_SESSION['Authenticated']      = true;
        $_SESSION['userID']             = $newUserID;
        $_SESSION['user']               = $user;
        $_SESSION['backgroundImage']    = $bgID;

        header('Location: home.php');
        exit;
    } else {
        // Duplicate username
        if ($dblink->errno == 1062) { // 1062 = duplicate entry
            $error = 'That username is already taken.';
        } else {
            $error = 'Error creating account.';
        }

        header('Location: createaccount.php?error=' . urlencode($error));
        exit;
    }
?>