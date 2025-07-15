<?php
include("../conexao.php");
include("../includes/verificar-autenticacao.php");
include("../includes/header.php");

$id = $_GET['id'];
$stmt = $conn->prepare("SELECT * FROM atividades WHERE id = :id");
$stmt->execute([":id" => $id]);
$atv = $stmt->fetch(PDO::FETCH_ASSOC);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Pega os dados anteriores
    $arquivo_nome = $atividade['arquivo'];

    if (!empty($_FILES['arquivo']['name'])) {
        $permitidos = ['pdf', 'doc', 'docx', 'jpg', 'jpeg', 'png'];
        $ext = strtolower(pathinfo($_FILES['arquivo']['name'], PATHINFO_EXTENSION));

        if (in_array($ext, $permitidos)) {
            $arquivo_nome = uniqid() . '.' . $ext;
            move_uploaded_file($_FILES['arquivo']['tmp_name'], "uploads/$arquivo_nome");
        } else {
            echo "<p style='color:red;'>Tipo de arquivo não permitido.</p>";
        }
    }

    // Atualiza os dados no banco
    $stmt = $conn->prepare("UPDATE atividades SET 
        id_contrato = :id_contrato,
        id_usuario = :id_usuario,
        descricao = :descricao,
        data_inicio = :data_inicio,
        data_fim = :data_fim,
        horas_planejadas = :horas_planejadas,
        horas_produzidas = :horas_produzidas,
        arquivo = :arquivo
        WHERE id = :id");

    $stmt->execute([
        ":id_contrato" => $_POST['id_contrato'],
        ":id_usuario" => $_POST['id_usuario'],
        ":descricao" => $_POST['descricao'],
        ":data_inicio" => $_POST['data_inicio'],
        ":data_fim" => $_POST['data_fim'],
        ":horas_planejadas" => $_POST['horas_planejadas'],
        ":horas_produzidas" => $_POST['horas_produzidas'],
        ":arquivo" => $arquivo_nome,
        ":id" => $_GET['id']
    ]);

    header("Location: listar.php");
}

?>

<h2>Editar Atividade</h2>
<form method="POST" enctype="multipart/form-data">
    <input type="number" name="id_contrato" value="<?= $atv['id_contrato'] ?>" required>
    <input type="number" name="id_usuario" value="<?= $atv['id_usuario'] ?>" required>
    <textarea name="descricao" required><?= $atv['descricao'] ?></textarea>
    <input type="date" name="data_inicio" value="<?= $atv['data_inicio'] ?>" required>
    <input type="date" name="data_fim" value="<?= $atv['data_fim'] ?>" required>
    <input type="number" name="horas_planejadas" value="<?= $atv['horas_planejadas'] ?>" required>
    <input type="number" name="horas_produzidas" value="<?= $atv['horas_produzidas'] ?>" required>
    <input type="file" name="arquivo">
    <button type="submit">Atualizar</button>
</form>

<?php include("../includes/footer.php"); ?>
