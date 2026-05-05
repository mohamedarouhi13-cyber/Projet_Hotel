<?php
$host = "sql213.infinityfree.com";
$dbname = "if0_41820243_hotel";
$username = "if0_41820243";
$password = "ferasse123";

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    echo "Connected";
} catch (PDOException $e) {
    echo "Erreur : " . $e->getMessage();
}
?>