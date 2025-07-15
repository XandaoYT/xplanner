<?php
session_start();
require_once "conexao.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = $_POST['email'];
    $senha = $_POST['senha'];

    $stmt = $conn->prepare("SELECT * FROM admins WHERE email = ?");
    $stmt->execute([$email]);
    $admin = $stmt->fetch();

    if ($admin && password_verify($senha, $admin['senha'])) {
        $_SESSION['admin'] = true;
        $_SESSION['admin_email'] = $admin['email'];
        header("Location: dashboard.php");
        exit;
    } else {
        $erro = "Email ou senha inválidos.";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Login Admin</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="centered-page">
    <form method="post">
        <h2>Login Administrador</h2>
        <?php if (isset($erro)) echo "<p class='alert-error'>$erro</p>"; ?>
        <input type="email" name="email" required placeholder="Email"><br>
        <input type="password" name="senha" required placeholder="Senha"><br>
        <button type="submit">Entrar</button>
        <p><a href="cadastro.admin.php">Cadastrar novo administrador</a></p>
    </form>
</div>
</body>
</html>
