<?php
include('conexao.php');

$categoria_id = intval($_GET['categoria_id']);

$query = $pdo->prepare("SELECT p.*, i.imagem FROM produtos p
                        LEFT JOIN imagens_produtos i ON p.id = i.produto_id
                        WHERE p.categoria_id = ?
                        GROUP BY p.id
                        ORDER BY p.id DESC");

$query->execute([$categoria_id]);

$produtos = $query->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($produtos);
?>
