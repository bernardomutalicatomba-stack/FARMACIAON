<?php
require_once 'includes/conexao.php';

if (isset($_POST['id'])) {
    $id = $_POST['id'];

    if (isset($_POST['status'])) {
        $status = $_POST['status'];
        $stmt = $pdo->prepare("UPDATE vendas SET status = ? WHERE id = ?");
        $stmt->execute([$status, $id]);
    }

    if (isset($_POST['metodo_pagamento'])) {
        $metodo = $_POST['metodo_pagamento'];
        $stmt = $pdo->prepare("UPDATE vendas SET metodo_pagamento = ? WHERE id = ?");
        $stmt->execute([$metodo, $id]);
    }
}

header("Location: vendas.php");
exit;
