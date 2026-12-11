<?php
// product.php
// Detalhes do Produto Físico ou Digital — MONVER

require_once 'inc/db.php';

$productId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($productId <= 0) {
    header("Location: category.php");
    exit;
}

try {
    // Buscar produto
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$productId]);
    $product = $stmt->fetch();
} catch (PDOException $e) {
    $product = null;
}

if (!$product) {
    header("Location: category.php");
    exit;
}

// Tratar tamanhos e cores
$colorsList = !empty($product['color']) ? array_map('trim', explode(',', $product['color'])) : [];
$sizesList = !empty($product['sizes']) ? array_map('trim', explode(',', $product['sizes'])) : [];

// Buscar produtos recomendados (outros da mesma categoria ou aleatórios)
try {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id != ? AND type = 'physical' LIMIT 4");
    $stmt->execute([$productId]);
    $recommendedProducts = $stmt->fetchAll();
} catch (PDOException $e) {
    $recommendedProducts = [];
}

require_once 'inc/header.php';
?>

<div class="max-w-7xl mx-auto px-6 lg:px-16 py-32">
    
    <!-- Breadcrumb Editorial -->
    <div class="text-[10px] tracking-[0.25em] text-gray-500 uppercase mb-12">
        <a href="<?= BASE_URL ?>index.php" class="hover:text-white transition-colors">Início</a>
        <span class="mx-2">/</span>
        <a href="<?= BASE_URL ?>category.php?cat=<?= urlencode($product['category']) ?>" class="hover:text-white transition-colors"><?= h($product['category']) ?></a>
        <span class="mx-2">/</span>
        <span class="text-white"><?= h($product['name']) ?></span>
    </div>

    <!-- Container Grid Principal de Produto -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-16 items-start">
        
        <!-- Galeria de Imagens (Esquerda) - 7 Colunas -->
        <div class="lg:col-span-7 flex flex-col-reverse md:flex-row gap-6">
            
            <!-- Miniaturas Verticais (Desktop) -->
            <div class="flex flex-row md:flex-col space-x-4 md:space-x-0 md:space-y-4 overflow-x-auto md:overflow-x-visible no-scrollbar max-h-[550px] w-full md:w-24 shrink-0">
                <?php for($i = 1; $i <= 3; $i++): ?>
                    <button onclick="changeMainImage('thumb-<?= $i ?>')" class="thumb-btn border <?= $i === 1 ? 'border-gold' : 'border-border' ?> bg-card hover:border-gold/50 transition-all duration-300 aspect-[3/4] w-20 md:w-full shrink-0 flex items-center justify-center p-2 relative overflow-hidden select-none">
                        <div class="concrete-overlay opacity-[0.02]"></div>
                        <!-- Miniatura estilizada -->
                        <span class="font-serif-luxury text-sm text-gray-500">Drop #<?= $i ?></span>
                    </button>
                <?php endfor; ?>
            </div>

            <!-- Imagem Principal com Zoom Interativo -->
            <div class="main-image-container relative aspect-[3/4] w-full bg-card border border-border overflow-hidden cursor-zoom-in flex items-center justify-center select-none" id="main-image-box">
                <div class="concrete-overlay opacity-[0.03]"></div>
                <!-- Simulação gráfica luxuosa da peça com degradê diagonal -->
                <div class="absolute inset-0 bg-gradient-to-tr from-[#121212] via-[#090909] to-[#1F1F1F] flex flex-col items-center justify-between p-12 transition-transform duration-500" id="main-product-image">
                    <div class="text-xs tracking-[0.3em] text-gray-600 font-bold uppercase self-start">MONVER DESIGN SYSTEM</div>
                    <div class="font-serif-luxury text-4xl text-center text-gray-400 tracking-wider max-w-sm leading-snug" id="main-image-text"><?= h($product['name']) ?></div>
                    <div class="text-xs tracking-[0.25em] text-gold font-bold uppercase self-end">Premium Quality</div>
                </div>
            </div>

        </div>

        <!-- Informações do Produto (Direita) - 5 Colunas -->
        <div class="lg:col-span-5 space-y-8" data-aos="fade-left">
            <div class="space-y-3">
                <p class="text-xs tracking-[0.25em] text-gold font-semibold uppercase"><?= h($product['category']) ?></p>
                <h1 class="font-serif-luxury text-4xl lg:text-5xl text-white tracking-widest uppercase leading-tight"><?= h($product['name']) ?></h1>
                <p class="text-xs tracking-widest text-gray-500 uppercase">SKU: <?= h($product['sku']) ?></p>
            </div>

            <!-- Preço de Luxo -->
            <div class="flex items-baseline space-x-4">
                <?php if ($product['original_price'] > $product['price']): ?>
                    <span class="text-sm text-gray-500 line-through tracking-wider">R$ <?= number_format($product['original_price'], 2, ',', '.') ?></span>
                <?php endif; ?>
                <span class="text-2xl font-bold tracking-widest text-white">R$ <?= number_format($product['price'], 2, ',', '.') ?></span>
            </div>

            <!-- Seleção de Cores -->
            <?php if (!empty($colorsList)): ?>
                <div class="space-y-3">
                    <span class="text-xs font-semibold tracking-widest text-gray-400 uppercase block">Cor: <span class="text-white" id="selected-color-text"><?= $colorsList[0] ?></span></span>
                    <div class="flex items-center space-x-3">
                        <?php foreach ($colorsList as $index => $colorItem): ?>
                            <button onclick="selectColor('<?= h($colorItem) ?>', this)" class="color-dot w-8 h-8 rounded-full border-2 <?= $index === 0 ? 'border-gold scale-110' : 'border-border' ?> bg-gradient-to-tr from-[#121212] to-[#2a2a2a] relative hover:scale-105 transition-all duration-300" title="<?= h($colorItem) ?>">
                                <span class="absolute inset-1 rounded-full bg-deep"></span>
                            </button>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Seleção de Tamanhos -->
            <?php if (!empty($sizesList)): ?>
                <div class="space-y-4">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-semibold tracking-widest text-gray-400 uppercase">Tamanho: <span class="text-white" id="selected-size-text"><?= $sizesList[0] ?></span></span>
                        <button onclick="toggleSizeGuide()" class="text-[10px] tracking-widest text-gray-500 hover:text-white uppercase transition-colors underline">Guia de Medidas</button>
                    </div>
                    <div class="flex flex-wrap gap-3">
                        <?php foreach ($sizesList as $index => $sizeItem): ?>
                            <button onclick="selectSize('<?= h($sizeItem) ?>', this)" class="size-btn border-2 <?= $index === 0 ? 'border-gold text-white font-bold' : 'border-border text-gray-400' ?> hover:border-gold/50 py-3 px-5 text-xs tracking-widest uppercase transition-all duration-300 min-w-[54px] text-center font-medium bg-card">
                                <?= h($sizeItem) ?>
                            </button>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Botões de Compra -->
            <div class="space-y-4 pt-4">
                <button onclick="addToBag(false)" class="btn-monver-primary w-full py-4 px-8 text-xs tracking-[0.25em] uppercase font-bold text-center block">
                    Adicionar à Sacola
                </button>
                <button onclick="addToBag(true)" class="btn-monver-secondary w-full py-4 px-8 text-xs tracking-[0.25em] uppercase font-bold text-center block">
                    Comprar Agora
                </button>
            </div>

            <!-- Diferenciais do Produto (Acordão ou Listagem Limpa) -->
            <div class="border-t border-border pt-8 space-y-4">
                <div class="space-y-2">
                    <h3 class="text-xs font-semibold tracking-widest text-white uppercase">Descrição Editorial</h3>
                    <p class="text-xs text-gray-400 font-light tracking-wide leading-relaxed uppercase">
                        <?= h($product['description']) ?>
                    </p>
                </div>
                
                <div class="grid grid-cols-2 gap-4 text-[10px] text-gray-500 font-semibold tracking-widest uppercase pt-4 border-t border-border/50">
                    <div class="flex items-center space-x-2">
                        <img src="<?= BASE_URL ?>icon_cadeado.svg" alt="" class="w-4 h-4 opacity-50">
                        <span>Checkout Seguro</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <img src="<?= BASE_URL ?>icon_troca.svg" alt="" class="w-4 h-4 opacity-50">
                        <span>Devolução Grátis</span>
                    </div>
                </div>
            </div>

        </div>

    </div>

    <!-- Seção de Recomendações: Quem Comprou, Elevou Também -->
    <?php if (!empty($recommendedProducts)): ?>
        <div class="mt-40 border-t border-border pt-20">
            <h2 class="font-serif-luxury text-3xl lg:text-4xl text-center text-white tracking-widest uppercase mb-16">Quem Comprou, Elevou Também</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                <?php foreach ($recommendedProducts as $recProd): ?>
                    <div class="product-card group relative space-y-4">
                        <div class="zoom-editorial-container aspect-[3/4] w-full bg-deep border border-border relative flex items-center justify-center">
                            <a href="<?= BASE_URL ?>product.php?id=<?= $recProd['id'] ?>" class="block w-full h-full">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent z-10 opacity-60 group-hover:opacity-40 transition-opacity"></div>
                                <div class="concrete-overlay z-1"></div>
                                <div class="absolute inset-0 bg-gradient-to-tr from-[#121212] via-[#090909] to-[#1F1F1F] flex flex-col items-center justify-between p-6 select-none z-0 zoom-editorial-img">
                                    <div class="text-[9px] tracking-[0.25em] text-gray-600 font-bold uppercase self-start">MONVER SYSTEM</div>
                                    <div class="font-serif-luxury text-xl text-center text-gray-400 tracking-wider group-hover:text-white transition-colors max-w-[180px] leading-tight"><?= h($recProd['name']) ?></div>
                                    <div class="text-[9px] tracking-[0.2em] text-gold font-bold uppercase self-end">Selection</div>
                                </div>
                            </a>
                        </div>
                        <div class="px-1 flex justify-between items-start">
                            <div>
                                <a href="<?= BASE_URL ?>product.php?id=<?= $recProd['id'] ?>" class="block">
                                    <h3 class="text-xs font-semibold tracking-widest text-gray-300 group-hover:text-white transition-colors uppercase"><?= h($recProd['name']) ?></h3>
                                </a>
                                <p class="text-[9px] tracking-wider text-gray-500 uppercase"><?= h($recProd['category']) ?></p>
                            </div>
                            <span class="text-xs font-bold tracking-widest text-white">R$ <?= number_format($recProd['price'], 2, ',', '.') ?></span>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>

