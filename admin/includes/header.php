<?php
session_start();
require_once __DIR__ . '/conexao.php';

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

$perfil = $_SESSION['usuario_perfil']; // 1 = Admin, 2 = Funcionário
$nome = $_SESSION['usuario_nome'];
$cargo = $_SESSION['usuario_perfil_nome'];
$imagem = !empty($_SESSION['usuario_imagem']) ? $_SESSION['usuario_imagem'] : 'default.png';
?>
<?php if (isset($_SESSION['erro_login'])): ?>
    <div style="color:red; margin-bottom:10px;">
        <?php 
            echo $_SESSION['erro_login']; 
            unset($_SESSION['erro_login']); 
        ?>
    </div>
<?php endif; ?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($titulo_pagina) ? $titulo_pagina : "Sistema"; ?></title>
    <link rel="stylesheet" href="css/dashboard.css">
    <script>
        function atualizarRelogio() {
            const agora = new Date();
            document.getElementById('relogio').innerHTML =
                agora.toLocaleTimeString('pt-PT', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
        }
        setInterval(atualizarRelogio, 1000);
    </script>
</head>
<body onload="atualizarRelogio()">
