<?php
session_start();
// Verifica se o usuário já está logado
if (isset($_SESSION['admin']) && $_SESSION['admin'] === true) {
    header("Location: dashboard.php");
    exit;
}
require_once "conexao.php";

$stmt = $conn->query("SELECT COUNT(*) FROM admins");
$qtd_admins = $stmt->fetchColumn();

if ($qtd_admins > 0) {
    die("Admin já cadastrado. Remova o arquivo para evitar novos cadastros.");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = $_POST['email'];
    $senha = $_POST['senha'];
    $senha2 = $_POST['senha2'];

    if ($senha !== $senha2) {
        $erro = "As senhas não conferem.";
    } else {
        $hash = password_hash($senha, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO admins (email, senha) VALUES (?, ?)");
        if ($stmt->execute([$email, $hash])) {
            // Redireciona para login após cadastro com sucesso
            header("Location: index.php");
            exit;
        } else {
            $erro = "Erro ao cadastrar.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head><title>Cadastrar Admin</title></head>
<body>
    <h2>Cadastrar Administrador</h2>
    <?php if (isset($erro) && $erro) echo "<p style='color:red;'>$erro</p>"; ?>
    <form method="post">
        <input type="email" name="email" required placeholder="Email do Admin"><br>
        <input type="password" name="senha" required placeholder="Senha"><br>
        <input type="password" name="senha2" required placeholder="Confirme a senha"><br>
        <button type="submit">Cadastrar</button>
        <p><a href="index.php">Voltar ao login</a></p>
    </form>
</body>
</html>
