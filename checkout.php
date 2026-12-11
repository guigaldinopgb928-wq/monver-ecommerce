<?php
// checkout.php
// Fluxo de Finalização de Pedido e Pagamento — MONVER

require_once 'inc/db.php';

$cartItems = $_SESSION['cart'] ?? [];

if (empty($cartItems)) {
    header("Location: cart.php");
    exit;
}

// Calcular Totais
$subtotal = 0;
foreach ($cartItems as $item) {
    $subtotal += $item['price'] * $item['quantity'];
}

$discount = 0;
$discountPercent = $_SESSION['coupon']['percent'] ?? 0;
if ($discountPercent > 0) {
    $discount = $subtotal * ($discountPercent / 100);
}

$shippingCost = $_SESSION['shipping']['cost'] ?? 0;
if ($shippingCost == -1) $shippingCost = 25.00; // Valor padrão se não calculado

$total = max(0, $subtotal - $discount + $shippingCost);

// Tentar auto-preencher dados se logado
$userName = '';
$userEmail = '';
$userPhone = '';

if (is_logged_in()) {
    try {
        $stmt = $pdo->prepare("SELECT name, email, phone FROM users WHERE id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        $user = $stmt->fetch();
        if ($user) {
            $userName = $user['name'];
            $userEmail = $user['email'];
            $userPhone = $user['phone'] ?? '';
        }
    } catch (PDOException $e) {
        // Silencioso
    }
}

// Processar Envio do Pedido
$orderCreated = false;
$orderId = 0;
$mpInitPoint = "";
$errorMsg = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['btn_place_order'])) {
    // Sanitização e validações
    $shipName = sanitize_input($_POST['shipping_name'] ?? '');
    $shipEmail = sanitize_input($_POST['shipping_email'] ?? '');
    $shipPhone = sanitize_input($_POST['shipping_phone'] ?? '');
    $cep = sanitize_input($_POST['cep'] ?? '');
    $address = sanitize_input($_POST['address'] ?? '');
    $number = sanitize_input($_POST['number'] ?? '');
    $complement = sanitize_input($_POST['complement'] ?? '');
    $city = sanitize_input($_POST['city'] ?? '');
    $state = sanitize_input($_POST['state'] ?? '');

    $fullAddress = "CEP: $cep, Endereço: $address, Nº: $number, Compl: $complement, Cidade: $city - $state";

    if (empty($shipName) || empty($shipEmail) || empty($shipPhone) || empty($cep) || empty($address) || empty($number) || empty($city) || empty($state)) {
        $errorMsg = "Por favor, preencha todos os campos obrigatórios de entrega.";
    } else {
        try {
            $pdo->beginTransaction();

            // 1. Criar pedido
            $userId = is_logged_in() ? $_SESSION['user_id'] : null;
            $stmt = $pdo->prepare("INSERT INTO orders (user_id, total, payment_status, shipping_name, shipping_email, shipping_phone, shipping_address) VALUES (?, ?, 'pending', ?, ?, ?, ?)");
            $stmt->execute([$userId, $total, $shipName, $shipEmail, $shipPhone, $fullAddress]);
            $orderId = $pdo->lastInsertId();

            // 2. Inserir itens
            $stmtItem = $pdo->prepare("INSERT INTO order_items (order_id, product_id, price, quantity, selected_size, selected_color) VALUES (?, ?, ?, ?, ?, ?)");
            foreach ($cartItems as $item) {
                $stmtItem->execute([
                    $orderId,
                    $item['product_id'],
                    $item['price'],
                    $item['quantity'],
                    $item['size'],
                    $item['color']
                ]);
                
                // Dar baixa no estoque do produto físico
                if ($item['type'] === 'physical') {
                    $stmtStock = $pdo->prepare("UPDATE products SET stock = GREATEST(0, stock - ?) WHERE id = ?");
                    $stmtStock->execute([$item['quantity'], $item['product_id']]);
                }
            }

            // 3. Integração com API REST do Mercado Pago (Checkout Pro via cURL)
            if (MP_ACCESS_TOKEN !== 'MP_ACCESS_TOKEN') {
                $items_mp = [];
                foreach ($cartItems as $item) {
                    $items_mp[] = [
                        "title" => $item['name'],
                        "quantity" => (int)$item['quantity'],
                        "unit_price" => (float)$item['price'],
                        "currency_id" => "BRL"
                    ];
                }

                $preference_data = [
                    "items" => $items_mp,
                    "back_urls" => [
                        "success" => BASE_URL . "mp_callback.php?status=approved&order_id=" . $orderId,
                        "pending" => BASE_URL . "mp_callback.php?status=pending&order_id=" . $orderId,
                        "failure" => BASE_URL . "mp_callback.php?status=failure&order_id=" . $orderId
                    ],
                    "auto_return" => "approved",
                    "notification_url" => BASE_URL . "mp_webhook.php",
                    "external_reference" => (string)$orderId
                ];

                $ch = curl_init("https://api.mercadopago.com/checkout/preferences");
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($ch, CURLOPT_HTTPHEADER, [
                    "Content-Type: application/json",
                    "Authorization: Bearer " . MP_ACCESS_TOKEN
                ]);
                curl_setopt($ch, CURLOPT_POST, true);
                curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($preference_data));
                $response = curl_exec($ch);
                curl_close($ch);

                if ($response) {
                    $data_mp = json_decode($response, true);
                    $mpInitPoint = $data_mp['init_point'] ?? '';
                    
                    // Salvar ID de preferência no pedido
                    if (!empty($mpInitPoint)) {
                        $prefId = $data_mp['id'] ?? '';
                        $stmtPref = $pdo->prepare("UPDATE orders SET mp_preference_id = ? WHERE id = ?");
                        $stmtPref->execute([$prefId, $orderId]);
                    }
                }
            }

            $pdo->commit();
            $orderCreated = true;

            // Limpar dados do carrinho e frete/cupom da sessão
            unset($_SESSION['cart']);
            unset($_SESSION['coupon']);
            unset($_SESSION['shipping']);

        } catch (PDOException $e) {
            $pdo->rollBack();
            $errorMsg = "Erro no servidor ao processar o seu pedido. Tente novamente.";
        }
    }
}

