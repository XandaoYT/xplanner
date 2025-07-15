<?php
include("../conexao.php");
include("../includes/verificar-autenticacao.php");
include("../includes/header.php");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $arquivo_nome = null;

    // Adiciona aqui o upload:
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

    // Inserir os dados no banco junto com o nome do arquivo
    $stmt = $conn->prepare("INSERT INTO atividades 
        (id_contrato, id_usuario, descricao, data_inicio, data_fim, horas_planejadas, horas_produzidas, arquivo)
        VALUES (:id_contrato, :id_usuario, :descricao, :data_inicio, :data_fim, :horas_planejadas, :horas_produzidas, :arquivo)");
    
    $stmt->execute([
        ":id_contrato" => $_POST['id_contrato'],
        ":id_usuario" => $_POST['id_usuario'],
        ":descricao" => $_POST['descricao'],
        ":data_inicio" => $_POST['data_inicio'],
        ":data_fim" => $_POST['data_fim'],
        ":horas_planejadas" => $_POST['horas_planejadas'],
        ":horas_produzidas" => $_POST['horas_produzidas'],
        ":arquivo" => $arquivo_nome
    ]);

    header("Location: listar.php");
}

?>

<h2>Cadastrar Atividade</h2>
<form method="POST" enctype="multipart/form-data">
    <input type="number" name="id_contrato" placeholder="ID Contrato" required>
    <input type="number" name="id_usuario" placeholder="ID Usuário" required>
    <textarea name="descricao" placeholder="Descrição" required></textarea>
    <input type="date" name="data_inicio" required>
    <input type="date" name="data_fim" required>
    <input type="number" name="horas_planejadas" placeholder="Horas Planejadas" required>
    <input type="number" name="horas_produzidas" placeholder="Horas Produzidas" required>
    <input type="file" name="arquivo">
    <button type="submit">Salvar</button>
</form>

<?php include("../includes/footer.php"); ?>
