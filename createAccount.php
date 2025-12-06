<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Create Account</title>
</head>
<body>
    <h1>Create Account</h1>
    <?php if (isset($_GET['error'])): ?>
        <p style="color: red;">
            <?php echo htmlspecialchars($_GET['error'], ENT_QUOTES); ?>
        </p>
    <?php endif; ?>

    <!-- Account creation form. Sends a POST request to doCreateAccount.php which validates the data,
    hashes the password, stores the use in the database, and begins a session. 
    -->
    <form method="post" action="doCreateAccount.php">
        <!-- Username -->
        <label for="user">Username:</label>
        <input type="text" id="user" name="user" required><br>

        <!-- Password -->
        <label for="pass">Password:</label>
        <input type="password" id="pass" name="pass" required><br>

        <!-- Password Confirmation -->
        <label for="pass2">Confirm Password:</label>
        <input type="password" id="pass2" name="pass2" required><br>

        <!-- Background Image -->
        <label for="background">Select Background Color</label><br>
        <select id="background" name="backgroundImage">
            <option value="1">Blue</option>
            <option value="2">Purple</option>
            <option value="3">Orange</option>
        </select>

        <!-- Live preview of the selected background using AJAX -->
        <div id="bgPreview" style="
            margin-top: 15px;
            width: 100px;
            height: 100px;
            border: 1px solid #ccc;
            background-size: cover;
            background-position: center;
        ">
        </div>

        <!-- Create Account / Submit -->
        <br><input type="submit" value="Create Account">

    </form>

    <!-- Link to the Login page if thye already have an account -->
    <p>Already have an account? <a href="login.php">Log in</a></p>

    <script>
        // Function to ask the server for the background path
        function loadBackgroundPreview(bgID) {
            // Call PHP endpoint using AJAX
            fetch('getBackground.php?id=' + encodeURIComponent(bgID))
                .then(response => response.json())
                .then(data => {
                    // Update the preview div with the background image
                    const previewDiv = document.getElementById('bgPreview');
                    previewDiv.style.backgroundImage = "url('" + data.path +"')";
                    previewDiv.textContent = ""; // Clear text
                })
                .catch(error => {
                    console.error('Error fetching background.', error);
                });
        }

        // Once the page loads, show the initial selected background
        window.addEventListener('DOMContentLoaded', function() {
            const select = document.getElementById('background');
            loadBackgroundPreview(select.value);

            // Reload the preview whenever the user changes their selection
            select.addEventListener('change', function() {
                loadBackgroundPreview(this.value);
            });
        });
    </script>
</body>
</html>