<?php
session_start();
require_once "conexao.php";

// Verifica se está logado
if (!isset($_SESSION['admin'])) {
    header("Location: index.php");
    exit;
}

// Pega os dados
$usuarios = $conn->query("SELECT COUNT(*) FROM usuarios")->fetchColumn();
$contratos = $conn->query("SELECT COUNT(*) FROM contratos")->fetchColumn();
$atividades = $conn->query("SELECT COUNT(*) FROM atividades")->fetchColumn();
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <title>XPlanner - Dashboard</title>
  <link rel="stylesheet" href="css/dasboard.css">

</head>
<body>
  <!-- TOPO -->
  <header class="header">
    <div class="logo">XPlanner</div>
    <div class="profile">
      <img src="./img/foto.jpg" alt="Perfil" class="avatar">
    </div>
  </header>

  <!-- MENU LATERAL -->
  <aside class="sidebar">
    <div class="admin-info">
      <strong><?= $_SESSION['admin_email'] ?></strong><br>
      <small>Administrador</small>
    </div>
    <nav class="menu">
      <a href="usuarios/cadastrar.php">+ Novo Usuário</a>
      <a href="contratos/cadastrar.php">+ Novo Contrato</a>
      <a href="atividades/cadastrar.php">+ Nova Atividade</a>
      <a href="logout.php" class="sair">Sair</a>
    </nav>
  </aside>

  <!-- CONTEÚDO -->
  <main class="main-content">
    <h1>Bem-vindo ao Painel</h1>
    <div class="cards">
      <div class="card">
        <h3>Usuários</h3>
        <p><?= $usuarios ?></p>
      </div>
      <div class="card">
        <h3>Contratos</h3>
        <p><?= $contratos ?></p>
      </div>
      <div class="card">
        <h3>Atividades</h3>
        <p><?= $atividades ?></p>
      </div>
    </div>
  </main>
</body>
</html>
