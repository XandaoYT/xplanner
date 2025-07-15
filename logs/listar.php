<?php
include("../conexao.php");
include("../includes/verificar-autenticacao.php");
include("../includes/header.php");

echo "<h2>Histórico de Ações</h2>";

$stmt = $conn->query("
    SELECT l.*, u.nome AS usuario_nome
    FROM log_acoes l
    LEFT JOIN usuarios u ON l.usuario_id = u.id
    ORDER BY l.data_hora DESC
    LIMIT 100
");

echo "<table>
<tr><th>Data</th><th>Usuário</th><th>Ação</th><th>Descrição</th></tr>";

while ($log = $stmt->fetch(PDO::FETCH_ASSOC)) {
    echo "<tr>
        <td>{$log['data_hora']}</td>
        <td>{$log['usuario_nome']}</td>
        <td>{$log['acao']}</td>
        <td>{$log['descricao']}</td>
    </tr>";
}

echo "</table>";

include("../includes/footer.php");
