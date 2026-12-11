<?php
// inc/cart_ajax.php
// Gerenciamento AJAX do carrinho guest (sessão)

require_once 'db.php';

header('Content-Type: application/json');

$action = $_GET['action'] ?? '';
$response = ['success' => false, 'message' => 'Ação inválida'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ações de alteração do carrinho
    $data = json_decode(file_get_contents('php://input'), true) ?? $_POST;

    if ($action === 'add') {
        $productId = isset($data['product_id']) ? (int)$data['product_id'] : 0;
        $quantity = isset($data['quantity']) ? max(1, (int)$data['quantity']) : 1;
        $size = isset($data['size']) ? sanitize_input($data['size']) : '';
        $color = isset($data['color']) ? sanitize_input($data['color']) : '';

        // Buscar informações do produto
        $stmt = $pdo->prepare("SELECT id, name, price, image_url, type, stock FROM products WHERE id = ?");
        $stmt->execute([$productId]);
        $product = $stmt->fetch();

        if ($product) {
            // Verificar estoque para produtos físicos
            if ($product['type'] === 'physical' && $product['stock'] < $quantity) {
                $response = ['success' => false, 'message' => 'Estoque insuficiente para a quantidade solicitada.'];
                echo json_encode($response);
                exit;
            }

            // Gerar uma chave única para o item no carrinho baseada em ID, tamanho e cor
            $cartKey = $productId . '_' . md5($size . '_' . $color);

            if (isset($_SESSION['cart'][$cartKey])) {
                $newQty = $_SESSION['cart'][$cartKey]['quantity'] + $quantity;
                if ($product['type'] === 'physical' && $product['stock'] < $newQty) {
                    $response = ['success' => false, 'message' => 'Estoque máximo atingido para este item no carrinho.'];
                    echo json_encode($response);
                    exit;
                }
                $_SESSION['cart'][$cartKey]['quantity'] = $newQty;
            } else {
                $_SESSION['cart'][$cartKey] = [
                    'product_id' => $product['id'],
                    'name' => $product['name'],
                    'price' => (float)$product['price'],
                    'image' => $product['image_url'],
                    'quantity' => $quantity,
                    'size' => $size,
                    'color' => $color,
                    'type' => $product['type']
                ];
            }

            $totalItems = 0;
            foreach ($_SESSION['cart'] as $item) {
                $totalItems += $item['quantity'];
            }

            $response = [
                'success' => true,
                'message' => 'Produto adicionado à sacola.',
                'cart_count' => $totalItems
            ];
        } else {
            $response = ['success' => false, 'message' => 'Produto não encontrado.'];
        }
    }

    if ($action === 'update') {
        $cartKey = isset($data['key']) ? sanitize_input($data['key']) : '';
        $quantity = isset($data['quantity']) ? max(1, (int)$data['quantity']) : 1;

        if (isset($_SESSION['cart'][$cartKey])) {
            $productId = $_SESSION['cart'][$cartKey]['product_id'];

            // Verificar estoque
            $stmt = $pdo->prepare("SELECT stock, type FROM products WHERE id = ?");
            $stmt->execute([$productId]);
            $product = $stmt->fetch();

            if ($product && $product['type'] === 'physical' && $product['stock'] < $quantity) {
                $response = [
                    'success' => false,
                    'message' => 'Desculpe, estoque máximo disponível de ' . $product['stock'] . ' unidades.',
                    'available_stock' => $product['stock']
                ];
                echo json_encode($response);
                exit;
            }

            $_SESSION['cart'][$cartKey]['quantity'] = $quantity;

            // Recalcular totais
            $subtotal = 0;
            $totalItems = 0;
            foreach ($_SESSION['cart'] as $item) {
                $subtotal += $item['price'] * $item['quantity'];
                $totalItems += $item['quantity'];
            }

            $response = [
                'success' => true,
                'message' => 'Quantidade atualizada.',
                'item_subtotal' => 'R$ ' . number_format($_SESSION['cart'][$cartKey]['price'] * $quantity, 2, ',', '.'),
                'cart_subtotal' => 'R$ ' . number_format($subtotal, 2, ',', '.'),
                'cart_count' => $totalItems
            ];
        } else {
            $response = ['success' => false, 'message' => 'Item não encontrado no carrinho.'];
        }
    }

    if ($action === 'remove') {
        $cartKey = isset($data['key']) ? sanitize_input($data['key']) : '';

        if (isset($_SESSION['cart'][$cartKey])) {
            unset($_SESSION['cart'][$cartKey]);

            // Recalcular totais
            $subtotal = 0;
            $totalItems = 0;
            foreach ($_SESSION['cart'] as $item) {
                $subtotal += $item['price'] * $item['quantity'];
                $totalItems += $item['quantity'];
            }

            $response = [
                'success' => true,
                'message' => 'Produto removido da sacola.',
                'cart_subtotal' => 'R$ ' . number_format($subtotal, 2, ',', '.'),
                'cart_count' => $totalItems,
                'cart_empty' => empty($_SESSION['cart'])
            ];
        } else {
            $response = ['success' => false, 'message' => 'Item não encontrado no carrinho.'];
        }
    }
} else {
    // Requisições GET
    if ($action === 'count') {
        $totalItems = 0;
        foreach ($_SESSION['cart'] as $item) {
            $totalItems += $item['quantity'];
        }
        $response = ['success' => true, 'count' => $totalItems];
    }
}

echo json_encode($response);
exit;
