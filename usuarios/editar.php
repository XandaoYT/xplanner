<?php include("./conexao.php"); ?>
<?php include("../includes/verificar-autenticacao.php"); ?>
<?php include("../includes/header.php");

$id = $_GET['id'];
$stmt = $conn->prepare("SELECT * FROM usuarios WHERE id = :id");
$stmt->execute([':id' => $id]);
$usuario = $stmt->fetch(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sql = "UPDATE usuarios SET nome = :nome, cargo = :cargo, email = :email WHERE id = :id";
    $stmt = $conn->prepare($sql);
    $stmt->execute([
        ':nome' => $_POST['nome'],
        ':cargo' => $_POST['cargo'],
        ':email' => $_POST['email'],
        ':id' => $id
    ]);
    header("Location: listar.php");
}
?>

<h2>Editar Usuário</h2>
<form method="POST">
    <input type="text" name="nome" value="<?= $usuario['nome'] ?>" required>
    <input type="text" name="cargo" value="<?= $usuario['cargo'] ?>" required>
    <input type="email" name="email" value="<?= $usuario['email'] ?>" required>
    <button type="submit">Salvar Alterações</button>
</form>

<?php include("../includes/footer.php"); ?>
