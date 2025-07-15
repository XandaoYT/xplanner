<?php
session_start();
require_once "../includes/header.php";
require_once "../conexao.php";

if (!isset($_SESSION['admin'])) {
    header("Location: ../index.php");
    exit;
}

$stmt = $conn->query("
    SELECT a.*, u.nome AS usuario_nome, c.cliente AS contrato_cliente
    FROM atividades a
    JOIN usuarios u ON a.usuario_id = u.id_usuario
    JOIN contratos c ON a.contrato_id = c.id_contrato
");
$atividades = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <title>Listar Atividades</title>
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
            <a href="../contratos/cadastrar.php">+ Novo Contrato</a>
            <a href="cadastrar.php">+ Nova Atividade</a>
            <a href="../logout.php" class="sair">Sair</a>
        </nav>
    </aside>

    <main class="main-content">
        <h1>Atividades Cadastradas</h1>
        <table class="tabela-lista">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Título</th>
                    <th>Descrição</th>
                    <th>Usuário</th>
                    <th>Contrato</th>
                    <th>Status</th>
                    <th>Início</th>
                    <th>Fim</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($atividades as $ativ): ?>
                    <tr>
                        <td><?= $ativ['id_atividade'] ?></td>
                        <td><?= $ativ['titulo'] ?></td>
                        <td><?= $ativ['descricao'] ?></td>
                        <td><?= $ativ['usuario_nome'] ?></td>
                        <td><?= $ativ['contrato_cliente'] ?></td>
                        <td><?= $ativ['status'] ?></td>
                        <td><?= $ativ['data_inicio'] ?></td>
                        <td><?= $ativ['data_fim'] ?></td>
                    </tr>
                    <td>
                        <a href="editar.php?id=<?= $ativ['id_atividade'] ?>">✏️</a> |
                        <a href="excluir.php?id=<?= $ativ['id_atividade'] ?>" onclick="return confirm('Excluir atividade?')">🗑️</a>
                    </td>

                <?php endforeach; ?>
            </tbody>
        </table>
    </main>
</body>

</html>

<?php require_once "../includes/footer.php"; ?>