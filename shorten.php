<?php
require 'db.php';

// Get the URL from the form
$original_url = trim($_POST['original_url']);

// Generate a random 6 character short code
$short_code = substr(str_shuffle('abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789'), 0, 6);

// Save to database
$stmt = $pdo->prepare("INSERT INTO urls (original_url, short_code) VALUES (?, ?)");
$stmt->execute([$original_url, $short_code]);

// Build the short URL
$short_url = "http://url-shortener.test/" . $short_code;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>URL Shortened!</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 600px;
            margin: 80px auto;
            text-align: center;
            background: #f4f4f4;
        }
        h1 { color: #333; }
        .result {
            margin-top: 24px;
            font-size: 18px;
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        .result a {
            color: #007bff;
            font-weight: bold;
        }
        .back {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 20px;
            background: #007bff;
            color: white;
            border-radius: 6px;
            text-decoration: none;
        }
        .back:hover { background: #0056b3; }
    </style>
</head>
<body>

    <h1>🎉 URL Shortened!</h1>

    <div class="result">
        <p>Your short URL is:</p>
        <a href="<?php echo $short_url; ?>" target="_blank"><?php echo $short_url; ?></a>
    </div>

    <a class="back" href="index.php">⬅ Shorten another URL</a>

</body>
</html>