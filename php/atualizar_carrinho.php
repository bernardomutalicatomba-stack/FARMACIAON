<?php
// php/atualizar_item_carrinho.php
session_start();
header('Content-Type: application/json; charset=utf-8');

$id = intval($_POST['id'] ?? 0);
$quant = intval($_POST['quantidade'] ?? -1);

if ($id <= 0 || $quant < 0) {
    echo json_encode(['success' => false, 'msg' => 'Dados inválidos']);
    exit;
}

if (!isset($_SESSION['carrinho'])) $_SESSION['carrinho'] = [];

$found = false;
foreach ($_SESSION['carrinho'] as $k => $item) {
    if ($item['id'] == $id) {
        $found = true;
        if ($quant == 0) {
            unset($_SESSION['carrinho'][$k]);
        } else {
            $_SESSION['carrinho'][$k]['quantidade'] = $quant;
        }
        break;
    }
}

$_SESSION['carrinho'] = array_values($_SESSION['carrinho']);
echo json_encode(['success' => true, 'carrinho' => $_SESSION['carrinho']]);
