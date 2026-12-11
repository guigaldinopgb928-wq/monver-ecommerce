<?php
// elevacao.php
// Trilha de Elevação Masculina e Venda de Infoproduto — MONVER

require_once 'inc/db.php';

// Buscar o produto digital "Disciplina Não É Motivação" no BD para obter o preço e ID
try {
    $stmt = $pdo->prepare("SELECT id, price, original_price FROM products WHERE sku = 'MV-DIG-DISC-008' LIMIT 1");
    $stmt->execute();
    $digitalProduct = $stmt->fetch();
} catch (PDOException $e) {
    $digitalProduct = null;
}

$productId = $digitalProduct ? $digitalProduct['id'] : 8;
$price = $digitalProduct ? $digitalProduct['price'] : 97.90;
$originalPrice = $digitalProduct ? $digitalProduct['original_price'] : 197.90;

require_once 'inc/header.php';
?>

<!-- Banner Inicial Elevação -->
<section class="relative min-h-[50vh] flex items-center justify-center text-center px-6 bg-[#070707]">
    <div class="concrete-overlay opacity-[0.03]"></div>
    <div class="absolute inset-0 bg-gradient-to-t from-deep via-transparent to-transparent z-10"></div>
    <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-[600px] h-[600px] bg-gold/5 rounded-full blur-[150px] pointer-events-none z-0"></div>

    <div class="relative z-20 max-w-3xl space-y-6" data-aos="fade-up">
        <p class="text-xs tracking-[0.3em] text-gold font-semibold uppercase">Estilo de Vida & Propósito</p>
        <h1 class="font-serif-luxury text-4xl md:text-6xl text-white tracking-[0.15em] leading-tight uppercase">Elevação Masculina</h1>
        <div class="w-16 h-[1px] bg-gold mx-auto my-6"></div>
        <p class="text-xs md:text-sm text-gray-400 font-light tracking-widest leading-relaxed uppercase">
            A ferramenta máxima de quem busca o topo. Trilha híbrida desenvolvida para construir caráter, foco e postura impecável.
        </p>
    </div>
</section>

