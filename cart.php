<?php
// cart.php
// Sacola de Compras Premium — MONVER

require_once 'inc/db.php';

// Pegar itens do carrinho
$cartItems = $_SESSION['cart'] ?? [];

// Calcular Subtotal inicial
$subtotal = 0;
foreach ($cartItems as $item) {
    $subtotal += $item['price'] * $item['quantity'];
}

// Cupom de Desconto simulado na sessão
$discount = 0;
$couponCode = $_SESSION['coupon']['code'] ?? '';
$discountPercent = $_SESSION['coupon']['percent'] ?? 0;

if ($discountPercent > 0) {
    $discount = $subtotal * ($discountPercent / 100);
}

// Frete Simulado na sessão
$shippingCost = $_SESSION['shipping']['cost'] ?? -1; // -1 significa não calculado
$shippingZip = $_SESSION['shipping']['zip'] ?? '';

require_once 'inc/header.php';
?>

<div class="max-w-7xl mx-auto px-6 lg:px-16 py-32">
    
    <div class="text-center space-y-4 mb-20">
        <h1 class="font-serif-luxury text-4xl lg:text-5xl text-white uppercase tracking-widest">Sua Sacola</h1>
        <p class="text-xs tracking-[0.25em] text-gray-500 font-semibold uppercase">Itens selecionados com intenção</p>
    </div>

    <!-- Carrinho Vazio -->
    <div id="empty-cart-view" class="<?= empty($cartItems) ? '' : 'hidden' ?> text-center py-20 space-y-6">
        <p class="text-sm tracking-widest text-gray-500 uppercase">Sua sacola está vazia no momento.</p>
        <a href="<?= BASE_URL ?>category.php" class="btn-monver-primary py-4 px-8 text-xs tracking-[0.2em] uppercase font-bold inline-block">Explorar Coleções</a>
    </div>

    <!-- Carrinho com Itens -->
    <div id="cart-content-view" class="<?= empty($cartItems) ? 'hidden' : '' ?> grid grid-cols-1 lg:grid-cols-12 gap-16 items-start">
        
        <!-- Lista de Produtos (Esquerda) - 7 Colunas -->
        <div class="lg:col-span-7 space-y-8">
            <div class="border-b border-border pb-4 hidden md:grid grid-cols-12 text-[10px] tracking-widest text-gray-500 font-semibold uppercase">
                <div class="col-span-6">Produto</div>
                <div class="col-span-3 text-center">Quantidade</div>
                <div class="col-span-3 text-right">Total</div>
            </div>

            <div class="divide-y divide-border/60">
                <?php foreach ($cartItems as $key => $item): ?>
                    <div class="cart-item-row py-8 grid grid-cols-1 md:grid-cols-12 items-center gap-6" data-item-key="<?= $key ?>">
                        
                        <!-- Info Produto -->
                        <div class="col-span-1 md:col-span-6 flex items-center space-x-6">
                            <!-- Imagem do Produto Minimizada -->
                            <div class="w-20 aspect-[3/4] bg-card border border-border flex items-center justify-center shrink-0 relative overflow-hidden select-none">
                                <div class="concrete-overlay opacity-[0.02]"></div>
                                <div class="absolute inset-0 bg-gradient-to-tr from-[#121212] via-[#090909] to-[#1F1F1F] flex items-center justify-center">
                                    <span class="font-serif-luxury text-[10px] text-gray-600 uppercase text-center px-1">Item</span>
                                </div>
                            </div>
                            <!-- Nome / Var / Preço -->
                            <div class="space-y-1">
                                <h3 class="text-xs font-semibold tracking-widest text-white uppercase"><?= h($item['name']) ?></h3>
                                <p class="text-[10px] tracking-wider text-gray-500 uppercase">
                                    <?php if (!empty($item['size'])): ?> Tam: <?= h($item['size']) ?> <?php endif; ?>
                                    <?php if (!empty($item['color'])): ?> | Cor: <?= h($item['color']) ?> <?php endif; ?>
                                </p>
                                <span class="text-xs text-gray-400 font-medium tracking-wider block md:hidden">R$ <?= number_format($item['price'], 2, ',', '.') ?></span>
                            </div>
                        </div>

                        <!-- Quantidade Seletor -->
                        <div class="col-span-1 md:col-span-3 flex items-center justify-center">
                            <div class="flex items-center border border-border bg-card">
                                <button onclick="changeQty('<?= $key ?>', -1)" class="py-2 px-3 text-gray-400 hover:text-white transition-colors focus:outline-none">-</button>
                                <span class="qty-display px-4 text-xs font-semibold tracking-wider text-white" id="qty-<?= $key ?>"><?= $item['quantity'] ?></span>
                                <button onclick="changeQty('<?= $key ?>', 1)" class="py-2 px-3 text-gray-400 hover:text-white transition-colors focus:outline-none">+</button>
                            </div>
                        </div>

                        <!-- Preço Total do Item & Remover -->
                        <div class="col-span-1 md:col-span-3 flex items-center justify-between md:justify-end space-x-6">
                            <span class="text-xs font-bold tracking-widest text-white item-total-display" id="total-<?= $key ?>">R$ <?= number_format($item['price'] * $item['quantity'], 2, ',', '.') ?></span>
                            
                            <!-- Remover -->
                            <button onclick="removeItem('<?= $key ?>')" class="text-gray-500 hover:text-red-500 transition-colors p-2 focus:outline-none">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                            </button>
                        </div>

                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Resumo Lateral (Direita) - 5 Colunas -->
        <div class="lg:col-span-5 bg-card border border-border p-8 lg:p-10 space-y-8" data-aos="fade-left">
            <h2 class="font-serif-luxury text-2xl tracking-widest text-white uppercase border-b border-border pb-4">Resumo do Pedido</h2>
            
            <div class="space-y-4 text-xs tracking-wider uppercase">
                <!-- Subtotal -->
                <div class="flex items-center justify-between">
                    <span class="text-gray-500">Subtotal</span>
                    <span class="text-white font-medium cart-subtotal-val">R$ <?= number_format($subtotal, 2, ',', '.') ?></span>
                </div>

                <!-- Cupom Desconto -->
                <div class="flex items-center justify-between">
                    <span class="text-gray-500">Desconto</span>
                    <span class="text-gold font-medium" id="discount-val">- R$ <?= number_format($discount, 2, ',', '.') ?></span>
                </div>

                <!-- Frete -->
                <div class="flex items-center justify-between border-b border-border pb-6">
                    <span class="text-gray-500">Frete</span>
                    <span class="text-white font-medium" id="shipping-val">
                        <?php 
                            if ($shippingCost == -1) echo 'Calcular CEP';
                            else if ($shippingCost == 0) echo 'Grátis';
                            else echo 'R$ ' . number_format($shippingCost, 2, ',', '.');
                        ?>
                    </span>
                </div>

                <!-- Total -->
                <div class="flex items-center justify-between text-sm font-bold pt-2">
                    <span class="text-white">Total</span>
                    <span class="text-white text-base font-black tracking-widest" id="cart-total-val">
                        R$ <?= number_format(max(0, $subtotal - $discount + ($shippingCost == -1 ? 0 : $shippingCost)), 2, ',', '.') ?>
                    </span>
                </div>
            </div>

            <!-- Formulários Auxiliares (Cupom e Frete) -->
            <div class="space-y-6 pt-4 border-t border-border">
                
                <!-- Cupom -->
                <div class="space-y-3">
                    <label class="text-[10px] font-semibold tracking-widest text-gray-500 uppercase block">Código de Cupom</label>
                    <div class="flex space-x-2">
                        <input type="text" id="coupon-input" placeholder="EX: MONVER10" value="<?= h($couponCode) ?>" class="bg-deep border border-border focus:border-gold py-2.5 px-4 text-xs tracking-widest text-white placeholder-gray-700 focus:outline-none transition-colors w-full uppercase">
                        <button onclick="applyCoupon()" class="btn-monver-secondary py-2.5 px-4 text-[10px] tracking-widest uppercase font-bold shrink-0">Aplicar</button>
                    </div>
                </div>

                <!-- Frete -->
                <div class="space-y-3">
                    <label class="text-[10px] font-semibold tracking-widest text-gray-500 uppercase block">Cálculo de Frete</label>
                    <div class="flex space-x-2">
                        <input type="text" id="zip-input" placeholder="00000-000" value="<?= h($shippingZip) ?>" class="bg-deep border border-border focus:border-gold py-2.5 px-4 text-xs tracking-widest text-white placeholder-gray-700 focus:outline-none transition-colors w-full">
                        <button onclick="calculateShipping()" class="btn-monver-secondary py-2.5 px-4 text-[10px] tracking-widest uppercase font-bold shrink-0">Calcular</button>
                    </div>
                    <p class="text-[9px] text-gray-500 tracking-wider uppercase block">Frete Grátis nas compras acima de R$ 500,00</p>
                </div>

            </div>

            <!-- Ações -->
            <div class="pt-4 space-y-4">
                <a href="<?= BASE_URL ?>checkout.php" class="btn-monver-primary w-full py-4 px-8 text-xs tracking-[0.25em] uppercase font-bold text-center block">
                    Finalizar Pedido
                </a>
                <a href="<?= BASE_URL ?>category.php" class="text-xs text-center tracking-widest font-semibold text-gray-500 hover:text-white uppercase transition-colors block underline">
                    Continuar Comprando
                </a>
            </div>

        </div>

    </div>

