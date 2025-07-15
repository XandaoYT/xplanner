<?php
include("../conexao.php");
include("../includes/verificar-autenticacao.php");

$id = $_GET['id'];
$stmt = $conn->prepare("DELETE FROM atividades WHERE id = :id");
$stmt->execute([':id' => $id]);

header("Location: listar.php");
exit;
