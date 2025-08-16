<?php
session_start();

// Garante que o carrinho existe
if (!isset($_SESSION['carrinho'])) {
    $_SESSION['carrinho'] = [];
}

// Conexão ao banco
require 'php/conexao.php';

// Buscar produtos
$stmt = $pdo->query("SELECT * FROM produtos");
$produtos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Farmácia Luz da Esperança</title>
  <link rel="stylesheet" href="css/style.css">
  <script src="js/script.js" defer></script>
</head>
<body>
  <header>
    <div class="topbar">
      <h1>Farmácia Luz da Esperança</h1>
      <nav>
        <ul>
          <li><a href="#">Início</a></li>
          <li><a href="#produtos">Produtos</a></li>
          <li><a href="#categorias">Categorias</a></li>
          <li><a href="#contacto">Contacto</a></li>
          <li><a href="login.php">Login</a></li>
        </ul>
      </nav>
      <div id="carrinho-icon" onclick="toggleCarrinho()">
  🛒
  <span id="total-items">0</span>
</div>

    </div>
  </header>

<div class="hero-slider">
  <div class="slides">
    <?php include('php/slides.php'); ?>
  </div>

  <button class="nav prev">❮</button>
  <button class="nav next">❯</button>

  <div class="dots"></div>
</div>


  <section id="categorias">
  <h4 style ="margin-bottom: 10px; color: var(--cor-principal); font-size: 1rem; text-align: center;">Selecione a Categoria do Produto que Procura</h4>
  <?php include('php/categorias.php'); ?>
</section>

<section id="produtos">
  <!-- Conteúdo será carregado dinamicamente -->
</section>


<section id="empresa-info">
  <?php
    include('php/conexao.php');

    // Buscar os dados da farmácia (assumindo que há apenas 1 registro)
    $stmt = $pdo->query("SELECT * FROM configuracoes_site LIMIT 1");
    $empresa = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($empresa):
  ?>
  <div class="empresa-container">
    <!-- Logo à esquerda -->
    <div class="empresa-logo">
      <img src="uploads/imagens/<?= htmlspecialchars($empresa['logo']) ?>" alt="Logo da <?= htmlspecialchars($empresa['nome_empresa']) ?>">
    </div>

    <!-- Informações da empresa à direita -->
    <div class="empresa-detalhes">
      <h3><?= htmlspecialchars($empresa['nome_empresa']) ?></h3>
      <p><strong>Localização:</strong> <?= nl2br(htmlspecialchars($empresa['endereco'])) ?></p>
      <p><strong>Telefone:</strong> <?= htmlspecialchars($empresa['telefone']) ?></p>
      <p><strong>Email:</strong> <?= htmlspecialchars($empresa['email']) ?></p>

      <h4>Sobre Nós</h4>
      <p><?= nl2br(htmlspecialchars($empresa['descricao'])) ?></p>

      <?php if (!empty($empresa['servicos'])): ?>
        <h4>Serviços Extras</h4>
        <ul class="servicos-lista">
          <?php
            $servicos = explode("\n", $empresa['servicos']);
            foreach ($servicos as $servico):
          ?>
            <li>✔️ <?= htmlspecialchars(trim($servico)) ?></li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>

      <h4>Nosso Portfólio</h4>
      <div class="portifolio">
        <?php
          // Buscar os itens do portfólio da nova tabela
          $portStmt = $pdo->query("SELECT titulo, descricao, imagem FROM portfolio");
          while ($item = $portStmt->fetch(PDO::FETCH_ASSOC)):
        ?>
          <div class="portfolio-item">
            <img src="uploads/imagens/<?= htmlspecialchars($item['imagem']) ?>" alt="<?= htmlspecialchars($item['titulo']) ?>">
            <p><strong><?= htmlspecialchars($item['titulo']) ?></strong></p>
            <p><?= htmlspecialchars($item['descricao']) ?></p>
          </div>
        <?php endwhile; ?>
      </div>
    </div>
  </div>
  <?php else: ?>
    <p>Informações da empresa não encontradas.</p>
  <?php endif; ?>
</section>



  <aside id="carrinho">
    <h3>Seu Carrinho</h3>
    <div id="carrinho-itens"></div>
    <p>Total: <span id="carrinho-total">0.00 Kz</span></p>
    <button onclick="finalizarCompra()">Finalizar Compra</button>
</aside>

  <footer>
    <p>Farmácia Luz da Esperança - Rua da Cinfo, Camama, Luanda - Angola</p>
  </footer>
</body>

