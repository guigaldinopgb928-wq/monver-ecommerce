<?php
// index.php
// Página Inicial — MONVER E-Commerce Premium

require_once 'inc/db.php';

// Buscar os 4 primeiros produtos físicos para a vitrine
try {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE type = 'physical' LIMIT 4");
    $stmt->execute();
    $featuredProducts = $stmt->fetchAll();
} catch (PDOException $e) {
    $featuredProducts = [];
}

require_once 'inc/header.php';
?>

<!-- Seção Hero (Cinematográfica e Editorial) -->
<section class="hero-section relative h-screen w-full overflow-hidden hero-cinema-bg flex items-center justify-start px-6 lg:px-24">
    <div class="concrete-overlay"></div>
    <div class="diagonal-light"></div>
    
    <!-- Imagem do Modelo Masculino de Fundo (com Parallax e Zoom suave) -->
    <?php if (file_exists('hero_background_modelo.svg')): ?>
        <img src="<?= BASE_URL ?>hero_background_modelo.svg" alt="Modelo Masculino MONVER" class="hero-bg-image absolute inset-0 w-full h-full object-cover object-[center_35%] lg:object-[center_20%] z-0 select-none pointer-events-none opacity-85">
    <?php else: ?>
        <!-- Fallback de Luxo com Gradiente Escuro se o arquivo sumir -->
        <div class="hero-bg-image absolute inset-0 w-full h-full bg-gradient-to-tr from-[#030303] via-[#0D0D0D] to-[#121212] z-0"></div>
    <?php endif; ?>

    <!-- Overlay escuro para profundidade e legibilidade da tipografia -->
    <div class="absolute inset-0 bg-gradient-to-r from-deep via-deep/60 to-transparent z-1"></div>

    <!-- Conteúdo da Hero -->
    <div class="relative z-10 max-w-2xl space-y-6 pt-16">
        <h1 class="hero-headline font-serif-luxury text-5xl md:text-7xl lg:text-8xl tracking-[0.15em] leading-tight text-white uppercase overflow-hidden">
            <span class="block">PRESENÇA</span>
            <span class="block text-gray-400">SE CONSTRÓI.</span>
        </h1>
        <p class="hero-subheadline text-sm md:text-base text-gray-400 font-light tracking-widest leading-relaxed max-w-lg uppercase">
            Roupas criadas para homens que entendem que imagem não é aparência. É intenção.
        </p>
        <div class="hero-buttons flex items-center space-x-6 pt-4">
            <a href="<?= BASE_URL ?>category.php" class="btn-monver-primary py-4 px-8 text-xs tracking-[0.2em] uppercase font-bold">
                Ver Coleção
            </a>
            <a href="<?= BASE_URL ?>elevacao.php" class="btn-monver-secondary py-4 px-8 text-xs tracking-[0.2em] uppercase font-bold">
                Elevar Visual
            </a>
        </div>
    </div>

    <!-- Indicador Lateral Editorial Numérico -->
    <div class="hero-indicator hidden lg:flex absolute right-16 bottom-16 items-center space-x-4 text-xs tracking-[0.3em] font-semibold text-gray-500 z-10">
        <span class="text-white">01</span>
        <div class="w-16 h-[1px] bg-gray-800 relative overflow-hidden">
            <div class="absolute inset-0 bg-gold w-1/4"></div>
        </div>
        <span>04</span>
    </div>
</section>

