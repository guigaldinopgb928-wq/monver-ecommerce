-- schema.sql
-- Banco de dados para o E-commerce Premium MONVER
-- Nota: Importe este script diretamente dentro do banco de dados já criado no seu painel de hospedagem.


-- Tabela de Clientes
CREATE TABLE IF NOT EXISTS `users` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(255) NOT NULL,
  `email` VARCHAR(255) UNIQUE NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `phone` VARCHAR(50) DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Tabela de Administradores
CREATE TABLE IF NOT EXISTS `admin_users` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `username` VARCHAR(255) UNIQUE NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `name` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Tabela de Produtos
CREATE TABLE IF NOT EXISTS `products` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(255) NOT NULL,
  `slug` VARCHAR(255) UNIQUE NOT NULL,
  `sku` VARCHAR(100) UNIQUE NOT NULL,
  `price` DECIMAL(10,2) NOT NULL,
  `original_price` DECIMAL(10,2) DEFAULT NULL,
  `description` TEXT NOT NULL,
  `image_url` VARCHAR(255) NOT NULL,
  `type` ENUM('physical', 'digital') DEFAULT 'physical',
  `stock` INT DEFAULT 0,
  `category` VARCHAR(100) NOT NULL,
  `color` VARCHAR(100) DEFAULT NULL,
  `sizes` VARCHAR(100) DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Tabela de Pedidos
CREATE TABLE IF NOT EXISTS `orders` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT DEFAULT NULL,
  `total` DECIMAL(10,2) NOT NULL,
  `payment_status` ENUM('pending', 'approved', 'rejected', 'cancelled') DEFAULT 'pending',
  `payment_method` VARCHAR(50) DEFAULT NULL,
  `mp_preference_id` VARCHAR(255) DEFAULT NULL,
  `shipping_name` VARCHAR(255) NOT NULL,
  `shipping_email` VARCHAR(255) NOT NULL,
  `shipping_phone` VARCHAR(50) NOT NULL,
  `shipping_address` TEXT NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB;

-- Tabela de Itens de Pedidos
CREATE TABLE IF NOT EXISTS `order_items` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `order_id` INT NOT NULL,
  `product_id` INT NOT NULL,
  `price` DECIMAL(10,2) NOT NULL,
  `quantity` INT NOT NULL,
  `selected_size` VARCHAR(50) DEFAULT NULL,
  `selected_color` VARCHAR(100) DEFAULT NULL,
  FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB;

-- Tabela de Pagamentos
CREATE TABLE IF NOT EXISTS `payments` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `order_id` INT NOT NULL,
  `transaction_id` VARCHAR(255) NOT NULL,
  `status` VARCHAR(50) NOT NULL,
  `payment_type` VARCHAR(50) NOT NULL,
  `amount` DECIMAL(10,2) NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Tabela de Favoritos
CREATE TABLE IF NOT EXISTS `favorites` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL,
  `product_id` INT NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY `unique_user_product` (`user_id`, `product_id`),
  FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Tabela de Notas de Clientes (Anotações internas do Admin sobre o cliente)
CREATE TABLE IF NOT EXISTS `customer_notes` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL,
  `note` TEXT NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- INSERÇÃO DE PRODUTOS SEED (Premium Masculino)
INSERT INTO `products` (`name`, `slug`, `sku`, `price`, `original_price`, `description`, `image_url`, `type`, `stock`, `category`, `color`, `sizes`) VALUES
('Camiseta Essential Slim Fit', 'camiseta-essential-slim-fit', 'MV-TSH-ESS-001', 149.90, 189.90, 'Uma peca fundamental no guarda-roupa do homem moderno. Confeccionada em algodao egipcio de fibra longa, oferece toque incomparavel, caimento slim que valoriza a silhueta masculina e alta durabilidade. Costura reforcada e gola que nao deforma com o tempo.', 'assets/products/essential_slim_fit.jpg', 'physical', 50, 'Camisetas', 'Preto Absoluto, Branco Off-White, Cinza Grafite', 'P, M, G, GG'),

