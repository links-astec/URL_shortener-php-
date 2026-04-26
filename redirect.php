<?php
require 'db.php';

// Get the short code from the URL
$short_code = trim($_GET['code']);

// Look up the short code in the database
$stmt = $pdo->prepare("SELECT * FROM urls WHERE short_code = ?");
$stmt->execute([$short_code]);
$url = $stmt->fetch();

if ($url) {
    // Increment the click count
    $update = $pdo->prepare("UPDATE urls SET click_count = click_count + 1 WHERE short_code = ?");
    $update->execute([$short_code]);

    // Redirect to the original URL
    header("Location: " . $url['original_url']);
    exit;
} else {
    // Short code not found
    echo "URL not found!";
}