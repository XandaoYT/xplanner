<?php
include("./conexao.php");
include("../includes/verificar-autenticacao.php");
include("../includes/header.php");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $stmt = $conn->prepare("INSERT INTO contratos (nome, cliente, data_inicio, data_fim) VALUES (:nome, :cliente, :data_inicio, :data_fim)");
    $stmt->execute([
        ":nome" => $_POST["nome"],
        ":cliente" => $_POST["cliente"],
        ":data_inicio" => $_POST["data_inicio"],
        ":data_fim" => $_POST["data_fim"]
    ]);
    header("Location: listar.php");
}
?>

<h2>Cadastrar Contrato</h2>
<form method="POST">
    <input type="text" name="nome" placeholder="Nome do Contrato" required>
    <input type="text" name="cliente" placeholder="Cliente" required>
    <input type="date" name="data_inicio" required>
    <input type="date" name="data_fim" required>
    <button type="submit">Salvar</button>
</form>

<?php include("../includes/footer.php"); ?>