<!-- Barra de Categorias Premium (Ícones SVG Minimalistas) -->
<section class="border-y border-border bg-[#080808]/60 backdrop-blur-md py-6 overflow-x-auto no-scrollbar scroll-smooth">
    <div class="max-w-7xl mx-auto px-6 lg:px-12 flex items-center justify-between min-w-[800px] gap-8">
        <?php
        $categories = [
            ['name' => 'Camisetas', 'icon' => '<path d="M12 4L4 8l8 4 8-4-8-4zM4 12l8 4 8-4M4 16l8 4 8-4" stroke-width="1.5"/>'],
            ['name' => 'Blusas', 'icon' => '<path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5" stroke-width="1.5"/>'],
            ['name' => 'Camisas', 'icon' => '<path d="M12 3v18M3 12h18M12 3L3 12l9 9 9-9-9-9z" stroke-width="1.5"/>'],
            ['name' => 'Calças', 'icon' => '<path d="M8 2h8v20H8zM8 12h8" stroke-width="1.5"/>'],
            ['name' => 'Polos', 'icon' => '<path d="M12 22a10 10 0 100-20 10 10 0 000 20zM12 6v6l4 2" stroke-width="1.5"/>'],
            ['name' => 'Blazers', 'icon' => '<path d="M20 7h-9v14h9V7zM11 7H4v14h7V7zM4 12h16" stroke-width="1.5"/>'],
            ['name' => 'Calçados', 'icon' => '<path d="M3 10h18l-3 9H6l-3-9zM3 10l3-5h12l3 5" stroke-width="1.5"/>'],
            ['name' => 'Acessórios', 'icon' => '<path d="M12 15a3 3 0 100-6 3 3 0 000 6zM19.4 15a1.65 1.65 0 00.33 1.82l.06.06a2 2 0 11-2.83 2.83l-.06-.06a1.65 1.65 0 00-1.82-.33 1.65 1.65 0 00-1 1.51V21a2 2 0 11-4 0v-.09a1.65 1.65 0 00-1-1.51 1.65 1.65 0 00-1.82.33l-.06.06a2 2 0 11-2.83-2.83l.06-.06a1.65 1.65 0 00.33-1.82 1.65 1.65 0 00-1.51-1H3a2 2 0 110-4h.09a1.65 1.65 0 001.51-1 1.65 1.65 0 00-.33-1.82l-.06-.06a2 2 0 112.83-2.83l.06.06a1.65 1.65 0 001.82.33H9a1.65 1.65 0 001-1.51V3a2 2 0 114 0v.09a1.65 1.65 0 001 1.51 1.65 1.65 0 001.82-.33l.06-.06a2 2 0 112.83 2.83l-.06.06a1.65 1.65 0 00-.33 1.82V9a1.65 1.65 0 001.51 1H21a2 2 0 110 4h-.09a1.65 1.65 0 00-1.51 1z" stroke-width="1.5"/>']
        ];
        foreach ($categories as $cat):
        ?>
            <a href="<?= BASE_URL ?>category.php?cat=<?= urlencode($cat['name']) ?>" class="flex items-center space-x-3 text-gray-400 hover:text-white glow-on-hover transition-colors group cursor-pointer">
                <svg class="w-5 h-5 text-gray-500 group-hover:text-gold transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <?= $cat['icon'] ?>
                </svg>
                <span class="text-xs font-semibold tracking-widest uppercase"><?= $cat['name'] ?></span>
            </a>
        <?php endforeach; ?>
    </div>
</section>

