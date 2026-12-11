<?php
// admin/customers.php
// Visualização de Clientes e Notas Administrativas — MONVER Admin

require_once 'auth.php';
check_admin_auth();

$errorMsg = "";
$successMsg = "";

// AÇÃO: CADASTRAR NOTA DO CLIENTE
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['btn_save_note'])) {
    $cId = (int)($_POST['customer_id'] ?? 0);
    $note = sanitize_input($_POST['note'] ?? '');

    if ($cId > 0 && !empty($note)) {
        try {
            $stmtNote = $pdo->prepare("INSERT INTO customer_notes (user_id, note) VALUES (?, ?)");
            $stmtNote->execute([$cId, $note]);
            $successMsg = "Nota interna adicionada ao histórico do cliente.";
        } catch (PDOException $e) {
            $errorMsg = "Erro ao registrar a anotação administrativa.";
        }
    }
}

// AÇÃO: EXCLUIR NOTA
if (isset($_GET['action']) && $_GET['action'] === 'delete_note') {
    $noteId = (int)($_GET['note_id'] ?? 0);
    $cId = (int)($_GET['customer_id'] ?? 0);
    if ($noteId > 0) {
        try {
            $stmt = $pdo->prepare("DELETE FROM customer_notes WHERE id = ?");
            $stmt->execute([$noteId]);
            $successMsg = "Anotação administrativa removida.";
            header("Location: customers.php?customer_id=" . $cId);
            exit;
        } catch (PDOException $e) {
            $errorMsg = "Erro ao excluir nota.";
        }
    }
}

// BUSCAR CLIENTES GERAL
try {
    $stmt = $pdo->prepare("SELECT * FROM users ORDER BY id DESC");
    $stmt->execute();
    $customers = $stmt->fetchAll();
} catch (PDOException $e) {
    $customers = [];
}

// DETALHES DE UM CLIENTE ESPECÍFICO
$activeCustomer = null;
$customerOrders = [];
$customerNotes = [];
$activeCustomerId = isset($_GET['customer_id']) ? (int)$_GET['customer_id'] : 0;