('Blazer Slim Fit Alfaiataria', 'blazer-slim-fit-alfaiataria', 'MV-BLZ-SLM-002', 799.90, 1199.90, 'O equilibrio perfeito entre a sofisticacao classica e o corte contemporaneo. Desenvolvido em la fria de alta qualidade, com forro acetinado e lapela fina. Ideal para transitar entre reunioes de negocios e eventos noturnos de prestigio.', 'assets/products/blazer_alfaiataria.jpg', 'physical', 15, 'Blazers', 'Preto Absoluto, Cinza Grafite', '48, 50, 52, 54'),

('Calca Alfaiataria Comfort', 'calca-alfaiataria-comfort', 'MV-PAN-ALF-003', 299.90, 399.90, 'Alfaiataria reinventada para o dia a dia. Com elastano na composicao, proporciona liberdade de movimento excepcional sem perder a estrutura impecavel. Vinco marcado permanente e fechamento interno duplo.', 'assets/products/calca_comfort.jpg', 'physical', 30, 'Calcas', 'Preto Absoluto, Cinza Grafite, Azul Escuro', '38, 40, 42, 44, 46'),

('Polo Tricot Premium', 'polo-tricot-premium', 'MV-POL-TRC-004', 249.90, 329.90, 'Confeccionada em tricot de algodao premium com toque de seda. Visual clean, sem botoes aparentes na gola (estilo polo italiana). Ajuste elegante nos bracos e torax, transmitindo um visual casual refinado e de alto padrao.', 'assets/products/polo_tricot.jpg', 'physical', 25, 'Polos', 'Preto Absoluto, Azul Escuro, Marrom Cafe', 'P, M, G, GG'),

('Tenis Masculino Minimal', 'tenis-masculino-minimal', 'MV-SHO-MIN-005', 459.90, 599.90, 'Silhueta limpa e sem detalhes excessivos. Feito inteiramente em couro legitimo selecionado, com solado costurado de borracha natural que garante durabilidade e conforto. Perfeito para usar com alfaiataria ou jeans premium.', 'assets/products/tenis_minimal.jpg', 'physical', 20, 'Calcados', 'Preto Absoluto, Branco Off-White', '39, 40, 41, 42, 43'),

('Relogio Monver Chronos', 'relogio-monver-chronos', 'MV-WAT-CHR-006', 1299.90, 1699.90, 'Um tributo ao tempo e a precisao. Caixa de 42mm em aco inoxidavel cirurgico, vidro de cristal mineral resistente a riscos e mecanismo cronografo quartzo japones. Pulseira de couro legitimo texturizado. Resistente a agua 5ATM.', 'assets/products/monver_chronos.jpg', 'physical', 8, 'Acessorios', 'Preto Absoluto, Aco Escovado', 'Unico'),

('Cinto Premium', 'cinto-premium', 'MV-BEL-PRE-007', 179.90, 249.90, 'Cinto de couro legitimo de espessura robusta e acabamento fosco elegante. Fivela metalica com banho em chumbo escovado. Design minimalista sem costuras aparentes, ideal para complementar calcas de alfaiataria e jeans escuros.', 'assets/products/cinto_premium.jpg', 'physical', 40, 'Acessorios', 'Preto Absoluto, Marrom Cafe', '90, 100, 110'),

('Disciplina Nao E Motivacao', 'ebook-disciplina-nao-e-motivacao', 'MV-DIG-DISC-008', 97.90, 197.90, 'O guia definitivo para homens que buscam maestria pessoal, produtividade e forca mental. Aprenda os pilares da autodisciplina diaria, rotinas de alta performance e blindagem psicologica. Um manual pratico em PDF com arquivos bonus de audio.', 'assets/products/disciplina_mockup.jpg', 'digital', 9999, 'Elevacao', 'Padrao', 'Unico');

-- INSERÇÃO DE USUÁRIO ADMINISTRADOR PADRÃO (admin / admin123)
-- O hash abaixo foi gerado para password_hash('admin123', PASSWORD_DEFAULT)
INSERT INTO `admin_users` (`username`, `password`, `name`) VALUES
('admin', '$2y$10$8Cg9ZzM4lD/r34wVp3jWkue5aXfN3e1W5q.rWbZ8aP2Uj6Mpxb/1q', 'Diretor Monver');
