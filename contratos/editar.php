<?php
include("./conexao.php");
include("../includes/verificar-autenticacao.php");
include("../includes/header.php");

$id = $_GET["id"];
$stmt = $conn->prepare("SELECT * FROM contratos WHERE id = :id");
$stmt->execute([":id" => $id]);
$contrato = $stmt->fetch(PDO::FETCH_ASSOC);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $stmt = $conn->prepare("UPDATE contratos SET nome = :nome, cliente = :cliente, data_inicio = :data_inicio, data_fim = :data_fim WHERE id = :id");
    $stmt->execute([
        ":nome" => $_POST["nome"],
        ":cliente" => $_POST["cliente"],
        ":data_inicio" => $_POST["data_inicio"],
        ":data_fim" => $_POST["data_fim"],
        ":id" => $id
    ]);
    header("Location: listar.php");
}
?>

<h2>Editar Contrato</h2>
<form method="POST">
    <input type="text" name="nome" value="<?= $contrato['nome'] ?>" required>
    <input type="text" name="cliente" value="<?= $contrato['cliente'] ?>" required>
    <input type="date" name="data_inicio" value="<?= $contrato['data_inicio'] ?>" required>
    <input type="date" name="data_fim" value="<?= $contrato['data_fim'] ?>" required>
    <button type="submit">Salvar Alterações</button>
</form>

<?php include("../includes/footer.php"); ?>
