<?php
// php/processar_pedido.php
session_start();
include 'conexao.php'; // conexão PDO

if (!isset($_SESSION['carrinho']) || count($_SESSION['carrinho']) === 0) {
    $_SESSION['mensagem'] = "Carrinho vazio.";
    header("Location: ../index.php");
    exit;
}

$nome_cliente     = trim($_POST['nome_cliente'] ?? '');
$telefone         = trim($_POST['telefone'] ?? '');
$endereco         = trim($_POST['endereco'] ?? '');
$metodo_pagamento = trim($_POST['metodo_pagamento'] ?? '');
$total            = floatval($_POST['total'] ?? 0);

if (empty($nome_cliente) || empty($telefone) || empty($endereco) || empty($metodo_pagamento) || $total <= 0) {
    $_SESSION['mensagem'] = "Dados incompletos para finalizar o pedido.";
    header("Location: ../finalizar_compra.php");
    exit;
}

try {
    $pdo->beginTransaction();

    $sqlVenda = "INSERT INTO vendas (nome, telefone, endereco, metodo_pagamento, total, status, data_venda) 
                 VALUES (:nome_cliente, :telefone, :endereco, :metodo_pagamento, :total, 'pendente', NOW())";
    $stmt = $pdo->prepare($sqlVenda);
    $stmt->execute([
        ':nome_cliente'     => $nome_cliente,
        ':telefone'         => $telefone,
        ':endereco'         => $endereco,
        ':metodo_pagamento' => $metodo_pagamento,
        ':total'            => $total
    ]);

    $id_venda = $pdo->lastInsertId();

    $sqlItem = "INSERT INTO venda_detalhes (id_venda, id_produto, quantidade, preco_unitario) 
                VALUES (:id_venda, :id_produto, :quantidade, :preco_unitario)";
    $stmtItem = $pdo->prepare($sqlItem);

    foreach ($_SESSION['carrinho'] as $produto) {
        $stmtItem->execute([
            ':id_venda'       => $id_venda,
            ':id_produto'     => $produto['id'],
            ':quantidade'     => $produto['quantidade'],
            ':preco_unitario' => $produto['preco']
        ]);
    }

    $pdo->commit();

    unset($_SESSION['carrinho'], $_SESSION['total']);

    $_SESSION['mensagem'] = "Pedido #{$id_venda} realizado com sucesso!";
    header("Location: ../index.php");
    exit;

} catch (Exception $e) {
    $pdo->rollBack();
    $_SESSION['mensagem'] = "Erro ao processar pedido: " . $e->getMessage();
    header("Location: ../index.php");
    exit;
}
