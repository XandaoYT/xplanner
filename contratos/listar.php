<?php include("./conexao.php"); ?>
<?php include("../includes/verificar-autenticacao.php"); ?>
<?php include("../includes/header.php"); ?>

<h2>Lista de Contratos</h2>

<form method="GET" style="margin-bottom: 15px;">
    <input type="text" name="busca" placeholder="Buscar por nome ou cliente" value="<?= $_GET['busca'] ?? '' ?>">
    <button type="submit">Buscar</button>
    <a href="listar.php">Limpar</a>
</form>

<a href="cadastrar.php" class="button">+ Novo Contrato</a>

<table>
    <tr>
        <th>Nome</th>
        <th>Cliente</th>
        <th>Início</th>
        <th>Fim</th>
        <th>Status</th>
        <th>Ações</th>
    </tr>

    <?php
    $busca = $_GET['busca'] ?? '';
    $query = "SELECT * FROM contratos WHERE nome LIKE :busca OR cliente LIKE :busca ORDER BY data_fim ASC";
    $stmt = $conn->prepare($query);
    $stmt->execute([':busca' => "%$busca%"]);

    $hoje = date('Y-m-d');

    while ($c = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $status = "Ativo";
        if ($c['data_fim'] < $hoje) {
            $status = "<span style='color:red;'>Vencido</span>";
        } elseif ($c['data_fim'] <= date('Y-m-d', strtotime("+7 days"))) {
            $status = "<span style='color:orange;'>Próximo de vencer</span>";
        } else {
            $status = "<span style='color:green;'>Ativo</span>";
        }

        echo "<tr>
            <td>{$c['nome']}</td>
            <td>{$c['cliente']}</td>
            <td>{$c['data_inicio']}</td>
            <td>{$c['data_fim']}</td>
            <td>$status</td>
            <td>
                <a href='editar.php?id={$c['id']}'>✏️</a>
                <a href='excluir.php?id={$c['id']}' onclick=\"return confirm('Excluir contrato?')\">🗑️</a>
            </td>
        </tr>";
    }
    ?>
</table>

<?php include("../includes/footer.php"); ?>
