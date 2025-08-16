<?php
require_once 'includes/conexao.php';

if (isset($_GET['id']) && isset($_GET['acao'])) {
    $id = intval($_GET['id']);
    $acao = $_GET['acao'];

    if ($acao == 'bloquear') {
        $stmt = $pdo->prepare("UPDATE utilizadores SET status = 'bloqueado' WHERE id = ?");
        $stmt->execute([$id]);
    } elseif ($acao == 'desbloquear') {
        $stmt = $pdo->prepare("UPDATE utilizadores SET status = 'ativo' WHERE id = ?");
        $stmt->execute([$id]);
    }
}

header("Location: gestao_utilizadores.php");
exit;
