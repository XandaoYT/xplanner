<?php
require_once "./conexao.php";
require_once "../includes/verificar-autenticacao.php";
require_once "../includes/permissao.php";
require_once "../includes/header.php";

if (!isAdmin()) {
    echo "<p style='color:red;'>Acesso negado. Apenas administradores.</p>";
    include("../includes/footer.php");
    exit;
}

// Atualizar tipo do usuário
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id = $_POST['usuario_id'];
    $novo_tipo = $_POST['tipo'];

    $stmt = $conn->prepare("UPDATE usuarios SET tipo = :tipo WHERE id = :id");
    $stmt->execute([
        ":tipo" => $novo_tipo,
        ":id" => $id
    ]);

    echo "<p style='color:green;'>Permissão atualizada com sucesso!</p>";
}

// Buscar todos os usuários
$stmt = $conn->query("SELECT * FROM usuarios ORDER BY nome ASC");
$usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<h2>👥 Gerenciar Permissões de Usuários</h2>

<table>
    <thead>
        <tr>
            <th>Nome</th>
            <th>Email</th>
            <th>Tipo Atual</th>
            <th>Alterar Tipo</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($usuarios as $u): ?>
        <tr>
            <td><?= htmlspecialchars($u['nome']) ?></td>
            <td><?= htmlspecialchars($u['email']) ?></td>
            <td><strong><?= strtoupper($u['tipo']) ?></strong></td>
            <td>
                <form method="post" style="display:flex; gap:10px; align-items:center;">
                    <input type="hidden" name="usuario_id" value="<?= $u['id'] ?>">
                    <select name="tipo">
                        <option value="usuario" <?= $u['tipo'] === 'usuario' ? 'selected' : '' ?>>Usuário</option>
                        <option value="admin" <?= $u['tipo'] === 'admin' ? 'selected' : '' ?>>Admin</option>
                    </select>
                    <button type="submit">Aplicar</button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php include("../includes/footer.php"); ?>
