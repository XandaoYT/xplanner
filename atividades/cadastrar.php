<?php
session_start();
require_once "../includes/header.php";
require_once "../conexao.php";

if (!isset($_SESSION['admin'])) {
    header("Location: ../index.php");
    exit;
}

// Para popular selects
$usuarios = $conn->query("SELECT id_usuario, nome FROM usuarios")->fetchAll(PDO::FETCH_ASSOC);
$contratos = $conn->query("SELECT id_contrato, cliente FROM contratos")->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $contrato_id = $_POST['contrato_id'];
    $usuario_id = $_POST['usuario_id'];
    $titulo = $_POST['titulo'];
    $descricao = $_POST['descricao'];
    $status = $_POST['status'];
    $data_inicio = $_POST['data_inicio'];
    $data_fim = $_POST['data_fim'];

    $stmt = $conn->prepare("INSERT INTO atividades (contrato_id, usuario_id, titulo, descricao, status, data_inicio, data_fim) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$contrato_id, $usuario_id, $titulo, $descricao, $status, $data_inicio, $data_fim]);

    header("Location: listar.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <title>Cadastrar Atividade</title>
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
      <a href="../usuarios/cadastrar.php">+ Novo Usuário</a>
      <a href="../contratos/cadastrar.php">+ Novo Contrato</a>
      <a href="listar.php">Listar Atividades</a>
      <a href="../logout.php" class="sair">Sair</a>
    </nav>
  </aside>

  <main class="main-content">
    <h1>Cadastrar Atividade</h1>
    <form method="POST" class="form-cadastro">
      <label>Contrato:</label>
      <select name="contrato_id" required>
        <option value="">Selecione</option>
        <?php foreach ($contratos as $contrato): ?>
          <option value="<?= $contrato['id_contrato'] ?>"><?= $contrato['cliente'] ?></option>
        <?php endforeach; ?>
      </select>

      <label>Usuário:</label>
      <select name="usuario_id" required>
        <option value="">Selecione</option>
        <?php foreach ($usuarios as $user): ?>
          <option value="<?= $user['id_usuario'] ?>"><?= $user['nome'] ?></option>
        <?php endforeach; ?>
      </select>

      <label>Título:</label>
      <input type="text" name="titulo" required />

      <label>Descrição:</label>
      <textarea name="descricao" rows="4"></textarea>

      <label>Status:</label>
      <select name="status" required>
        <option value="pendente">Pendente</option>
        <option value="em andamento">Em andamento</option>
        <option value="concluida">Concluída</option>
      </select>

      <label>Data Início:</label>
      <input type="date" name="data_inicio" required />

      <label>Data Fim:</label>
      <input type="date" name="data_fim" required />

      <button type="submit">Cadastrar</button>
    </form>
  </main>
</body>
</html>

<?php require_once "../includes/footer.php"; ?>
