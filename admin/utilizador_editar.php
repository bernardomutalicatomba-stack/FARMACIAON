<?php
$titulo_pagina = "Editar Utilizador - Luz da Esperança";
require_once 'includes/header.php';
require_once 'includes/sidebar.php';
require_once 'includes/topbar.php';
include 'php/conexao.php';

// Verifica se recebeu ID válido
if (!isset($_GET['id'])) {
    echo "<p>ID de utilizador inválido.</p>";
    exit;
}

$id = (int) $_GET['id'];

// Busca utilizador
$stmt = $pdo->prepare("SELECT * FROM utilizadores WHERE id = :id");
$stmt->execute([':id' => $id]);
$utilizador = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$utilizador) {
    echo "<p>Utilizador não encontrado.</p>";
    exit;
}

// Atualizar se for POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome']);
    $email = trim($_POST['email']);
    $perfil_id = $_POST['perfil_id'];
    $status = $_POST['status'];

    $sql = "UPDATE utilizadores SET nome = :nome, email = :email, perfil_id = :perfil_id, status = :status WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':nome' => $nome,
        ':email' => $email,
        ':perfil_id' => $perfil_id,
        ':status' => $status,
        ':id' => $id
    ]);

    echo "<script>alert('Utilizador atualizado com sucesso!'); window.location='gestao_utilizadores.php';</script>";
    exit;
}
?>

<section class="painel" style="margin-left:30px;margin-right:30px;">
    <h2>Editar Utilizador</h2>
    <form method="post">
        <label>Nome:</label>
        <input type="text" name="nome" value="<?php echo htmlspecialchars($utilizador['nome']); ?>" required><br><br>

        <label>Email:</label>
        <input type="email" name="email" value="<?php echo htmlspecialchars($utilizador['email']); ?>" required><br><br>

        <label>Perfil:</label>
        <select name="perfil_id" required>
            <option value="1" <?php if ($utilizador['perfil_id'] == 1) echo 'selected'; ?>>Administrador</option>
            <option value="2" <?php if ($utilizador['perfil_id'] == 2) echo 'selected'; ?>>Funcionário</option>
            <option value="3" <?php if ($utilizador['perfil_id'] == 3) echo 'selected'; ?>>Cliente</option>
        </select><br><br>

        <label>Status:</label>
        <select name="status" required>
            <option value="ativo" <?php if ($utilizador['status'] == 'ativo') echo 'selected'; ?>>Ativo</option>
            <option value="bloqueado" <?php if ($utilizador['status'] == 'bloqueado') echo 'selected'; ?>>Bloqueado</option>
        </select><br><br>

        <button type="submit" class="btn btn-edit">Salvar Alterações</button>
        <a href="gestao_utilizadores.php" class="btn btn-cancel">Cancelar</a>
    </form>
</section>

<?php require_once 'includes/footer.php'; ?>
