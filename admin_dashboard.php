<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Zoom Fitness</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="assets/css/style.css">
    <!-- FontAwesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-slate-900 text-slate-200 font-sans flex">
    
    <?php include 'includes/admin_sidebar.php'; ?>

    <main class="flex-1 md:ml-64 p-4 md:p-8 pt-20 md:pt-8 min-h-screen">
        
        <div class="mb-8">
            <h1 class="text-2xl font-bold text-white">Dashboard Overview</h1>
            <p class="text-slate-400">Welcome back, Admin.</p>
        </div>

        <!-- Stats Grid -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <div class="glass p-6 rounded-2xl border-l-4 border-sky-500">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="text-slate-400 text-sm font-medium">Total Members</p>
                        <h3 class="text-3xl font-bold text-white mt-1" id="totalMembers">0</h3>
                    </div>
                    <div class="p-3 bg-sky-500/10 rounded-lg text-sky-500">
                        <i class="fas fa-users text-xl"></i>
                    </div>
                </div>
            </div>
            <div class="glass p-6 rounded-2xl border-l-4 border-emerald-500">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="text-slate-400 text-sm font-medium">Active Members</p>
                        <h3 class="text-3xl font-bold text-white mt-1" id="activeMembers">0</h3>
                    </div>
                    <div class="p-3 bg-emerald-500/10 rounded-lg text-emerald-500">
                        <i class="fas fa-check-circle text-xl"></i>
                    </div>
                </div>
            </div>
            <div class="glass p-6 rounded-2xl border-l-4 border-rose-500">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="text-slate-400 text-sm font-medium">Expired Members</p>
                        <h3 class="text-3xl font-bold text-white mt-1" id="expiredMembers">0</h3>
                    </div>
                    <div class="p-3 bg-rose-500/10 rounded-lg text-rose-500">
                        <i class="fas fa-exclamation-circle text-xl"></i>
                    </div>
                </div>
            </div>
            <!-- Monthly Income Card -->
            <div class="glass p-6 rounded-2xl border-l-4 border-amber-500">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="text-slate-400 text-sm font-medium">Monthly Income</p>
                        <h3 class="text-3xl font-bold text-white mt-1" id="monthlyIncome">Rp 0</h3>
                        <p class="text-xs mt-1" id="incomeGrowth">
                            <span class="text-emerald-400"><i class="fas fa-arrow-up"></i> 0%</span> vs last month
                        </p>
                    </div>
                    <div class="p-3 bg-amber-500/10 rounded-lg text-amber-500">
                        <i class="fas fa-wallet text-xl"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts & Transactions Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-8">
            <!-- Income Chart -->
            <div class="glass p-6 rounded-2xl lg:col-span-2">
                <h3 class="text-lg font-bold text-white mb-4">Income Overview</h3>
                <div class="relative h-64 w-full">
                    <canvas id="incomeChart"></canvas>
                </div>
            </div>

            <!-- Recent Transactions -->
            <div class="glass p-6 rounded-2xl">
                <h3 class="text-lg font-bold text-white mb-4">Recent Transactions</h3>
                <div class="overflow-y-auto max-h-64 pr-2 space-y-3" id="recentTransactions">
                    <!-- Transactions will be injected here -->
                    <div class="text-slate-500 text-center text-sm py-4">Loading...</div>
                </div>
            </div>
        </div>

    </main>

    <script src="assets/js/admin.js?v=<?php echo time(); ?>"></script>
</body>
</html>
