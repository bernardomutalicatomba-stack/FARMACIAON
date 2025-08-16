<?php
// php/processar_pedido.php
session_start();
include 'conexao.php'; // conexão PDO

// Verifica se existe carrinho
if (!isset($_SESSION['carrinho']) || count($_SESSION['carrinho']) === 0) {
    die("Carrinho vazio. <a href='../index.php'>Voltar</a>");
}

// Recebe dados do formulário
$nome_cliente     = trim($_POST['nome_cliente'] ?? '');
$telefone         = trim($_POST['telefone'] ?? '');
$endereco         = trim($_POST['endereco'] ?? '');
$metodo_pagamento = trim($_POST['metodo_pagamento'] ?? '');
$total            = floatval($_POST['total'] ?? 0);

// Validação básica
if (empty($nome_cliente) || empty($telefone) || empty($endereco) || empty($metodo_pagamento) || $total <= 0) {
    die("Dados incompletos. <a href='../finalizar_compra.php'>Voltar</a>");
}

try {
    // Inicia transação
    $pdo->beginTransaction();

    // 1️⃣ Inserir cliente (caso não exista uma tabela separada de clientes, podemos gravar direto na venda)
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

    // Pega o ID da venda inserida
    $id_venda = $pdo->lastInsertId();

    // 2️⃣ Inserir itens da venda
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

    // Finaliza transação
    $pdo->commit();

    // Limpa carrinho
    unset($_SESSION['carrinho']);
    unset($_SESSION['total']);

    // Mensagem de sucesso
    echo "<h2>Pedido realizado com sucesso!</h2>";
    echo "<p>Número do pedido: <strong>{$id_venda}</strong></p>";
    echo "<a href='../index.php'>Voltar à Loja</a>";

} catch (Exception $e) {
    $pdo->rollBack();
    die("Erro ao processar pedido: " . $e->getMessage());
}
