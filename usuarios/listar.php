<?php
session_start();
require_once "../includes/header.php";
require_once "../conexao.php";

if (!isset($_SESSION['admin'])) {
    header("Location: ../index.php");
    exit;
}

$stmt = $conn->query("SELECT * FROM usuarios");
$usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <title>Listar Usuários</title>
  <link rel="stylesheet" href="../css/dasboard.css">
</head>
<body>
  <header class="header">
    <div class="logo">XPlanner</div>
    <div class="profile">
      <img src="../img/foto.jpg" class="avatar" alt="Perfil">
    </div>
  </header>

  <aside class="sidebar">
    <div class="admin-info">
      <strong><?= $_SESSION['admin_email'] ?></strong><br>
      <small>Administrador</small>
    </div>
    <nav class="menu">
      <a href="../dashboard.php">🏠 Dashboard</a>
      <a href="cadastrar.php">+ Novo Usuário</a>
      <a href="../contratos/cadastrar.php">+ Novo Contrato</a>
      <a href="../atividades/cadastrar.php">+ Nova Atividade</a>
      <a href="../logout.php" class="sair">Sair</a>
    </nav>
  </aside>

  <main class="main-content">
    <h1>Usuários Cadastrados</h1>
    <table class="tabela-lista">
      <thead>
        <tr>
          <th>ID</th>
          <th>Nome</th>
          <th>Email</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($usuarios as $user): ?>
        <tr>
          <td><?= $user['id_usuario'] ?></td>
          <td><?= $user['nome'] ?></td>
          <td><?= $user['email'] ?></td>
        </tr>
        <td>
  <a href="editar.php?id=<?= $user['id_usuario'] ?>">✏️</a> |
  <a href="excluir.php?id=<?= $user['id_usuario'] ?>" onclick="return confirm('Tem certeza que deseja excluir?')">🗑️</a>
</td>

        <?php endforeach; ?>
      </tbody>
    </table>
  </main>
</body>
</html>

<?php require_once "../includes/footer.php"; ?>
