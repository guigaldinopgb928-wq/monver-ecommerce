<?php
// mp_callback.php
// Retorno do Gateway de Pagamento e Confirmação de Ordem — MONVER

require_once 'inc/db.php';

$orderId = isset($_GET['order_id']) ? (int)$_GET['order_id'] : 0;
$status = isset($_GET['status']) ? sanitize_input($_GET['status']) : '';
$simulatedMethod = isset($_GET['simulated_method']) ? sanitize_input($_GET['simulated_method']) : '';

if ($orderId <= 0) {
    header("Location: index.php");
    exit;
}

// Buscar o pedido para confirmação
try {
    $stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ?");
    $stmt->execute([$orderId]);
    $order = $stmt->fetch();
} catch (PDOException $e) {
    $order = null;
}

if (!$order) {
    die("Pedido não encontrado.");
}

$pageTitle = "Processando Pagamento";
$isApproved = false;
$isPending = false;
$isFailed = false;

// Lógica de Processamento
if (!empty($simulatedMethod)) {
    // APROVAÇÃO VIA SIMULADOR LOCAL
    try {
        $pdo->beginTransaction();

        // Atualizar status do pedido
        $stmtUpdate = $pdo->prepare("UPDATE orders SET payment_status = 'approved', payment_method = ? WHERE id = ?");
        $stmtUpdate->execute([$simulatedMethod, $orderId]);

        // Registrar transação na tabela de pagamentos
        $stmtPay = $pdo->prepare("INSERT INTO payments (order_id, transaction_id, status, payment_type, amount) VALUES (?, ?, 'approved', ?, ?)");
        $txId = 'SIM-' . strtoupper(bin2hex(random_bytes(6)));
        $stmtPay->execute([$orderId, $txId, $simulatedMethod, $order['total']]);

        $pdo->commit();
        $isApproved = true;
        $pageTitle = "Pagamento Confirmado";
    } catch (PDOException $e) {
        $pdo->rollBack();
        $isFailed = true;
        $pageTitle = "Erro ao Processar Transação";
    }
} else {
    // RETORNO DO MERCADO PAGO OFICIAL
    // No Checkout Pro, se o retorno for aprovado, o status virá como 'approved' ou 'success'
    if ($status === 'success' || $status === 'approved') {
        try {
            $stmtUpdate = $pdo->prepare("UPDATE orders SET payment_status = 'approved', payment_method = 'Mercado Pago' WHERE id = ?");
            $stmtUpdate->execute([$orderId]);
            
            // Gravar pagamento se não houver um
            $stmtCheck = $pdo->prepare("SELECT id FROM payments WHERE order_id = ?");
            $stmtCheck->execute([$orderId]);
            if (!$stmtCheck->fetch()) {
                $stmtPay = $pdo->prepare("INSERT INTO payments (order_id, transaction_id, status, payment_type, amount) VALUES (?, ?, 'approved', 'Mercado Pago', ?)");
                $txId = $_GET['payment_id'] ?? ('MP-' . strtoupper(bin2hex(random_bytes(6))));
                $stmtPay->execute([$orderId, $txId, $order['total']]);
            }

            $isApproved = true;
            $pageTitle = "Pagamento Confirmado";
        } catch (PDOException $e) {
            $isFailed = true;
            $pageTitle = "Erro ao Atualizar Pedido";
        }
    } else if ($status === 'pending') {
        $isPending = true;
        $pageTitle = "Pagamento Pendente";
    } else {
        $isFailed = true;
        $pageTitle = "Pagamento Recusado";
    }
}

// Verificar se o pedido aprovado contém o infoproduto digital "Disciplina Não É Motivação"
$hasDigitalProduct = false;
if ($isApproved) {
    try {
        $stmtItems = $pdo->prepare("SELECT p.type FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id = ? AND p.type = 'digital'");
        $stmtItems->execute([$orderId]);
        if ($stmtItems->fetch()) {
            $hasDigitalProduct = true;
        }
    } catch (PDOException $e) {
        // Silencioso
    }
}

require_once 'inc/header.php';
?>