</div>

<!-- Processamentos do Carrinho e Session Simulators -->
<?php
// Tratar requisições POST para simulação de cupom e frete
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_GET['ajax_action'] ?? '';
    
    if ($action === 'coupon') {
        header('Content-Type: application/json');
        $data = json_decode(file_get_contents('php://input'), true);
        $code = strtoupper(sanitize_input($data['code'] ?? ''));

        if ($code === 'MONVER10') {
            $_SESSION['coupon'] = ['code' => 'MONVER10', 'percent' => 10];
            echo json_encode(['success' => true, 'message' => 'Cupom MONVER10 (10%) aplicado.']);
        } else if ($code === 'ELITE') {
            $_SESSION['coupon'] = ['code' => 'ELITE', 'percent' => 15];
            echo json_encode(['success' => true, 'message' => 'Cupom ELITE (15%) aplicado.']);
        } else if (empty($code)) {
            unset($_SESSION['coupon']);
            echo json_encode(['success' => true, 'message' => 'Cupom removido.']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Cupom inválido ou expirado.']);
        }
        exit;
    }

    if ($action === 'shipping') {
        header('Content-Type: application/json');
        $data = json_decode(file_get_contents('php://input'), true);
        $zip = sanitize_input($data['zip'] ?? '');

        if (strlen(str_replace('-', '', $zip)) === 8) {
            // Regra do frete grátis
            $tempSubtotal = 0;
            foreach ($_SESSION['cart'] as $item) {
                $tempSubtotal += $item['price'] * $item['quantity'];
            }
            
            $cost = ($tempSubtotal >= 500) ? 0 : 25.00;
            $_SESSION['shipping'] = ['zip' => $zip, 'cost' => $cost];
            
            echo json_encode([
                'success' => true, 
                'cost' => $cost, 
                'cost_formatted' => $cost == 0 ? 'Grátis' : 'R$ ' . number_format($cost, 2, ',', '.'),
                'message' => 'Frete calculado com sucesso.'
            ]);
        } else {
            echo json_encode(['success' => false, 'message' => 'CEP inválido. Formato esperado: 00000-000']);
        }
        exit;
    }
}
?>

