<?php
// category.php
// Catálogo de Produtos e Categorias — MONVER

require_once 'inc/db.php';

// Pegar filtros
$activeCategory = isset($_GET['cat']) ? sanitize_input($_GET['cat']) : '';
$searchTerm = isset($_GET['search']) ? sanitize_input($_GET['search']) : '';
$activeCollection = isset($_GET['collection']) ? sanitize_input($_GET['collection']) : '';
$sort = isset($_GET['sort']) ? sanitize_input($_GET['sort']) : '';

// Construir Query dinâmica de forma segura
$query = "SELECT * FROM products WHERE type = 'physical'";
$params = [];

if (!empty($activeCategory)) {
    $query .= " AND category = ?";
    $params[] = $activeCategory;
}

if (!empty($searchTerm)) {
    $query .= " AND (name LIKE ? OR description LIKE ? OR sku LIKE ?)";
    $params[] = "%$searchTerm%";
    $params[] = "%$searchTerm%";
    $params[] = "%$searchTerm%";
}

if (!empty($activeCollection)) {
    // Mapeamento lógico de coleções premium para o seed
    if ($activeCollection === 'formalidade') {
        $query .= " AND category IN ('Blazers', 'Calças')";
    } else if ($activeCollection === 'presenca') {
        $query .= " AND category IN ('Camisetas', 'Polos')";
    } else if ($activeCollection === 'essencia') {
        $query .= " AND category IN ('Polos') OR name LIKE '%Tricot%'";
    } else if ($activeCollection === 'elegancia') {
        $query .= " AND category IN ('Acessórios', 'Calçados')";
    }
}

// Ordenação
if ($sort === 'price_asc') {
    $query .= " ORDER BY price ASC";
} else if ($sort === 'price_desc') {
    $query .= " ORDER BY price DESC";
} else {
    $query .= " ORDER BY id DESC"; // Novidades
}

try {
    $stmt = $pdo->prepare($query);
    $stmt->execute($params);
    $products = $stmt->fetchAll();
} catch (PDOException $e) {
    $products = [];
}

// Listar todas as categorias para o filtro superior
try {
    $stmtCat = $pdo->prepare("SELECT DISTINCT category FROM products WHERE type = 'physical'");
    $stmtCat->execute();
    $categoriesList = $stmtCat->fetchAll(PDO::FETCH_COLUMN);
} catch (PDOException $e) {
    $categoriesList = [];
}

require_once 'inc/header.php';
?>

