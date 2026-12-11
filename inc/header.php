<?php
// inc/header.php
// Cabeçalho Premium e Estrutura de Documento MONVER

require_once 'db.php';

// Detectar página atual para aplicar classes de transparência no Header
$currentPage = basename($_SERVER['PHP_SELF']);
$isHome = ($currentPage === 'index.php' || $currentPage === '');

// Definir classe do header baseada na página
$headerClass = $isHome ? 'absolute top-0 left-0 w-full z-40 bg-transparent' : 'relative bg-deep border-b border-border z-40';
?>
<!DOCTYPE html>
<html lang="pt-BR" class="lenis-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MONVER — Presença Masculina</title>
    <meta name="description" content="Roupas criadas para homens que entendem que imagem não é aparência. É intenção. Alfaiataria e moda premium masculina.">
    
    <!-- Tailwind CSS via CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- SwiperJS CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css" />
    
    <!-- AOS CSS -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <!-- CSS Customizado -->
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/custom.css">
    
    <!-- Configuração customizada do Tailwind -->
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
<body class="bg-deep text-white font-sans-clean select-none">

    <!-- Header Principal -->
    <header class="<?= $headerClass ?> transition-all duration-500 py-6 px-6 lg:px-16 flex items-center justify-between">
        
        <!-- Menu Esquerdo (Desktop) -->
        <nav class="hidden lg:flex items-center space-x-10 text-xs font-semibold tracking-[0.2em] text-gray-300">
            <a href="<?= BASE_URL ?>category.php" class="hover:text-white menu-underline transition-colors uppercase">Coleções</a>
            <a href="<?= BASE_URL ?>elevacao.php" class="hover:text-white menu-underline transition-colors uppercase">Elevação</a>
            <a href="<?= BASE_URL ?>jornal.php" class="hover:text-white menu-underline transition-colors uppercase">Jornal</a>
        </nav>

        <!-- Botão Menu Hamburguer (Mobile) -->
        <button id="mobile-menu-btn" class="lg:hidden text-white focus:outline-none p-2">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 6h16M4 12h16M4 18h16"></path>
            </svg>
        </button>

        <!-- Logo M (Centro) -->
        <div class="absolute left-1/2 transform -translate-x-1/2 z-50">
            <a href="<?= BASE_URL ?>index.php" class="block transition-transform duration-500 hover:scale-105">
                <!-- Usando o SVG da logo fornecido diretamente -->
                <img src="<?= BASE_URL ?>logo_monver_m.svg" alt="M" class="h-10 lg:h-14 w-auto">
            </a>
        </div>

        <!-- Ações Direita (Desktop & Mobile) -->
        <div class="flex items-center space-x-6">
            <!-- Buscar (Apenas Desktop) -->
            <button onclick="toggleSearch()" class="hidden lg:block text-gray-300 hover:text-white transition-colors p-2 focus:outline-none">
                <img src="<?= BASE_URL ?>icon_lupa.svg" alt="Buscar" class="w-5 h-5 opacity-90 hover:opacity-100 transition-opacity">
            </button>

            <!-- Favoritos (Desktop) -->
            <a href="<?= BASE_URL ?>profile.php?tab=favorites" class="hidden lg:block text-gray-300 hover:text-white transition-colors p-2 relative">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                </svg>
            </a>

            <!-- Perfil / Dashboard -->
            <a href="<?= BASE_URL ?>profile.php" class="hidden lg:block text-gray-300 hover:text-white transition-colors p-2">
                <img src="<?= BASE_URL ?>icon_perfil.svg" alt="Perfil" class="w-5 h-5 opacity-90 hover:opacity-100 transition-opacity">
            </a>

            <!-- Sacola de Compras -->
            <a href="<?= BASE_URL ?>cart.php" class="text-gray-300 hover:text-white transition-colors p-2 relative flex items-center">
                <img src="<?= BASE_URL ?>icon_sacola.svg" alt="Sacola" class="w-5 h-5 opacity-90 hover:opacity-100 transition-opacity">
                <!-- Badge Contador -->
                <span class="cart-count-badge hidden absolute -top-1 -right-1 bg-white text-deep text-[9px] font-black rounded-full h-4 w-4 flex items-center justify-center tracking-none">0</span>
            </a>
        </div>
    </header>

    <!-- Drawer Menu Mobile (Esquerdo) -->
    <div id="mobile-menu-drawer" class="fixed inset-y-0 left-0 w-80 max-w-full backdrop-blur-luxury border-r border-border transform -translate-x-full transition-transform duration-500 ease-in-out z-50 flex flex-col justify-between p-8 lg:hidden">
        <div>
            <div class="flex items-center justify-between mb-12">
                <img src="<?= BASE_URL ?>logo_monver_m.svg" alt="M" class="h-8 w-auto">
                <button id="close-menu-btn" class="text-gray-400 hover:text-white p-2">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            
            <nav class="flex flex-col space-y-6 text-lg font-medium tracking-widest text-gray-300 uppercase">
                <a href="<?= BASE_URL ?>index.php" class="hover:text-white transition-colors py-2">Início</a>
                <a href="<?= BASE_URL ?>category.php" class="hover:text-white transition-colors py-2">Coleções</a>
                <a href="<?= BASE_URL ?>elevacao.php" class="hover:text-white transition-colors py-2">Elevação</a>
                <a href="<?= BASE_URL ?>jornal.php" class="hover:text-white transition-colors py-2">Jornal</a>
                <a href="<?= BASE_URL ?>sobre.php" class="hover:text-white transition-colors py-2">Manifesto</a>
                <?php if (is_admin_logged_in()): ?>
                    <a href="<?= BASE_URL ?>admin/index.php" class="text-gold hover:text-white transition-colors py-2">Painel Admin</a>
                <?php endif; ?>
            </nav>
        </div>

        <div class="border-t border-border pt-8 text-xs tracking-wider text-gray-500 space-y-4">
            <a href="<?= BASE_URL ?>profile.php" class="flex items-center space-x-3 text-gray-300">
                <img src="<?= BASE_URL ?>icon_perfil.svg" alt="Perfil" class="w-4 h-4 opacity-80">
                <span>MINHA CONTA</span>
            </a>
            <p class="uppercase font-semibold text-gray-600">Monver Elite Club</p>
        </div>
    </div>

    <!-- Overlay para fechar o Drawer menu mobile -->
    <div id="drawer-overlay" class="fixed inset-0 bg-black/60 opacity-0 pointer-events-none transition-opacity duration-500 z-40 lg:hidden"></div>

    <!-- Barra de Pesquisa Pop-up (Escondida) -->
    <div id="search-modal" class="fixed inset-0 z-50 bg-deep/95 backdrop-blur-md opacity-0 pointer-events-none transition-opacity duration-500 flex items-center justify-center p-6">
        <button onclick="toggleSearch()" class="absolute top-8 right-8 text-gray-400 hover:text-white p-2">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
        </button>
        <div class="w-full max-w-2xl text-center">
            <h3 class="font-serif-luxury text-3xl lg:text-4xl tracking-widest text-gray-400 mb-8 uppercase">O que você busca?</h3>
            <form action="<?= BASE_URL ?>category.php" method="GET" class="relative">
                <input type="text" name="search" placeholder="Camiseta egípcia, Blazer alfaiataria..." class="w-full bg-transparent border-b border-gray-700 focus:border-gold py-4 px-2 text-xl lg:text-2xl text-center font-light tracking-wide focus:outline-none transition-colors text-white placeholder-gray-600" autocomplete="off" required>
                <button type="submit" class="absolute right-2 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-white">
                    <img src="<?= BASE_URL ?>icon_lupa.svg" alt="Pesquisar" class="w-6 h-6">
                </button>
            </form>
        </div>
    </div>

    <!-- Container Principal do Conteúdo -->
    <main class="min-h-screen">
