<?php
// admin/orders.php
// Gerenciamento e Controle de Pedidos — MONVER Admin

require_once 'auth.php';
check_admin_auth();

$errorMsg = "";
$successMsg = "";

// AÇÃO: ALTERAR STATUS DO PAGAMENTO OU DETALHES
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['btn_update_status'])) {
    $orderId = (int)($_POST['order_id'] ?? 0);
    $status = sanitize_input($_POST['status'] ?? 'pending');
    $method = sanitize_input($_POST['payment_method'] ?? '');

    if ($orderId > 0) {
        try {
            $pdo->beginTransaction();

            // Atualizar status do pedido
            $stmt = $pdo->prepare("UPDATE orders SET payment_status = ?, payment_method = ? WHERE id = ?");
            $stmt->execute([$status, $method, $orderId]);

            // Se for aprovado, garantir registro correspondente na tabela payments
            if ($status === 'approved') {
                $stmtCheck = $pdo->prepare("SELECT id FROM payments WHERE order_id = ?");
                $stmtCheck->execute([$orderId]);
                if (!$stmtCheck->fetch()) {
                    // Obter total do pedido
                    $stmtTotal = $pdo->prepare("SELECT total FROM orders WHERE id = ?");
                    $stmtTotal->execute([$orderId]);
                    $tot = $stmtTotal->fetchColumn();

                    $stmtPay = $pdo->prepare("INSERT INTO payments (order_id, transaction_id, status, payment_type, amount) VALUES (?, ?, 'approved', ?, ?)");
                    $txId = 'MAN-' . strtoupper(bin2hex(random_bytes(6)));
                    $stmtPay->execute([$orderId, $txId, $method ?: 'Manual', $tot]);
                }
            }

            $pdo->commit();
            $successMsg = "Status do pedido #$orderId atualizado com sucesso.";
        } catch (PDOException $e) {
            $pdo->rollBack();
            $errorMsg = "Erro ao atualizar status do pedido.";
        }
    }
}

// BUSCAR LISTA DE PEDIDOS GERAL
try {
    $stmt = $pdo->prepare("SELECT * FROM orders ORDER BY id DESC");
    $stmt->execute();
    $orders = $stmt->fetchAll();
} catch (PDOException $e) {
    $orders = [];
}

// DETALHES DE UM PEDIDO ESPECÍFICO
$activeOrder = null;
$orderItems = [];
$activeOrderId = isset($_GET['order_id']) ? (int)$_GET['order_id'] : 0;