if ($activeCustomerId > 0) {
    foreach ($customers as $c) {
        if ($c['id'] === $activeCustomerId) {
            $activeCustomer = $c;
            break;
        }
    }

    if ($activeCustomer) {
        try {
            // Histórico de pedidos aprovados e totais
            $stmtOrd = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY id DESC");
            $stmtOrd->execute([$activeCustomerId]);
            $customerOrders = $stmtOrd->fetchAll();

            // Anotações administrativas
            $stmtNotes = $pdo->prepare("SELECT * FROM customer_notes WHERE user_id = ? ORDER BY id DESC");
            $stmtNotes->execute([$activeCustomerId]);
            $customerNotes = $stmtNotes->fetchAll();

        } catch (PDOException $e) {
            $customerOrders = [];
            $customerNotes = [];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clientes — MONVER Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="../assets/css/custom.css">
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
<body class="bg-deep text-white font-sans-clean">

    <!-- Header do Painel -->
    <header class="bg-[#080808] border-b border-border py-4 px-6 lg:px-12 flex items-center justify-between">
        <div class="flex items-center space-x-6">
            <img src="../logo_monver_m.svg" alt="MONVER" class="h-8 w-auto">
            <span class="text-xs font-semibold tracking-[0.25em] text-gray-500 uppercase">Administração</span>
        </div>
        <div class="flex items-center space-x-6 text-[10px] tracking-widest uppercase font-semibold text-gray-400">
            <span>Olá, <span class="text-white"><?= h($_SESSION['admin_name']) ?></span></span>
            <a href="index.php?action=logout" class="text-red-500 hover:text-red-400 transition-colors">Sair</a>
        </div>
    </header>

    <!-- Layout Container Principal -->
    <div class="max-w-7xl mx-auto px-6 lg:px-12 py-12 grid grid-cols-1 lg:grid-cols-12 gap-12">
        
        <!-- Menu Lateral (Admin) - 3 Colunas -->
        <nav class="lg:col-span-3 bg-card border border-border divide-y divide-border/60 uppercase font-semibold tracking-widest text-xs rounded-sm h-fit">
            <a href="index.php" class="block p-5 text-gray-500 hover:text-white transition-colors">Dashboard</a>
            <a href="products.php" class="block p-5 text-gray-500 hover:text-white transition-colors">Produtos</a>
            <a href="orders.php" class="block p-5 text-gray-500 hover:text-white transition-colors">Pedidos</a>
            <a href="customers.php" class="block p-5 text-white bg-deep border-l-2 border-gold">Clientes</a>
            <a href="../index.php" class="block p-5 text-gold hover:text-white transition-colors border-t border-border">Ir para a Loja</a>
        </nav>

        <!-- Conteúdo Principal - 9 Colunas -->
        <main class="lg:col-span-9 space-y-12">
            
            <!-- Mensagens de Status -->
            <?php if (!empty($errorMsg)): ?>
                <div class="bg-red-950/20 border border-red-500/30 p-4 text-center text-xs tracking-widest uppercase text-red-400">
                    <?= $errorMsg ?>
                </div>
            <?php endif; ?>
            <?php if (!empty($successMsg)): ?>
                <div class="bg-green-950/20 border border-green-500/30 p-4 text-center text-xs tracking-widest uppercase text-green-400">
                    <?= $successMsg ?>
                </div>
            <?php endif; ?>

            <!-- Detalhes do Cliente Selecionado -->
            <?php if ($activeCustomer): ?>
                <div class="bg-card border border-border p-6 lg:p-8 rounded-sm space-y-8" data-aos="fade-down">
                    <div class="flex items-center justify-between border-b border-border pb-4">
                        <h3 class="text-xs font-semibold tracking-widest text-white uppercase">Dossiê do Cliente: <?= h($activeCustomer['name']) ?></h3>
                        <a href="customers.php" class="text-[10px] tracking-widest text-gray-500 hover:text-white uppercase transition-colors underline">Voltar para a Lista</a>
                    </div>

                    <!-- Informações do Cadastro -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 text-[11px] tracking-wider uppercase text-gray-400 font-light">
                        <div class="space-y-2">
                            <p>Nome Completo: <span class="text-white font-semibold"><?= h($activeCustomer['name']) ?></span></p>
                            <p>E-mail Cadastrado: <span class="text-white"><?= h($activeCustomer['email']) ?></span></p>
                            <p>Telefone: <span class="text-white"><?= h($activeCustomer['phone'] ?: 'Não informado') ?></span></p>
                        </div>
                        <div class="space-y-2">
                            <?php
                            $spent = 0;
                            $count = 0;
                            foreach ($customerOrders as $co) {
                                if ($co['payment_status'] === 'approved') {
                                    $spent += $co['total'];
                                    $count++;
                                }
                            }
                            ?>
                            <p>Pedidos Aprovados: <span class="text-white font-semibold"><?= $count ?></span></p>
                            <p>Total Gasto na Loja: <span class="text-gold font-bold">R$ <?= number_format($spent, 2, ',', '.') ?></span></p>
                            <p>Data Cadastro: <span class="text-white"><?= date('d/m/Y H:i', strtotime($activeCustomer['created_at'])) ?></span></p>
                        </div>
                    </div>

                    <!-- Notas Administrativas / Histórico Interno -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 pt-6 border-t border-border">
                        
                        <!-- Lista de Notas Existentes -->
                        <div class="space-y-4">
                            <span class="text-xs font-bold tracking-widest text-white uppercase block">Notas e Ocorrências Administrativas</span>
                            <?php if (!empty($customerNotes)): ?>
                                <div class="space-y-4 max-h-60 overflow-y-auto no-scrollbar">
                                    <?php foreach ($customerNotes as $noteItem): ?>
                                        <div class="border border-border bg-deep/30 p-4 space-y-2 text-[10px] tracking-wider">
                                            <div class="flex items-center justify-between text-gray-500 font-semibold uppercase">
                                                <span>Registrado em: <?= date('d/m/Y H:i', strtotime($noteItem['created_at'])) ?></span>
                                                <a href="customers.php?action=delete_note&note_id=<?= $noteItem['id'] ?>&customer_id=<?= $activeCustomerId ?>" onclick="return confirm('Deseja excluir esta nota administrativa?')" class="text-red-500 hover:text-red-400 transition-colors uppercase text-[9px]">Excluir</a>
                                            </div>
                                            <p class="text-gray-300 leading-normal uppercase font-light"><?= h($noteItem['note']) ?></p>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php else: ?>
                                <p class="text-[10px] text-gray-500 tracking-widest uppercase">Nenhuma anotação interna para este cliente.</p>
                            <?php endif; ?>
                        </div>

                        <!-- Cadastrar Nova Nota -->
                        <div class="space-y-4">
                            <span class="text-xs font-bold tracking-widest text-white uppercase block">Adicionar Nota Interna</span>
                            
                            <form action="customers.php?customer_id=<?= $activeCustomerId ?>" method="POST" class="space-y-4 text-[10px] tracking-widest uppercase font-semibold text-gray-500">
                                <input type="hidden" name="customer_id" value="<?= $activeCustomerId ?>">
                                
                                <div class="space-y-1.5">
                                    <label class="block">Conteúdo da Anotação</label>
                                    <textarea name="note" required rows="3" placeholder="EX: Cliente solicitou mudança de tamanho do blazer..." class="w-full bg-deep border border-border focus:border-gold py-2.5 px-4 text-xs text-white placeholder-gray-800 focus:outline-none transition-colors leading-relaxed uppercase font-light"></textarea>
                                </div>

                                <button type="submit" name="btn_save_note" class="btn-monver-primary py-3 px-6 text-[10px] tracking-widest font-bold uppercase w-full">Gravar Nota</button>
                            </form>
                        </div>

                    </div>
                </div>
            <?php endif; ?>

            <!-- Listagem Geral de Clientes -->
            <div class="bg-card border border-border p-6 lg:p-8 rounded-sm space-y-6">
                <h3 class="text-xs font-semibold tracking-widest text-white uppercase border-b border-border pb-4">Clientes Registrados</h3>
                
                <div class="overflow-x-auto no-scrollbar">
                    <table class="w-full text-xs text-left tracking-wider text-gray-400 border-collapse">
                        <thead>
                            <tr class="border-b border-border text-white font-bold uppercase text-[9px]">
                                <th class="py-3 px-2">ID</th>
                                <th class="py-3 px-2">Nome</th>
                                <th class="py-3 px-2">E-mail</th>
                                <th class="py-3 px-2">Telefone</th>
                                <th class="py-3 px-2 text-right">Data de Cadastro</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-border/50">
                            <?php foreach ($customers as $cust): ?>
                                <tr class="hover:bg-deep/40 transition-colors cursor-pointer <?= $activeCustomerId === $cust['id'] ? 'bg-deep/50' : '' ?>" onclick="window.location.href='customers.php?customer_id=<?= $cust['id'] ?>'">
                                    <td class="py-4 px-2 font-bold text-white">#<?= $cust['id'] ?></td>
                                    <td class="py-4 px-2 font-bold text-white uppercase"><?= h($cust['name']) ?></td>
                                    <td class="py-4 px-2 text-gray-400"><?= h($cust['email']) ?></td>
                                    <td class="py-4 px-2 uppercase text-[10px]"><?= h($cust['phone'] ?: 'Não informado') ?></td>
                                    <td class="py-4 px-2 text-right"><?= date('d/m/Y', strtotime($cust['created_at'])) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </main>

    </div>

</body>
</html>
