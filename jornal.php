<?php
// jornal.php
// Editorial de Estilo e Mentalidade — MONVER Journal

require_once 'inc/db.php';
require_once 'inc/header.php';

// Artigos fictícios premium
$articles = [
    [
        'id' => 1,
        'title' => 'O Luxo Silencioso: Por Que Menos é Sempre Mais no Estilo Masculino',
        'category' => 'Estilo',
        'date' => '24 Maio, 2026',
        'author' => 'Diretoria de Arte',
        'excerpt' => 'A ascensão da estética "quiet luxury" e como peças minimalistas, sem logotipos chamativos, transmitem maior poder e sofisticação.',
        'tag' => 'Style Essay'
    ],
    [
        'id' => 2,
        'title' => 'Os 5 Hábitos Diários do Homem com Postura de Liderança',
        'category' => 'Mentalidade',
        'date' => '18 Maio, 2026',
        'author' => 'Conselho Monver',
        'excerpt' => 'Construir presença exige rotina. Analisamos os comportamentos fundamentais de homens de alto impacto, do amanhecer à tomada de decisões.',
        'tag' => 'Performance'
    ],
    [
        'id' => 3,
        'title' => 'A Psicologia da Cor Preta: Poder, Intenção e Respeito no Vestuário',
        'category' => 'Estilo',
        'date' => '12 Maio, 2026',
        'author' => 'Estilo Editorial',
        'excerpt' => 'Entenda como a cor preta atua no subconsciente alheio e por que ela continua sendo a tonalidade suprema de autoridade e mistério.',
        'tag' => 'Color Psychology'
    ],
    [
        'id' => 4,
        'title' => 'O Renascimento da Alfaiataria Italiana no Cotidiano Casual',
        'category' => 'Estilo',
        'date' => '05 Maio, 2026',
        'author' => 'Design Ateliê',
        'excerpt' => 'Como mesclar blazers estruturados com camisetas premium em algodão egípcio para um visual sofisticado sem excesso de formalidade.',
        'tag' => 'Sartorial Guide'
    ],
    [
        'id' => 5,
        'title' => 'Propósito e Disciplina: A Trilha Invisível do Sucesso',
        'category' => 'Propósito',
        'date' => '28 Abril, 2026',
        'author' => 'Editorial Monver',
        'excerpt' => 'Por que a motivação passageira falha e como a disciplina diária inabalável é o único caminho real para a maestria física e mental.',
        'tag' => 'Mindset'
    ],
    [
        'id' => 6,
        'title' => 'Guia de Cuidados: Como Conservar Roupas em Fibras Nobres',
        'category' => 'Hábitos',
        'date' => '15 Abril, 2026',
        'author' => 'Atendimento Premium',
        'excerpt' => 'Instruções fundamentais para lavar, secar e armazenar suas peças de tricot, lã fria e algodão egípcio para preservar o toque original por anos.',
        'tag' => 'Garment Care'
    ]
];
?>

