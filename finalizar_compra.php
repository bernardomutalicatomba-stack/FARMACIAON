<?php
session_start();
include 'php/conexao.php';

$carrinho = $_SESSION['carrinho'] ?? [];
$total = $_SESSION['total'] ?? 0.00;

if (empty($carrinho)) {
    echo "<p>O carrinho está vazio. <a href='index.php'>Voltar</a></p>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt">
<head>
<meta charset="utf-8">
<title>Finalizar Compra</title>
<link rel="stylesheet" href="css/style.css">
<style>
    /* ====== Topo com botão de voltar ====== */
.topo {
    background-color: #018040ff; /* cor principal */
    color: white;
    padding: 15px 20px;
    display: flex;
    align-items: center;
    gap: 10px;
    position: sticky;
    top: 0;
    z-index: 10;
}

.topo a {
    color: white;
    text-decoration: none;
    display: flex;
    align-items: center;
    font-size: 1rem;
    font-weight: bold;
}

.topo a:hover {
    opacity: 0.9;
}

.topo .seta {
    font-size: 1.5rem;
}

/* ====== Estilo Geral ====== */
body {
    font-family: Arial, sans-serif;
    background-color: #f9fafc;
    margin: 0;
    padding: 0;
    color: #333;
}

.container {
    max-width: 900px;
    margin: 30px auto;
    background: #fff;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.08);
}

h2, h3 {
    color: #2c3e50;
    margin-bottom: 15px;
}

/* ====== Tabela do Carrinho ====== */
.tabela-carrinho {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 20px;
}

.tabela-carrinho th, .tabela-carrinho td {
    padding: 12px;
    border-bottom: 1px solid #ddd;
    text-align: center;
}

.tabela-carrinho th {
    background-color: #018040ff;
    color: #fff;
    font-weight: bold;
}

.tabela-carrinho tr:hover {
    background-color: #f2f9ff;
}

/* ====== Total ====== */
.resumo-carrinho p {
    font-size: 1.2rem;
    font-weight: bold;
    text-align: right;
    margin-top: 10px;
}

/* ====== Formulário ====== */
.dados-cliente {
    margin-top: 20px;
}

.dados-cliente label {
    display: block;
    margin-top: 10px;
    font-weight: bold;
    color: #444;
}

.dados-cliente input,
.dados-cliente textarea,
.dados-cliente select {
    width: 100%;
    padding: 10px;
    margin-top: 5px;
    border: 1px solid #ccc;
    border-radius: 6px;
    font-size: 1rem;
    transition: border 0.3s;
}

.dados-cliente input:focus,
.dados-cliente textarea:focus,
.dados-cliente select:focus {
    border-color: #018040ff;
    outline: none;
}

/* ====== Botão ====== */
button {
    background-color: #018040ff;
    color: white;
    padding: 8px 8px;
    margin-top: 20px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-size: 1rem;
    transition: background 0.3s;
}

button:hover {
    background-color: #03703a86;
}

/* ====== Responsividade ====== */
@media (max-width: 600px) {
    .tabela-carrinho th, .tabela-carrinho td {
        font-size: 0.9rem;
        padding: 8px;
    }
}
/* ====== Botões de quantidade ====== */
.btn-acao {
    background: none;
    border: none;
    cursor: pointer;
    font-size: 1.1rem;
    padding: 5px 8px;
    border-radius: 4px;
    transition: background 0.2s;
}
.btn-acao:hover {
    background: #f0f0f0;
}
.btn-remover {
    color: red;
    font-weight: bold;
}

/* Botão normal */
button {
    background-color: #018040ff;
    color: white;
    padding: 8px 8px;
    margin-top: 20px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-size: 1rem;
    transition: background 0.3s;
}
button:hover {
    background-color: #03703a86;
}

.resumo-carrinho {
    margin-bottom: 20px;
}

.tabela-carrinho {
    width: 100%;
    border-collapse: collapse;
}

.tabela-carrinho th,
.tabela-carrinho td {
    border: 1px solid #ccc;
    padding: 10px;
    text-align: center;
}

.quantidade-controle {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 5px;
}

.quantidade-controle button {
    background: #28a745;
    color: white;
    width: 30px;
    height: 30px;
    font-size: 14px;
    cursor: pointer;
    transition: background 0.3s;
}

.quantidade-controle button:hover {
    background: #218838;
}

.quantidade-controle .menos {
    background: #dc3545;
    margin-top: -10px;
}

.quantidade-controle .mais {
    background: #2aaf47ff;
    margin-top: -10px;
}

.quantidade-controle .menos:hover {
    background: #b02a37;
}
.quantidade-controle .mais:hover {
    background: #33811fff;
}

</style>
</head>
<body>

<header class="topo">
    <a href="index.php">
        <span class="seta">&#8592;</span> Voltar
    </a>
    <span style="flex: 1; text-align: center; font-weight: bold;">Finalizar Compra</span>
</header>

<main class="container">
    <h2>Finalizar Compra</h2>

    <section class="resumo-carrinho">

    <!-- Botão para voltar a adicionar produtos -->
    <div style="margin-bottom: 15px; text-align: left;">
        <a href="index.php" style="
            background-color: #2aaf47ff;
            color: white;
            padding: 8px 12px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: bold;
        ">
            + Adicionar mais produtos
        </a>
    </div>

    <table class="tabela-carrinho">
        <thead>
            <tr>
                <th>Produto</th>
                <th>Qtd</th>
                <th>Preço</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($carrinho as $i => $it): 
                $subtotal = $it['preco'] * $it['quantidade'];
            ?>
            <tr data-index="<?= $i ?>" data-id="<?= htmlspecialchars($it['id']) ?>">
                <td><?= htmlspecialchars($it['nome']) ?></td>
                <td>
                    <div class="quantidade-controle">
                        <button type="button" class="menos">-</button>
                        <span class="qtd"><?= intval($it['quantidade']) ?></span>
                        <button type="button" class="mais">+</button>
                    </div>
                </td>
                <td>Kz <?= number_format($it['preco'],2,',','.') ?></td>
                <td class="subtotal">Kz <?= number_format($subtotal,2,',','.') ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <p><strong>Total:</strong> Kz <?= number_format($total,2,',','.') ?></p>
</section>


    <section class="dados-cliente">
      <form action="php/processar_pedido.php" method="post">
        <h3>Seus Dados</h3>
        <label>Nome completo</label>
        <input type="text" name="nome_cliente" required>

        <label>Telefone</label>
        <input type="text" name="telefone" required>

        <label>Endereço de Entrega</label>
        <textarea name="endereco" required></textarea>

        <label>Forma de Pagamento</label>
        <select name="metodo_pagamento" required>
          <option value="">Selecione...</option>
          <option value="Dinheiro">Dinheiro</option>
          <option value="Transferencia">Transferência</option>
          <option value="Cartao">Cartão</option>
          <option value="Entrega">Pagamento na Entrega</option>
        </select>

        <input type="hidden" name="total" value="<?= htmlspecialchars($total) ?>">
        <br><br>
        <button type="submit">Confirmar Pedido</button>
      </form>
    </section>
</main>
</body>

<script>
document.querySelectorAll(".quantidade-controle button").forEach(btn => {
    btn.addEventListener("click", function() {
        let tr = this.closest("tr");
        let qtdSpan = tr.querySelector(".qtd");
        let qtd = parseInt(qtdSpan.textContent);
        let preco = parseFloat(tr.querySelector("td:nth-child(3)").textContent.replace("Kz","").replace(".","").replace(",","."));
        
        if (this.classList.contains("mais")) {
            qtd++;
        } else {
            qtd--;
        }

        if (qtd <= 0) {
            tr.remove();
        } else {
            qtdSpan.textContent = qtd;
            let subtotal = preco * qtd;
            tr.querySelector(".subtotal").textContent = "Kz " + subtotal.toFixed(2).replace(".", ",");
        }
    });
});


</script>
<script>
function atualizarTotal() {
    let total = 0;
    document.querySelectorAll("tbody tr").forEach(tr => {
        let subtotalText = tr.querySelector(".subtotal").textContent.replace("Kz", "").replace(/\./g, "").replace(",", ".");
        let subtotal = parseFloat(subtotalText) || 0;
        total += subtotal;
    });

    // Atualiza o valor exibido
    document.querySelector(".resumo-carrinho p strong").parentNode.innerHTML =
        `<strong>Total:</strong> Kz ${total.toFixed(2).replace(".", ",")}`;
    
    // Atualiza o valor no input hidden do formulário
    document.querySelector("input[name='total']").value = total.toFixed(2);
}

document.querySelectorAll(".quantidade-controle button").forEach(btn => {
    btn.addEventListener("click", function() {
        let tr = this.closest("tr");
        let qtdSpan = tr.querySelector(".qtd");
        let qtd = parseInt(qtdSpan.textContent);
        let precoText = tr.querySelector("td:nth-child(3)").textContent.replace("Kz","").replace(/\./g,"").replace(",",".");
        let preco = parseFloat(precoText) || 0;
        
        if (this.classList.contains("mais")) {
            qtd++;
        } else {
            qtd--;
        }

        if (qtd <= 0) {
            tr.remove();
        } else {
            qtdSpan.textContent = qtd;
            let subtotal = preco * qtd;
            tr.querySelector(".subtotal").textContent = "Kz " + subtotal.toFixed(2).replace(".", ",");
        }

        atualizarTotal();
    });
});


</script>


</html>
