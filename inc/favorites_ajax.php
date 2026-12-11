<?php
// inc/favorites_ajax.php
// Gerenciamento AJAX dos favoritos do cliente

require_once 'db.php';

header('Content-Type: application/json');

$action = $_GET['action'] ?? '';
$response = ['success' => false, 'message' => 'Ação inválida'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'toggle') {
    $data = json_decode(file_get_contents('php://input'), true) ?? $_POST;
    $productId = isset($data['product_id']) ? (int)$data['product_id'] : 0;

    if ($productId <= 0) {
        $response = ['success' => false, 'message' => 'Produto inválido'];
        echo json_encode($response);
        exit;
    }

    // Verificar se o produto realmente existe
    $stmt = $pdo->prepare("SELECT id FROM products WHERE id = ?");
    $stmt->execute([$productId]);
    if (!$stmt->fetch()) {
        $response = ['success' => false, 'message' => 'Produto não encontrado'];
        echo json_encode($response);
        exit;
    }

    if (is_logged_in()) {
        $userId = $_SESSION['user_id'];
        
        // Verificar se já é favorito no banco
        $stmt = $pdo->prepare("SELECT id FROM favorites WHERE user_id = ? AND product_id = ?");
        $stmt->execute([$userId, $productId]);
        $favorite = $stmt->fetch();

        if ($favorite) {
            // Remover dos favoritos
            $stmt = $pdo->prepare("DELETE FROM favorites WHERE user_id = ? AND product_id = ?");
            $stmt->execute([$userId, $productId]);
            $isFavorite = false;
            $msg = 'Removido dos favoritos.';
        } else {
            // Adicionar aos favoritos
            $stmt = $pdo->prepare("INSERT INTO favorites (user_id, product_id) VALUES (?, ?)");
            $stmt->execute([$userId, $productId]);
            $isFavorite = true;
            $msg = 'Adicionado aos favoritos.';
        }
        $response = [
            'success' => true,
            'message' => $msg,
            'is_favorite' => $isFavorite,
            'logged_in' => true
        ];
    } else {
        // Usuário não logado - gerenciar favoritos em sessão
        if (!isset($_SESSION['favorites'])) {
            $_SESSION['favorites'] = [];
        }

        if (in_array($productId, $_SESSION['favorites'])) {
            // Remover da sessão
            $_SESSION['favorites'] = array_diff($_SESSION['favorites'], [$productId]);
            $isFavorite = false;
            $msg = 'Removido dos favoritos.';
        } else {
            // Adicionar na sessão
            $_SESSION['favorites'][] = $productId;
            $isFavorite = true;
            $msg = 'Adicionado aos favoritos.';
        }

        $response = [
            'success' => true,
            'message' => $msg,
            'is_favorite' => $isFavorite,
            'logged_in' => false
        ];
    }
} else if ($action === 'list') {
    // Retorna a lista de IDs favoritados para marcar os corações na interface
    $favList = [];
    if (is_logged_in()) {
        $userId = $_SESSION['user_id'];
        $stmt = $pdo->prepare("SELECT product_id FROM favorites WHERE user_id = ?");
        $stmt->execute([$userId]);
        $favList = $stmt->fetchAll(PDO::FETCH_COLUMN);
    } else {
        $favList = $_SESSION['favorites'] ?? [];
    }
    
    // Garantir que todos os valores sejam inteiros
    $favList = array_map('intval', $favList);

    $response = [
        'success' => true,
        'favorites' => $favList
    ];
}

echo json_encode($response);
exit;