if ($activeOrderId > 0) {
    foreach ($orders as $o) {
        if ($o['id'] === $activeOrderId) {
            $activeOrder = $o;
            break;
        }
    }

    if ($activeOrder) {
        try {
            // Buscar itens
            $stmtItems = $pdo->prepare("
                SELECT oi.*, p.name, p.sku 
                FROM order_items oi
                JOIN products p ON oi.product_id = p.id
                WHERE oi.order_id = ?
            ");
            $stmtItems->execute([$activeOrderId]);
            $orderItems = $stmtItems->fetchAll();
        } catch (PDOException $e) {
            $orderItems = [];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pedidos — MONVER Admin</title>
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
            <a href="products.php" class="block p-5 text-gray-500 hover:text-white transition-colors">Produtos</a>
            <a href="orders.php" class="block p-5 text-white bg-deep border-l-2 border-gold">Pedidos</a>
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

            <!-- Detalhes do Pedido Selecionado -->
            <?php if ($activeOrder): ?>
                <div class="bg-card border border-border p-6 lg:p-8 rounded-sm space-y-8" data-aos="fade-down">
                    <div class="flex items-center justify-between border-b border-border pb-4">
                        <h3 class="text-xs font-semibold tracking-widest text-white uppercase">Detalhes do Pedido #<?= $activeOrder['id'] ?></h3>
                        <a href="orders.php" class="text-[10px] tracking-widest text-gray-500 hover:text-white uppercase transition-colors underline">Voltar para a Lista</a>
                    </div>

                    <!-- Grid Info Cliente / Envio -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 text-[11px] tracking-wider uppercase text-gray-400 leading-relaxed font-light">
                        <!-- Info Cliente -->
                        <div class="space-y-3">
                            <span class="text-xs font-bold tracking-widest text-white uppercase block">Dados do Cliente</span>
                            <p>Nome: <span class="text-white font-semibold"><?= h($activeOrder['shipping_name']) ?></span></p>
                            <p>E-mail: <span class="text-white"><?= h($activeOrder['shipping_email']) ?></span></p>
                            <p>Telefone: <span class="text-white"><?= h($activeOrder['shipping_phone']) ?></span></p>
                            <p>Registrado em: <span class="text-white"><?= date('d/m/Y H:i', strtotime($activeOrder['created_at'])) ?></span></p>
                        </div>
                        <!-- Endereço Envio -->
                        <div class="space-y-3">
                            <span class="text-xs font-bold tracking-widest text-white uppercase block">Endereço de Entrega</span>
                            <p class="leading-normal"><?= h($activeOrder['shipping_address']) ?></p>
                        </div>
                    </div>

                    <!-- Tabela de Itens Comprados -->
                    <div class="space-y-4">
                        <span class="text-xs font-bold tracking-widest text-white uppercase block">Itens da Compra</span>
                        <div class="divide-y divide-border/60">
                            <?php foreach ($orderItems as $item): ?>
                                <div class="py-4 flex justify-between items-center text-xs tracking-wider uppercase">
                                    <div class="space-y-1">
                                        <span class="text-white block font-medium"><?= h($item['name']) ?> <span class="text-gray-500">x<?= $item['quantity'] ?></span></span>
                                        <span class="text-[9px] text-gray-500 block">SKU: <?= h($item['sku']) ?> | Tam: <?= h($item['selected_size']) ?> | Cor: <?= h($item['selected_color']) ?></span>
                                    </div>
                                    <span class="text-white font-semibold">R$ <?= number_format($item['price'] * $item['quantity'], 2, ',', '.') ?></span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Alteração de Status (Formulário) -->
                    <div class="border-t border-border pt-6">
                        <span class="text-xs font-bold tracking-widest text-white uppercase block mb-4">Atualizar Transação</span>
                        
                        <form action="orders.php?order_id=<?= $activeOrderId ?>" method="POST" class="grid grid-cols-1 sm:grid-cols-3 gap-6 items-end text-[10px] tracking-widest uppercase text-gray-500 font-semibold">
                            <input type="hidden" name="order_id" value="<?= $activeOrderId ?>">

                            <div class="space-y-1.5">
                                <label class="block">Status Pagamento</label>
                                <select name="status" class="w-full bg-deep border border-border focus:border-gold py-2.5 px-4 text-xs text-white focus:outline-none transition-colors">
                                    <option value="pending" <?= $activeOrder['payment_status'] === 'pending' ? 'selected' : '' ?>>Pendente</option>
                                    <option value="approved" <?= $activeOrder['payment_status'] === 'approved' ? 'selected' : '' ?>>Aprovado</option>
                                    <option value="rejected" <?= $activeOrder['payment_status'] === 'rejected' ? 'selected' : '' ?>>Rejeitado</option>
                                    <option value="cancelled" <?= $activeOrder['payment_status'] === 'cancelled' ? 'selected' : '' ?>>Cancelado</option>
                                </select>
                            </div>

                            <div class="space-y-1.5">
                                <label class="block">Método Pagamento</label>
                                <input type="text" name="payment_method" placeholder="EX: Pix, Cartão..." value="<?= h($activeOrder['payment_method']) ?>" class="w-full bg-deep border border-border focus:border-gold py-2.5 px-4 text-xs text-white placeholder-gray-800 focus:outline-none transition-colors">
                            </div>

                            <div>
                                <button type="submit" name="btn_update_status" class="btn-monver-primary py-3.5 px-6 text-[10px] tracking-widest font-bold uppercase w-full">Salvar Status</button>
                            </div>
                        </form>
                    </div>

                </div>
            <?php endif; ?>

            <!-- Listagem Geral de Pedidos -->
            <div class="bg-card border border-border p-6 lg:p-8 rounded-sm space-y-6">
                <h3 class="text-xs font-semibold tracking-widest text-white uppercase border-b border-border pb-4">Histórico Completo de Pedidos</h3>
                
                <div class="overflow-x-auto no-scrollbar">
                    <table class="w-full text-xs text-left tracking-wider text-gray-400 border-collapse">
                        <thead>
                            <tr class="border-b border-border text-white font-bold uppercase text-[9px]">
                                <th class="py-3 px-2">Pedido</th>
                                <th class="py-3 px-2">Data</th>
                                <th class="py-3 px-2">Cliente</th>
                                <th class="py-3 px-2">Status</th>
                                <th class="py-3 px-2">Pagamento</th>
                                <th class="py-3 px-2 text-right">Total</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-border/50">
                            <?php foreach ($orders as $ord): ?>
                                <tr class="hover:bg-deep/40 transition-colors cursor-pointer <?= $activeOrderId === $ord['id'] ? 'bg-deep/50' : '' ?>" onclick="window.location.href='orders.php?order_id=<?= $ord['id'] ?>'">
                                    <td class="py-4 px-2 font-bold text-white">#<?= $ord['id'] ?></td>
                                    <td class="py-4 px-2"><?= date('d/m/Y H:i', strtotime($ord['created_at'])) ?></td>
                                    <td class="py-4 px-2 uppercase font-medium"><?= h($ord['shipping_name']) ?></td>
                                    <td class="py-4 px-2">
                                        <span class="px-2 py-0.5 rounded-full text-[9px] font-bold 
                                            <?= $ord['payment_status'] === 'approved' ? 'bg-green-950/40 text-green-400 border border-green-500/20' : 
                                               ($ord['payment_status'] === 'pending' ? 'bg-yellow-950/40 text-yellow-400 border border-yellow-500/20' : 'bg-red-950/40 text-red-400 border border-red-500/20') ?>">
                                            <?= $ord['payment_status'] === 'approved' ? 'Aprovado' : ($ord['payment_status'] === 'pending' ? 'Pendente' : 'Recusado') ?>
                                        </span>
                                    </td>
                                    <td class="py-4 px-2 uppercase text-[10px]"><?= h($ord['payment_method'] ?? 'Não especificado') ?></td>
                                    <td class="py-4 px-2 text-right font-bold text-white">R$ <?= number_format($ord['total'], 2, ',', '.') ?></td>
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
