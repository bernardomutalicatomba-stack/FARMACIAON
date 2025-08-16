// Carrinho de compras
let carrinho = [];

// Alternar visibilidade do carrinho
function toggleCarrinho() {
  const carrinhoEl = document.getElementById("carrinho");
  carrinhoEl.style.display = carrinhoEl.style.display === "block" ? "none" : "block";
}

// Adicionar item ao carrinho
function adicionarAoCarrinho(id, nome, preco) {
  const itemExistente = carrinho.find(item => item.id === id);

  if (itemExistente) {
    itemExistente.quantidade += 1;
  } else {
    carrinho.push({ id, nome, preco, quantidade: 1 });
  }

  atualizarCarrinho();
}

// Atualizar carrinho (HTML e total)
function atualizarCarrinho() {
  const container = document.getElementById("carrinho-itens");
  const totalItens = document.getElementById("total-items");
  const totalValor = document.getElementById("carrinho-total");

  container.innerHTML = "";
  let total = 0;
  let qtdTotal = 0;

  carrinho.forEach(item => {
    const subtotal = item.preco * item.quantidade;
    total += subtotal;
    qtdTotal += item.quantidade;

    const div = document.createElement("div");
    div.classList.add("item-carrinho");
    div.innerHTML = `
      <p>${item.nome} x ${item.quantidade}</p>
      <p>${subtotal.toFixed(2)} Kz</p>
      <button onclick="removerDoCarrinho(${item.id})">🗑️</button>
    `;
    container.appendChild(div);
  });

  totalItens.textContent = qtdTotal;
  totalValor.textContent = total.toFixed(2) + " Kz";
}

// Remover item do carrinho
function removerDoCarrinho(id) {
  carrinho = carrinho.filter(item => item.id !== id);
  atualizarCarrinho();
}

// Finalizar compra (exemplo simples)

  function finalizarCompra() {
  if (carrinho.length === 0) {
    alert("Seu carrinho está vazio!");
    return;
  }

  let total = 0;
  carrinho.forEach(item => {
    total += item.preco * item.quantidade;
  });

  // Envia o carrinho diretamente para o PHP
  fetch('../php/salvar_carrinho.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ itens: carrinho, total: total })
  })
  .then(res => res.json())
  .then(data => {
    if (data.sucesso) {
      // Redireciona para página de finalização
      window.location.href = 'finalizar_compra.php';
    } else {
      alert('Erro ao salvar carrinho');
    }
  })
  .catch(err => {
    console.error(err);
    alert('Erro de conexão com o servidor');
  });
}


function carregarProdutosPorCategoria() {
  const categoriaId = document.getElementById('select-categoria').value;
  const container = document.getElementById('produtos');

  if (categoriaId == 0) {
    container.innerHTML = "<p>Por favor selecione uma categoria.</p>";
    return;
  }

  fetch('php/produtos_categoria.php?categoria_id=' + categoriaId)
    .then(response => response.json())
    .then(produtos => {
      let html = '<div class="grade-produtos">';
      if (produtos.length === 0) {
        html += "<p>Nenhum produto encontrado.</p>";
      } else {
        produtos.forEach(produto => {
          html += `
            <div class="produto">
              <img src="uploads/produtos/${produto.imagem}" alt="${produto.nome}">
              <h4>${produto.nome}</h4>
              <p>${parseFloat(produto.preco).toFixed(2).replace('.', ',')} Kz</p>
              <button onclick="adicionarAoCarrinho(${produto.id}, '${produto.nome}', ${produto.preco})">Adicionar</button>
            </div>
          `;
        });
      }
      html += '</div>';
      container.innerHTML = html;
    })
    .catch(error => {
      container.innerHTML = "<p>Erro ao carregar produtos.</p>";
      console.error(error);
    });
}

