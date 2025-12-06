<?php
    // Database Connection
    function connectDB() {
        $hostName = "localhost";
        $userName = "DBAdmin";
        $password = "CITSchool-23";
        $dbName = "assignment5";

        // Creating connection object for mysqli
        $dblink = new mysqli($hostName, $userName, $password, $dbName);

        // Check if connection failed
        if ($dblink->connect_error) {
            die("Connection Error: " . $dblink->connect_error);
        }

        // Return the database connection
        return $dblink;
    }

    // Mapping backgrounds to background IDs
    $backgrounds = [
        1 => "images/blue.png",
        2 => "images/purple.jpg",
        3 => "images/orange.jpg"
    ];

    // Getting background path
    function getBackgroundPath($backgroundID) {
        global $backgrounds;
        if (isset($backgrounds[$backgroundID])) {
            return $backgrounds[$backgroundID];
        }
        // Fallback
        return $backgrounds[1];
    }
?>