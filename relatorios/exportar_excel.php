<?php
require_once '../conexao.php';

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=atividades.csv');

$output = fopen('php://output', 'w');
fputcsv($output, ['Descrição', 'Data Início', 'Data Fim', 'Horas Planejadas', 'Horas Produzidas']);

$stmt = $conn->query("SELECT * FROM atividades");
while ($a = $stmt->fetch(PDO::FETCH_ASSOC)) {
    fputcsv($output, [
        $a['descricao'],
        $a['data_inicio'],
        $a['data_fim'],
        $a['horas_planejadas'],
        $a['horas_produzidas']
    ]);
}

fclose($output);
exit;
