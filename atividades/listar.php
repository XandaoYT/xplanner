<?php include("../conexao.php"); ?>
<?php include("../includes/verificar-autenticacao.php"); ?>
<?php include("../includes/header.php"); ?>

<h2>Lista de Atividades</h2>
<a href="cadastrar.php" class="button">+ Nova Atividade</a>

<table>
    <tr>
        <th>Descrição</th>
        <th>Data Início</th>
        <th>Data Fim</th>
        <th>Status</th>
        <th>Arquivo</th>
        <th>Ações</th>
    </tr>
    <?php
    $stmt = $conn->query("SELECT * FROM atividades");
    while ($a = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $hoje = date("Y-m-d");
        $atrasada = $a['data_fim'] < $hoje && $a['horas_produzidas'] < $a['horas_planejadas'];
        $status = $atrasada ? "<span style='color:red;'>Atrasada</span>" : "<span style='color:green;'>Em dia</span>";
        $arquivo = $a['arquivo']
    ? "<a href='uploads/{$a['arquivo']}' target='_blank' style='color:blue;'>📎 Ver arquivo</a>"
    : "—";


        echo "<tr>
            <td>{$a['descricao']}</td>
            <td>{$a['data_inicio']}</td>
            <td>{$a['data_fim']}</td>
            <td>$status</td>
            <td>$arquivo</td>
            <td>
                <a href='editar.php?id={$a['id']}'>✏️</a>
                <a href='excluir.php?id={$a['id']}' onclick=\"return confirm('Excluir?')\">🗑️</a>
            </td>
        </tr>";
    }
    ?>
</table>

<?php include("../includes/footer.php"); ?>
