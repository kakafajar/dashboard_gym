<!-- Sidebar -->
<aside class="fixed left-0 top-0 w-64 h-full bg-slate-900 border-r border-slate-800 z-50 hidden md:flex flex-col">
    <div class="h-16 flex items-center px-6 border-b border-slate-800">
        <span class="text-2xl font-bold text-white tracking-tight">Zoom Fitness<span class="text-sky-400">.</span></span>
    </div>

    <nav class="flex-1 px-4 py-6 space-y-2">
        <a href="admin_dashboard.php" class="flex items-center gap-3 px-4 py-3 text-slate-400 hover:text-white hover:bg-slate-800 rounded-xl transition-colors <?php echo basename($_SERVER['PHP_SELF']) == 'admin_dashboard.php' ? 'bg-slate-800 text-white' : ''; ?>">
            <i class="fas fa-chart-line w-5"></i>
            <span class="font-medium">Dashboard</span>
        </a>
        <a href="admin_members.php" class="flex items-center gap-3 px-4 py-3 text-slate-400 hover:text-white hover:bg-slate-800 rounded-xl transition-colors <?php echo basename($_SERVER['PHP_SELF']) == 'admin_members.php' ? 'bg-slate-800 text-white' : ''; ?>">
            <i class="fas fa-users w-5"></i>
            <span class="font-medium">Members</span>
        </a>
    </nav>

    <div class="p-4 border-t border-slate-800">
        <div class="flex items-center gap-3 px-4 py-3 text-slate-400">
            <div class="h-8 w-8 rounded-full bg-slate-800 flex items-center justify-center">
                <i class="fas fa-user text-xs"></i>
            </div>
            <div>
                <p class="text-sm font-medium text-white" id="sidebarAdminName">Admin</p>
                <p class="text-xs text-slate-500">Administrator</p>
            </div>
        </div>
        <button onclick="logout()" class="mt-2 w-full flex items-center justify-center gap-2 px-4 py-2 text-rose-400 hover:bg-rose-500/10 rounded-xl transition-colors text-sm font-medium">
            <i class="fas fa-sign-out-alt"></i> Logout
        </button>
    </div>
</aside>

<!-- Mobile Header -->
<div class="md:hidden fixed top-0 w-full h-16 bg-slate-900 border-b border-slate-800 z-50 flex items-center justify-between px-4">
    <span class="text-xl font-bold text-white tracking-tight">Zoom Fitness<span class="text-sky-400">.</span></span>
    <button onclick="document.querySelector('aside').classList.toggle('hidden'); document.querySelector('aside').classList.toggle('flex')" class="text-slate-400 hover:text-white">
        <i class="fas fa-bars text-xl"></i>
    </button>
</div>
