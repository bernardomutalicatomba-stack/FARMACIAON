<?php
$titulo_pagina = "Dashboard - Luz da Esperança";
require_once 'includes/header.php';

// Dados da dashboard
$total_vendas = $pdo->query("SELECT COUNT(*) FROM vendas")->fetchColumn();
$vendas_pagas = $pdo->query("SELECT COUNT(*) FROM vendas WHERE status = 'pago'")->fetchColumn();
$percentagem_vendas = $total_vendas > 0 ? ($vendas_pagas / $total_vendas) * 100 : 0;
$encomendas_diarias = $pdo->query("SELECT COUNT(*) FROM vendas WHERE DATE(data_venda) = CURDATE()")->fetchColumn();
$consultas_diarias = $pdo->query("SELECT COUNT(*) FROM consultas WHERE DATE(data_consulta) = CURDATE()")->fetchColumn();
$encomendas_pendentes = $pdo->query("SELECT COUNT(*) FROM vendas WHERE status = 'pendente'")->fetchColumn();
?>

<?php require_once 'includes/sidebar.php'; ?>
<?php require_once 'includes/topbar.php'; ?>

<section class="painel">
    <div class="dashboard-cards">
        <div class="card">
            <h3>Percentagem Vendas</h3>
            <p><?php echo number_format($percentagem_vendas, 2); ?>%</p>
        </div>
        <div class="card">
            <h3>Encomendas Hoje</h3>
            <p><?php echo $encomendas_diarias; ?></p>
        </div>
        <div class="card">
            <h3>Consultas Hoje</h3>
            <p><?php echo $consultas_diarias; ?></p>
        </div>
        <div class="card">
            <h3>Em Espera</h3>
            <p><?php echo $encomendas_pendentes; ?></p>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
