<?php
include 'php/conexao.php';

if (!isset($_GET['id'])) {
    echo "<p>ID de utilizador inválido.</p>";
    exit;
}

$id = (int) $_GET['id'];

// Evitar excluir o admin principal (ID 1, por exemplo)
if ($id == 1) {
    echo "<script>alert('Não é permitido excluir o Administrador principal.'); window.location='utilizadores.php';</script>";
    exit;
}

$stmt = $pdo->prepare("DELETE FROM utilizadores WHERE id = :id");
$stmt->execute([':id' => $id]);

echo "<script>alert('Utilizador excluído com sucesso!'); window.location='gestao_utilizadores.php';</script>";
exit;
?>
