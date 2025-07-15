<?php
session_start();
require_once "../includes/header.php";
require_once "../conexao.php";

if (!isset($_SESSION['admin'])) {
    header("Location: ../index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cliente = $_POST['cliente'];
    $data_inicio = $_POST['data_inicio'];
    $data_fim = $_POST['data_fim'];
    $status = $_POST['status'];

    $stmt = $conn->prepare("INSERT INTO contratos (cliente, data_inicio, data_fim, status) VALUES (?, ?, ?, ?)");
    $stmt->execute([$cliente, $data_inicio, $data_fim, $status]);

    header("Location: listar.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <title>Cadastrar Contrato</title>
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
      <a href="../usuarios/listar.php">Listar Usuários</a>
      <a href="listar.php">Listar Contratos</a>
      <a href="../atividades/cadastrar.php">+ Nova Atividade</a>
      <a href="../logout.php" class="sair">Sair</a>
    </nav>
  </aside>

  <main class="main-content">
    <h1>Cadastrar Contrato</h1>
    <form method="POST" class="form-cadastro">
      <label>Cliente:</label>
      <input type="text" name="cliente" required />
      <label>Data Início:</label>
      <input type="date" name="data_inicio" required />
      <label>Data Fim:</label>
      <input type="date" name="data_fim" required />
      <label>Status:</label>
      <select name="status" required>
        <option value="ativo">Ativo</option>
        <option value="vencido">Vencido</option>
        <option value="concluido">Concluído</option>
      </select>
      <button type="submit">Cadastrar</button>
    </form>
  </main>
</body>
</html>

<?php require_once "../includes/footer.php"; ?>
