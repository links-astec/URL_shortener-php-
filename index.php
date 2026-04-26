<?php
require 'db.php';

// Get the request path
$request = trim($_SERVER['REQUEST_URI'], '/');

// If there's a short code in the URL, redirect
if (!empty($request) && $request !== 'index.php') {
    $short_code = explode('?', $request)[0]; // Remove query strings

    $stmt = $pdo->prepare("SELECT * FROM urls WHERE short_code = ?");
    $stmt->execute([$short_code]);
    $url = $stmt->fetch();

    if ($url) {
        // Increment click count
        $update = $pdo->prepare("UPDATE urls SET click_count = click_count + 1 WHERE short_code = ?");
        $update->execute([$short_code]);

        // Redirect
        header("Location: " . $url['original_url']);
        exit;
    } else {
        echo "URL not found!";
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>URL Shortener</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 600px;
            margin: 80px auto;
            text-align: center;
            background: #f4f4f4;
        }
        h1 { color: #333; }
        input[type="url"] {
            width: 80%;
            padding: 12px;
            font-size: 16px;
            border: 1px solid #ccc;
            border-radius: 6px;
            margin-bottom: 12px;
        }
        button {
            padding: 12px 24px;
            background: #007bff;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            cursor: pointer;
        }
        button:hover { background: #0056b3; }
    </style>
</head>
<body>

    <h1>🔗 URL Shortener</h1>
    <p>Paste a long URL below to get a short link</p>

    <form action="shorten.php" method="POST">
        <input type="url" name="original_url" placeholder="https://example.com/very-long-url" required />
        <br><br>
        <button type="submit">Shorten URL</button>
    </form>

</body>
</html>