<!-- SEÇÃO DO PRODUTO DIGITAL: DISCIPLINA NÃO É MOTIVAÇÃO -->
<section class="py-24 px-6 lg:px-16 max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-12 gap-16 items-start">
    
    <!-- Lado Esquerdo: Mockup de Luxo e Vídeo Promocional (7 Colunas) -->
    <div class="lg:col-span-7 space-y-12">
        <!-- Mockup 3D Simulado -->
        <div class="relative bg-card border border-border p-8 lg:p-12 space-y-8 rounded-sm shadow-2xl flex items-center justify-center overflow-hidden">
            <div class="concrete-overlay opacity-[0.02]"></div>
            <div class="absolute -top-10 -right-10 w-40 h-40 bg-gold/10 rounded-full blur-[80px]"></div>
            
            <div class="w-full aspect-[4/3] bg-deep border border-border flex items-center justify-center relative p-6">
                <div class="absolute inset-0 bg-gradient-to-tr from-[#121212] via-[#090909] to-[#222222]"></div>
                <!-- Livro 3D -->
                <div class="relative w-44 aspect-[3/4] bg-[#0c0c0c] border border-border shadow-2xl transform -rotate-3 flex flex-col justify-between p-4">
                    <div class="text-[7px] tracking-[0.3em] text-gold font-semibold uppercase">MONVER EDITION</div>
                    <div class="space-y-1 my-auto">
                        <h4 class="font-serif-luxury text-xl text-white leading-tight uppercase tracking-wider text-center">DISCIPLINA</h4>
                        <p class="text-[7px] tracking-widest text-center text-gray-500 uppercase">NÃO É</p>
                        <h4 class="font-serif-luxury text-xl text-gray-400 leading-tight uppercase tracking-wider text-center">MOTIVAÇÃO</h4>
                    </div>
                    <div class="text-[6px] tracking-widest text-center text-gray-600 uppercase">A TRILHA DE PODER DIÁRIO</div>
                </div>
            </div>
        </div>

        <!-- Área de Vídeo Promocional Simulada -->
        <div class="space-y-4">
            <h3 class="font-serif-luxury text-xl text-white tracking-widest uppercase">Teaser da Campanha</h3>
            <div class="relative w-full aspect-video bg-card border border-border flex items-center justify-center cursor-pointer group" onclick="alert('Reproduzindo teaser da campanha editorial Monver...')">
                <div class="absolute inset-0 bg-gradient-to-tr from-black/80 via-black/30 to-black/80 z-10 group-hover:opacity-90 transition-opacity"></div>
                <div class="concrete-overlay opacity-[0.03]"></div>
                <!-- Ícone de Play Luxuoso -->
                <div class="w-16 h-16 rounded-full border border-white/20 bg-deep/60 backdrop-blur-md flex items-center justify-center text-white z-20 group-hover:border-gold group-hover:scale-105 transition-all duration-300">
                    <svg class="w-6 h-6 ml-1" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path d="M8 5v14l11-7z"></path>
                    </svg>
                </div>
                <span class="absolute bottom-6 left-6 text-[9px] tracking-widest text-gray-500 uppercase z-20">MONVER CINEMATIC FILMS // 1:45 MIN</span>
            </div>
        </div>

        <!-- Módulos do Livro Digital (Acordeão) -->
        <div class="space-y-4">
            <h3 class="font-serif-luxury text-xl text-white tracking-widest uppercase mb-6">Módulos da Trilha</h3>
            <div class="divide-y divide-border border-y border-border">
                
                <!-- Módulo 1 -->
                <details class="group py-4 cursor-pointer outline-none">
                    <summary class="flex justify-between items-center text-xs font-semibold tracking-widest uppercase text-white hover:text-gold transition-colors select-none">
                        <span>MÓDULO I: Mentalidade Inabalável</span>
                        <span class="text-gray-500 group-open:rotate-180 transition-transform duration-300">+</span>
                    </summary>
                    <p class="text-[11px] text-gray-500 tracking-wide uppercase leading-relaxed font-light mt-4 pl-2">
                        Desconstrução de crenças limitantes. O alinhamento mental necessário para parar de buscar atalhos e abraçar o processo de construção de longo prazo.
                    </p>
                </details>

                <!-- Módulo 2 -->
                <details class="group py-4 cursor-pointer outline-none">
                    <summary class="flex justify-between items-center text-xs font-semibold tracking-widest uppercase text-white hover:text-gold transition-colors select-none">
                        <span>MÓDULO II: A Arquitetura de Rotinas</span>
                        <span class="text-gray-500 group-open:rotate-180 transition-transform duration-300">+</span>
                    </summary>
                    <p class="text-[11px] text-gray-500 tracking-wide uppercase leading-relaxed font-light mt-4 pl-2">
                        Como planejar as primeiras 3 horas do dia para maximizar foco, produtividade e foco cerebral. O fim da procrastinação diária de forma pragmática.
                    </p>
                </details>

                <!-- Módulo 3 -->
                <details class="group py-4 cursor-pointer outline-none">
                    <summary class="flex justify-between items-center text-xs font-semibold tracking-widest uppercase text-white hover:text-gold transition-colors select-none">
                        <span>MÓDULO III: Postura Corporal & Energia</span>
                        <span class="text-gray-500 group-open:rotate-180 transition-transform duration-300">+</span>
                    </summary>
                    <p class="text-[11px] text-gray-500 tracking-wide uppercase leading-relaxed font-light mt-4 pl-2">
                        A fisiologia do respeito. Exercícios de postura, rotinas de hábitos físicos saudáveis e a conexão direta entre testosterona, vigor e autoconfiança.
                    </p>
                </details>

                <!-- Módulo 4 -->
                <details class="group py-4 cursor-pointer outline-none">
                    <summary class="flex justify-between items-center text-xs font-semibold tracking-widest uppercase text-white hover:text-gold transition-colors select-none">
                        <span>MÓDULO IV: Estilo com Intenção</span>
                        <span class="text-gray-500 group-open:rotate-180 transition-transform duration-300">+</span>
                    </summary>
                    <p class="text-[11px] text-gray-500 tracking-wide uppercase leading-relaxed font-light mt-4 pl-2">
                        O uso do vestuário como alavanca de autoridade social. Construção de um guarda-roupa atemporal focado em caimento impecável e comunicação não-verbal.
                    </p>
                </details>

            </div>
        </div>
    </div>

    <!-- Lado Direito: Formulário de Venda / Resumo do Ebook (5 Colunas) -->
    <div class="lg:col-span-5 bg-card border border-border p-8 lg:p-10 space-y-8" data-aos="fade-left">
        <div class="space-y-3">
            <span class="text-xs tracking-[0.25em] text-gold font-semibold uppercase">Ebook Premium + Audiobooks</span>
            <h2 class="font-serif-luxury text-3xl lg:text-4xl text-white tracking-widest uppercase leading-tight">Disciplina Não É Motivação</h2>
            <p class="text-[10px] tracking-widest text-gray-500 uppercase">Acesso imediato para download após confirmação</p>
        </div>

        <div class="flex items-baseline space-x-4">
            <span class="text-xs text-gray-500 line-through tracking-wider">R$ <?= number_format($originalPrice, 2, ',', '.') ?></span>
            <span class="text-xl font-bold tracking-widest text-white">R$ <?= number_format($price, 2, ',', '.') ?></span>
        </div>

        <!-- Descrição de Vendas -->
        <p class="text-xs text-gray-400 leading-relaxed tracking-wide uppercase font-light border-y border-border py-6">
            A motivação é um sentimento passageiro que surge sob condições confortáveis. A disciplina, por outro lado, é a habilidade de realizar o que precisa ser feito quando você menos tem vontade. Este manual condensa de forma prática e cirúrgica os pilares para você assumir o controle absoluto do seu caráter e destino.
        </p>

        <!-- Bônus inclusos -->
        <div class="space-y-4">
            <span class="text-xs font-bold tracking-widest text-white uppercase block">Materiais Inclusos no Drop:</span>
            <ul class="space-y-3 text-[10px] tracking-widest text-gray-400 uppercase">
                <li class="flex items-center space-x-3">
                    <span class="text-gold">•</span>
                    <span>Manual Completo Disciplina Não É Motivação (PDF)</span>
                </li>
                <li class="flex items-center space-x-3">
                    <span class="text-gold">•</span>
                    <span>Versão Narrada em Áudio HQ (Audiobook MP3)</span>
                </li>
                <li class="flex items-center space-x-3">
                    <span class="text-gold">•</span>
                    <span>Planilha de Rastreamento de Hábitos Minimalista</span>
                </li>
                <li class="flex items-center space-x-3">
                    <span class="text-gold">•</span>
                    <span>Acesso vitalício às atualizações da Trilha</span>
                </li>
            </ul>
        </div>

        <!-- Botão Adquirir -->
        <div class="pt-4">
            <button onclick="addDigitalToBag(<?= $productId ?>)" class="btn-monver-primary w-full py-4 px-8 text-xs tracking-[0.25em] uppercase font-bold text-center block">
                Adquirir Acesso Imediato
            </button>
            <div class="flex items-center justify-center space-x-2 text-[8px] text-gray-500 tracking-widest uppercase mt-3">
                <img src="<?= BASE_URL ?>icon_cadeado.svg" alt="" class="w-3 h-3 opacity-40">
                <span>Compra protegida via criptografia SSL</span>
            </div>
        </div>

        <!-- Reviews de Clientes (Depoimentos de Luxo) -->
        <div class="border-t border-border pt-8 space-y-6">
            <span class="text-xs font-bold tracking-widest text-white uppercase block">Postura de Quem Elevou:</span>
            
            <div class="space-y-4 divide-y divide-border/50">
                <div class="pt-4 space-y-2 first:pt-0">
                    <div class="flex items-center justify-between text-[9px] tracking-widest uppercase text-gray-500 font-semibold">
                        <span class="text-white">Eduardo M.</span>
                        <span class="text-gold">★★★★★</span>
                    </div>
                    <p class="text-[10px] text-gray-400 font-light leading-relaxed uppercase">
                        "O manual é direto ao ponto, sem enrolações corporativas. Mudou radicalmente a forma como organizo minhas manhãs e escolho minha vestimenta diária."
                    </p>
                </div>
                <div class="pt-4 space-y-2">
                    <div class="flex items-center justify-between text-[9px] tracking-widest uppercase text-gray-500 font-semibold">
                        <span class="text-white">Gabriel S.</span>
                        <span class="text-gold">★★★★★</span>
                    </div>
                    <p class="text-[10px] text-gray-400 font-light leading-relaxed uppercase">
                        "Mais do que um ebook de produtividade, é uma mudança de postura. Recomendo fortemente a leitura antes de comprar as peças físicas de alfaiataria."
                    </p>
                </div>
            </div>
        </div>

    </div>

</section>

<script>
    function addDigitalToBag(pId) {
        // Produtos digitais adicionam direto e vão para o carrinho para finalização rápida
        fetch('inc/cart_ajax.php?action=add', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ product_id: pId, quantity: 1, size: 'Unico', color: 'Padrao' })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                updateCartCount();
                window.location.href = 'cart.php';
            } else {
                alert(data.message);
            }
        })
        .catch(err => console.error('Erro ao adquirir infoproduto:', err));
    }
</script>

<?php
require_once 'inc/footer.php';
?>
