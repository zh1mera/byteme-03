<?php
$host = 'sql100.infinityfree.com';
$db   = 'if0_40104661_byteme';
$user = 'if0_40104661';
$pass = 'Bisayakagab';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>
