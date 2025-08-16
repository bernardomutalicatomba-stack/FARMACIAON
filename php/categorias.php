<?php
include('conexao.php');

$stmt = $pdo->query("SELECT id, nome FROM categorias ORDER BY nome ASC");

echo '<select id="select-categoria" onchange="carregarProdutosPorCategoria()">';

while ($cat = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $selected = ($cat['id'] == 1) ? 'selected' : '';
    echo '<option value="' . $cat['id'] . '" ' . $selected . '>' . $cat['nome'] . '</option>';
}

echo '</select>';
?>

