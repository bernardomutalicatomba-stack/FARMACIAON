<?php
$titulo_pagina = "Vendas - Luz da Esperança";
require_once 'includes/header.php';
require_once 'includes/conexao.php';

// Dados gerais
$total_vendas = $pdo->query("SELECT COUNT(*) FROM vendas")->fetchColumn();
$vendas_pagas = $pdo->query("SELECT COUNT(*) FROM vendas WHERE status = 'pago'")->fetchColumn();
$vendas_pendentes = $pdo->query("SELECT COUNT(*) FROM vendas WHERE status = 'pendente'")->fetchColumn();
$vendas_canceladas = $pdo->query("SELECT COUNT(*) FROM vendas WHERE status = 'cancelado'")->fetchColumn();
$vendas_hoje = $pdo->query("SELECT COUNT(*) FROM vendas WHERE DATE(data_venda) = CURDATE()")->fetchColumn();

$percentagem_vendas = $total_vendas > 0 ? ($vendas_pagas / $total_vendas) * 100 : 0;

// Pesquisa
$termo = isset($_GET['pesquisa']) ? trim($_GET['pesquisa']) : "";
if ($termo != "") {
    $sql = "SELECT * FROM vendas 
            WHERE id LIKE :termo 
               OR nome LIKE :termo 
               OR telefone LIKE :termo 
            ORDER BY id ASC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':termo' => "%$termo%"]);
    $vendas = $stmt->fetchAll(PDO::FETCH_ASSOC);
} else {
    $sql = "SELECT * FROM vendas ORDER BY id ASC"; // agora em ordem numérica crescente
    $vendas = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
}

require_once 'includes/sidebar.php';
require_once 'includes/topbar.php';
?>

<section class="painel">
    <!-- Cards de estatísticas -->
    <div class="dashboard-cards">
        <div class="card"><h3>Percentagem Pagas</h3><p><?php echo number_format($percentagem_vendas, 2); ?>%</p></div>
        <div class="card"><h3>Total Vendas</h3><p><?php echo $total_vendas; ?></p></div>
        <div class="card"><h3>Pagas</h3><p><?php echo $vendas_pagas; ?></p></div>
        <div class="card"><h3>Pendentes</h3><p><?php echo $vendas_pendentes; ?></p></div>
        <div class="card"><h3>Canceladas</h3><p><?php echo $vendas_canceladas; ?></p></div>
        <div class="card"><h3>Hoje</h3><p><?php echo $vendas_hoje; ?></p></div>
    </div>

    <!-- Pesquisa -->
    <div style="margin:20px 0;">
        <form method="get" action="vendas.php" style="display:flex;gap:10px;align-items:center;">
            <input type="text" name="pesquisa" placeholder="Pesquisar por ID, Nome ou Telefone" 
                   value="<?php echo htmlspecialchars($termo); ?>" style="padding:6px;width:280px;">
            <button type="submit" class="btn">🔍 Buscar</button>
            <?php if ($termo != ""): ?>
                <a href="vendas.php" class="btn">❌ Limpar</a>
            <?php endif; ?>
        </form>
    </div>

    <!-- Lista de vendas -->
    <div>
        <h2>Lista de Vendas</h2>
        <table class="tabela">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Data</th>
                    <th>Nome</th>
                    <th>Telefone</th>
                    <th>Endereço</th>
                    <th>Método Pagamento</th>
                    <th>Total (Kz)</th>
                    <th>Status</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($vendas) > 0): ?>
                    <?php foreach ($vendas as $v): ?>
                        <tr>
                            <td><?php echo $v['id']; ?></td>
                            <td><?php echo date('d/m/Y H:i', strtotime($v['data_venda'])); ?></td>
                            <td><?php echo htmlspecialchars($v['nome']); ?></td>
                            <td><?php echo htmlspecialchars($v['telefone']); ?></td>
                            <td><?php echo htmlspecialchars($v['endereco']); ?></td>
                            <td>
                                <form action="update_venda.php" method="post" style="display:inline;">
                                    <input type="hidden" name="id" value="<?php echo $v['id']; ?>">
                                    <select name="metodo_pagamento" onchange="this.form.submit()">
                                        <option <?php if($v['metodo_pagamento']=='Dinheiro') echo 'selected'; ?>>Dinheiro</option>
                                        <option <?php if($v['metodo_pagamento']=='Cartão') echo 'selected'; ?>>Cartão</option>
                                        <option <?php if($v['metodo_pagamento']=='Transferência') echo 'selected'; ?>>Transferência</option>
                                        <option <?php if($v['metodo_pagamento']=='Pagamento Online') echo 'selected'; ?>>Pagamento Online</option>
                                    </select>
                                </form>
                            </td>
                            <td><?php echo number_format($v['total'], 2, ',', '.'); ?></td>
                            <td>
                                <form action="update_venda.php" method="post" style="display:inline;">
                                    <input type="hidden" name="id" value="<?php echo $v['id']; ?>">
                                    <select name="status" onchange="this.form.submit()">
                                        <option value="pendente" <?php if($v['status']=='pendente') echo 'selected'; ?>>Pendente</option>
                                        <option value="pago" <?php if($v['status']=='pago') echo 'selected'; ?>>Pago</option>
                                        <option value="cancelado" <?php if($v['status']=='cancelado') echo 'selected'; ?>>Cancelado</option>
                                    </select>
                                </form>
                            </td>
                            <td><a href="fatura.php?id=<?php echo $v['id']; ?>" target="_blank" class="btn">🧾 Fatura</a></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="9">Nenhuma venda encontrada.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
