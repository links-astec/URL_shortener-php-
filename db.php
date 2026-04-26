<?php

$host     = '127.0.0.1';
$db       = 'url_shortener';
$user     = 'root';
$password = ' PASSWORD'; // 👈 replace with your actual password

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}