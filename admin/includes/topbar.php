<main class="conteudo">
    <header class="topbar">
        <!-- Botão de menu (visível apenas no mobile) -->
        <button id="menu-toggle" class="menu-toggle">☰</button>

        <div class="user-info" onclick="document.getElementById('submenu').classList.toggle('ativo')">
            <img src="uploads/<?php echo $imagem; ?>" alt="Foto do usuário" class="foto-perfil">
            <div>
                <strong><?php echo $nome; ?></strong><br>
                <small><?php echo $cargo; ?></small>
            </div>
        </div>

        <div id="submenu" class="submenu">
            <a href="meu_perfil.php">Meu Perfil</a>
            <?php if ($perfil == 1): ?>
                <a href="configuracoes_site.php">Configurações do Site</a>
            <?php endif; ?>
            <a href="includes/logout.php">Terminar Sessão</a>
        </div>
    </header>
