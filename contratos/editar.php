<?php
session_start();
require_once "../includes/header.php";
require_once "../conexao.php";

if (!isset($_SESSION['admin'])) {
    header("Location: ../index.php");
    exit;
}

$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: listar.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cliente = $_POST['cliente'];
    $data_inicio = $_POST['data_inicio'];
    $data_fim = $_POST['data_fim'];
    $status = $_POST['status'];

    $stmt = $conn->prepare("UPDATE contratos SET cliente=?, data_inicio=?, data_fim=?, status=? WHERE id_contrato=?");
    $stmt->execute([$cliente, $data_inicio, $data_fim, $status, $id]);

    header("Location: listar.php");
    exit;
}

$stmt = $conn->prepare("SELECT * FROM contratos WHERE id_contrato = ?");
$stmt->execute([$id]);
$contrato = $stmt->fetch();
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Editar Contrato</title>
  <link rel="stylesheet" href="../css/dasboard.css">
</head>
<body>
<header class="header"><div class="logo">XPlanner</div></header>
<aside class="sidebar">
  <div class="admin-info"><?= $_SESSION['admin_email'] ?><br><small>Administrador</small></div>
  <nav class="menu">
    <a href="../dashboard.php">🏠 Dashboard</a>
    <a href="listar.php">← Voltar</a>
  </nav>
</aside>
<main class="main-content">
  <h1>Editar Contrato</h1>
  <form method="POST" class="form-cadastro">
    <label>Cliente:</label>
    <input type="text" name="cliente" value="<?= $contrato['cliente'] ?>" required>
    <label>Data Início:</label>
    <input type="date" name="data_inicio" value="<?= $contrato['data_inicio'] ?>" required>
    <label>Data Fim:</label>
    <input type="date" name="data_fim" value="<?= $contrato['data_fim'] ?>" required>
    <label>Status:</label>
    <select name="status" required>
      <option value="ativo" <?= $contrato['status'] === 'ativo' ? 'selected' : '' ?>>Ativo</option>
      <option value="vencido" <?= $contrato['status'] === 'vencido' ? 'selected' : '' ?>>Vencido</option>
      <option value="concluido" <?= $contrato['status'] === 'concluido' ? 'selected' : '' ?>>Concluído</option>
    </select>
    <button type="submit">Atualizar</button>
  </form>
</main>
</body>
</html>

<?php require_once "../includes/footer.php"; ?>
