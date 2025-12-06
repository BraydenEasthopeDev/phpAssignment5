<?php
    require_once "functions.php";

    // Tell browser this is JSON
    header('Content-Type: application/json');

    // Get the ID from the query string
    $bgID = isset($_GET['id']) ? (int)$_GET['id'] : 1;

    // Get matching image path using getBackgroundPath function
    $path = getBackgroundPath($bgID);

    // Return JSON response
    echo json_encode(['path' => $path]);
?>