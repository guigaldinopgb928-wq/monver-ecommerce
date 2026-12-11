<?php
// profile.php
// Dashboard do Cliente — MONVER Elite Club

require_once 'inc/db.php';

if (!is_logged_in()) {
    header("Location: auth/login.php");
    exit;
}

$userId = $_SESSION['user_id'];
$userName = $_SESSION['user_name'];
$userEmail = $_SESSION['user_email'];

// Definir aba ativa
$activeTab = isset($_GET['tab']) ? sanitize_input($_GET['tab']) : 'orders';

// Buscar pedidos
try {
    $stmtOrders = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY id DESC");
    $stmtOrders->execute([$userId]);
    $orders = $stmtOrders->fetchAll();
} catch (PDOException $e) {
    $orders = [];
}

// Buscar favoritos
try {
    $stmtFavs = $pdo->prepare("
        SELECT p.* FROM favorites f 
        JOIN products p ON f.product_id = p.id 
        WHERE f.user_id = ?
    ");
    $stmtFavs->execute([$userId]);
    $favorites = $stmtFavs->fetchAll();
} catch (PDOException $e) {
    $favorites = [];
}

// Buscar infoprodutos comprados e aprovados para a aba de downloads
$downloads = [];
try {
    $stmtDown = $pdo->prepare("
        SELECT p.name, p.sku, o.id as order_id, o.created_at 
        FROM order_items oi
        JOIN orders o ON oi.order_id = o.id
        JOIN products p ON oi.product_id = p.id
        WHERE o.user_id = ? AND o.payment_status = 'approved' AND p.type = 'digital'
    ");
    $stmtDown->execute([$userId]);
    $downloads = $stmtDown->fetchAll();
} catch (PDOException $e) {
    $downloads = [];
}

// Calcular nível no Monver Elite Club
$totalSpent = 0;
foreach ($orders as $o) {
    if ($o['payment_status'] === 'approved') {
        $totalSpent += $o['total'];
    }
}

$clubLevel = "Iniciante";
$clubColor = "text-gray-500";
if (!empty($downloads)) {
    $clubLevel = "Membro Fundador";
    $clubColor = "text-gold";
} else if ($totalSpent >= 2000) {
    $clubLevel = "Membro Black Diamante";
    $clubColor = "text-white font-black tracking-[0.2em] shadow-sm";
} else if ($totalSpent >= 1000) {
    $clubLevel = "Membro Ouro";
    $clubColor = "text-gold font-bold";
} else if ($totalSpent > 0) {
    $clubLevel = "Membro Prata";
    $clubColor = "text-gray-300 font-semibold";
}

// Lidar com simulação de download do PDF do Ebook
if ($activeTab === 'download_file' && isset($_GET['sku'])) {
    $sku = sanitize_input($_GET['sku']);
    
    // Validar se ele realmente comprou e aprovou esse SKU digital
    $hasRight = false;
    foreach ($downloads as $d) {
        if ($d['sku'] === $sku) $hasRight = true;
    }

    if ($hasRight) {
        // Enviar cabeçalhos para download de arquivo emulado
        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="MONVER_Disciplina_Nao_E_Motivacao.pdf"');
        echo "%PDF-1.4\n%... [MONVER PREMIUM EBOOK FILE DATA] ...\n";
        echo "Este e um PDF emulado de luxo do Ebook MONVER: DISCIPLINA NAO E MOTIVACAO.\n";
        echo "Obrigado por elevar seu visual e mente conosco.";
        exit;
    } else {
        die("Acesso negado para este download.");
    }
}

require_once 'inc/header.php';
?>

<div class="max-w-7xl mx-auto px-6 lg:px-16 py-32">
    
    <!-- Topo Dashboard -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between border-b border-border pb-10 mb-12 gap-6">
        <div class="space-y-2">
            <span class="text-xs tracking-[0.3em] text-gold font-semibold uppercase">Painel do Membro</span>
            <h1 class="font-serif-luxury text-3xl lg:text-4xl text-white uppercase tracking-widest">Saudações, <?= h(explode(' ', $userName)[0]) ?></h1>
            <p class="text-xs text-gray-500 tracking-wider uppercase">Cadastro: <?= h($userEmail) ?></p>
        </div>
        <!-- Status do Clube -->
        <div class="bg-card border border-border p-4 rounded-sm flex items-center space-x-4">
            <div class="w-8 h-8 rounded-full bg-gold/10 border border-gold/30 flex items-center justify-center text-gold">
                M
            </div>
            <div>
                <span class="text-[9px] tracking-widest text-gray-500 uppercase block">Monver Elite Club</span>
                <span class="text-xs font-semibold uppercase <?= $clubColor ?>"><?= $clubLevel ?></span>
            </div>
        </div>
    </div>

    <!-- Layout Grid Dashboard -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
        
        <!-- Menu Lateral (Aba Seletores) - 3 Colunas -->
        <div class="lg:col-span-3 bg-card border border-border divide-y divide-border/60 uppercase font-semibold tracking-widest text-xs">
            <a href="profile.php?tab=orders" class="block p-5 hover:text-gold transition-colors <?= $activeTab === 'orders' ? 'text-white bg-deep border-l-2 border-gold' : 'text-gray-500' ?>">Meus Pedidos</a>
            <a href="profile.php?tab=favorites" class="block p-5 hover:text-gold transition-colors <?= $activeTab === 'favorites' ? 'text-white bg-deep border-l-2 border-gold' : 'text-gray-500' ?>">Lista de Desejos</a>
            <a href="profile.php?tab=downloads" class="block p-5 hover:text-gold transition-colors <?= $activeTab === 'downloads' ? 'text-white bg-deep border-l-2 border-gold' : 'text-gray-500' ?>">Downloads Digitais</a>
            <a href="profile.php?tab=club" class="block p-5 hover:text-gold transition-colors <?= $activeTab === 'club' ? 'text-white bg-deep border-l-2 border-gold' : 'text-gray-500' ?>">Monver Elite Club</a>
            <a href="auth/logout.php" class="block p-5 hover:text-red-500 transition-colors text-gray-500">Sair da Conta</a>
        </div>

        <!-- Conteúdo Ativo (Esquerda) - 9 Colunas -->
        <div class="lg:col-span-9 space-y-8">
            
            <!-- ABA: PEDIDOS -->
            <?php if ($activeTab === 'orders'): ?>
                <div class="space-y-6">
                    <h2 class="font-serif-luxury text-2xl tracking-widest text-white uppercase border-b border-border pb-4">Histórico de Pedidos</h2>
                    
                    <?php if (!empty($orders)): ?>
                        <div class="space-y-6">
                            <?php foreach ($orders as $order): ?>
                                <div class="bg-card border border-border p-6 lg:p-8 space-y-6 rounded-sm">
                                    <div class="flex flex-wrap items-center justify-between gap-4 border-b border-border pb-4 text-[10px] tracking-widest uppercase font-semibold text-gray-500">
                                        <div>Pedido <span class="text-white font-bold">#<?= $order['id'] ?></span></div>
                                        <div>Data: <span class="text-white"><?= date('d/m/Y H:i', strtotime($order['created_at'])) ?></span></div>
                                        <div>Status: 
                                            <span class="px-2.5 py-0.5 rounded-full text-[9px] font-bold 
                                                <?= $order['payment_status'] === 'approved' ? 'bg-green-950/40 text-green-400 border border-green-500/20' : 
                                                   ($order['payment_status'] === 'pending' ? 'bg-yellow-950/40 text-yellow-400 border border-yellow-500/20' : 'bg-red-950/40 text-red-400 border border-red-500/20') ?>">
                                                <?= $order['payment_status'] === 'approved' ? 'Aprovado' : ($order['payment_status'] === 'pending' ? 'Pendente' : 'Recusado') ?>
                                            </span>
                                        </div>
                                    </div>

                                    <!-- Itens do Pedido -->
                                    <div class="space-y-4">
                                        <?php
                                        // Buscar itens deste pedido específico
                                        try {
                                            $stmtItems = $pdo->prepare("
                                                SELECT oi.*, p.name 
                                                FROM order_items oi 
                                                JOIN products p ON oi.product_id = p.id 
                                                WHERE oi.order_id = ?
                                            ");
                                            $stmtItems->execute([$order['id']]);
                                            $items = $stmtItems->fetchAll();
                                        } catch (PDOException $e) {
                                            $items = [];
                                        }
                                        foreach ($items as $item):
                                        ?>
                                            <div class="flex justify-between items-center text-xs tracking-wider uppercase">
                                                <div class="space-y-1">
                                                    <span class="text-white block font-medium"><?= h($item['name']) ?> <span class="text-gray-500">x<?= $item['quantity'] ?></span></span>
                                                    <span class="text-[9px] text-gray-500 block">Tam: <?= h($item['selected_size']) ?> | Cor: <?= h($item['selected_color']) ?></span>
                                                </div>
                                                <span class="text-white font-semibold">R$ <?= number_format($item['price'] * $item['quantity'], 2, ',', '.') ?></span>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>

                                    <!-- Total e Envio -->
                                    <div class="border-t border-border pt-4 flex flex-wrap items-center justify-between gap-4 text-xs tracking-widest uppercase">
                                        <div class="text-[10px] text-gray-500">Método de pagamento: <span class="text-white font-semibold"><?= h($order['payment_method'] ?? 'Não especificado') ?></span></div>
                                        <div class="font-bold text-white text-sm">Total: R$ <?= number_format($order['total'], 2, ',', '.') ?></div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <p class="text-xs text-gray-500 tracking-widest uppercase py-10">Você ainda não realizou nenhum pedido em nosso ateliê.</p>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <!-- ABA: FAVORITOS -->
            <?php if ($activeTab === 'favorites'): ?>
                <div class="space-y-6">
                    <h2 class="font-serif-luxury text-2xl tracking-widest text-white uppercase border-b border-border pb-4">Lista de Desejos</h2>
                    
                    <?php if (!empty($favorites)): ?>
                        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
                            <?php foreach ($favorites as $product): ?>
                                <div class="product-card group relative space-y-4">
                                    <div class="zoom-editorial-container aspect-[3/4] w-full bg-deep border border-border relative flex items-center justify-center">
                                        <button onclick="toggleFavorite(<?= $product['id'] ?>, this); setTimeout(() => window.location.reload(), 300);" data-favorite-btn="<?= $product['id'] ?>" class="absolute top-4 right-4 z-20 bg-deep/60 backdrop-blur-md p-2.5 rounded-full border border-white/5 text-red-500">
                                            <svg class="w-4 h-4 text-red-500" fill="currentColor" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                                            </svg>
                                        </button>
                                        <a href="product.php?id=<?= $product['id'] ?>" class="block w-full h-full">
                                            <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent z-10 opacity-60"></div>
                                            <div class="concrete-overlay z-1"></div>
                                            <div class="absolute inset-0 bg-gradient-to-tr from-[#121212] via-[#090909] to-[#1F1F1F] flex flex-col items-center justify-between p-6 select-none z-0 zoom-editorial-img">
                                                <div class="text-[9px] tracking-[0.25em] text-gray-600 font-bold uppercase self-start">MONVER SYSTEM</div>
                                                <div class="font-serif-luxury text-xl text-center text-gray-400 tracking-wider max-w-[150px] leading-tight"><?= h($product['name']) ?></div>
                                                <div class="text-[9px] tracking-[0.2em] text-gold font-bold uppercase self-end">Favorite</div>
                                            </div>
                                        </a>
                                    </div>
                                    <div class="px-1 flex justify-between items-start text-xs tracking-wider">
                                        <h3 class="font-semibold text-gray-300 group-hover:text-white uppercase"><?= h($product['name']) ?></h3>
                                        <span class="font-bold text-white">R$ <?= number_format($product['price'], 2, ',', '.') ?></span>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <p class="text-xs text-gray-500 tracking-widest uppercase py-10">Sua lista de desejos está vazia.</p>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <!-- ABA: DOWNLOADS -->
            <?php if ($activeTab === 'downloads'): ?>
                <div class="space-y-6">
                    <h2 class="font-serif-luxury text-2xl tracking-widest text-white uppercase border-b border-border pb-4">Downloads Digitais</h2>
                    
                    <?php if (!empty($downloads)): ?>
                        <div class="space-y-4">
                            <?php foreach ($downloads as $down): ?>
                                <div class="bg-card border border-border p-6 flex flex-col sm:flex-row items-center justify-between gap-6 rounded-sm">
                                    <div class="space-y-2 text-center sm:text-left">
                                        <span class="text-[9px] tracking-widest text-gold font-bold uppercase block">Infoproduto Ativo</span>
                                        <h3 class="font-serif-luxury text-xl text-white tracking-wide uppercase"><?= h($down['name']) ?></h3>
                                        <p class="text-[10px] text-gray-500 tracking-wider uppercase">Adquirido no Pedido #<?= $down['order_id'] ?> em <?= date('d/m/Y', strtotime($down['created_at'])) ?></p>
                                    </div>
                                    <a href="profile.php?tab=download_file&sku=<?= urlencode($down['sku']) ?>" class="btn-monver-primary py-3.5 px-6 text-[10px] tracking-widest uppercase font-bold text-center w-full sm:w-auto">
                                        Download PDF
                                    </a>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-12 space-y-4">
                            <p class="text-xs text-gray-500 tracking-widest uppercase">Você ainda não adquiriu nenhum produto digital.</p>
                            <a href="elevacao.php" class="btn-monver-secondary py-3 px-6 text-xs tracking-widest uppercase font-bold inline-block">Adquirir Trilha Disciplina</a>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <!-- ABA: CLUB -->
            <?php if ($activeTab === 'club'): ?>
                <div class="space-y-6">
                    <h2 class="font-serif-luxury text-2xl tracking-widest text-white uppercase border-b border-border pb-4">Monver Elite Club</h2>
                    
                    <div class="bg-card border border-border p-8 space-y-8 rounded-sm">
                        <div class="space-y-2 text-center">
                            <span class="text-xs text-gold font-bold tracking-[0.2em] uppercase block">Privilégios da Irmandade</span>
                            <h3 class="font-serif-luxury text-3xl text-white uppercase tracking-widest">Postura Premium Reconhecida</h3>
                            <p class="text-xs text-gray-500 tracking-wider uppercase max-w-md mx-auto leading-relaxed mt-2">Você faz parte de um grupo restrito de homens que entendem que imagem pessoal é intenção estratégica.</p>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-6 text-xs tracking-wider uppercase text-gray-400">
                            <div class="border border-border p-6 bg-deep/40 space-y-3">
                                <h4 class="text-white font-bold tracking-widest">Nível de Membro Atual:</h4>
                                <span class="text-lg font-black <?= $clubColor ?> uppercase block"><?= $clubLevel ?></span>
                                <p class="text-[10px] text-gray-500 leading-normal uppercase">Status determinado com base no seu engajamento com a marca e aquisições.</p>
                            </div>
                            <div class="border border-border p-6 bg-deep/40 space-y-3">
                                <h4 class="text-white font-bold tracking-widest">Seus Benefícios Ativos:</h4>
                                <ul class="space-y-2 text-[10px] tracking-widest text-gray-500 font-semibold list-disc pl-4">
                                    <li>Drops Exclusivos Antecipados</li>
                                    <li>Suporte Direto com Consultor de Estilo</li>
                                    <?php if ($totalSpent >= 1000 || !empty($downloads)): ?>
                                        <li class="text-gold">Frete Premium Grátis Sem Valor Mínimo</li>
                                        <li class="text-gold">Convite para Drops Seletos Físicos</li>
                                    <?php else: ?>
                                        <li>Frete Grátis nas compras acima de R$ 500</li>
                                    <?php endif; ?>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

        </div>

    </div>

</div>

<?php
require_once 'inc/footer.php';
?>
