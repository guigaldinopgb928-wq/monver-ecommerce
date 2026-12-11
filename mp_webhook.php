<?php
// mp_webhook.php
// Recebimento Silencioso de Notificações de Pagamentos do Mercado Pago

require_once 'inc/db.php';

// Mercado Pago envia notificações via POST com query params ou JSON body
$json = file_get_contents('php://input');
$data = json_decode($json, true);

$paymentId = $_GET['data_id'] ?? $data['data']['id'] ?? '';
$type = $_GET['type'] ?? $data['type'] ?? '';

if ($type === 'payment' && !empty($paymentId) && MP_ACCESS_TOKEN !== 'MP_ACCESS_TOKEN') {
    
    // Consultar detalhes do pagamento na API do Mercado Pago
    $ch = curl_init("https://api.mercadopago.com/v1/payments/" . $paymentId);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "Authorization: Bearer " . MP_ACCESS_TOKEN
    ]);
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($httpCode === 200 && $response) {
        $paymentData = json_decode($response, true);
        
        $orderId = (int)($paymentData['external_reference'] ?? 0);
        $status = $paymentData['status'] ?? '';
        $amount = (float)($paymentData['transaction_amount'] ?? 0);
        $paymentType = $paymentData['payment_method_id'] ?? 'Mercado Pago';

        if ($orderId > 0 && $status === 'approved') {
            try {
                $pdo->beginTransaction();

                // 1. Atualizar status do pedido
                $stmt = $pdo->prepare("UPDATE orders SET payment_status = 'approved', payment_method = ? WHERE id = ?");
                $stmt->execute([$paymentType, $orderId]);

                // 2. Registrar na tabela de pagamentos
                $stmtCheck = $pdo->prepare("SELECT id FROM payments WHERE transaction_id = ?");
                $stmtCheck->execute([$paymentId]);
                if (!$stmtCheck->fetch()) {
                    $stmtPay = $pdo->prepare("INSERT INTO payments (order_id, transaction_id, status, payment_type, amount) VALUES (?, ?, 'approved', ?, ?)");
                    $stmtPay->execute([$orderId, $paymentId, $paymentType, $amount]);
                }

                $pdo->commit();
                
                // Responde com sucesso para o Mercado Pago
                http_response_code(200);
                echo json_encode(["status" => "success", "message" => "Ordem atualizada"]);
                exit;

            } catch (PDOException $e) {
                $pdo->rollBack();
                http_response_code(500);
                echo json_encode(["status" => "error", "message" => "Erro ao atualizar banco"]);
                exit;
            }
        }
    }
}

// Retorna 200 de qualquer forma para o Mercado Pago não reenviar infinitamente se for outro tipo de evento
http_response_code(200);
echo json_encode(["status" => "success", "message" => "Webhook processado"]);
exit;
