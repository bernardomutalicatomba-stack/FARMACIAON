<?php
include('conexao.php');

$query = $pdo->query("SELECT p.*, i.imagem FROM produtos p 
                      LEFT JOIN imagens_produtos i ON p.id = i.produto_id
                      GROUP BY p.id
                      ORDER BY p.id DESC LIMIT 12");

echo '<div class="grade-produtos">';
while ($produto = $query->fetch(PDO::FETCH_ASSOC)) {
    echo '<div class="produto">';
    echo '<img src="uploads/produtos/' . $produto['imagem'] . '" alt="' . $produto['nome'] . '">';
    echo '<h4>' . $produto['nome'] . '</h4>';
    echo '<p>' . number_format($produto['preco'], 2, ',', '.') . ' Kz</p>';
    echo '<button onclick="adicionarAoCarrinho(' . $produto['id'] . ', \'' . addslashes($produto['nome']) . '\',' . $produto['preco'] . ')">Adicionar</button>';
    echo '</div>';
}
echo '</div>';
?>
