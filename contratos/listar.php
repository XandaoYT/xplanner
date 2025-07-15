<?php
require_once '../conexao.php';

$stmt = $conn->query("SELECT * FROM contratos");
$contratos = $stmt->fetchAll();
?>

<h2>Contratos</h2>
<a href="cadastrar.php">+ Novo Contrato</a>
<ul>
<?php foreach ($contratos as $c): ?>
    <li><?= $c['nome'] ?> (<?= $c['cliente'] ?>) - <?= $c['status'] ?></li>
<?php endforeach; ?>
</ul>