</div>

<!-- Modal Guia de Medidas (Premium) -->
<div id="size-guide-modal" class="fixed inset-0 z-50 bg-deep/95 backdrop-blur-md opacity-0 pointer-events-none transition-all duration-500 flex items-center justify-center p-6">
    <div class="bg-card border border-border p-8 lg:p-12 w-full max-w-xl text-center space-y-8 relative max-h-[90vh] overflow-y-auto">
        <button onclick="toggleSizeGuide()" class="absolute top-6 right-6 text-gray-400 hover:text-white p-2">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
        </button>
        <h3 class="font-serif-luxury text-3xl tracking-widest text-white uppercase">Guia de Medidas</h3>
        <p class="text-xs text-gray-500 tracking-wider uppercase leading-relaxed max-w-sm mx-auto">Compare suas medidas corporais com a tabela abaixo para garantir o caimento correto da alfaiataria.</p>
        
        <table class="w-full text-xs text-left tracking-widest text-gray-400 border-collapse">
            <thead>
                <tr class="border-b border-border text-white font-bold">
                    <th class="py-3 px-2 uppercase">Medida</th>
                    <th class="py-3 px-2 uppercase">P / 38</th>
                    <th class="py-3 px-2 uppercase">M / 40</th>
                    <th class="py-3 px-2 uppercase">G / 42</th>
                    <th class="py-3 px-2 uppercase">GG / 44</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-border/50">
                <tr>
                    <td class="py-3 px-2 uppercase font-medium text-gray-300">Tórax</td>
                    <td class="py-3 px-2">92 - 96 cm</td>
                    <td class="py-3 px-2">97 - 101 cm</td>
                    <td class="py-3 px-2">102 - 106 cm</td>
                    <td class="py-3 px-2">107 - 111 cm</td>
                </tr>
                <tr>
                    <td class="py-3 px-2 uppercase font-medium text-gray-300">Cintura</td>
                    <td class="py-3 px-2">78 - 82 cm</td>
                    <td class="py-3 px-2">83 - 87 cm</td>
                    <td class="py-3 px-2">88 - 92 cm</td>
                    <td class="py-3 px-2">93 - 97 cm</td>
                </tr>
                <tr>
                    <td class="py-3 px-2 uppercase font-medium text-gray-300">Quadril</td>
                    <td class="py-3 px-2">94 - 98 cm</td>
                    <td class="py-3 px-2">99 - 103 cm</td>
                    <td class="py-3 px-2">104 - 108 cm</td>
                    <td class="py-3 px-2">109 - 113 cm</td>
                </tr>
            </tbody>
        </table>
        
        <button onclick="toggleSizeGuide()" class="btn-monver-secondary py-3 px-8 text-xs tracking-widest uppercase font-bold">Fechar Guia</button>
    </div>
