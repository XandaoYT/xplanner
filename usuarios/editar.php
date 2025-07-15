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
    $nome = $_POST['nome'];
    $email = $_POST['email'];

    $stmt = $conn->prepare("UPDATE usuarios SET nome = ?, email = ? WHERE id_usuario = ?");
    $stmt->execute([$nome, $email, $id]);

    header("Location: listar.php");
    exit;
}

$stmt = $conn->prepare("SELECT * FROM usuarios WHERE id_usuario = ?");
$stmt->execute([$id]);
$usuario = $stmt->fetch();
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Editar Usuário</title>
  <link rel="stylesheet" href="../css/dasboard.css">
</head>
<body>
  <header class="header">
    <div class="logo">XPlanner</div>
    <div class="profile">
      <img src="../img/foto.jpg" class="avatar" alt="Perfil" />
    </div>
  </header>

  <aside class="sidebar">
    <div class="admin-info"><?= $_SESSION['admin_email'] ?><br><small>Administrador</small></div>
    <nav class="menu">
      <a href="../dashboard.php">🏠 Dashboard</a>
      <a href="listar.php">← Voltar</a>
    </nav>
  </aside>

  <main class="main-content">
    <h1>Editar Usuário</h1>
    <form method="POST" class="form-cadastro">
      <label>Nome:</label>
      <input type="text" name="nome" value="<?= $usuario['nome'] ?>" required>
      <label>Email:</label>
      <input type="email" name="email" value="<?= $usuario['email'] ?>" required>
      <button type="submit">Atualizar</button>
    </form>
  </main>
</body>
</html>

<?php require_once "../includes/footer.php"; ?>
