<?php
$titulo_pagina = "Relatório de Vendas - Luz da Esperança";
require_once 'includes/header.php';
require_once 'includes/conexao.php';
require_once 'includes/sidebar.php';
require_once 'includes/topbar.php';

// Filtros
$data_inicio = isset($_GET['data_inicio']) ? $_GET['data_inicio'] : date('Y-m-01');
$data_fim = isset($_GET['data_fim']) ? $_GET['data_fim'] : date('Y-m-d');

$sql = "SELECT * FROM vendas WHERE DATE(data_venda) BETWEEN :inicio AND :fim ORDER BY id ASC";
$stmt = $pdo->prepare($sql);
$stmt->execute([':inicio' => $data_inicio, ':fim' => $data_fim]);
$vendas = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Estatísticas
$total_vendas = count($vendas);
$total_pago = 0;
$total_pendente = 0;
$total_cancelado = 0;
$total_valor = 0;

foreach ($vendas as $v) {
    $total_valor += $v['total'];
    if ($v['status'] == 'pago') $total_pago++;
    if ($v['status'] == 'pendente') $total_pendente++;
    if ($v['status'] == 'cancelado') $total_cancelado++;
}
?>

<section class="painel">
    <h2>📊 Relatório de Vendas</h2>

    <!-- Filtros -->
    <form method="get" action="relatorio_vendas.php" style="margin-bottom:20px;display:flex;gap:15px;align-items:center;">
        <label>De:
            <input type="date" name="data_inicio" value="<?php echo $data_inicio; ?>">
        </label>
        <label>Até:
            <input type="date" name="data_fim" value="<?php echo $data_fim; ?>">
        </label>
        <button type="submit" class="btn">🔍 Filtrar</button>
        <a href="relatorio_vendas_pdf.php?data_inicio=<?php echo $data_inicio; ?>&data_fim=<?php echo $data_fim; ?>" class="btn" target="_blank">📑 Exportar PDF</a>
    </form>

    <!-- Resumo -->
    <div class="dashboard-cards">
        <div class="card"><h3>Total Vendas</h3><p><?php echo $total_vendas; ?></p></div>
        <div class="card"><h3>Total Valor</h3><p><?php echo number_format($total_valor, 2, ',', '.'); ?> Kz</p></div>
        <div class="card"><h3>Pagas</h3><p><?php echo $total_pago; ?></p></div>
        <div class="card"><h3>Pendentes</h3><p><?php echo $total_pendente; ?></p></div>
        <div class="card"><h3>Canceladas</h3><p><?php echo $total_cancelado; ?></p></div>
    </div>

    <!-- Lista detalhada -->
    <div style="margin-top:20px;">
        <h3>Detalhes das Vendas</h3>
        <table class="tabela">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Data</th>
                    <th>Cliente</th>
                    <th>Telefone</th>
                    <th>Método</th>
                    <th>Total (Kz)</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($total_vendas > 0): ?>
                    <?php foreach ($vendas as $v): ?>
                        <tr>
                            <td><?php echo $v['id']; ?></td>
                            <td><?php echo date('d/m/Y H:i', strtotime($v['data_venda'])); ?></td>
                            <td><?php echo htmlspecialchars($v['nome']); ?></td>
                            <td><?php echo htmlspecialchars($v['telefone']); ?></td>
                            <td><?php echo htmlspecialchars($v['metodo_pagamento']); ?></td>
                            <td><?php echo number_format($v['total'], 2, ',', '.'); ?></td>
                            <td><?php echo ucfirst($v['status']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="7">Nenhuma venda encontrada nesse período.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