<script>
    // Alterar quantidade do produto via AJAX
    function changeQty(itemKey, delta) {
        const qtyElement = document.getElementById('qty-' + itemKey);
        let currentQty = parseInt(qtyElement.textContent);
        let newQty = currentQty + delta;

        if (newQty < 1) return; // Quantidade mínima é 1

        fetch('inc/cart_ajax.php?action=update', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ key: itemKey, quantity: newQty })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                qtyElement.textContent = newQty;
                
                // Atualizar displays na tela
                document.getElementById('total-' + itemKey).textContent = data.item_subtotal;
                
                // Atualizar subtotal geral e contador da sacola
                document.querySelectorAll('.cart-subtotal-val').forEach(el => {
                    el.textContent = data.cart_subtotal;
                });
                
                // Atualizar contador do header
                updateCartCount();

                // Recalcular totais finais na tela
                recalculateTotalDisplay();
            } else {
                alert(data.message || 'Estoque insuficiente.');
            }
        })
        .catch(err => console.error('Erro ao atualizar quantidade:', err));
    }

    // Remover produto do carrinho
    function removeItem(itemKey) {
        if (!confirm('Deseja realmente remover este produto da sacola?')) return;

        fetch('inc/cart_ajax.php?action=remove', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ key: itemKey })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                // Remover a linha da tabela com transição sutil GSAP
                const row = document.querySelector(`[data-item-key="${itemKey}"]`);
                if (row) {
                    gsap.to(row, {
                        opacity: 0,
                        height: 0,
                        paddingTop: 0,
                        paddingBottom: 0,
                        duration: 0.5,
                        onComplete: () => {
                            row.remove();
                            
                            if (data.cart_empty) {
                                document.getElementById('cart-content-view').classList.add('hidden');
                                document.getElementById('empty-cart-view').classList.remove('hidden');
                            }
                        }
                    });
                }

                // Atualizar subtotal geral e total da tela
                document.querySelectorAll('.cart-subtotal-val').forEach(el => {
                    el.textContent = data.cart_subtotal;
                });

                // Atualizar contador do header
                updateCartCount();
                
                // Recalcular totais finais na tela
                recalculateTotalDisplay();
            } else {
                alert(data.message || 'Erro ao remover item.');
            }
        })
        .catch(err => console.error('Erro ao remover produto:', err));
    }

    // Simulação do Cupom via POST
    function applyCoupon() {
        const coupon = document.getElementById('coupon-input').value.trim();

        fetch('cart.php?ajax_action=coupon', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ code: coupon })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                alert(data.message);
                // Recarregar a página para recalcular valores consolidados PHP
                window.location.reload();
            } else {
                alert(data.message);
            }
        })
        .catch(err => console.error('Erro ao aplicar cupom:', err));
    }

    // Simulação do Frete via POST
    function calculateShipping() {
        const zip = document.getElementById('zip-input').value.trim();

        fetch('cart.php?ajax_action=shipping', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ zip: zip })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                alert(data.message);
                // Recarregar a página para recalcular valores consolidados PHP
                window.location.reload();
            } else {
                alert(data.message);
            }
        })
        .catch(err => console.error('Erro ao calcular frete:', err));
    }

    // Recalcular display do total geral de forma reativa local
    function recalculateTotalDisplay() {
        // Obter valores de texto e converter para float
        const subtotalText = document.querySelector('.cart-subtotal-val').textContent;
        const subtotal = parseFloat(subtotalText.replace('R$ ', '').replace('.', '').replace(',', '.'));

        // Desconto
        const discountText = document.getElementById('discount-val').textContent;
        const discount = parseFloat(discountText.replace('- R$ ', '').replace('.', '').replace(',', '.'));

        // Frete
        const shippingText = document.getElementById('shipping-val').textContent.trim();
        let shipping = 0;
        if (shippingText !== 'Calcular CEP' && shippingText !== 'Grátis') {
            shipping = parseFloat(shippingText.replace('R$ ', '').replace('.', '').replace(',', '.'));
        }

        const total = Math.max(0, subtotal - discount + shipping);
        
        // Atualizar display com animação de pulsar sutil
        const totalDisplay = document.getElementById('cart-total-val');
        totalDisplay.textContent = 'R$ ' + total.toLocaleString('pt-BR', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        
        gsap.fromTo(totalDisplay, 
            { scale: 0.95, color: '#c5a880' }, 
            { scale: 1, color: '#ffffff', duration: 0.3 }
        );
    }
</script>

<?php
require_once 'inc/footer.php';
?>