<!-- Seção 2: Coleções Premium (Sessão Editorial Asimétrica) -->
<section class="collections-section py-28 px-6 lg:px-16 max-w-7xl mx-auto space-y-20">
    <div class="text-center space-y-4 mb-16">
        <h2 class="font-serif-luxury text-4xl lg:text-6xl tracking-widest text-white uppercase" data-aos="fade-up">As Diretrizes Estéticas</h2>
        <p class="text-xs tracking-[0.25em] text-gray-500 font-semibold uppercase" data-aos="fade-up" data-aos-delay="150">Drop Singular & Autoral</p>
    </div>

    <!-- Grid Asimétrico Editorial -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
        
        <!-- Coleção 1 -->
        <div class="collection-card group cursor-pointer space-y-6" onclick="window.location.href='category.php?collection=formalidade'">
            <div class="zoom-editorial-container aspect-[3/4] w-full bg-[#0d0d0d] border border-border relative">
                <!-- Luz diagonal na coleção -->
                <div class="absolute inset-0 bg-gradient-to-t from-deep/90 via-transparent to-transparent z-10"></div>
                <!-- Imagem Editorial -->
                <div class="absolute inset-0 flex items-center justify-center text-gray-700 text-sm font-light tracking-[0.3em] uppercase">
                    Formalidade Moderna
                </div>
                <!-- Efeito concreto sutil sob a imagem -->
                <div class="concrete-overlay z-1"></div>
                <div class="absolute inset-0 bg-gradient-to-tr from-black/80 via-black/20 to-transparent z-2"></div>
                <!-- Simulação de Campanha GQ -->
                <div class="absolute top-6 left-6 border border-white/20 px-3 py-1 text-[9px] tracking-widest text-white/60 uppercase z-20">Campaign // Monver</div>
            </div>
            <div class="flex items-center justify-between px-2">
                <div>
                    <h3 class="font-serif-luxury text-2xl tracking-wide text-white group-hover:text-gold transition-colors">Formalidade Moderna</h3>
                    <p class="text-xs text-gray-500 font-light tracking-wider uppercase">Corte Reto & Alfaiataria Nobre</p>
                </div>
                <img src="<?= BASE_URL ?>icon_seta_diagonal.svg" alt="Acessar" class="w-6 h-6 opacity-40 group-hover:opacity-100 transition-opacity">
            </div>
        </div>

        <!-- Coleção 2 -->
        <div class="collection-card group cursor-pointer space-y-6 mt-0 md:mt-12" onclick="window.location.href='category.php?collection=presenca'">
            <div class="zoom-editorial-container aspect-[3/4] w-full bg-[#0d0d0d] border border-border relative">
                <div class="absolute inset-0 bg-gradient-to-t from-deep/90 via-transparent to-transparent z-10"></div>
                <div class="absolute inset-0 flex items-center justify-center text-gray-700 text-sm font-light tracking-[0.3em] uppercase">
                    Presença Diária
                </div>
                <div class="concrete-overlay z-1"></div>
                <div class="absolute inset-0 bg-gradient-to-tr from-black/80 via-black/20 to-transparent z-2"></div>
                <div class="absolute top-6 left-6 border border-white/20 px-3 py-1 text-[9px] tracking-widest text-white/60 uppercase z-20">Campaign // Monver</div>
            </div>
            <div class="flex items-center justify-between px-2">
                <div>
                    <h3 class="font-serif-luxury text-2xl tracking-wide text-white group-hover:text-gold transition-colors">Presença Diária</h3>
                    <p class="text-xs text-gray-500 font-light tracking-wider uppercase">Essenciais em Fibra Egípcia</p>
                </div>
                <img src="<?= BASE_URL ?>icon_seta_diagonal.svg" alt="Acessar" class="w-6 h-6 opacity-40 group-hover:opacity-100 transition-opacity">
            </div>
        </div>

        <!-- Coleção 3 -->
        <div class="collection-card group cursor-pointer space-y-6" onclick="window.location.href='category.php?collection=essencia'">
            <div class="zoom-editorial-container aspect-[3/4] w-full bg-[#0d0d0d] border border-border relative">
                <div class="absolute inset-0 bg-gradient-to-t from-deep/90 via-transparent to-transparent z-10"></div>
                <div class="absolute inset-0 flex items-center justify-center text-gray-700 text-sm font-light tracking-[0.3em] uppercase">
                    Essência Masculina
                </div>
                <div class="concrete-overlay z-1"></div>
                <div class="absolute inset-0 bg-gradient-to-tr from-black/80 via-black/20 to-transparent z-2"></div>
                <div class="absolute top-6 left-6 border border-white/20 px-3 py-1 text-[9px] tracking-widest text-white/60 uppercase z-20">Campaign // Monver</div>
            </div>
            <div class="flex items-center justify-between px-2">
                <div>
                    <h3 class="font-serif-luxury text-2xl tracking-wide text-white group-hover:text-gold transition-colors">Essência Masculina</h3>
                    <p class="text-xs text-gray-500 font-light tracking-wider uppercase">O Tricot em sua Expressão Máxima</p>
                </div>
                <img src="<?= BASE_URL ?>icon_seta_diagonal.svg" alt="Acessar" class="w-6 h-6 opacity-40 group-hover:opacity-100 transition-opacity">
            </div>
        </div>

        <!-- Coleção 4 -->
        <div class="collection-card group cursor-pointer space-y-6 mt-0 md:mt-12" onclick="window.location.href='category.php?collection=elegancia'">
            <div class="zoom-editorial-container aspect-[3/4] w-full bg-[#0d0d0d] border border-border relative">
                <div class="absolute inset-0 bg-gradient-to-t from-deep/90 via-transparent to-transparent z-10"></div>
                <div class="absolute inset-0 flex items-center justify-center text-gray-700 text-sm font-light tracking-[0.3em] uppercase">
                    Elegância sem Excesso
                </div>
                <div class="concrete-overlay z-1"></div>
                <div class="absolute inset-0 bg-gradient-to-tr from-black/80 via-black/20 to-transparent z-2"></div>
                <div class="absolute top-6 left-6 border border-white/20 px-3 py-1 text-[9px] tracking-widest text-white/60 uppercase z-20">Campaign // Monver</div>
            </div>
            <div class="flex items-center justify-between px-2">
                <div>
                    <h3 class="font-serif-luxury text-2xl tracking-wide text-white group-hover:text-gold transition-colors">Elegância sem Excesso</h3>
                    <p class="text-xs text-gray-500 font-light tracking-wider uppercase">Acessórios Esculturais e Relógios</p>
                </div>
                <img src="<?= BASE_URL ?>icon_seta_diagonal.svg" alt="Acessar" class="w-6 h-6 opacity-40 group-hover:opacity-100 transition-opacity">
            </div>
        </div>

    </div>
