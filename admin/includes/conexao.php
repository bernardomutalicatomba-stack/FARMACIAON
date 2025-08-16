<?php
$host = 'localhost';
$db = 'farmacia_luz';
$user = 'root';
$pass = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
} catch (Exception $e) {
    echo 'Erro: ' . $e->getMessage();
    exit();
}
?>
