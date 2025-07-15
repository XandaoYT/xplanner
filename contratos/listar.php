<?php
session_start();
require_once "../includes/header.php";
require_once "../conexao.php";

if (!isset($_SESSION['admin'])) {
    header("Location: ../index.php");
    exit;
}

$stmt = $conn->query("SELECT * FROM contratos");
$contratos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <title>Listar Contratos</title>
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
            <a href="../usuarios/cadastrar.php">+ Novo Usuário</a>
            <a href="cadastrar.php">+ Novo Contrato</a>
            <a href="../atividades/cadastrar.php">+ Nova Atividade</a>
            <a href="../logout.php" class="sair">Sair</a>
        </nav>
    </aside>

    <main class="main-content">
        <h1>Contratos Cadastrados</h1>
        <table class="tabela-lista">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Cliente</th>
                    <th>Data Início</th>
                    <th>Data Fim</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($contratos as $contrato): ?>
                    <tr>
                        <td><?= $contrato['id_contrato'] ?></td>
                        <td><?= $contrato['cliente'] ?></td>
                        <td><?= $contrato['data_inicio'] ?></td>
                        <td><?= $contrato['data_fim'] ?></td>
                        <td><?= $contrato['status'] ?></td>
                    </tr>
                    <td>
                        <a href="editar.php?id=<?= $contrato['id_contrato'] ?>">✏️</a> |
                        <a href="excluir.php?id=<?= $contrato['id_contrato'] ?>" onclick="return confirm('Excluir contrato?')">🗑️</a>
                    </td>

                <?php endforeach; ?>
            </tbody>
        </table>
    </main>
</body>

</html>
<?php require_once "../includes/footer.php"; ?>