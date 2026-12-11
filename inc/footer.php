<?php
// inc/footer.php
// Rodapé Premium e scripts MONVER
?>
    </main>

    <!-- Bottom Navigation Mobile (Fixo na parte inferior apenas no Mobile) -->
    <div class="lg:hidden fixed bottom-0 left-0 right-0 bg-deep/90 backdrop-blur-md border-t border-border py-2 px-6 flex items-center justify-between z-40">
        <!-- Início -->
        <a href="<?= BASE_URL ?>index.php" class="flex flex-col items-center text-gray-400 hover:text-white transition-colors">
            <svg class="w-5 h-5 mb-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
            </svg>
            <span class="text-[9px] tracking-widest font-semibold uppercase">Início</span>
        </a>
        <!-- Coleções -->
        <a href="<?= BASE_URL ?>category.php" class="flex flex-col items-center text-gray-400 hover:text-white transition-colors">
            <svg class="w-5 h-5 mb-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 6h16M4 10h16M4 14h16M4 18h16"></path>
            </svg>
            <span class="text-[9px] tracking-widest font-semibold uppercase">Catálogo</span>
        </a>
        <!-- Sacola -->
        <a href="<?= BASE_URL ?>cart.php" class="flex flex-col items-center text-gray-400 hover:text-white transition-colors relative">
            <img src="<?= BASE_URL ?>icon_sacola.svg" alt="Sacola" class="w-5 h-5 mb-0.5 opacity-90">
            <span class="cart-count-badge hidden absolute -top-1 right-2 bg-white text-deep text-[8px] font-black rounded-full h-3.5 w-3.5 flex items-center justify-center">0</span>
            <span class="text-[9px] tracking-widest font-semibold uppercase">Sacola</span>
        </a>
        <!-- Elevação -->
        <a href="<?= BASE_URL ?>elevacao.php" class="flex flex-col items-center text-gray-400 hover:text-white transition-colors">
            <svg class="w-5 h-5 mb-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
            </svg>
            <span class="text-[9px] tracking-widest font-semibold uppercase">Elevação</span>
        </a>
        <!-- Perfil -->
        <a href="<?= BASE_URL ?>profile.php" class="flex flex-col items-center text-gray-400 hover:text-white transition-colors">
            <img src="<?= BASE_URL ?>icon_perfil.svg" alt="Perfil" class="w-5 h-5 mb-0.5 opacity-90">
            <span class="text-[9px] tracking-widest font-semibold uppercase">Conta</span>
        </a>
    </div>

    <!-- Rodapé Premium -->
    <footer class="bg-[#080808] border-t border-border pt-20 pb-28 lg:pb-16 px-6 lg:px-16 text-gray-400 text-sm">
        <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 mb-16">
            
            <!-- Logo e Storytelling -->
            <div class="space-y-6">
                <img src="<?= BASE_URL ?>logo_monver_m.svg" alt="MONVER" class="h-10 w-auto opacity-95">
                <p class="text-xs tracking-wide leading-relaxed text-gray-500 font-light max-w-sm uppercase">
                    Presença se constrói. Criamos peças atemporais com propósito, destinadas ao homem contemporâneo que valoriza o luxo discreto e a intenção em sua imagem.
                </p>
            </div>

            <!-- Links Rápidos -->
            <div>
                <h4 class="text-xs font-semibold tracking-[0.2em] text-white uppercase mb-6">Coleções</h4>
                <ul class="space-y-3 text-xs tracking-wider text-gray-500">
                    <li><a href="<?= BASE_URL ?>category.php?cat=Camisetas" class="hover:text-white transition-colors uppercase">Camisetas Nobres</a></li>
                    <li><a href="<?= BASE_URL ?>category.php?cat=Blazers" class="hover:text-white transition-colors uppercase">Blazers Alfaiataria</a></li>
                    <li><a href="<?= BASE_URL ?>category.php?cat=Calças" class="hover:text-white transition-colors uppercase">Calças Estruturadas</a></li>
                    <li><a href="<?= BASE_URL ?>category.php?cat=Polos" class="hover:text-white transition-colors uppercase">Polos em Tricot</a></li>
                </ul>
            </div>

            <!-- Institucional -->
            <div>
                <h4 class="text-xs font-semibold tracking-[0.2em] text-white uppercase mb-6">Filosofia</h4>
                <ul class="space-y-3 text-xs tracking-wider text-gray-500">
                    <li><a href="<?= BASE_URL ?>sobre.php" class="hover:text-white transition-colors uppercase">O Manifesto</a></li>
                    <li><a href="<?= BASE_URL ?>elevacao.php" class="hover:text-white transition-colors uppercase">Elevação Masculina</a></li>
                    <li><a href="<?= BASE_URL ?>jornal.php" class="hover:text-white transition-colors uppercase">O Jornal</a></li>
                    <li><a href="<?= BASE_URL ?>profile.php" class="hover:text-white transition-colors uppercase">Elite Club</a></li>
                </ul>
            </div>

            <!-- Newsletter -->
            <div class="space-y-4">
                <h4 class="text-xs font-semibold tracking-[0.2em] text-white uppercase mb-4">Inscreva-se na Irmandade</h4>
                <p class="text-xs text-gray-500 leading-relaxed font-light uppercase">Receba ensaios de estilo, novos drops exclusivos e acesso prioritário.</p>
                <form action="#" method="POST" onsubmit="event.preventDefault(); alert('Inscrição confirmada com sucesso.');" class="relative mt-2">
                    <input type="email" placeholder="SEU MELHOR E-MAIL" class="w-full bg-[#121212] border border-border focus:border-gold py-3 px-4 text-xs tracking-widest text-white placeholder-gray-600 focus:outline-none transition-colors" required>
                    <button type="submit" class="absolute right-3 top-1/2 transform -translate-y-1/2 text-white hover:text-gold transition-colors text-xs font-semibold tracking-widest">ENVIAR</button>
                </form>
            </div>

        </div>

        <!-- Linha de Selos de Segurança e Diferenciais -->
        <div class="max-w-7xl mx-auto border-t border-border pt-10 flex flex-wrap items-center justify-between gap-6 text-xs text-gray-500">
            <!-- Selos Físicos -->
            <div class="flex flex-wrap items-center gap-6 lg:gap-12">
                <div class="flex items-center space-x-3">
                    <img src="<?= BASE_URL ?>icon_cadeado.svg" alt="Cadeado" class="w-6 h-6 opacity-65">
                    <span class="tracking-widest uppercase text-[10px]">Ambiente 100% Seguro</span>
                </div>
                <div class="flex items-center space-x-3">
                    <img src="<?= BASE_URL ?>icon_escudo.svg" alt="Escudo" class="w-6 h-6 opacity-65">
                    <span class="tracking-widest uppercase text-[10px]">Garantia Oficial</span>
                </div>
                <div class="flex items-center space-x-3">
                    <img src="<?= BASE_URL ?>icon_troca.svg" alt="Troca" class="w-6 h-6 opacity-65">
                    <span class="tracking-widest uppercase text-[10px]">Primeira Troca Grátis</span>
                </div>
                <div class="flex items-center space-x-3">
                    <img src="<?= BASE_URL ?>icon_caixa_frete.svg" alt="Frete" class="w-6 h-6 opacity-65">
                    <span class="tracking-widest uppercase text-[10px]">Embalagem Premium</span>
                </div>
            </div>

            <!-- Direitos Autorais -->
            <div class="tracking-widest uppercase text-[10px] text-gray-600">
                &copy; <?= date('Y') ?> MONVER CLOTHING. TODOS OS DIREITOS RESERVADOS.
            </div>
        </div>
    </footer>

    <!-- Scripts OBRIGATÓRIOS -->
    <!-- GSAP Core -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <!-- GSAP ScrollTrigger -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>
    <!-- Lenis (Smooth Scroll) -->
    <script src="https://unpkg.com/@studio-freight/lenis@1.0.27/dist/lenis.min.js"></script>
    <!-- AOS Animações -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <!-- JavaScript Customizado de Animações -->
    <script src="<?= BASE_URL ?>assets/js/motion.js"></script>

    <!-- Script de Lógica do Menu Mobile Drawer e Busca -->
    <script>
        const mobileMenuBtn = document.getElementById('mobile-menu-btn');
        const closeMenuBtn = document.getElementById('close-menu-btn');
        const mobileMenuDrawer = document.getElementById('mobile-menu-drawer');
        const drawerOverlay = document.getElementById('drawer-overlay');
        const searchModal = document.getElementById('search-modal');

        if (mobileMenuBtn && mobileMenuDrawer && drawerOverlay) {
            mobileMenuBtn.addEventListener('click', () => {
                mobileMenuDrawer.classList.remove('-translate-x-full');
                drawerOverlay.classList.remove('opacity-0', 'pointer-events-none');
            });

            const closeMenu = () => {
                mobileMenuDrawer.classList.add('-translate-x-full');
                drawerOverlay.classList.add('opacity-0', 'pointer-events-none');
            };

            closeMenuBtn.addEventListener('click', closeMenu);
            drawerOverlay.addEventListener('click', closeMenu);
        }

        function toggleSearch() {
            if (searchModal.classList.contains('pointer-events-none')) {
                searchModal.classList.remove('pointer-events-none', 'opacity-0');
                searchModal.querySelector('input').focus();
                lenis.stop(); // Trava rolagem Lenis com modal aberto
            } else {
                searchModal.classList.add('pointer-events-none', 'opacity-0');
                lenis.start();
            }
        }
    </script>
</body>
</html>
