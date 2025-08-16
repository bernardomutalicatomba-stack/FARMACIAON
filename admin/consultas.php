<?php
$titulo_pagina = "Consultas - Luz da Esperança";
require_once 'includes/header.php';

// Contagem e estatísticas
$total_consultas = $pdo->query("SELECT COUNT(*) FROM consultas")->fetchColumn();
$consultas_hoje = $pdo->query("SELECT COUNT(*) FROM consultas WHERE DATE(data_consulta) = CURDATE()")->fetchColumn();
$consultas_pendentes = $pdo->query("SELECT COUNT(*) FROM consultas WHERE status = 'pendente'")->fetchColumn();
$consultas_concluidas = $pdo->query("SELECT COUNT(*) FROM consultas WHERE status = 'concluida'")->fetchColumn();

// Filtro de pesquisa
$filtro = "";
$params = [];

if (!empty($_GET['pesquisa'])) {
    $filtro .= " AND (nome_cliente LIKE :pesquisa OR telefone_cliente LIKE :pesquisa OR servico LIKE :pesquisa)";
    $params[':pesquisa'] = "%" . $_GET['pesquisa'] . "%";
}

if (!empty($_GET['status'])) {
    $filtro .= " AND status = :status";
    $params[':status'] = $_GET['status'];
}

$stmt = $pdo->prepare("SELECT * FROM consultas WHERE 1=1 $filtro ORDER BY data_consulta DESC, hora_consulta DESC");
$stmt->execute($params);
$consultas = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<?php require_once 'includes/sidebar.php'; ?>
<?php require_once 'includes/topbar.php'; ?>

<section class="painel">
    <!-- Cards -->
    <div class="dashboard-cards">
        <div class="card">
            <h3>Total Consultas</h3>
            <p><?php echo $total_consultas; ?></p>
        </div>
        <div class="card">
            <h3>Hoje</h3>
            <p><?php echo $consultas_hoje; ?></p>
        </div>
        <div class="card">
            <h3>Pendentes</h3>
            <p><?php echo $consultas_pendentes; ?></p>
        </div>
        <div class="card">
            <h3>Concluídas</h3>
            <p><?php echo $consultas_concluidas; ?></p>
        </div>
    </div>

    <!-- Filtros -->
    <div class="filtros" style="margin-top: 20px;">
        <form method="GET" style="display: flex; gap: 10px; align-items: center;">
            <input type="text" name="pesquisa" placeholder="Pesquisar cliente, telefone ou serviço..." value="<?php echo isset($_GET['pesquisa']) ? htmlspecialchars($_GET['pesquisa']) : ''; ?>" class="input-pesquisa">
            
            <select name="status">
                <option value="">Todos os Status</option>
                <option value="pendente" <?php if(isset($_GET['status']) && $_GET['status']=="pendente") echo "selected"; ?>>Pendente</option>
                <option value="concluida" <?php if(isset($_GET['status']) && $_GET['status']=="concluida") echo "selected"; ?>>Concluída</option>
                <option value="cancelada" <?php if(isset($_GET['status']) && $_GET['status']=="cancelada") echo "selected"; ?>>Cancelada</option>
            </select>

            <button class="btn btn-filtrar" type="submit">Filtrar</button>
        </form>
    </div>

    <!-- Tabela -->
    <table class="tabela" style="margin-top: 20px;">
        <thead>
            <tr>
                <th>Data</th>
                <th>Hora</th>
                <th>Cliente</th>
                <th>Telefone</th>
                <th>Serviço</th>
                <th>Descrição</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($consultas) > 0): ?>
                <?php foreach ($consultas as $c): ?>
                    <tr>
                        <td><?php echo date('d/m/Y', strtotime($c['data_consulta'])); ?></td>
                        <td><?php echo $c['hora_consulta']; ?></td>
                        <td><?php echo htmlspecialchars($c['nome_cliente']); ?></td>
                        <td><?php echo htmlspecialchars($c['telefone_cliente']); ?></td>
                        <td><?php echo htmlspecialchars($c['servico']); ?></td>
                        <td><?php echo htmlspecialchars($c['descricao']); ?></td>
                        <td><?php echo ucfirst($c['status']); ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="7">Nenhuma consulta encontrada.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</section>

<?php require_once 'includes/footer.php'; ?>