</section>

<!-- Seção 3: Vitrine de Produtos Físicos Destacados -->
<section class="products-section py-24 bg-[#080808] border-y border-border">
    <div class="max-w-7xl mx-auto px-6 lg:px-16">
        <div class="flex items-end justify-between mb-16">
            <div class="space-y-4">
                <p class="text-xs tracking-[0.25em] text-gold font-semibold uppercase">Curadoria Exclusiva</p>
                <h2 class="font-serif-luxury text-3xl lg:text-5xl tracking-widest text-white uppercase">Peças Singulares</h2>
            </div>
            <a href="<?= BASE_URL ?>category.php" class="hidden md:flex items-center space-x-2 text-xs tracking-widest font-semibold uppercase text-gray-400 hover:text-white transition-colors">
                <span>Ver Todos os Itens</span>
                <img src="<?= BASE_URL ?>icon_seta_diagonal.svg" alt="Acessar" class="w-4 h-4">
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            <?php if (!empty($featuredProducts)): ?>
                <?php foreach ($featuredProducts as $product): ?>
                    <div class="product-card group relative space-y-4">
                        
                        <!-- Box da Imagem -->
                        <div class="zoom-editorial-container aspect-[3/4] w-full bg-deep border border-border relative flex items-center justify-center overflow-hidden">
                            <!-- Botão Favorito Rápido -->
                            <button onclick="toggleFavorite(<?= $product['id'] ?>, this)" data-favorite-btn="<?= $product['id'] ?>" class="absolute top-4 right-4 z-20 bg-deep/60 backdrop-blur-md p-2.5 rounded-full border border-white/5 hover:bg-deep transition-all duration-300">
                                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                                </svg>
                            </button>

                            <!-- Imagem do Produto ou Fallback -->
                            <a href="<?= BASE_URL ?>product.php?id=<?= $product['id'] ?>" class="block w-full h-full">
                                <div class="absolute inset-0 bg-gradient-to-tr from-black/60 via-transparent to-transparent z-10 opacity-60 group-hover:opacity-40 transition-opacity"></div>
                                <div class="absolute inset-0 bg-gradient-to-r from-deep/20 to-transparent z-1"></div>
                                <div class="concrete-overlay z-1"></div>
                                
                                <!-- Simulação gráfica luxuosa da peça com degradê diagonal de estúdio -->
                                <div class="absolute inset-0 bg-gradient-to-tr from-[#121212] via-[#090909] to-[#1F1F1F] flex flex-col items-center justify-between p-6 select-none z-0 zoom-editorial-img">
                                    <div class="text-[9px] tracking-[0.25em] text-gray-600 font-bold uppercase self-start">MONVER SYSTEM</div>
                                    <div class="font-serif-luxury text-2xl text-center text-gray-400 tracking-wider group-hover:text-white transition-colors max-w-[200px] leading-tight"><?= h($product['name']) ?></div>
                                    <div class="text-[9px] tracking-[0.2em] text-gold font-bold uppercase self-end">Premium Selection</div>
                                </div>
                            </a>
                        </div>

                        <!-- Detalhes do Produto -->
                        <div class="px-1 flex justify-between items-start">
                            <div class="space-y-1">
                                <a href="<?= BASE_URL ?>product.php?id=<?= $product['id'] ?>" class="block">
                                    <h3 class="text-xs font-semibold tracking-widest text-gray-300 group-hover:text-white transition-colors uppercase"><?= h($product['name']) ?></h3>
                                </a>
                                <p class="text-[10px] tracking-wider text-gray-500 uppercase"><?= h($product['category']) ?> — <?= explode(',', $product['color'])[0] ?></p>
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
                <p class="col-span-full text-center text-xs tracking-widest text-gray-600 uppercase py-10">Nenhum produto cadastrado no banco de dados.</p>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Seção 4: Elevação Masculina (Área Híbrida & Infoproduto) -->
