<?php
// Caminho até o autoload do mPDF (ajuste se necessário)
require_once __DIR__ . '/../vendor/mpdf/autoload.php';
require_once __DIR__ . '/../conexao.php';

use Mpdf\Mpdf;

$mpdf = new Mpdf();
$mpdf->SetTitle("Relatório de Atividades");

// Cabeçalho HTML do PDF
$html = "
<h2 style='text-align:center;'>Relatório de Atividades</h2>
<table border='1' cellpadding='10' cellspacing='0' width='100%'>
<thead>
    <tr style='background-color:#f2f2f2;'>
        <th>Descrição</th>
        <th>Início</th>
        <th>Fim</th>
        <th>Planejado</th>
        <th>Produzido</th>
    </tr>
</thead>
<tbody>
";

// Consulta das atividades
$stmt = $conn->query("SELECT descricao, data_inicio, data_fim, horas_planejadas, horas_produzidas FROM atividades");

while ($a = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $html .= "<tr>
        <td>{$a['descricao']}</td>
        <td>{$a['data_inicio']}</td>
        <td>{$a['data_fim']}</td>
        <td>{$a['horas_planejadas']}h</td>
        <td>{$a['horas_produzidas']}h</td>
    </tr>";
}

$html .= "</tbody></table>";

// Gera o PDF
$mpdf->WriteHTML($html);
$mpdf->Output("relatorio-atividades.pdf", "I"); // I = abre no navegador
