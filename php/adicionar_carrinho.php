<?php
// php/adicionar_carrinho.php
session_start();
header('Content-Type: application/json; charset=utf-8');

$id = intval($_POST['id'] ?? 0);
$nome = $_POST['nome'] ?? '';
$preco = floatval($_POST['preco'] ?? 0);

if ($id <= 0) {
    echo json_encode(['success' => false, 'msg' => 'id inválido']);
    exit;
}

if (!isset($_SESSION['carrinho'])) $_SESSION['carrinho'] = [];

$found = false;
for ($i = 0; $i < count($_SESSION['carrinho']); $i++) {
    if ($_SESSION['carrinho'][$i]['id'] == $id) {
        $_SESSION['carrinho'][$i]['quantidade'] += 1;
        $found = true;
        break;
    }
}

if (!$found) {
    $_SESSION['carrinho'][] = [
        'id' => $id,
        'nome' => $nome,
        'preco' => $preco,
        'quantidade' => 1
    ];
}

echo json_encode(['success' => true, 'carrinho' => $_SESSION['carrinho']]);
