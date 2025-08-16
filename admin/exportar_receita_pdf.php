<?php
require 'vendor/autoload.php';
require 'includes/conexao.php';

use Dompdf\Dompdf;

// Instancia o Dompdf
$dompdf = new Dompdf();

// Consulta as receitas
$sql = "SELECT * FROM receitas ORDER BY data_receita DESC";
$stmt = $pdo->query($sql);
$receitas = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Monta HTML simples
$html = "<h2 style='text-align:center;'>Lista de Receitas - Luz da Esperança</h2>";
$html .= "<table border='1' cellpadding='5' cellspacing='0' width='100%'>";
$html .= "<tr style='background-color:#ddd;'>
            <th>Data</th>
            <th>Paciente</th>
            <th>Medicamento</th>
            <th>Qtd</th>
            <th>Médico</th>
          </tr>";

foreach ($receitas as $r) {
    $html .= "<tr>
                <td>" . date('d/m/Y', strtotime($r['data_receita'])) . "</td>
                <td>" . htmlspecialchars($r['nome_paciente']) . "</td>
                <td>" . htmlspecialchars($r['medicamento']) . "</td>
                <td>" . htmlspecialchars($r['quantidade']) . "</td>
                <td>" . htmlspecialchars($r['medico_responsavel']) . "</td>
              </tr>";
}

$html .= "</table>";

// Gera e baixa o PDF
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();
$dompdf->stream("receitas.pdf", ["Attachment" => true]);
