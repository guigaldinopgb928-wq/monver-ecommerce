<?php
// admin/products.php
// Gerenciamento do Catálogo de Produtos — MONVER Admin

require_once 'auth.php';
check_admin_auth();

$errorMsg = "";
$successMsg = "";

// AÇÃO: EXCLUIR PRODUTO
if (isset($_GET['action']) && $_GET['action'] === 'delete') {
    $pId = (int)($_GET['id'] ?? 0);
    if ($pId > 0) {
        try {
            $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
            $stmt->execute([$pId]);
            $successMsg = "Produto excluído com sucesso do catálogo.";
        } catch (PDOException $e) {
            $errorMsg = "Não foi possível excluir o produto (ele pode estar associado a pedidos existentes).";
        }
    }
}

// AÇÃO: SALVAR CADASTRO OU EDIÇÃO
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['btn_save_product'])) {
    $pId = (int)($_POST['product_id'] ?? 0);
    $name = sanitize_input($_POST['name'] ?? '');
    $category = sanitize_input($_POST['category'] ?? '');
    $sku = sanitize_input($_POST['sku'] ?? '');
    $price = (float)($_POST['price'] ?? 0);
    $originalPrice = !empty($_POST['original_price']) ? (float)$_POST['original_price'] : null;
    $stock = (int)($_POST['stock'] ?? 0);
    $color = sanitize_input($_POST['color'] ?? '');
    $sizes = sanitize_input($_POST['sizes'] ?? '');
    $type = sanitize_input($_POST['type'] ?? 'physical');
    $description = sanitize_input($_POST['description'] ?? '');
    $imageUrl = sanitize_input($_POST['image_url'] ?? 'assets/products/essential_slim_fit.jpg');

    // Gerar Slug automático com base no nome
    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $name)));

    if (empty($name) || empty($sku) || $price <= 0 || empty($category)) {
        $errorMsg = "Por favor, preencha todos os campos obrigatórios.";
    } else {
        try {
            if ($pId > 0) {
                // Editar
                $stmt = $pdo->prepare("UPDATE products SET name = ?, slug = ?, sku = ?, price = ?, original_price = ?, stock = ?, color = ?, sizes = ?, type = ?, description = ?, image_url = ? WHERE id = ?");
                $stmt->execute([$name, $slug, $sku, $price, $originalPrice, $stock, $color, $sizes, $type, $description, $imageUrl, $pId]);
                $successMsg = "Produto atualizado com sucesso.";
            } else {
                // Cadastrar novo
                $stmt = $pdo->prepare("INSERT INTO products (name, slug, sku, price, original_price, stock, color, sizes, type, description, image_url) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                $stmt->execute([$name, $slug, $sku, $price, $originalPrice, $stock, $color, $sizes, $type, $description, $imageUrl]);
                $successMsg = "Novo produto adicionado com sucesso ao catálogo.";
            }
        } catch (PDOException $e) {
            $errorMsg = "Erro ao salvar no banco de dados. Verifique se o SKU informado é único.";
        }
    }
}

// BUSCAR PRODUTOS
try {
    $stmt = $pdo->prepare("SELECT * FROM products ORDER BY id DESC");
    $stmt->execute();
    $products = $stmt->fetchAll();
} catch (PDOException $e) {
    $products = [];
}

