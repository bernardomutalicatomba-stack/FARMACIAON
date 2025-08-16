<?php
$titulo_pagina = "Encomendas - Luz da Esperança";
require_once 'includes/header.php';
require_once 'includes/conexao.php';

$statusFiltro = isset($_GET['status']) ? $_GET['status'] : '';
$pesquisa = isset($_GET['pesquisa']) ? $_GET['pesquisa'] : '';

// Monta query com filtro
$sql = "SELECT e.*, c.nome AS cliente_nome 
        FROM encomendas e 
        LEFT JOIN clientes c ON e.id_cliente = c.id
        WHERE 1=1";

$params = [];

if (!empty($statusFiltro)) {
    $sql .= " AND e.status = :status";
    $params[':status'] = $statusFiltro;
}

if (!empty($pesquisa)) {
    $sql .= " AND (c.nome LIKE :pesquisa OR e.id LIKE :pesquisa)";
    $params[':pesquisa'] = "%$pesquisa%";
}

$sql .= " ORDER BY e.id ASC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$encomendas = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<?php require_once 'includes/sidebar.php'; ?>
<?php require_once 'includes/topbar.php'; ?>

<section class="painel">
    <h2>Gestão de Encomendas</h2>

    <!-- Barra de Pesquisa -->
    <form method="get" style="margin-bottom:15px; display:flex; gap:10px;">
        <input type="text" name="pesquisa" placeholder="Pesquisar por cliente ou ID..." value="<?php echo htmlspecialchars($pesquisa); ?>">
        <select name="status">
            <option value="">Todos</option>
            <option value="pendente" <?php if($statusFiltro=="pendente") echo "selected"; ?>>Pendente</option>
            <option value="enviado" <?php if($statusFiltro=="enviado") echo "selected"; ?>>Enviado</option>
            <option value="entregue" <?php if($statusFiltro=="entregue") echo "selected"; ?>>Entregue</option>
        </select>
        <button type="submit">Filtrar</button>
    </form>

    <!-- Tabela de Encomendas -->
    <table border="1" cellspacing="0" cellpadding="8" width="100%">
        <thead>
            <tr style="background:#f2f2f2;">
                <th>#</th>
                <th>Cliente</th>
                <th>Data</th>
                <th>Status</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
        <?php if(count($encomendas) > 0): ?>
            <?php foreach($encomendas as $enc): ?>
                <tr>
                    <td><?php echo $enc['id']; ?></td>
                    <td><?php echo htmlspecialchars($enc['cliente_nome']); ?></td>
                    <td><?php echo date('d/m/Y H:i', strtotime($enc['data_encomenda'])); ?></td>
                    <td>
                        <form method="post" action="update_status_encomenda.php" style="display:inline;">
                            <input type="hidden" name="id" value="<?php echo $enc['id']; ?>">
                            <select name="status" onchange="this.form.submit()">
                                <option value="pendente" <?php if($enc['status']=="pendente") echo "selected"; ?>>Pendente</option>
                                <option value="enviado" <?php if($enc['status']=="enviado") echo "selected"; ?>>Enviado</option>
                                <option value="entregue" <?php if($enc['status']=="entregue") echo "selected"; ?>>Entregue</option>
                            </select>
                        </form>
                    </td>
                    <td>
                        <a href="detalhes_encomenda.php?id=<?php echo $enc['id']; ?>">Ver Detalhes</a> | 
                        <a href="fatura_encomenda.php?id=<?php echo $enc['id']; ?>" target="_blank">Imprimir Fatura</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="5">Nenhuma encomenda encontrada.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</section>

<?php require_once 'includes/footer.php'; ?>
