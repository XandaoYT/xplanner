<?php
require_once '../conexao.php';

// Puxar contratos e usuários
$contratos = $conn->query("SELECT id_contrato, nome FROM contratos")->fetchAll();
$usuarios = $conn->query("SELECT id_usuario, nome FROM usuarios")->fetchAll();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $contrato_id = $_POST['contrato_id'];
    $usuario_id = $_POST['usuario_id'];
    $titulo = $_POST['titulo'];
    $descricao = $_POST['descricao'];
    $status = $_POST['status'];
    $data_inicio = $_POST['data_inicio'];
    $data_fim = $_POST['data_fim'];

    $stmt = $conn->prepare("INSERT INTO atividades (contrato_id, usuario_id, titulo, descricao, status, data_inicio, data_fim) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$contrato_id, $usuario_id, $titulo, $descricao, $status, $data_inicio, $data_fim]);

    header("Location: listar.php");
    exit;
}
?>

<h2>Cadastrar Atividade</h2>
<form method="post">
    <select name="contrato_id" required>
        <option value="">Selecione um contrato</option>
        <?php foreach ($contratos as $c): ?>
            <option value="<?= $c['id_contrato'] ?>"><?= $c['nome'] ?></option>
        <?php endforeach; ?>
    </select><br>

    <select name="usuario_id" required>
        <option value="">Selecione um responsável</option>
        <?php foreach ($usuarios as $u): ?>
            <option value="<?= $u['id_usuario'] ?>"><?= $u['nome'] ?></option>
        <?php endforeach; ?>
    </select><br>

    <input type="text" name="titulo" placeholder="Título da atividade" required><br>
    <textarea name="descricao" placeholder="Descrição"></textarea><br>
    <select name="status">
        <option value="pendente">Pendente</option>
        <option value="em andamento">Em andamento</option>
        <option value="concluida">Concluída</option>
    </select><br>
    <input type="date" name="data_inicio"><br>
    <input type="date" name="data_fim"><br>

    <button type="submit">Salvar</button>
</form>
