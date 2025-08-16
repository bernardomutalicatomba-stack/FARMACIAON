<?php
// php/listar_carrinho.php
session_start();
header('Content-Type: application/json; charset=utf-8');
echo json_encode($_SESSION['carrinho'] ?? []);
