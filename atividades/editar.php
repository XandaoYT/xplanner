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

$usuarios = $conn->query("SELECT id_usuario, nome FROM usuarios")->fetchAll();
$contratos = $conn->query("SELECT id_contrato, cliente FROM contratos")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = $_POST['titulo'];
    $descricao = $_POST['descricao'];
    $usuario_id = $_POST['usuario_id'];
    $contrato_id = $_POST['contrato_id'];
    $status = $_POST['status'];
    $data_inicio = $_POST['data_inicio'];
    $data_fim = $_POST['data_fim'];

    $stmt = $conn->prepare("UPDATE atividades SET titulo=?, descricao=?, usuario_id=?, contrato_id=?, status=?, data_inicio=?, data_fim=? WHERE id_atividade=?");
    $stmt->execute([$titulo, $descricao, $usuario_id, $contrato_id, $status, $data_inicio, $data_fim, $id]);

    header("Location: listar.php");
    exit;
}

$stmt = $conn->prepare("SELECT * FROM atividades WHERE id_atividade = ?");
$stmt->execute([$id]);
$atividade = $stmt->fetch();
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Editar Atividade</title>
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
  <h1>Editar Atividade</h1>
  <form method="POST" class="form-cadastro">
    <label>Título:</label>
    <input type="text" name="titulo" value="<?= $atividade['titulo'] ?>" required>
    <label>Descrição:</label>
    <textarea name="descricao"><?= $atividade['descricao'] ?></textarea>
    <label>Usuário:</label>
    <select name="usuario_id" required>
      <?php foreach ($usuarios as $user): ?>
        <option value="<?= $user['id_usuario'] ?>" <?= $atividade['usuario_id'] == $user['id_usuario'] ? 'selected' : '' ?>><?= $user['nome'] ?></option>
      <?php endforeach; ?>
    </select>
    <label>Contrato:</label>
    <select name="contrato_id" required>
      <?php foreach ($contratos as $contrato): ?>
        <option value="<?= $contrato['id_contrato'] ?>" <?= $atividade['contrato_id'] == $contrato['id_contrato'] ? 'selected' : '' ?>><?= $contrato['cliente'] ?></option>
      <?php endforeach; ?>
    </select>
    <label>Status:</label>
    <select name="status">
      <option value="pendente" <?= $atividade['status'] === 'pendente' ? 'selected' : '' ?>>Pendente</option>
      <option value="em andamento" <?= $atividade['status'] === 'em andamento' ? 'selected' : '' ?>>Em andamento</option>
      <option value="concluida" <?= $atividade['status'] === 'concluida' ? 'selected' : '' ?>>Concluída</option>
    </select>
    <label>Data Início:</label>
    <input type="date" name="data_inicio" value="<?= $atividade['data_inicio'] ?>" required>
    <label>Data Fim:</label>
    <input type="date" name="data_fim" value="<?= $atividade['data_fim'] ?>" required>
    <button type="submit">Atualizar</button>
  </form>
</main>
</body>
</html>

<?php require_once "../includes/footer.php"; ?>
