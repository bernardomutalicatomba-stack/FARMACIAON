<?php
require_once 'includes/conexao.php';
require_once 'vendor/autoload.php';

use Dompdf\Dompdf;

// Filtros
$data_inicio = isset($_GET['data_inicio']) ? $_GET['data_inicio'] : date('Y-m-01');
$data_fim = isset($_GET['data_fim']) ? $_GET['data_fim'] : date('Y-m-d');

$sql = "SELECT * FROM vendas WHERE DATE(data_venda) BETWEEN :inicio AND :fim ORDER BY id ASC";
$stmt = $pdo->prepare($sql);
$stmt->execute([':inicio' => $data_inicio, ':fim' => $data_fim]);
$vendas = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Montar HTML
$html = "<h2>📊 Relatório de Vendas</h2>";
$html .= "<p>Período: " . date('d/m/Y', strtotime($data_inicio)) . " até " . date('d/m/Y', strtotime($data_fim)) . "</p>";
$html .= "<table border='1' cellspacing='0' cellpadding='5' width='100%'>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Data</th>
                    <th>Cliente</th>
                    <th>Telefone</th>
                    <th>Método</th>
                    <th>Total (Kz)</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>";

$total_valor = 0;
foreach ($vendas as $v) {
    $total_valor += $v['total'];
    $html .= "<tr>
                <td>{$v['id']}</td>
                <td>".date('d/m/Y H:i', strtotime($v['data_venda']))."</td>
                <td>{$v['nome']}</td>
                <td>{$v['telefone']}</td>
                <td>{$v['metodo_pagamento']}</td>
                <td>".number_format($v['total'], 2, ',', '.')."</td>
                <td>".ucfirst($v['status'])."</td>
              </tr>";
}
$html .= "</tbody></table>";
$html .= "<h3>Total Geral: ".number_format($total_valor, 2, ',', '.')." Kz</h3>";

// Gerar PDF
$dompdf = new Dompdf();
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();
$dompdf->stream("relatorio_vendas.pdf", ["Attachment" => false]);
