<?php
session_start();
include 'php/conexao.php'; // já retorna $pdo

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $senha = md5(trim($_POST['senha'])); // Ideal seria password_hash no futuro

    $sql = "SELECT u.id, u.nome, u.email, u.perfil_id, u.imagem, u.status, 
                   p.nome AS perfil_nome
            FROM utilizadores u
            JOIN perfis_acesso p ON u.perfil_id = p.id
            WHERE u.email = :email AND u.senha = :senha";

    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':email', $email, PDO::PARAM_STR);
    $stmt->bindParam(':senha', $senha, PDO::PARAM_STR);
    $stmt->execute();

    if ($stmt->rowCount() > 0) {
        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

        // Verificar se está bloqueado
        if ($usuario['status'] === 'bloqueado') {
            $erro = "A sua conta está bloqueada. Contacte o administrador.";
        } else {
            // Armazenar dados na sessão
            $_SESSION['usuario_id'] = $usuario['id'];
            $_SESSION['usuario_nome'] = $usuario['nome'];
            $_SESSION['usuario_email'] = $usuario['email'];
            $_SESSION['usuario_perfil'] = $usuario['perfil_id']; // 1 = Admin, 2 = Funcionário, 3 = Cliente
            $_SESSION['usuario_perfil_nome'] = $usuario['perfil_nome'];
            $_SESSION['usuario_imagem'] = $usuario['imagem'];

            // Redirecionar
            if ($usuario['perfil_id'] == 1 || $usuario['perfil_id'] == 2) {
                // Admin ou Funcionário → Dashboard único
                header("Location: admin/dashboard.php");
            } else {
                // Cliente → Site simples
                header("Location: cliente/dashboard.php");
            }
            exit;
        }
    } else {
        $erro = "Email ou senha inválidos.";
    }
}
?>


<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Login - Luz da Esperança</title>
    <link rel="stylesheet" href="css/login.css">
</head>
<body>
   <div class="login-container">
    <div class="logo">
        <img src="uploads/logo.png" alt="Luz da Esperança">
    </div>
    <h2>Área de Login</h2>
    <form action="login.php" method="POST">
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" required placeholder="Digite seu email">
        </div>
        <div class="form-group">
            <label>Senha</label>
            <input type="password" name="senha" required placeholder="Digite sua senha">
        </div>
        <button type="submit" class="btn-login">Entrar</button>
    </form>
    <div class="login-links">
        <a href="recuperar_senha.php">Esqueceu a senha?</a>
    </div>
</div>

</body>
</html>
