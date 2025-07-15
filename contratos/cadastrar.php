<?php
require_once '../conexao.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nome = $_POST['nome'];
    $cliente = $_POST['cliente'];
    $data_inicio = $_POST['data_inicio'];
    $data_fim = $_POST['data_fim'];
    $status = $_POST['status'];

    $stmt = $conn->prepare("INSERT INTO contratos (nome, cliente, data_inicio, data_fim, status) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$nome, $cliente, $data_inicio, $data_fim, $status]);

    header("Location: listar.php");
    exit;
}
?>

<h2>Cadastrar Contrato</h2>
<form method="post">
    <input type="text" name="nome" placeholder="Nome do Contrato" required><br>
    <input type="text" name="cliente" placeholder="Cliente"><br>
    <input type="date" name="data_inicio" placeholder="Data Início"><br>
    <input type="date" name="data_fim" placeholder="Data Fim"><br>
    <select name="status">
        <option value="ativo">Ativo</option>
        <option value="encerrado">Encerrado</option>
        <option value="pendente">Pendente</option>
    </select><br>
    <button type="submit">Salvar</button>
</form>
