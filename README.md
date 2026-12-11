# MONVER: e-commerce premium masculino em PHP, com Mercado Pago

Loja virtual completa de moda masculina premium, com catálogo, carrinho, favoritos, checkout com o Mercado Pago, venda de infoproduto e painel administrativo. Feita em **PHP puro e MySQL**, sem framework e sem Composer.

> Projeto autoral. A marca MONVER é fictícia, criada com identidade visual e posicionamento próprios ([manual de identidade visual](docs/manual_identidade_visual_monver.pdf) e [brandbook estratégico](docs/monver_brandbook_estrategico.pdf)).

## Funcionalidades

**Loja**
- Página inicial editorial, categorias e página de produto.
- Carrinho e favoritos atualizados via AJAX, sem recarregar a página.
- Cadastro, login e área do cliente com pedidos e download do infoproduto.
- Checkout com o **Mercado Pago Checkout Pro** (Pix e cartão) e páginas de sucesso e falha.
- Conteúdo editorial ("Jornal") e página institucional.

**Painel administrativo**
- Login próprio, separado dos clientes.
- Gestão de produtos, pedidos e clientes, com anotações por cliente.

## Integração com o Mercado Pago

- Criação da preferência de pagamento pela API REST, com cURL (sem SDK).
- `mp_callback.php` trata o retorno do cliente; `mp_webhook.php` recebe a notificação, **consulta o pagamento direto na API do Mercado Pago** e só então atualiza o pedido no banco.
- Enquanto as chaves forem as de exemplo, o checkout usa um **simulador de pagamento** para testar os fluxos de Pix e cartão sem cobrança real.

## Banco de dados

`schema.sql` cria as tabelas `users`, `admin_users`, `products`, `orders`, `order_items`, `payments`, `favorites` e `customer_notes`, com produtos de exemplo e um administrador inicial.

## Segurança

- Todas as consultas usam PDO com *prepared statements* (proteção contra SQL injection).
- Senhas com `password_hash()` (bcrypt).
- Sessão com cookie `HttpOnly`, só por cookie, com ID regenerado no início da sessão e a cada 30 minutos.
- Saída de texto escapada com `h()` (proteção contra XSS).
- Token CSRF nos formulários de login e de cadastro.

## Front-end

Tailwind CSS (CDN) e CSS próprio; animações com GSAP + ScrollTrigger, rolagem suave com Lenis, AOS e carrosséis com Swiper.

## Como rodar

Requisitos: PHP 7.4 ou mais recente (com cURL e PDO MySQL) e MySQL 5.7 ou 8.

1. Crie o banco `monver` e importe o `schema.sql`.
2. Ajuste `inc/config.php`: dados do banco, `BASE_URL` e, se quiser, as chaves do Mercado Pago.
3. Sirva a pasta do projeto, por exemplo com `php -S 127.0.0.1:8080`.
4. Painel: `/admin/login.php`. O usuário inicial é `admin` e a senha `admin123`, **só para desenvolvimento**. Troque antes de qualquer publicação.

## Próximos passos

- Levar o token CSRF também para o checkout, o carrinho, os favoritos, o perfil e as ações do painel.
- Validar a assinatura (`x-signature`) das notificações do Mercado Pago no webhook.
- Mover as configurações para variáveis de ambiente (`config.example.php` no repositório e `config.php` fora do Git) e desligar `display_errors` em produção.
- Testes automatizados dos fluxos de pedido e pagamento.
