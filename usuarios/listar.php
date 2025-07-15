<?php
require_once "../conexao.php";
require_once "../includes/verificar-autenticacao.php";
require_once "../includes/header.php";

$stmt = $conn->query("SELECT * FROM usuarios ORDER BY nome ASC");

echo "<h2>Membros Cadastrados</h2>";
echo "<table><tr><th>Nome</th><th>Email</th><th>Cargo</th><th>Ações</th></tr>";

while ($u = $stmt->fetch(PDO::FETCH_ASSOC)) {
    echo "<tr>
        <td>{$u['nome']}</td>
        <td>{$u['email']}</td>
        <td>{$u['cargo']}</td>
        <td>
            <a href='editar.php?id={$u['id']}'>✏️</a>
            <a href='excluir.php?id={$u['id']}' onclick=\"return confirm('Excluir?')\">🗑️</a>
        </td>
    </tr>";
}
echo "</table>";

include("../includes/footer.php");
