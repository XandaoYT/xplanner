<?php
require_once 'includes/verificar-autenticacao.php';
require_once 'includes/header.php';
?>

<main>
    <h2>Bem-vindo ao XPlanner</h2>
    <p>Painel administrativo do sistema de planejamento.</p>
</main>

<?php require_once 'includes/footer.php'; ?>


<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>XPlanner - Dashboard</title>
    <link rel="stylesheet" href="./css/style.css">
</head>
<body>
    <main style="padding: 2rem;">
        <h2>👋 Bem-vindo, <?php echo $_SESSION['admin_email']; ?>!</h2>

        <section class="dashboard-cards">
            <div class="card">
                <h3>👥 Usuários</h3>
                <p><?php echo $total_usuarios; ?></p>
            </div>
            <div class="card">
                <h3>📄 Contratos</h3>
                <p><?php echo $total_contratos; ?></p>
            </div>
            <div class="card">
                <h3>✅ Atividades</h3>
                <p><?php echo $total_atividades; ?></p>
            </div>
        </section>

        <section style="margin-top: 2rem;">
            <h3>Acesso rápido</h3>
            <a href="atividades/cadastrar.php" class="btn">➕ Nova Atividade</a>
            <a href="atividades/listar.php" class="btn">📋 Ver Atividades</a>
        </section>
    </main>
</body>
</html>
