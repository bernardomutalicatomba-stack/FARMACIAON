<?php
$titulo_pagina = "Receitas Médicas - Luz da Esperança";
require_once 'includes/header.php';

// Contagem de receitas
$total_receitas = $pdo->query("SELECT COUNT(*) FROM receitas")->fetchColumn();
$receitas_hoje = $pdo->query("SELECT COUNT(*) FROM receitas WHERE DATE(data_receita) = CURDATE()")->fetchColumn();

// Busca receitas
$filtro = '';
if (!empty($_GET['pesquisa'])) {
    $pesquisa = "%{$_GET['pesquisa']}%";
    $stmt = $pdo->prepare("SELECT * FROM receitas WHERE nome_paciente LIKE ? OR medicamento LIKE ? ORDER BY data_receita DESC");
    $stmt->execute([$pesquisa, $pesquisa]);
    $receitas = $stmt->fetchAll(PDO::FETCH_ASSOC);
} else {
    $receitas = $pdo->query("SELECT * FROM receitas ORDER BY data_receita DESC")->fetchAll(PDO::FETCH_ASSOC);
}

require_once 'includes/sidebar.php';
require_once 'includes/topbar.php';
?>

<section class="painel">
    <div class="dashboard-cards">
        <div class="card">
            <h3>Total Receitas</h3>
            <p><?php echo $total_receitas; ?></p>
        </div>
        <div class="card">
            <h3>Receitas Hoje</h3>
            <p><?php echo $receitas_hoje; ?></p>
        </div>
    </div>

    <div class="filtros" style="margin-top: 20px; display: flex; gap: 10px; align-items: center;">
        <form method="GET" style="display: flex; gap: 10px; flex-grow: 1;">
            <input type="text" name="pesquisa" placeholder="Pesquisar paciente, medicamento ou médico..."
                value="<?php echo isset($_GET['pesquisa']) ? htmlspecialchars($_GET['pesquisa']) : ''; ?>" 
                class="input-pesquisa">
            <button type="submit" class="btn btn-filtrar">Pesquisar</button>
        </form>


        <!-- Botão Baixar Lista Completa em PDF -->
        <a href="exportar_receitas_pdf.php" class="btn" style="background: #E67E22; color: white; padding: 8px 16px; border-radius: 5px; text-decoration: none;">
            📄 Baixar Lista PDF
        </a>
    </div>

    <table class="tabela" style="margin-top: 20px;">
        <thead>
            <tr>
                <th>Data</th>
                <th>Paciente</th>
                <th>Telefone</th>
                <th>Medicamento</th>
                <th>Quantidade</th>
                <th>Médico</th>
                <th>Observações</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($receitas) > 0): ?>
                <?php foreach ($receitas as $r): ?>
                    <tr>
                        <td><?php echo date('d/m/Y', strtotime($r['data_receita'])); ?></td>
                        <td><?php echo htmlspecialchars($r['nome_paciente']); ?></td>
                        <td><?php echo htmlspecialchars($r['telefone_paciente']); ?></td>
                        <td><?php echo htmlspecialchars($r['medicamento']); ?></td>
                        <td><?php echo htmlspecialchars($r['quantidade']); ?></td>
                        <td><?php echo htmlspecialchars($r['medico_responsavel']); ?></td>
                        <td><?php echo htmlspecialchars($r['observacoes']); ?></td>
                        <td>
                            <!-- Botão Baixar PDF Individual -->
                            <a href="exportar_receita_pdf.php?id=<?php echo $r['id']; ?>" 
                               class="btn" 
                               style="background: #3498DB; color: white; padding: 6px 12px; border-radius: 5px; text-decoration: none;">
                                📥 PDF
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="8">Nenhuma receita encontrada.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</section>



<?php require_once 'includes/footer.php'; ?>
