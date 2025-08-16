<?php
    include('conexao.php');
    $query = $pdo->query("SELECT * FROM slides ORDER BY ordem ASC LIMIT 5");
    while ($slide = $query->fetch(PDO::FETCH_ASSOC)) {
        echo '<div class="slide">';
        echo '<img src="uploads/slides/' . $slide['imagem'] . '" alt="Slide">';
        echo '<div class="slide-texto">';
        echo '<h2>' . $slide['titulo'] . '</h2>';
        echo '<p>' . $slide['descricao'] . '</p>';
        echo '</div></div>';
    }
    ?>