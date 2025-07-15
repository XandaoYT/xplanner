<?php
session_start();
require_once "../includes/header.php";
require_once "../conexao.php";

if (!isset($_SESSION['admin'])) {
    header("Location: ../index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome'];
    $email = $_POST['email'];

    $stmt = $conn->prepare("INSERT INTO usuarios (nome, email) VALUES (?, ?)");
    $stmt->execute([$nome, $email]);

    header("Location: listar.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <title>Cadastrar Usuário</title>
  <link rel="stylesheet" href="../css/dasboard.css" />
</head>
<body>
  <header class="header">
    <div class="logo">XPlanner</div>
    <div class="profile">
      <img src="../img/foto.jpg" class="avatar" alt="Perfil" />
    </div>
  </header>

  <aside class="sidebar">
    <div class="admin-info">
      <strong><?= $_SESSION['admin_email'] ?></strong><br />
      <small>Administrador</small>
    </div>
    <nav class="menu">
      <a href="../dashboard.php">🏠 Dashboard</a>
      <a href="listar.php">Listar Usuários</a>
      <a href="../contratos/cadastrar.php">+ Novo Contrato</a>
      <a href="../atividades/cadastrar.php">+ Nova Atividade</a>
      <a href="../logout.php" class="sair">Sair</a>
    </nav>
  </aside>

  <main class="main-content">
    <h1>Cadastrar Usuário</h1>
    <form method="POST" class="form-cadastro">
      <label>Nome:</label>
      <input type="text" name="nome" required />
      <label>Email:</label>
      <input type="email" name="email" required />
      <button type="submit">Cadastrar</button>
    </form>
  </main>
</body>
</html>

<?php require_once "../includes/footer.php"; ?>