// BUSCAR DADOS DE PRODUTO PARA EDIÇÃO (SE SOLICITADO)
$editProduct = null;
if (isset($_GET['action']) && $_GET['action'] === 'edit') {
    $editId = (int)($_GET['id'] ?? 0);
    if ($editId > 0) {
        foreach ($products as $p) {
            if ($p['id'] === $editId) {
                $editProduct = $p;
                break;
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catálogo de Produtos — MONVER Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="../assets/css/custom.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        deep: '#050505',
                        card: '#0d0d0d',
                        border: '#1a1a1a',
                        gold: '#c5a880',
                        muted: '#8e8e93',
                    },
                    fontFamily: {
                        serif: ['Cormorant Garamond', 'serif'],
                        sans: ['Plus Jakarta Sans', 'sans-serif'],
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-deep text-white font-sans-clean">

    <!-- Header do Painel -->
    <header class="bg-[#080808] border-b border-border py-4 px-6 lg:px-12 flex items-center justify-between">
        <div class="flex items-center space-x-6">
            <img src="../logo_monver_m.svg" alt="MONVER" class="h-8 w-auto">
            <span class="text-xs font-semibold tracking-[0.25em] text-gray-500 uppercase">Administração</span>
        </div>
        <div class="flex items-center space-x-6 text-[10px] tracking-widest uppercase font-semibold text-gray-400">
            <span>Olá, <span class="text-white"><?= h($_SESSION['admin_name']) ?></span></span>
            <a href="index.php?action=logout" class="text-red-500 hover:text-red-400 transition-colors">Sair</a>
        </div>
    </header>

    <!-- Layout Container Principal -->
    <div class="max-w-7xl mx-auto px-6 lg:px-12 py-12 grid grid-cols-1 lg:grid-cols-12 gap-12">
        
        <!-- Menu Lateral (Admin) - 3 Colunas -->
        <nav class="lg:col-span-3 bg-card border border-border divide-y divide-border/60 uppercase font-semibold tracking-widest text-xs rounded-sm h-fit">
            <a href="index.php" class="block p-5 text-gray-500 hover:text-white transition-colors">Dashboard</a>
            <a href="products.php" class="block p-5 text-white bg-deep border-l-2 border-gold">Produtos</a>
            <a href="orders.php" class="block p-5 text-gray-500 hover:text-white transition-colors">Pedidos</a>
            <a href="customers.php" class="block p-5 text-gray-500 hover:text-white transition-colors">Clientes</a>
            <a href="../index.php" class="block p-5 text-gold hover:text-white transition-colors border-t border-border">Ir para a Loja</a>
        </nav>

        <!-- Conteúdo Principal - 9 Colunas -->
        <main class="lg:col-span-9 space-y-12">
            
            <!-- Mensagens de Status -->
            <?php if (!empty($errorMsg)): ?>
                <div class="bg-red-950/20 border border-red-500/30 p-4 text-center text-xs tracking-widest uppercase text-red-400">
                    <?= $errorMsg ?>
                </div>
            <?php endif; ?>
            <?php if (!empty($successMsg)): ?>
                <div class="bg-green-950/20 border border-green-500/30 p-4 text-center text-xs tracking-widest uppercase text-green-400">
                    <?= $successMsg ?>
                </div>
            <?php endif; ?>

            <!-- Formulário de Produto (Escondido ou Ativo para Edição/Cadastro) -->
            <div class="bg-card border border-border p-6 lg:p-8 rounded-sm space-y-6">
                <h3 class="text-xs font-semibold tracking-widest text-white uppercase border-b border-border pb-4">
                    <?= $editProduct ? 'Editar Produto: ' . h($editProduct['name']) : 'Cadastrar Novo Produto' ?>
                </h3>
                
                <form action="products.php" method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-6 text-[10px] tracking-widest uppercase text-gray-500 font-semibold">
                    <input type="hidden" name="product_id" value="<?= $editProduct ? $editProduct['id'] : 0 ?>">

                    <div class="space-y-1.5 md:col-span-2">
                        <label class="block">Nome do Produto *</label>
                        <input type="text" name="name" required value="<?= $editProduct ? h($editProduct['name']) : '' ?>" class="w-full bg-deep border border-border focus:border-gold py-2.5 px-4 text-xs text-white placeholder-gray-800 focus:outline-none transition-colors">
                    </div>

                    <div class="space-y-1.5">
                        <label class="block">Categoria *</label>
                        <input type="text" name="category" required placeholder="EX: Camisetas, Blazers..." value="<?= $editProduct ? h($editProduct['category']) : '' ?>" class="w-full bg-deep border border-border focus:border-gold py-2.5 px-4 text-xs text-white placeholder-gray-800 focus:outline-none transition-colors">
                    </div>

                    <div class="space-y-1.5">
                        <label class="block">SKU * (Único)</label>
                        <input type="text" name="sku" required placeholder="EX: MV-TSH-ESS-001" value="<?= $editProduct ? h($editProduct['sku']) : '' ?>" class="w-full bg-deep border border-border focus:border-gold py-2.5 px-4 text-xs text-white placeholder-gray-800 focus:outline-none transition-colors">
                    </div>

                    <div class="space-y-1.5">
                        <label class="block">Preço (R$) *</label>
                        <input type="number" step="0.01" name="price" required value="<?= $editProduct ? $editProduct['price'] : '' ?>" class="w-full bg-deep border border-border focus:border-gold py-2.5 px-4 text-xs text-white placeholder-gray-800 focus:outline-none transition-colors">
                    </div>

                    <div class="space-y-1.5">
                        <label class="block">Preço Antigo (R$)</label>
                        <input type="number" step="0.01" name="original_price" value="<?= $editProduct ? $editProduct['original_price'] : '' ?>" class="w-full bg-deep border border-border focus:border-gold py-2.5 px-4 text-xs text-white placeholder-gray-800 focus:outline-none transition-colors">
                    </div>

                    <div class="space-y-1.5">
                        <label class="block">Estoque (Qtd)</label>
                        <input type="number" name="stock" value="<?= $editProduct ? $editProduct['stock'] : 0 ?>" class="w-full bg-deep border border-border focus:border-gold py-2.5 px-4 text-xs text-white placeholder-gray-800 focus:outline-none transition-colors">
                    </div>

                    <div class="space-y-1.5">
                        <label class="block">Cores (Separadas por vírgula)</label>
                        <input type="text" name="color" placeholder="Preto Absoluto, Branco Off-White..." value="<?= $editProduct ? h($editProduct['color']) : '' ?>" class="w-full bg-deep border border-border focus:border-gold py-2.5 px-4 text-xs text-white placeholder-gray-800 focus:outline-none transition-colors">
                    </div>

                    <div class="space-y-1.5">
                        <label class="block">Tamanhos (Separados por vírgula)</label>
                        <input type="text" name="sizes" placeholder="P, M, G, GG..." value="<?= $editProduct ? h($editProduct['sizes']) : '' ?>" class="w-full bg-deep border border-border focus:border-gold py-2.5 px-4 text-xs text-white placeholder-gray-800 focus:outline-none transition-colors">
                    </div>

                    <div class="space-y-1.5">
                        <label class="block">Tipo de Produto</label>
                        <select name="type" class="w-full bg-deep border border-border focus:border-gold py-2.5 px-4 text-xs text-white focus:outline-none transition-colors">
                            <option value="physical" <?= ($editProduct && $editProduct['type'] === 'physical') ? 'selected' : '' ?>>Físico (Vestuário/Acessórios)</option>
                            <option value="digital" <?= ($editProduct && $editProduct['type'] === 'digital') ? 'selected' : '' ?>>Digital (Infoproduto/Ebook)</option>
                        </select>
                    </div>

                    <div class="space-y-1.5 md:col-span-2">
                        <label class="block">Caminho da Imagem</label>
                        <input type="text" name="image_url" value="<?= $editProduct ? h($editProduct['image_url']) : 'assets/products/essential_slim_fit.jpg' ?>" class="w-full bg-deep border border-border focus:border-gold py-2.5 px-4 text-xs text-white placeholder-gray-800 focus:outline-none transition-colors">
                    </div>

                    <div class="space-y-1.5 md:col-span-2">
                        <label class="block">Descrição Editorial *</label>
                        <textarea name="description" required rows="4" class="w-full bg-deep border border-border focus:border-gold py-3 px-4 text-xs text-white placeholder-gray-800 focus:outline-none transition-colors leading-relaxed uppercase font-light"><?= $editProduct ? h($editProduct['description']) : '' ?></textarea>
                    </div>

                    <div class="md:col-span-2 flex justify-end space-x-4 pt-4">
                        <?php if ($editProduct): ?>
                            <a href="products.php" class="btn-monver-secondary py-3 px-6 text-[10px] tracking-widest font-bold uppercase">Cancelar</a>
                        <?php endif; ?>
                        <button type="submit" name="btn_save_product" class="btn-monver-primary py-3 px-8 text-[10px] tracking-widest font-bold uppercase">
                            <?= $editProduct ? 'Salvar Alterações' : 'Cadastrar Produto' ?>
                        </button>
                    </div>
                </form>
            </div>

            <!-- Listagem Geral de Produtos -->
            <div class="bg-card border border-border p-6 lg:p-8 rounded-sm space-y-6">
                <h3 class="text-xs font-semibold tracking-widest text-white uppercase border-b border-border pb-4">Itens Cadastrados</h3>
                
                <div class="overflow-x-auto no-scrollbar">
                    <table class="w-full text-xs text-left tracking-wider text-gray-400 border-collapse">
                        <thead>
                            <tr class="border-b border-border text-white font-bold uppercase text-[9px]">
                                <th class="py-3 px-2">SKU</th>
                                <th class="py-3 px-2">Produto</th>
                                <th class="py-3 px-2">Categoria</th>
                                <th class="py-3 px-2">Estoque</th>
                                <th class="py-3 px-2">Preço</th>
                                <th class="py-3 px-2 text-right">Ações</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-border/50">
                            <?php foreach ($products as $prod): ?>
                                <tr class="hover:bg-deep/40 transition-colors">
                                    <td class="py-4 px-2 uppercase font-medium"><?= h($prod['sku']) ?></td>
                                    <td class="py-4 px-2 font-bold text-white uppercase"><?= h($prod['name']) ?></td>
                                    <td class="py-4 px-2 uppercase text-[10px]"><?= h($prod['category']) ?></td>
                                    <td class="py-4 px-2">
                                        <span class="font-semibold <?= $prod['stock'] < 10 ? 'text-red-400' : 'text-gray-400' ?>">
                                            <?= $prod['type'] === 'digital' ? 'Infinito' : $prod['stock'] . ' Unidades' ?>
                                        </span>
                                    </td>
                                    <td class="py-4 px-2 font-bold text-white">R$ <?= number_format($prod['price'], 2, ',', '.') ?></td>
                                    <td class="py-4 px-2 text-right space-x-3 font-semibold uppercase text-[9px] tracking-widest shrink-0">
                                        <a href="products.php?action=edit&id=<?= $prod['id'] ?>" class="text-gold hover:text-white transition-colors">Editar</a>
                                        <a href="products.php?action=delete&id=<?= $prod['id'] ?>" onclick="return confirm('Deseja excluir este produto do catálogo?')" class="text-red-500 hover:text-red-400 transition-colors">Excluir</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </main>

    </div>

</body>
</html>