<script>
  const slides = document.querySelectorAll('.slide');
  const slideContainer = document.querySelector('.slides');
  const dotsContainer = document.querySelector('.dots');
  let currentIndex = 0;
  let interval;

  // Criar os pontos
  slides.forEach((_, index) => {
    const dot = document.createElement('span');
    if (index === 0) dot.classList.add('active');
    dot.addEventListener('click', () => goToSlide(index));
    dotsContainer.appendChild(dot);
  });

  const updateSlidePosition = () => {
    slideContainer.style.transform = `translateX(-${currentIndex * 100}%)`;
    document.querySelectorAll('.dots span').forEach((dot, idx) => {
      dot.classList.toggle('active', idx === currentIndex);
    });
  };

  const nextSlide = () => {
    currentIndex = (currentIndex + 1) % slides.length;
    updateSlidePosition();
  };

  const prevSlide = () => {
    currentIndex = (currentIndex - 1 + slides.length) % slides.length;
    updateSlidePosition();
  };

  const goToSlide = index => {
    currentIndex = index;
    updateSlidePosition();
  };

  document.querySelector('.next').addEventListener('click', nextSlide);
  document.querySelector('.prev').addEventListener('click', prevSlide);

  // Auto slide
  const startAutoSlide = () => {
    interval = setInterval(nextSlide, 6000);
  };

  const stopAutoSlide = () => {
    clearInterval(interval);
  };

  document.querySelector('.hero-slider').addEventListener('mouseenter', stopAutoSlide);
  document.querySelector('.hero-slider').addEventListener('mouseleave', startAutoSlide);

  startAutoSlide();
</script>
<script>


  window.addEventListener('DOMContentLoaded', function () {
    carregarProdutosPorCategoria(); // Chama automaticamente ao carregar a página
  });

// ======== Carrinho com LocalStorage ========
let carrinho = JSON.parse(localStorage.getItem("carrinho")) || [];

// Alternar visibilidade do carrinho
function toggleCarrinho() {
  const carrinhoEl = document.getElementById("carrinho");
  carrinhoEl.style.display = carrinhoEl.style.display === "block" ? "none" : "block";
}

// Salvar carrinho no localStorage
function salvarCarrinho() {
  localStorage.setItem("carrinho", JSON.stringify(carrinho));
}

// Adicionar item ao carrinho
function adicionarAoCarrinho(id, nome, preco) {
  const itemExistente = carrinho.find(item => item.id === id);

  if (itemExistente) {
    itemExistente.quantidade += 1;
  } else {
    carrinho.push({ id, nome, preco, quantidade: 1 });
  }

  salvarCarrinho();
  atualizarCarrinho();
}

// Aumentar quantidade
function aumentarQuantidade(id) {
  const item = carrinho.find(i => i.id === id);
  if (item) {
    item.quantidade++;
    salvarCarrinho();
    atualizarCarrinho();
  }
}

// Diminuir quantidade
function diminuirQuantidade(id) {
  const item = carrinho.find(i => i.id === id);
  if (item) {
    item.quantidade--;
    if (item.quantidade <= 0) {
      carrinho = carrinho.filter(i => i.id !== id);
    }
    salvarCarrinho();
    atualizarCarrinho();
  }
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
      <p>${item.nome}</p>
      <div>
        <button onclick="diminuirQuantidade(${item.id})">-</button>
        <span>${item.quantidade}</span>
        <button onclick="aumentarQuantidade(${item.id})">+</button>
      </div>
      <p>${subtotal.toFixed(2)} Kz</p>
    `;
    container.appendChild(div);
  });

  totalItens.textContent = qtdTotal;
  totalValor.textContent = total.toFixed(2) + " Kz";
}

// Finalizar compra
function finalizarCompra() {
  if (carrinho.length === 0) {
    alert("Seu carrinho está vazio!");
    return;
  }

  let total = carrinho.reduce((acc, item) => acc + item.preco * item.quantidade, 0);

  fetch('php/salvar_carrinho.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ itens: carrinho, total: total })
  })
  .then(res => res.json())
  .then(data => {
    if (data.sucesso) {
      localStorage.removeItem("carrinho"); // Limpa depois da compra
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

// Carregar produtos por categoria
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
              <button onclick="adicionarAoCarrinho(${produto.id}, '${produto.nome}', ${produto.preco})">Adicionar ao Carrinho</button>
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

// Carregar carrinho salvo ao abrir página
window.addEventListener("DOMContentLoaded", () => {
  atualizarCarrinho();
  carregarProdutosPorCategoria();
});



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



</script>

<?php if (!empty($_SESSION['mensagem'])): ?>
<script>
    alert("<?= addslashes($_SESSION['mensagem']) ?>");
</script>
<?php unset($_SESSION['mensagem']); endif; ?>




</html>