<section class="elevacao-section py-28 px-6 lg:px-16 max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
    <!-- Conteúdo Texto -->
    <div class="elevacao-content space-y-8">
        <div class="space-y-4">
            <p class="text-xs tracking-[0.25em] text-gold font-semibold uppercase">Desenvolvimento Pessoal</p>
            <h2 class="font-serif-luxury text-4xl lg:text-6xl tracking-widest text-white uppercase">Elevação Masculina</h2>
        </div>
        <p class="text-gray-400 text-sm tracking-wide leading-relaxed font-light uppercase">
            A verdadeira elegância começa de dentro para fora. Desenvolvemos uma trilha exclusiva focada nos pilares essenciais do homem contemporâneo: Mentalidade, Hábitos estruturados, Corpo saudável e Propósito definido. Elevamos não apenas sua aparência, mas seu caráter.
        </p>

        <!-- Trilha de Pilares -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 pt-4 text-xs font-bold tracking-widest uppercase">
            <div class="flex items-center space-x-3 border border-border p-4 bg-card/40">
                <span class="text-gold">01</span>
                <span>Mentalidade Blindada</span>
            </div>
            <div class="flex items-center space-x-3 border border-border p-4 bg-card/40">
                <span class="text-gold">02</span>
                <span>Hábitos de Alta Performance</span>
            </div>
            <div class="flex items-center space-x-3 border border-border p-4 bg-card/40">
                <span class="text-gold">03</span>
                <span>Estilo com Intenção</span>
            </div>
            <div class="flex items-center space-x-3 border border-border p-4 bg-card/40">
                <span class="text-gold">04</span>
                <span>Propósito e Foco</span>
            </div>
        </div>

        <div class="pt-4">
            <a href="<?= BASE_URL ?>elevacao.php" class="btn-monver-primary py-4 px-8 text-xs tracking-[0.2em] uppercase font-bold inline-block">
                Acessar Trilha de Elevação
            </a>
        </div>
    </div>

    <!-- Produto Digital Destaque: Disciplina não é Motivação -->
    <div class="elevacao-image group cursor-pointer" onclick="window.location.href='elevacao.php'">
        <div class="relative bg-card border border-border p-8 lg:p-12 space-y-8 rounded-sm shadow-2xl transition-all duration-500 hover:border-gold/30">
            <!-- Efeito concreto e luz -->
            <div class="concrete-overlay opacity-[0.02]"></div>
            <div class="absolute -top-10 -right-10 w-40 h-40 bg-gold/10 rounded-full blur-[80px] group-hover:bg-gold/15 transition-all duration-500"></div>
            
            <!-- Mockup Premium 3D Simulado do Ebook -->
            <div class="w-full aspect-[4/3] bg-deep border border-border flex items-center justify-center relative p-6">
                <div class="absolute inset-0 bg-gradient-to-tr from-[#121212] via-[#090909] to-[#222222]"></div>
                <!-- Mockup de Livro Minimalista em diagonal -->
                <div class="relative w-44 aspect-[3/4] bg-[#0c0c0c] border border-border shadow-2xl transform -rotate-6 group-hover:rotate-0 transition-transform duration-700 flex flex-col justify-between p-4">
                    <div class="text-[7px] tracking-[0.3em] text-gold font-semibold uppercase">MONVER ESSENCE</div>
                    <div class="space-y-1 my-auto">
                        <h4 class="font-serif-luxury text-lg text-white leading-tight uppercase tracking-wider text-center">DISCIPLINA</h4>
                        <p class="text-[7px] tracking-widest text-center text-gray-500 uppercase">NÃO É</p>
                        <h4 class="font-serif-luxury text-lg text-gray-400 leading-tight uppercase tracking-wider text-center">MOTIVAÇÃO</h4>
                    </div>
                    <div class="text-[6px] tracking-widest text-center text-gray-600 uppercase">A TRILHA DE PODER DIÁRIO</div>
                </div>
            </div>

            <!-- Dados do Ebook -->
            <div class="space-y-4 text-center">
                <h3 class="font-serif-luxury text-2xl lg:text-3xl text-white tracking-widest uppercase group-hover:text-gold transition-colors">Ebook: Disciplina Não É Motivação</h3>
                <p class="text-xs text-gray-500 tracking-wider uppercase max-w-md mx-auto leading-relaxed">
                    Aprenda a construir uma rotina blindada contra desculpas. O guia definitivo para assumir o controle do seu destino.
                </p>
                <div class="flex items-center justify-center space-x-3 pt-2">
                    <span class="text-xs text-gray-500 line-through tracking-wider">R$ 197,90</span>
                    <span class="text-base font-bold tracking-widest text-white">R$ 97,90</span>
                </div>
                <span class="btn-monver-secondary py-3 px-6 text-[10px] tracking-[0.2em] uppercase font-bold inline-block mt-4 group-hover:bg-white group-hover:text-deep transition-colors duration-500">Adquirir Acesso</span>
            </div>
        </div>
    </div>
</section>

<!-- Seção 5: Logos e Credibilidade Falsas GQ / Forbes / Esquire -->
<section class="py-20 border-t border-border bg-[#080808]/40">
    <div class="max-w-7xl mx-auto px-6 text-center space-y-12">
        <p class="text-[10px] tracking-[0.3em] text-gray-500 font-semibold uppercase">Reconhecida e Citada nos Canais de Estilo</p>
        <div class="flex flex-wrap items-center justify-center gap-12 lg:gap-24 opacity-25 grayscale">
            <span class="font-serif text-3xl lg:text-4xl font-bold tracking-[0.1em] text-white">GQ</span>
            <span class="font-serif text-3xl lg:text-4xl font-black tracking-tighter text-white">Forbes</span>
            <span class="font-serif text-3xl lg:text-4xl italic font-semibold text-white">Esquire</span>
            <span class="font-sans text-xl lg:text-2xl font-bold tracking-widest text-white uppercase">Vogue</span>
        </div>
    </div>
</section>

<?php
require_once 'inc/footer.php';
?>
