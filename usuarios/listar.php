<?php
require_once '../conexao.php';
$stmt = $conn->query("SELECT * FROM usuarios");
$usuarios = $stmt->fetchAll();
?>
<h2>Usuários</h2>
<a href="cadastrar.php">+ Novo Usuário</a>
<ul>
<?php foreach ($usuarios as $u): ?>
    <li><?= $u['nome'] ?> - <?= $u['email'] ?></li>
<?php endforeach; ?>
</ul>