<div class="max-w-7xl mx-auto px-6 lg:px-16 py-32">
    
    <!-- Cabeçalho de Revista -->
    <div class="text-center space-y-4 border-b border-border pb-16 mb-20">
        <p class="text-xs tracking-[0.3em] text-gold font-semibold uppercase">MONVER JOURNAL</p>
        <h1 class="font-serif-luxury text-5xl md:text-7xl lg:text-8xl text-white uppercase tracking-widest leading-none">O JORNAL</h1>
        <p class="text-xs tracking-[0.25em] text-gray-500 font-semibold uppercase mt-4">Ensaios sobre postura, estilo intencional e desenvolvimento pessoal</p>
    </div>

    <!-- Artigo Destaque Principal -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center mb-24 cursor-pointer group" onclick="alert('Leitura completa do ensaio estará disponível na próxima edição física do Journal.')">
        <div class="lg:col-span-7 zoom-editorial-container aspect-[16/10] bg-card border border-border relative flex items-center justify-center">
            <div class="concrete-overlay opacity-[0.04]"></div>
            <div class="absolute inset-0 bg-gradient-to-t from-deep via-deep/20 to-transparent z-10"></div>
            <div class="absolute inset-0 bg-gradient-to-tr from-[#121212] via-[#090909] to-[#222222] flex flex-col justify-between p-10 select-none z-0 zoom-editorial-img">
                <span class="border border-white/20 px-3 py-1 text-[8px] tracking-widest text-white/60 uppercase self-start z-20">Featured Essay</span>
                <span class="font-serif-luxury text-2xl text-gray-500 uppercase tracking-widest">MONVER JOURNAL ISSUE I</span>
            </div>
        </div>
        <div class="lg:col-span-5 space-y-6" data-aos="fade-left">
            <div class="flex items-center space-x-4 text-[10px] tracking-widest text-gray-500 uppercase font-semibold">
                <span class="text-gold">Estilo & Postura</span>
                <span>•</span>
                <span>Por Editorial Monver</span>
            </div>
            <h2 class="font-serif-luxury text-3xl md:text-4xl lg:text-5xl text-white tracking-wider leading-tight uppercase group-hover:text-gold transition-colors">
                A Arte de Comunicar sem Dizer Uma Única Palavra
            </h2>
            <p class="text-xs text-gray-400 leading-relaxed tracking-wide uppercase font-light">
                Sua postura física e o caimento da sua roupa são os primeiros sinais que o cérebro alheio decodifica. Analisamos como a linguagem corporal integrada à alfaiataria de luxo molda impressões instantâneas de autoridade e respeito.
            </p>
            <div class="pt-2">
                <span class="text-xs font-semibold tracking-widest text-white uppercase group-hover:underline flex items-center space-x-2">
                    <span>Ler Ensaio</span>
                    <img src="<?= BASE_URL ?>icon_seta_diagonal.svg" alt="" class="w-4 h-4">
                </span>
            </div>
        </div>
    </div>

    <!-- Grid de Artigos -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-12">
        <?php foreach ($articles as $article): ?>
            <div class="group cursor-pointer space-y-6" onclick="alert('Leitura completa liberada para membros do Monver Elite Club.')" data-aos="fade-up">
                
                <!-- Imagem do Artigo -->
                <div class="zoom-editorial-container aspect-[4/3] bg-card border border-border relative flex items-center justify-center">
                    <div class="concrete-overlay opacity-[0.03]"></div>
                    <div class="absolute inset-0 bg-gradient-to-t from-deep/90 via-transparent to-transparent z-10"></div>
                    <div class="absolute inset-0 bg-gradient-to-tr from-[#121212] via-[#090909] to-[#1F1F1F] flex flex-col justify-between p-6 select-none z-0 zoom-editorial-img">
                        <span class="text-[8px] tracking-widest text-gray-500 uppercase font-semibold self-start border border-border px-2 py-0.5"><?= h($article['tag']) ?></span>
                        <span class="font-serif-luxury text-lg text-gray-600 uppercase tracking-widest">Essay #<?= $article['id'] ?></span>
                    </div>
                </div>

                <!-- Info Artigo -->
                <div class="space-y-3 px-1">
                    <div class="flex items-center space-x-3 text-[9px] tracking-widest text-gray-500 uppercase font-semibold">
                        <span class="text-gold"><?= h($article['category']) ?></span>
                        <span>•</span>
                        <span><?= h($article['date']) ?></span>
                    </div>
                    <h3 class="font-serif-luxury text-xl lg:text-2xl text-white tracking-wide uppercase leading-tight group-hover:text-gold transition-colors">
                        <?= h($article['title']) ?>
                    </h3>
                    <p class="text-xs text-gray-500 font-light tracking-wide leading-relaxed uppercase">
                        <?= h($article['excerpt']) ?>
                    </p>
                </div>

            </div>
        <?php endforeach; ?>
    </div>

</div>

<?php
require_once 'inc/footer.php';
?>
