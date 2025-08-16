<?php
// php/salvar_carrinho.php
session_start();
header('Content-Type: application/json');

// ler JSON do body
$input = json_decode(file_get_contents('php://input'), true);

if (!is_array($input) || !isset($input['itens']) || !isset($input['total'])) {
    echo json_encode(['sucesso' => false, 'erro' => 'Dados inválidos']);
    exit;
}

// validar e normalizar
$itens = [];
foreach ($input['itens'] as $it) {
    if (!isset($it['id']) || !isset($it['preco']) || !isset($it['quantidade'])) continue;
    $itens[] = [
        'id' => intval($it['id']),
        'nome' => isset($it['nome']) ? $it['nome'] : '',
        'preco' => floatval($it['preco']),
        'quantidade' => intval($it['quantidade'])
    ];
}

if (empty($itens)) {
    echo json_encode(['sucesso' => false, 'erro' => 'Nenhum item válido']);
    exit;
}

$_SESSION['carrinho'] = $itens;
$_SESSION['total'] = floatval($input['total']);

echo json_encode(['sucesso' => true]);