require_once 'inc/header.php';
?>

<div class="max-w-7xl mx-auto px-6 lg:px-16 py-32">
    
    <div class="text-center space-y-4 mb-20">
        <h1 class="font-serif-luxury text-4xl lg:text-5xl text-white uppercase tracking-widest">Finalizar Compra</h1>
        <p class="text-xs tracking-[0.25em] text-gray-500 font-semibold uppercase">Ambiente criptografado e seguro</p>
    </div>

    <?php if ($orderCreated): ?>
        <!-- Tela de Sucesso / Pagamento Simulado -->
        <div class="max-w-3xl mx-auto bg-card border border-border p-8 lg:p-12 text-center space-y-8" data-aos="zoom-in">
            <div class="w-16 h-16 bg-gold/10 border border-gold/30 rounded-full flex items-center justify-center mx-auto text-gold">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 13l4 4L19 7"></path>
                </svg>
            </div>
            
            <div class="space-y-2">
                <h2 class="font-serif-luxury text-3xl text-white tracking-widest uppercase">Pedido #<?= $orderId ?> Gerado</h2>
                <p class="text-xs text-gray-500 tracking-wider uppercase">Seu pedido foi registrado em nossa alfaiataria com sucesso.</p>
            </div>

            <!-- Total à Pagar -->
            <div class="bg-deep border border-border p-4 max-w-sm mx-auto">
                <span class="text-[10px] tracking-widest text-gray-500 uppercase block mb-1">Total a Pagar</span>
                <span class="text-xl font-bold tracking-widest text-white">R$ <?= number_format($total, 2, ',', '.') ?></span>
            </div>

            <!-- OPÇÕES DE PAGAMENTO -->
            <div class="space-y-6 pt-4 border-t border-border">
                
                <!-- 1. Canal Oficial Mercado Pago Checkout Pro (se gerado link) -->
                <?php if (!empty($mpInitPoint)): ?>
                    <div class="space-y-4">
                        <p class="text-xs text-gray-400 tracking-wider uppercase">Pague utilizando o gateway oficial Mercado Pago:</p>
                        <a href="<?= $mpInitPoint ?>" target="_blank" class="btn-monver-primary py-4 px-8 text-xs tracking-[0.2em] uppercase font-bold inline-block w-full max-w-md">
                            Pagar com Mercado Pago
                        </a>
                    </div>
                    <div class="relative flex py-3 items-center">
                        <div class="flex-grow border-t border-border"></div>
                        <span class="flex-shrink mx-4 text-[10px] text-gray-500 tracking-widest uppercase">Ou simule o pagamento</span>
                        <div class="flex-grow border-t border-border"></div>
                    </div>
                <?php endif; ?>

                <!-- 2. Simulador Interno Monver (Para facilidade de teste do usuário) -->
                <div class="space-y-6">
                    <h3 class="text-xs font-semibold tracking-widest text-white uppercase">Simulador de Pagamento Monver</h3>
                    <p class="text-[11px] text-gray-500 tracking-wider uppercase leading-relaxed max-w-md mx-auto">Esta área permite aprovar o pedido imediatamente para testar o painel administrativo e a liberação de infoprodutos.</p>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 max-w-md mx-auto">
                        <!-- Botão Pix Simulado -->
                        <button onclick="openSimulation('pix')" class="border border-border bg-deep hover:border-gold/50 py-3 text-[10px] tracking-widest uppercase font-bold transition-all text-white">PIX Simulado</button>
                        <!-- Botão Cartão Simulado -->
                        <button onclick="openSimulation('card')" class="border border-border bg-deep hover:border-gold/50 py-3 text-[10px] tracking-widest uppercase font-bold transition-all text-white">Cartão Simulado</button>
                    </div>

                    <!-- Telas de Simulação Específicas -->
                    <!-- Simulação Pix -->
                    <div id="sim-pix" class="hidden bg-deep border border-border p-6 max-w-md mx-auto space-y-4">
                        <span class="text-[10px] tracking-widest text-gold uppercase font-bold block">Chave Copia e Cola Pix</span>
                        <!-- Mockup de QR Code Pix em CSS -->
                        <div class="w-32 h-32 bg-white p-2 mx-auto flex items-center justify-center">
                            <div class="w-full h-full border-4 border-deep relative flex items-center justify-center font-bold text-deep text-[10px]">MONVER PIX</div>
                        </div>
                        <input type="text" readonly value="00020126360014br.gov.bcb.pix0114monver@clothing.com" class="w-full bg-[#121212] border border-border py-2 px-3 text-[10px] tracking-widest text-center text-gray-400 select-all outline-none">
                        <button onclick="submitSimulatedPayment('PIX')" class="btn-monver-primary py-3 px-6 text-[10px] tracking-widest uppercase font-bold inline-block w-full">Simular Aprovação Pix</button>
                    </div>

                    <!-- Simulação Cartão -->
                    <div id="sim-card" class="hidden bg-deep border border-border p-6 max-w-md mx-auto text-left space-y-4">
                        <span class="text-[10px] tracking-widest text-gold uppercase font-bold block text-center">Dados do Cartão</span>
                        <div class="space-y-3 text-[10px] tracking-widest uppercase text-gray-400">
                            <div>
                                <label class="block mb-1">Número do Cartão</label>
                                <input type="text" value="4444 4444 4444 4444" readonly class="w-full bg-[#121212] border border-border py-2 px-3 text-[10px] text-white">
                            </div>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block mb-1">Validade</label>
                                    <input type="text" value="12/29" readonly class="w-full bg-[#121212] border border-border py-2 px-3 text-[10px] text-white">
                                </div>
                                <div>
                                    <label class="block mb-1">CVV</label>
                                    <input type="text" value="999" readonly class="w-full bg-[#121212] border border-border py-2 px-3 text-[10px] text-white">
                                </div>
                            </div>
                        </div>
                        <button onclick="submitSimulatedPayment('Cartão de Crédito')" class="btn-monver-primary py-3 px-6 text-[10px] tracking-widest uppercase font-bold inline-block w-full">Simular Aprovação Cartão</button>
                    </div>

                </div>

            </div>

        </div>

        <script>
            function openSimulation(method) {
                document.getElementById('sim-pix').classList.add('hidden');
                document.getElementById('sim-card').classList.add('hidden');

                if (method === 'pix') {
                    document.getElementById('sim-pix').classList.remove('hidden');
                } else {
                    document.getElementById('sim-card').classList.remove('hidden');
                }
            }

            function submitSimulatedPayment(method) {
                // Enviar requisição para simular a aprovação do pagamento no banco de dados
                fetch('mp_callback.php?status=approved&order_id=<?= $orderId ?>&simulated_method=' + encodeURIComponent(method))
                .then(res => {
                    if (res.ok) {
                        alert('Pagamento simulado e aprovado com sucesso!');
                        window.location.href = 'profile.php?tab=orders';
                    } else {
                        alert('Erro ao processar simulação.');
                    }
                })
                .catch(err => console.error('Erro na simulação:', err));
            }
        </script>

    <?php else: ?>
        <!-- Formulário de Preenchimento do Checkout -->
        <?php if (!empty($errorMsg)): ?>
            <div class="max-w-4xl mx-auto bg-red-950/20 border border-red-500/30 p-4 mb-8 text-center text-xs tracking-widest uppercase text-red-400">
                <?= $errorMsg ?>
            </div>
        <?php endif; ?>

        <form action="checkout.php" method="POST" class="grid grid-cols-1 lg:grid-cols-12 gap-16 items-start">
            
            <!-- Dados de Entrega (Esquerda) - 7 Colunas -->
            <div class="lg:col-span-7 bg-card border border-border p-8 lg:p-10 space-y-6">
                <h2 class="font-serif-luxury text-2xl tracking-widest text-white uppercase border-b border-border pb-4 mb-4">Informações de Entrega</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-[10px] tracking-widest uppercase text-gray-500 font-semibold">
                    
                    <div class="md:col-span-2 space-y-2">
                        <label class="block">Nome Completo *</label>
                        <input type="text" name="shipping_name" value="<?= h($userName) ?>" class="w-full bg-deep border border-border focus:border-gold py-3 px-4 text-xs text-white placeholder-gray-700 focus:outline-none transition-colors" required>
                    </div>

                    <div class="space-y-2">
                        <label class="block">E-mail *</label>
                        <input type="email" name="shipping_email" value="<?= h($userEmail) ?>" class="w-full bg-deep border border-border focus:border-gold py-3 px-4 text-xs text-white placeholder-gray-700 focus:outline-none transition-colors" required>
                    </div>

                    <div class="space-y-2">
                        <label class="block">Telefone *</label>
                        <input type="text" name="shipping_phone" value="<?= h($userPhone) ?>" placeholder="(00) 00000-0000" class="w-full bg-deep border border-border focus:border-gold py-3 px-4 text-xs text-white placeholder-gray-700 focus:outline-none transition-colors" required>
                    </div>

                    <div class="space-y-2">
                        <label class="block">CEP *</label>
                        <input type="text" name="cep" placeholder="00000-000" class="w-full bg-deep border border-border focus:border-gold py-3 px-4 text-xs text-white placeholder-gray-700 focus:outline-none transition-colors" required>
                    </div>

                    <div class="space-y-2">
                        <label class="block">Endereço *</label>
                        <input type="text" name="address" placeholder="Av / Rua..." class="w-full bg-deep border border-border focus:border-gold py-3 px-4 text-xs text-white placeholder-gray-700 focus:outline-none transition-colors" required>
                    </div>

                    <div class="space-y-2">
                        <label class="block">Número *</label>
                        <input type="text" name="number" class="w-full bg-deep border border-border focus:border-gold py-3 px-4 text-xs text-white placeholder-gray-700 focus:outline-none transition-colors" required>
                    </div>

                    <div class="space-y-2">
                        <label class="block">Complemento</label>
                        <input type="text" name="complement" placeholder="Apto, Bloco..." class="w-full bg-deep border border-border focus:border-gold py-3 px-4 text-xs text-white placeholder-gray-700 focus:outline-none transition-colors">
                    </div>

                    <div class="space-y-2">
                        <label class="block">Cidade *</label>
                        <input type="text" name="city" class="w-full bg-deep border border-border focus:border-gold py-3 px-4 text-xs text-white placeholder-gray-700 focus:outline-none transition-colors" required>
                    </div>

                    <div class="space-y-2">
                        <label class="block">Estado *</label>
                        <input type="text" name="state" placeholder="EX: SP" maxlength="2" class="w-full bg-deep border border-border focus:border-gold py-3 px-4 text-xs text-white placeholder-gray-700 focus:outline-none transition-colors" required>
                    </div>

                </div>
            </div>

            <!-- Resumo Lateral (Direita) - 5 Colunas -->
            <div class="lg:col-span-5 bg-card border border-border p-8 lg:p-10 space-y-6">
                <h2 class="font-serif-luxury text-2xl tracking-widest text-white uppercase border-b border-border pb-4">Itens do Pedido</h2>
                
                <!-- Lista Simplificada de Itens -->
                <div class="divide-y divide-border/60 max-h-60 overflow-y-auto no-scrollbar">
                    <?php foreach ($cartItems as $item): ?>
                        <div class="py-3 flex justify-between items-center text-xs tracking-wider uppercase">
                            <div class="space-y-1">
                                <span class="text-white block font-medium"><?= h($item['name']) ?> <span class="text-gray-500">x<?= $item['quantity'] ?></span></span>
                                <span class="text-[9px] text-gray-500 block">Tam: <?= h($item['size']) ?> | Cor: <?= h($item['color']) ?></span>
                            </div>
                            <span class="text-white font-semibold">R$ <?= number_format($item['price'] * $item['quantity'], 2, ',', '.') ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- Resumo Financeiro -->
                <div class="border-t border-border pt-4 space-y-3 text-xs tracking-wider uppercase">
                    <div class="flex items-center justify-between text-gray-500">
                        <span>Subtotal</span>
                        <span>R$ <?= number_format($subtotal, 2, ',', '.') ?></span>
                    </div>
                    <?php if ($discount > 0): ?>
                        <div class="flex items-center justify-between text-gold">
                            <span>Desconto</span>
                            <span>- R$ <?= number_format($discount, 2, ',', '.') ?></span>
                        </div>
                    <?php endif; ?>
                    <div class="flex items-center justify-between text-gray-500">
                        <span>Frete</span>
                        <span>R$ <?= number_format($shippingCost, 2, ',', '.') ?></span>
                    </div>
                    <div class="flex items-center justify-between text-sm font-bold border-t border-border pt-3 text-white">
                        <span>Total Geral</span>
                        <span class="text-base tracking-widest">R$ <?= number_format($total, 2, ',', '.') ?></span>
                    </div>
                </div>

                <!-- Botão de Fechamento -->
                <div class="pt-4">
                    <button type="submit" name="btn_place_order" class="btn-monver-primary w-full py-4 px-8 text-xs tracking-[0.25em] uppercase font-bold text-center block">
                        Confirmar e Ir para Pagamento
                    </button>
                    <span class="text-[9px] text-center text-gray-500 tracking-widest uppercase block mt-3">Ao clicar, seu pedido será gerado em nosso sistema.</span>
                </div>

            </div>

        </form>
    <?php endif; ?>

</div>

<?php
require_once 'inc/footer.php';
?>