</div>

<script>
    // Variáveis do produto selecionado
    let selectedColor = '<?= !empty($colorsList) ? $colorsList[0] : "" ?>';
    let selectedSize = '<?= !empty($sizesList) ? $sizesList[0] : "" ?>';

    // Funções de Seleção
    function selectColor(colorName, btn) {
        selectedColor = colorName;
        document.getElementById('selected-color-text').textContent = colorName;
        
        // Atualizar estilos dos botões de cor
        document.querySelectorAll('.color-dot').forEach(dot => {
            dot.classList.remove('border-gold', 'scale-110');
            dot.classList.add('border-border');
        });
        btn.classList.add('border-gold', 'scale-110');
        btn.classList.remove('border-border');
    }

    function selectSize(sizeName, btn) {
        selectedSize = sizeName;
        document.getElementById('selected-size-text').textContent = sizeName;
        
        // Atualizar estilos dos botões de tamanho
        document.querySelectorAll('.size-btn').forEach(button => {
            button.classList.remove('border-gold', 'text-white', 'font-bold');
            button.classList.add('border-border', 'text-gray-400');
        });
        btn.classList.add('border-gold', 'text-white', 'font-bold');
        btn.classList.remove('border-border', 'text-gray-400');
    }

    // Modal Guia de Medidas
    const sizeGuideModal = document.getElementById('size-guide-modal');
    function toggleSizeGuide() {
        if (sizeGuideModal.classList.contains('pointer-events-none')) {
            sizeGuideModal.classList.remove('pointer-events-none', 'opacity-0');
            window.lenis.stop();
        } else {
            sizeGuideModal.classList.add('pointer-events-none', 'opacity-0');
            window.lenis.start();
        }
    }

    // Alteração de Imagem Principal
    function changeMainImage(thumbId) {
        const textElement = document.getElementById('main-image-text');
        
        // Atualizar bordas das miniaturas
        document.querySelectorAll('.thumb-btn').forEach(btn => {
            btn.classList.remove('border-gold');
            btn.classList.add('border-border');
        });
        event.currentTarget.classList.add('border-gold');
        event.currentTarget.classList.remove('border-border');

        // Animação de fade GSAP na troca de imagem
        gsap.fromTo('#main-product-image', 
            { opacity: 0.3, scale: 0.98 }, 
            { opacity: 1, scale: 1, duration: 0.6, ease: 'power2.out' }
        );

        // Atualizar o número da foto
        const num = thumbId.split('-')[1];
        textElement.textContent = "<?= h($product['name']) ?> — Drop #" + num;
    }

    // Zoom da Imagem Principal
    const box = document.getElementById('main-image-box');
    const img = document.getElementById('main-product-image');

    box.addEventListener('mousemove', (e) => {
        const rect = box.getBoundingClientRect();
        const x = e.clientX - rect.left; // coordenada X dentro do elemento
        const y = e.clientY - rect.top;  // coordenada Y dentro do elemento

        const xPercent = (x / rect.width) * 100;
        const yPercent = (y / rect.height) * 100;

        // Deslocar a imagem sutilmente com base na posição do mouse
        img.style.transform = `scale(1.15) translate(${(xPercent - 50) * -0.2}%, ${(yPercent - 50) * -0.2}%)`;
    });

    box.addEventListener('mouseleave', () => {
        img.style.transform = 'scale(1) translate(0%, 0%)';
    });

    // AJAX: Adicionar ao Carrinho
    function addToBag(redirectToCart = false) {
        const data = {
            product_id: <?= $productId ?>,
            quantity: 1,
            size: selectedSize,
            color: selectedColor
        };

        fetch('inc/cart_ajax.php?action=add', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(data)
        })
        .then(res => res.json())
        .then(resData => {
            if (resData.success) {
                // Atualizar contador da sacola
                updateCartCount();

                // Animar o badge da sacola
                const badge = document.querySelector('.cart-count-badge');
                if (badge) {
                    gsap.fromTo(badge, 
                        { scale: 0.5 }, 
                        { scale: 1.3, duration: 0.2, yoyo: true, repeat: 1, ease: 'power2.out' }
                    );
                }

                if (redirectToCart) {
                    window.location.href = 'cart.php';
                } else {
                    // Feedback sutil ao usuário
                    alert('Item adicionado à sacola de compras com sucesso.');
                }
            } else {
                alert(resData.message || 'Erro ao adicionar item.');
            }
        })
        .catch(err => {
            console.error('Erro ao adicionar à sacola:', err);
            alert('Não foi possível adicionar o produto à sacola no momento.');
        });
    }
</script>

<?php
require_once 'inc/footer.php';
?>
