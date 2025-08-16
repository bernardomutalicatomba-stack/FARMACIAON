<?php
$titulo_pagina = "Relatórios Gerais - Luz da Esperança";
require_once 'includes/header.php';
require_once 'includes/sidebar.php';
require_once 'includes/topbar.php';
require_once 'includes/conexao.php'; // conexão PDO

// Verifica se o usuário é administrador
if ($perfil != 1) {
    echo "<section class='painel'><h2>Acesso Negado</h2><p>Você não tem permissão para acessar esta página.</p></section>";
    require_once 'includes/footer.php';
    exit;
}

// ===== CONSULTAS DINÂMICAS =====

// Vendas hoje
$sql_vendas_hoje = $pdo->prepare("SELECT SUM(total) as total FROM vendas WHERE DATE(data_venda) = CURDATE()");
$sql_vendas_hoje->execute();
$vendas_hoje = $sql_vendas_hoje->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;

// Vendas no mês
$sql_vendas_mes = $pdo->prepare("SELECT SUM(total) as total FROM vendas WHERE MONTH(data_venda) = MONTH(CURDATE()) AND YEAR(data_venda) = YEAR(CURDATE())");
$sql_vendas_mes->execute();
$vendas_mes = $sql_vendas_mes->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;

// Clientes cadastrados
$sql_clientes = $pdo->query("SELECT COUNT(*) as total FROM clientes");
$clientes_total = $sql_clientes->fetch(PDO::FETCH_ASSOC)['total'];

// Produtos no estoque
$sql_produtos = $pdo->query("SELECT SUM(quantidade) as total FROM estoque");
$produtos_total = $sql_produtos->fetch(PDO::FETCH_ASSOC)['total'];

// Monta o array
$estatisticas = [
    "Vendas Hoje" => number_format($vendas_hoje, 2, ',', '.') . " KZ",
    "Vendas no Mês" => number_format($vendas_mes, 2, ',', '.') . " KZ",
    "Clientes Cadastrados" => $clientes_total,
    "Produtos no Estoque" => $produtos_total
];

// ===== RELATÓRIOS GERAIS =====
$sql_relatorios = $pdo->query("
    SELECT DATE_FORMAT(data_venda, '%Y-%m-%d') as data, 
           CONCAT('Venda #', id) as descricao, 
           CONCAT(FORMAT(total, 2), ' KZ') as valor, 
           metodo_pagamento
    FROM vendas
    ORDER BY data_venda DESC
    LIMIT 50
");
$relatorios = $sql_relatorios->fetchAll(PDO::FETCH_ASSOC);
?>

<section class="painel relatorios">
    <div class="header-relatorios">
        <h2>📊 Relatórios Gerais</h2>
        <div class="filtros">
            <input type="text" placeholder="🔍 Pesquisar..." class="input-pesquisa" id="pesquisa">
            <select id="filtroPeriodo">
                <option value="">Todos os períodos</option>
                <option value="hoje">Hoje</option>
                <option value="mes">Este mês</option>
                <option value="ano">Este ano</option>
            </select>
            <button class="btn btn-filtrar" id="btnFiltrar">Filtrar</button>
        </div>
    </div>

    <!-- Cards de Estatísticas -->
    <div class="cards-estatisticas">
        <?php foreach ($estatisticas as $titulo => $valor): ?>
            <div class="card">
                <h3><?php echo $titulo; ?></h3>
                <p><?php echo $valor; ?></p>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Tabela de Relatórios -->
    <div class="tabela-container">
        <table class="tabela">
            <thead>
                <tr>
                    <th>Data</th>
                    <th>Descrição</th>
                    <th>Valor</th>
                    <th>Forma de Pagamento</th>
                </tr>
            </thead>
            <tbody id="tabelaRelatorios">
                <?php if (count($relatorios) > 0): ?>
                    <?php foreach ($relatorios as $r): ?>
                        <tr>
                            <td><?php echo $r['data']; ?></td>
                            <td><?php echo $r['descricao']; ?></td>
                            <td><?php echo $r['valor']; ?></td>
                            <td><?php echo $r['metodo_pagamento']; ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4">Nenhum dado encontrado.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

<script>
    // Função de Pesquisa em tempo real
    document.getElementById('pesquisa').addEventListener('keyup', function() {
        let termo = this.value.toLowerCase();
        let linhas = document.querySelectorAll('#tabelaRelatorios tr');

        linhas.forEach(linha => {
            let texto = linha.textContent.toLowerCase();
            linha.style.display = texto.includes(termo) ? '' : 'none';
        });
    });

    // Filtro por período (exemplo básico, adaptável ao backend)
    document.getElementById('btnFiltrar').addEventListener('click', function() {
        let periodo = document.getElementById('filtroPeriodo').value;
        window.location.href = "relatorios.php?periodo=" + periodo;
    });
</script>


<?php require_once 'includes/footer.php'; ?>
