<aside class="sidebar">
    <div class="logo-area">
        <img src="imagens/logo.png" alt="Logo" class="logo">
        <div id="relogio"></div>
    </div>
    <ul class="menu">
        <li><a href="dashboard.php">🏠 Início</a></li>

        <?php if ($perfil == 1): ?>
            <li><a href="gestao_utilizadores.php">👤 Gestão de Utilizadores</a></li>
            <li><a href="relatorios.php">📊 Relatórios Gerais</a></li>
            <li><a href="configuracoes_site.php">⚙️ Configurações do Site</a></li>
        <?php endif; ?>

        <?php if ($perfil == 2 || $perfil == 1): ?>
            <li class="submenu">
                <a href="#">💰 Vendas ▾</a>
                <ul>
                    <li><a href="vendas.php">📋 Lista de Vendas</a></li>
                    <li><a href="relatorio_vendas.php">📈 Relatório de Vendas</a></li>
                    <li><a href="encomendas.php">📦 Encomendas</a></li>
                </ul>
            </li>

            <li class="submenu">
                <a href="#">💊 Produtos & Estoque ▾</a>
                <ul>
                    <li><a href="produtos.php">💊 Lista de Produtos</a></li>
                    <li><a href="estoque.php">📦 Controle de Estoque</a></li>
                    <li><a href="categorias_produtos.php">🗂 Categorias</a></li>
                </ul>
            </li>

            <li><a href="consultas.php">🩺 Consultas</a></li>
            <li><a href="receitas.php">📜 Receitas Médicas</a></li>
            <li><a href="fornecedores.php">🚚 Fornecedores</a></li>
        <?php endif; ?>
    </ul>
</aside>
