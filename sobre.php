<?php
// sobre.php
// Manifesto e Storytelling da Marca MONVER

require_once 'inc/db.php';
require_once 'inc/header.php';
?>

<!-- Banner de Introdução Manifesto -->
<section class="relative min-h-[70vh] flex items-center justify-center px-6 text-center overflow-hidden bg-[#070707]">
    <div class="concrete-overlay opacity-[0.03]"></div>
    <div class="absolute inset-0 bg-gradient-to-t from-deep via-transparent to-transparent z-10"></div>
    <!-- Luz sutil de estúdio -->
    <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-[600px] h-[600px] bg-gold/5 rounded-full blur-[150px] pointer-events-none z-0"></div>

    <div class="relative z-20 max-w-3xl space-y-6" data-aos="fade-up">
        <p class="text-xs tracking-[0.3em] text-gold font-semibold uppercase">O Manifesto</p>
        <h1 class="font-serif-luxury text-5xl md:text-7xl text-white tracking-[0.15em] leading-tight uppercase">Intenção Por Trás Da Forma.</h1>
        <div class="w-16 h-[1px] bg-gold mx-auto my-8"></div>
        <p class="text-sm md:text-base text-gray-400 font-light tracking-widest leading-relaxed uppercase">
            Não vestimos corpos. Moldamos presenças. A marca Monver nasceu para o homem que compreende que estilo não é vaidade, mas sim o anúncio silencioso de quem ele é.
        </p>
    </div>
</section>

<!-- História Editorial (Seção Dupla com Parallax) -->
<section class="about-section py-28 px-6 lg:px-16 max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
    
    <!-- Imagem de Luxo Escura com Concreto -->
    <div class="about-reveal aspect-[4/5] bg-card border border-border relative flex items-center justify-center overflow-hidden">
        <div class="concrete-overlay opacity-[0.04]"></div>
        <div class="absolute inset-0 bg-gradient-to-tr from-black/80 via-transparent to-transparent z-10"></div>
        <!-- Representação geométrica escultural -->
        <div class="absolute inset-0 bg-gradient-to-tr from-[#121212] via-[#090909] to-[#222222] flex flex-col items-center justify-between p-12 select-none z-0">
            <div class="text-xs tracking-[0.3em] text-gray-600 font-bold uppercase self-start">MONVER ATELIER</div>
            <div class="font-serif-luxury text-3xl text-center text-gray-400 tracking-wider">MATÉRIA-PRIMA SELECIONADA</div>
            <div class="text-xs tracking-[0.25em] text-gold font-bold uppercase self-end">EST. 2026</div>
        </div>
    </div>

    <!-- Texto de Filosofia -->
    <div class="about-reveal space-y-8">
        <div class="space-y-4">
            <p class="text-xs tracking-[0.25em] text-gold font-semibold uppercase">Nosso Propósito</p>
            <h2 class="font-serif-luxury text-4xl lg:text-5xl text-white tracking-widest uppercase">Criação Com Intenção</h2>
        </div>
        <p class="text-gray-400 text-sm tracking-wide leading-relaxed font-light uppercase">
            Cada linha traçada, cada fibra escolhida e cada costura finalizada tem um propósito único: servir como uma armadura de alfaiataria moderna. Trabalhamos exclusivamente com algodão egípcio de fibra longa, lã fria estruturada e tricot italiano refinado.
        </p>
        <p class="text-gray-400 text-sm tracking-wide leading-relaxed font-light uppercase">
            Acreditamos no luxo silencioso (quiet luxury). Não há necessidade de logotipos gigantescos ou estampas extravagantes. Sua presença e a qualidade do corte devem falar mais alto que qualquer rótulo.
        </p>
        
        <!-- Aspas de Destaque -->
        <blockquote class="border-l border-gold pl-6 py-2 italic font-serif-luxury text-xl text-gray-300">
            "Imagem não é sobre como o mundo te enxerga. É sobre a intenção que você projeta ao mundo."
        </blockquote>
    </div>

</section>

<!-- Pilares de Qualidade e Exclusividade -->
<section class="py-24 bg-[#080808] border-y border-border">
    <div class="max-w-7xl mx-auto px-6 lg:px-16 grid grid-cols-1 md:grid-cols-3 gap-12">
        <!-- Pilar 1 -->
        <div class="about-reveal space-y-4 text-center md:text-left">
            <span class="font-serif-luxury text-5xl text-gold/30 block mb-2">01.</span>
            <h3 class="font-serif-luxury text-2xl text-white tracking-widest uppercase">Design Atemporal</h3>
            <p class="text-xs text-gray-500 leading-relaxed font-light uppercase">Linhas limpas e silhuetas elegantes criadas para transcender tendências de moda passageiras.</p>
        </div>
        <!-- Pilar 2 -->
        <div class="about-reveal space-y-4 text-center md:text-left">
            <span class="font-serif-luxury text-5xl text-gold/30 block mb-2">02.</span>
            <h3 class="font-serif-luxury text-2xl text-white tracking-widest uppercase">Origem Sustentável</h3>
            <p class="text-xs text-gray-500 leading-relaxed font-light uppercase">Compromisso ético com fornecedores que respeitam a terra e os artesãos envolvidos na produção.</p>
        </div>
        <!-- Pilar 3 -->
        <div class="about-reveal space-y-4 text-center md:text-left">
            <span class="font-serif-luxury text-5xl text-gold/30 block mb-2">03.</span>
            <h3 class="font-serif-luxury text-2xl text-white tracking-widest uppercase">Exclusividade Limitada</h3>
            <p class="text-xs text-gray-500 leading-relaxed font-light uppercase">Drops numerados e estoques restritos para garantir que cada peça mantenha seu caráter de raridade.</p>
        </div>
    </div>
</section>

<!-- Citações Editoriais de Luxo -->
<section class="py-28 px-6 max-w-5xl mx-auto text-center space-y-16">
    <h2 class="font-serif-luxury text-xs tracking-[0.3em] text-gray-500 font-semibold uppercase">O Que Diz o Editorial de Moda</h2>
    
    <div class="grid grid-cols-1 md:grid-cols-3 gap-12 items-start">
        <div class="space-y-4" data-aos="fade-up">
            <p class="font-serif text-3xl font-bold tracking-widest text-white italic">GQ</p>
            <p class="text-xs text-gray-500 leading-relaxed font-light uppercase">"A Monver redefine o vestuário masculino moderno com um minimalismo austero e refinado."</p>
        </div>
        <div class="space-y-4" data-aos="fade-up" data-aos-delay="150">
            <p class="font-serif text-3xl font-black text-white uppercase tracking-tighter">Forbes</p>
            <p class="text-xs text-gray-500 leading-relaxed font-light uppercase">"Uma marca brasileira que carrega a alma da alfaiataria de Savile Row sob uma ótica contemporânea."</p>
        </div>
        <div class="space-y-4" data-aos="fade-up" data-aos-delay="300">
            <p class="font-serif text-3xl font-bold text-white italic">Esquire</p>
            <p class="text-xs text-gray-500 leading-relaxed font-light uppercase">"Monver não vende apenas tecidos nobres, propõe um lifestyle de postura e maestria pessoal."</p>
        </div>
    </div>
</section>

<?php
require_once 'inc/footer.php';
?>