<div class="max-w-7xl mx-auto px-6 lg:px-16 py-32">
    
    <!-- Cabeçalho de Categoria -->
    <div class="text-center space-y-4 mb-20">
        <h1 class="font-serif-luxury text-4xl lg:text-6xl text-white uppercase tracking-widest">
            <?php 
                if (!empty($searchTerm)) {
                    echo 'Resultado para: "' . h($searchTerm) . '"';
                } else if (!empty($activeCategory)) {
                    echo h($activeCategory);
                } else if (!empty($activeCollection)) {
                    echo h(str_replace('-', ' ', $activeCollection)) . ' Collection';
                } else {
                    echo 'O Catálogo';
                }
            ?>
        </h1>
        <p class="text-xs tracking-[0.25em] text-gray-500 font-semibold uppercase">MONVER Curated dropped items</p>
    </div>

    <!-- Barra de Filtros e Ordenação -->
    <div class="border-y border-border py-4 flex flex-col md:flex-row md:items-center md:justify-between gap-6 mb-16 text-xs font-semibold tracking-widest uppercase">
        
        <!-- Categorias (Links Rápidos) -->
        <div class="flex items-center space-x-6 overflow-x-auto no-scrollbar py-2">
            <a href="<?= BASE_URL ?>category.php" class="<?= empty($activeCategory) ? 'text-white border-b border-white' : 'text-gray-500 hover:text-white' ?> pb-1 transition-colors">Ver Tudo</a>
            <?php foreach ($categoriesList as $catName): ?>
                <a href="<?= BASE_URL ?>category.php?cat=<?= urlencode($catName) ?>" class="<?= $activeCategory === $catName ? 'text-white border-b border-white' : 'text-gray-500 hover:text-white' ?> pb-1 transition-colors"><?= h($catName) ?></a>
            <?php endforeach; ?>
        </div>

        <!-- Ordenação Dropdown -->
        <div class="flex items-center space-x-4 shrink-0">
            <span class="text-gray-500">Ordenar por:</span>
            <select onchange="applySort(this.value)" class="bg-card text-white border border-border py-2 px-4 focus:outline-none focus:border-gold transition-colors font-medium cursor-pointer tracking-wider text-[11px] uppercase">
                <option value="" <?= empty($sort) ? 'selected' : '' ?>>Novidades</option>
                <option value="price_asc" <?= $sort === 'price_asc' ? 'selected' : '' ?>>Menor Preço</option>
                <option value="price_desc" <?= $sort === 'price_desc' ? 'selected' : '' ?>>Maior Preço</option>
            </select>
        </div>

    </div>

    <!-- Grid de Produtos -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
        <?php if (!empty($products)): ?>
            <?php foreach ($products as $product): ?>
                <div class="product-card group relative space-y-4">
                    
                    <!-- Box da Imagem -->
                    <div class="zoom-editorial-container aspect-[3/4] w-full bg-card border border-border relative flex items-center justify-center">
                        <!-- Favorito Rápido -->
                        <button onclick="toggleFavorite(<?= $product['id'] ?>, this)" data-favorite-btn="<?= $product['id'] ?>" class="absolute top-4 right-4 z-20 bg-deep/60 backdrop-blur-md p-2.5 rounded-full border border-white/5 hover:bg-deep transition-all duration-300">
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                            </svg>
                        </button>

                        <a href="<?= BASE_URL ?>product.php?id=<?= $product['id'] ?>" class="block w-full h-full">
                            <div class="absolute inset-0 bg-gradient-to-tr from-black/60 via-transparent to-transparent z-10 opacity-60 group-hover:opacity-40 transition-opacity"></div>
                            <div class="concrete-overlay z-1"></div>
                            <div class="absolute inset-0 bg-gradient-to-tr from-[#121212] via-[#090909] to-[#1F1F1F] flex flex-col items-center justify-between p-6 select-none z-0 zoom-editorial-img">
                                <div class="text-[9px] tracking-[0.25em] text-gray-600 font-bold uppercase self-start">MONVER CLOTHING</div>
                                <div class="font-serif-luxury text-xl text-center text-gray-400 tracking-wider group-hover:text-white transition-colors max-w-[180px] leading-tight"><?= h($product['name']) ?></div>
                                <div class="text-[9px] tracking-[0.2em] text-gold font-bold uppercase self-end">Premium Cut</div>
                            </div>
                        </a>
                    </div>

                    <!-- Informações do Produto -->
                    <div class="px-1 flex justify-between items-start">
                        <div class="space-y-1">
                            <a href="<?= BASE_URL ?>product.php?id=<?= $product['id'] ?>" class="block">
                                <h3 class="text-xs font-semibold tracking-widest text-gray-300 group-hover:text-white transition-colors uppercase"><?= h($product['name']) ?></h3>
                            </a>
                            <p class="text-[10px] tracking-wider text-gray-500 uppercase"><?= h($product['category']) ?></p>
                        </div>
                        <div class="text-right">
                            <?php if ($product['original_price'] > $product['price']): ?>
                                <span class="text-[10px] text-gray-600 line-through tracking-wider block">R$ <?= number_format($product['original_price'], 2, ',', '.') ?></span>
                            <?php endif; ?>
                            <span class="text-xs font-bold tracking-widest text-white">R$ <?= number_format($product['price'], 2, ',', '.') ?></span>
                        </div>
                    </div>

                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-span-full text-center py-20 space-y-4">
                <p class="text-sm tracking-widest text-gray-500 uppercase">Nenhum item corresponde aos filtros selecionados.</p>
                <a href="<?= BASE_URL ?>category.php" class="btn-monver-secondary py-3 px-6 text-xs tracking-widest uppercase font-bold inline-block">Limpar Filtros</a>
            </div>
        <?php endif; ?>
    </div>

</div>

<script>
    function applySort(sortVal) {
        const urlParams = new URLSearchParams(window.location.search);
        if (sortVal) {
            urlParams.set('sort', sortVal);
        } else {
            urlParams.delete('sort');
        }
        window.location.search = urlParams.toString();
    }
</script>

<?php
require_once 'inc/footer.php';
?>
