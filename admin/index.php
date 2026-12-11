<?php
// admin/index.php
// Painel Administrativo Principal — MONVER Admin

require_once 'auth.php';
check_admin_auth();

// Ação de Logout Admin
if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    unset($_SESSION['admin_id']);
    unset($_SESSION['admin_username']);
    unset($_SESSION['admin_name']);
    header("Location: login.php");
    exit;
}

// Buscar métricas reais
$faturamento = 0;
$pedidosCount = 0;
$clientesCount = 0;
$ticketMedio = 0;

try {
    // Faturamento
    $stmtFat = $pdo->prepare("SELECT SUM(total) FROM orders WHERE payment_status = 'approved'");
    $stmtFat->execute();
    $faturamento = (float)$stmtFat->fetchColumn();

    // Total Pedidos
    $stmtPed = $pdo->prepare("SELECT COUNT(id) FROM orders");
    $stmtPed->execute();
    $pedidosCount = (int)$stmtPed->fetchColumn();

    // Pedidos Aprovados para Ticket Médio
    $stmtPedApp = $pdo->prepare("SELECT COUNT(id) FROM orders WHERE payment_status = 'approved'");
    $stmtPedApp->execute();
    $pedidosAppCount = (int)$stmtPedApp->fetchColumn();
    $ticketMedio = $pedidosAppCount > 0 ? ($faturamento / $pedidosAppCount) : 0;

    // Total Clientes
    $stmtCli = $pdo->prepare("SELECT COUNT(id) FROM users");
    $stmtCli->execute();
    $clientesCount = (int)$stmtCli->fetchColumn();

    // Últimos 5 Pedidos
    $stmtRec = $pdo->prepare("SELECT * FROM orders ORDER BY id DESC LIMIT 5");
    $stmtRec->execute();
    $recentOrders = $stmtRec->fetchAll();

} catch (PDOException $e) {
    $recentOrders = [];
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel Admin — MONVER</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
        <nav class="lg:col-span-3 bg-card border border-border divide-y divide-border/60 uppercase font-semibold tracking-widest text-xs rounded-sm">
            <a href="index.php" class="block p-5 text-white bg-deep border-l-2 border-gold">Dashboard</a>
            <a href="products.php" class="block p-5 text-gray-500 hover:text-white transition-colors">Produtos</a>
            <a href="orders.php" class="block p-5 text-gray-500 hover:text-white transition-colors">Pedidos</a>
            <a href="customers.php" class="block p-5 text-gray-500 hover:text-white transition-colors">Clientes</a>
            <a href="../index.php" class="block p-5 text-gold hover:text-white transition-colors border-t border-border">Ir para a Loja</a>
        </nav>

        <!-- Conteúdo Principal - 9 Colunas -->
        <main class="lg:col-span-9 space-y-12">
            
            <!-- Cards de Métricas SaaS -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Faturamento -->
                <div class="bg-card border border-border p-6 rounded-sm space-y-2">
                    <span class="text-[9px] tracking-widest text-gray-500 uppercase font-semibold block">Faturamento Aprovado</span>
                    <span class="text-2xl font-bold tracking-widest text-white block">R$ <?= number_format($faturamento, 2, ',', '.') ?></span>
                </div>
                <!-- Vendas Totais -->
                <div class="bg-card border border-border p-6 rounded-sm space-y-2">
                    <span class="text-[9px] tracking-widest text-gray-500 uppercase font-semibold block">Pedidos Registrados</span>
                    <span class="text-2xl font-bold tracking-widest text-white block"><?= $pedidosCount ?></span>
                </div>
                <!-- Ticket Médio -->
                <div class="bg-card border border-border p-6 rounded-sm space-y-2">
                    <span class="text-[9px] tracking-widest text-gray-500 uppercase font-semibold block">Ticket Médio (Aprovados)</span>
                    <span class="text-2xl font-bold tracking-widest text-white block">R$ <?= number_format($ticketMedio, 2, ',', '.') ?></span>
                </div>
                <!-- Clientes Totais -->
                <div class="bg-card border border-border p-6 rounded-sm space-y-2">
                    <span class="text-[9px] tracking-widest text-gray-500 uppercase font-semibold block">Clientes Totais</span>
                    <span class="text-2xl font-bold tracking-widest text-white block"><?= $clientesCount ?></span>
                </div>
            </div>

            <!-- Seção de Gráficos Chart.js -->
            <div class="bg-card border border-border p-6 lg:p-8 rounded-sm space-y-6">
                <h3 class="text-xs font-semibold tracking-widest text-white uppercase border-b border-border pb-4">Desempenho Comercial</h3>
                <div class="w-full h-80">
                    <canvas id="salesChart" class="w-full h-full"></canvas>
                </div>
            </div>

            <!-- Tabela de Pedidos Recentes -->
            <div class="bg-card border border-border p-6 lg:p-8 rounded-sm space-y-6">
                <div class="flex items-center justify-between border-b border-border pb-4">
                    <h3 class="text-xs font-semibold tracking-widest text-white uppercase">Últimos Pedidos</h3>
                    <a href="orders.php" class="text-[10px] tracking-widest text-gray-500 hover:text-white uppercase transition-colors underline">Ver Todos</a>
                </div>

                <?php if (!empty($recentOrders)): ?>
                    <div class="overflow-x-auto no-scrollbar">
                        <table class="w-full text-xs text-left tracking-wider text-gray-400 border-collapse">
                            <thead>
                                <tr class="border-b border-border text-white font-bold uppercase text-[9px]">
                                    <th class="py-3 px-2">Pedido</th>
                                    <th class="py-3 px-2">Cliente</th>
                                    <th class="py-3 px-2">Status</th>
                                    <th class="py-3 px-2">Pagamento</th>
                                    <th class="py-3 px-2 text-right">Total</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-border/50">
                                <?php foreach ($recentOrders as $ord): ?>
                                    <tr class="hover:bg-deep/40 transition-colors cursor-pointer" onclick="window.location.href='orders.php?order_id=<?= $ord['id'] ?>'">
                                        <td class="py-4 px-2 font-bold text-white">#<?= $ord['id'] ?></td>
                                        <td class="py-4 px-2 uppercase"><?= h($ord['shipping_name']) ?></td>
                                        <td class="py-4 px-2">
                                            <span class="px-2 py-0.5 rounded-full text-[9px] font-bold 
                                                <?= $ord['payment_status'] === 'approved' ? 'bg-green-950/40 text-green-400 border border-green-500/20' : 
                                                   ($ord['payment_status'] === 'pending' ? 'bg-yellow-950/40 text-yellow-400 border border-yellow-500/20' : 'bg-red-950/40 text-red-400 border border-red-500/20') ?>">
                                                <?= $ord['payment_status'] === 'approved' ? 'Aprovado' : ($ord['payment_status'] === 'pending' ? 'Pendente' : 'Recusado') ?>
                                            </span>
                                        </td>
                                        <td class="py-4 px-2 uppercase text-[10px]"><?= h($ord['payment_method'] ?? 'Sem dados') ?></td>
                                        <td class="py-4 px-2 text-right font-bold text-white">R$ <?= number_format($ord['total'], 2, ',', '.') ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p class="text-xs text-gray-500 tracking-widest uppercase text-center py-6">Nenhum pedido registrado.</p>
                <?php endif; ?>
            </div>

        </main>

    </div>

    <!-- Script de Inicialização do Gráfico Admin -->
    <script>
        const ctx = document.getElementById('salesChart').getContext('2d');
        const salesChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['Jan', 'Fev', 'Mar', 'Abr', 'Mai', 'Jun'],
                datasets: [{
                    label: 'Faturamento Mensal (R$)',
                    data: [12000, 19000, 15000, 25000, 22000, <?= max(10000, $faturamento) ?>],
                    borderColor: '#c5a880',
                    backgroundColor: 'rgba(197, 168, 128, 0.05)',
                    borderWidth: 2,
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    x: {
                        grid: {
                            color: '#1a1a1a'
                        },
                        ticks: {
                            color: '#8e8e93',
                            font: {
                                family: 'Plus Jakarta Sans',
                                size: 10
                            }
                        }
                    },
                    y: {
                        grid: {
                            color: '#1a1a1a'
                        },
                        ticks: {
                            color: '#8e8e93',
                            font: {
                                family: 'Plus Jakarta Sans',
                                size: 10
                            }
                        }
                    }
                }
            }
        });
    </script>
</body>
</html>
