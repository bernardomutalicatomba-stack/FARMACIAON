<?php
$titulo_pagina = "Gestão de Utilizadores - Luz da Esperança";
require_once 'includes/header.php';
require_once 'includes/sidebar.php';
require_once 'includes/topbar.php';

// Verifica se o usuário é administrador
if ($perfil != 1) {
    echo "<section class='painel'><h2>Acesso Negado</h2><p>Você não tem permissão para acessar esta página.</p></section>";
    require_once 'includes/footer.php';
    exit;
}

// Busca todos os utilizadores (ordenado por ID ASC)
$stmt = $pdo->query("SELECT id, nome, email, perfil_id, data_criacao, status FROM utilizadores ORDER BY id ASC");
$utilizadores = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<section class="painel" style="margin-left: 30px; margin-right: 30px;">
    <div class="header-gestao">
        <h2>Gestão de Utilizadores</h2>
        <a href="utilizador_adicionar.php" class="btn btn-add">+ Adicionar Utilizador</a>
    </div>

    <!-- Campo de Pesquisa -->
    <div style="margin-bottom: 15px;">
        <input type="text" id="pesquisa" placeholder="Pesquisar por nome ou email..." style="padding: 8px; width: 100%; max-width: 300px; border-radius: 5px; border: 1px solid #ccc;">
    </div>

    <table class="tabela" id="tabela-utilizadores">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nome</th>
                <th>Email</th>
                <th>Perfil</th>
                <th>Status</th>
                <th>Data de Criação</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($utilizadores) > 0): ?>
                <?php foreach ($utilizadores as $u): ?>
                    <tr>
                        <td><?php echo $u['id']; ?></td>
                        <td><?php echo htmlspecialchars($u['nome']); ?></td>
                        <td><?php echo htmlspecialchars($u['email']); ?></td>
                        <td>
                            <?php 
                                if ($u['perfil_id'] == 1) echo "Administrador";
                                elseif ($u['perfil_id'] == 2) echo "Funcionário";
                                else echo "Cliente";
                            ?>
                        </td>
                        <td>
                            <?php if ($u['status'] == "ativo"): ?>
                                <span style="color: green; font-weight: bold;">Ativo</span>
                            <?php else: ?>
                                <span style="color: red; font-weight: bold;">Bloqueado</span>
                            <?php endif; ?>
                        </td>
                        <td><?php echo date("d/m/Y H:i", strtotime($u['data_criacao'])); ?></td>
                        <td>
                            <a href="utilizador_editar.php?id=<?php echo $u['id']; ?>" class="btn btn-edit">✏️ Editar</a>
                            <a href="utilizador_excluir.php?id=<?php echo $u['id']; ?>" class="btn btn-delete" onclick="return confirm('Tem certeza que deseja excluir este utilizador?');">🗑 Excluir</a>

                            <?php if ($u['status'] == 'ativo'): ?>
                                <a href="utilizador_bloquear.php?id=<?php echo $u['id']; ?>&acao=bloquear" class="btn btn-warning" onclick="return confirm('Deseja bloquear este utilizador?');">🔒 Bloquear</a>
                            <?php else: ?>
                                <a href="utilizador_bloquear.php?id=<?php echo $u['id']; ?>&acao=desbloquear" class="btn btn-success" onclick="return confirm('Deseja desbloquear este utilizador?');">🔓 Desbloquear</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="7">Nenhum utilizador encontrado.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</section>

<script>
// Pesquisa dinâmica na tabela
document.getElementById('pesquisa').addEventListener('keyup', function() {
    let filtro = this.value.toLowerCase();
    let linhas = document.querySelectorAll('#tabela-utilizadores tbody tr');

    linhas.forEach(function(linha) {
        let nome = linha.cells[1].textContent.toLowerCase();
        let email = linha.cells[2].textContent.toLowerCase();
        
        if (nome.includes(filtro) || email.includes(filtro)) {
            linha.style.display = '';
        } else {
            linha.style.display = 'none';
        }
    });
});
</script>

<?php require_once 'includes/footer.php'; ?>
