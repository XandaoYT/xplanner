<?php
require_once "./conexao.php";
require_once "../includes/verificar-autenticacao.php";
require_once "../includes/header.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $cargo = $_POST['cargo'];

    $stmt = $conn->prepare("INSERT INTO usuarios (nome, email, cargo) VALUES (?, ?, ?)");
    $stmt->execute([$nome, $email, $cargo]);

    echo "<p style='color:green;'>Usuário cadastrado com sucesso!</p>";
}
?>

<h2>Cadastrar Membro da Equipe</h2>
<form method="post">
    <input type="text" name="nome" placeholder="Nome completo" required>
    <input type="email" name="email" placeholder="Email (informativo)" required>
    <input type="text" name="cargo" placeholder="Cargo ou função" required>
    <button type="submit">Salvar</button>
</form>

<?php include("../includes/footer.php"); ?>
