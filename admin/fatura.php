<?php
require_once 'includes/conexao.php';
require_once 'vendor/autoload.php'; // Dompdf

use Dompdf\Dompdf;

if (!isset($_GET['id'])) {
    die("ID da venda não informado.");
}

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM vendas WHERE id = ?");
$stmt->execute([$id]);
$venda = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$venda) {
    die("Venda não encontrada.");
}

$html = "
<h2>Farmácia Luz da Esperança</h2>
<p><b>Fatura Nº:</b> {$venda['id']}</p>
<p><b>Data:</b> " . date('d/m/Y H:i', strtotime($venda['data_venda'])) . "</p>
<hr>
<p><b>Cliente:</b> {$venda['nome']}</p>
<p><b>Telefone:</b> {$venda['telefone']}</p>
<p><b>Endereço:</b> {$venda['endereco']}</p>
<p><b>Método de Pagamento:</b> {$venda['metodo_pagamento']}</p>
<p><b>Status:</b> {$venda['status']}</p>
<hr>
<h3>Total: " . number_format($venda['total'], 2, ',', '.') . " Kz</h3>
";

$dompdf = new Dompdf();
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();
$dompdf->stream("fatura_{$id}.pdf", ["Attachment" => false]);
