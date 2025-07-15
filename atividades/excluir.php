<?php
session_start();
require_once "../conexao.php";

if (!isset($_SESSION['admin'])) {
    header("Location: ../index.php");
    exit;
}

$id = $_GET['id'] ?? null;
if ($id) {
    $stmt = $conn->prepare("DELETE FROM atividades WHERE id_atividade = ?");
    $stmt->execute([$id]);
}

header("Location: listar.php");
exit;