<div class="max-w-3xl mx-auto px-6 lg:px-16 py-40">
    
    <div class="bg-card border border-border p-8 lg:p-12 text-center space-y-8" data-aos="zoom-in">
        
        <?php if ($isApproved): ?>
            <!-- Sucesso -->
            <div class="w-16 h-16 bg-gold/10 border border-gold/30 rounded-full flex items-center justify-center mx-auto text-gold">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            
            <div class="space-y-3">
                <h1 class="font-serif-luxury text-3xl lg:text-4xl text-white tracking-widest uppercase">Visual Elevado.</h1>
                <p class="text-xs text-gray-500 tracking-wider uppercase">Seu pagamento para o pedido #<?= $orderId ?> foi confirmado com sucesso.</p>
            </div>

            <p class="text-xs text-gray-400 leading-relaxed tracking-wide uppercase max-w-md mx-auto">
                Nossa alfaiataria já está preparando sua embalagem premium. Você receberá atualizações de rastreamento no seu e-mail cadastrado.
            </p>

            <?php if ($hasDigitalProduct): ?>
                <!-- Liberação do Infoproduto -->
                <div class="bg-deep border border-gold/20 p-6 space-y-4 max-w-md mx-auto">
                    <span class="text-[10px] tracking-widest text-gold font-bold uppercase block">Trilha de Elevação Liberada</span>
                    <h3 class="font-serif-luxury text-xl text-white tracking-wide uppercase">Disciplina Não É Motivação</h3>
                    <p class="text-[10px] text-gray-500 tracking-wider uppercase">Seu ebook e arquivos adicionais de áudio estão disponíveis para download imediato.</p>
                    <a href="<?= BASE_URL ?>profile.php?tab=downloads" class="btn-monver-primary py-3 px-6 text-[10px] tracking-[0.25em] uppercase font-bold inline-block w-full text-center">
                        Acessar Downloads
                    </a>
                </div>
            <?php endif; ?>

            <div class="pt-4 flex flex-col sm:flex-row items-center justify-center gap-4">
                <a href="<?= BASE_URL ?>profile.php?tab=orders" class="btn-monver-secondary py-3.5 px-8 text-xs tracking-widest uppercase font-bold w-full sm:w-auto">Meus Pedidos</a>
                <a href="<?= BASE_URL ?>index.php" class="btn-monver-primary py-3.5 px-8 text-xs tracking-widest uppercase font-bold w-full sm:w-auto">Voltar ao Início</a>
            </div>

        <?php elseif ($isPending): ?>
            <!-- Pendente -->
            <div class="w-16 h-16 bg-yellow-500/10 border border-yellow-500/30 rounded-full flex items-center justify-center mx-auto text-yellow-500">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            
            <div class="space-y-3">
                <h1 class="font-serif-luxury text-3xl lg:text-4xl text-white tracking-widest uppercase">Pagamento em Análise</h1>
                <p class="text-xs text-gray-500 tracking-wider uppercase">O Mercado Pago está processando a transação do pedido #<?= $orderId ?>.</p>
            </div>

            <p class="text-xs text-gray-400 leading-relaxed tracking-wide uppercase max-w-md mx-auto">
                Assim que a instituição financeira aprovar a transação, seu status será atualizado automaticamente em seu painel.
            </p>

            <div class="pt-4">
                <a href="<?= BASE_URL ?>profile.php?tab=orders" class="btn-monver-primary py-3.5 px-8 text-xs tracking-widest uppercase font-bold inline-block">Acompanhar Pedido</a>
            </div>

        <?php else: ?>
            <!-- Falha -->
            <div class="w-16 h-16 bg-red-500/10 border border-red-500/30 rounded-full flex items-center justify-center mx-auto text-red-500">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                </svg>
            </div>
            
            <div class="space-y-3">
                <h1 class="font-serif-luxury text-3xl lg:text-4xl text-white tracking-widest uppercase">Transação Não Concluída</h1>
                <p class="text-xs text-gray-500 tracking-wider uppercase">Não conseguimos processar o pagamento para o pedido #<?= $orderId ?>.</p>
            </div>

            <p class="text-xs text-gray-400 leading-relaxed tracking-wide uppercase max-w-md mx-auto">
                O pagamento foi rejeitado pela operadora financeira ou cancelado durante o checkout.
            </p>

            <div class="pt-4 flex flex-col sm:flex-row items-center justify-center gap-4">
                <a href="<?= BASE_URL ?>checkout.php" class="btn-monver-primary py-3.5 px-8 text-xs tracking-widest uppercase font-bold w-full sm:w-auto">Tentar Novamente</a>
                <a href="<?= BASE_URL ?>index.php" class="btn-monver-secondary py-3.5 px-8 text-xs tracking-widest uppercase font-bold w-full sm:w-auto">Voltar ao Início</a>
            </div>

        <?php endif; ?>

    </div>

</div>

<?php
require_once 'inc/footer.php';
?>
