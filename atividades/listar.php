<?php
require_once '../conexao.php';

$sql = "SELECT a.*, u.nome AS usuario, c.nome AS contrato
        FROM atividades a
        JOIN usuarios u ON a.usuario_id = u.id_usuario
        JOIN contratos c ON a.contrato_id = c.id_contrato";
$stmt = $conn->query($sql);
$atividades = $stmt->fetchAll();
?>

<h2>Atividades</h2>
<a href="cadastrar.php">+ Nova Atividade</a>
<ul>
<?php foreach ($atividades as $a): ?>
    <li>
        <strong><?= $a['titulo'] ?></strong><br>
        Contrato: <?= $a['contrato'] ?> | Responsável: <?= $a['usuario'] ?><br>
        Status: <?= $a['status'] ?>
    </li>
<?php endforeach; ?>
</ul>
