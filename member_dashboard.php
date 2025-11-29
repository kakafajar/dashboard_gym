<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Member Dashboard - Antigravity Gym</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-slate-900 text-slate-200 font-sans">
    
    <!-- Navbar -->
    <nav class="glass sticky top-0 z-50 border-b border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <div class="flex items-center">
                    <span class="text-2xl font-bold text-white tracking-tight">Antigravity<span class="text-sky-400">.</span></span>
                </div>
                <div class="flex items-center gap-4">
                    <span class="text-sm text-slate-400">Hello, <span id="memberName" class="text-white font-medium">Member</span></span>
                    <button onclick="logout()" class="text-slate-400 hover:text-white transition-colors">
                        <i class="fas fa-sign-out-alt"></i>
                    </button>
                </div>
            </div>
        </div>
    </nav>

    <main class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        
        <div class="text-center mb-12">
            <h1 class="text-4xl font-bold text-white mb-2">status member kamu</h1>
            <p class="text-slate-400"></p>
        </div>

        <!-- Membership Card -->
        <div class="glass rounded-3xl p-8 md:p-12 relative overflow-hidden">
            <!-- Background Glow -->
            <div id="statusGlow" class="absolute top-0 right-0 w-64 h-64 bg-sky-500 rounded-full mix-blend-multiply filter blur-3xl opacity-10 animate-blob"></div>

            <div class="flex flex-col md:flex-row justify-between items-center gap-8 relative z-10">
                <div class="text-center md:text-left">
                    <p class="text-slate-400 text-sm uppercase tracking-wider font-semibold mb-2">Current Plan</p>
                    <h2 class="text-3xl font-bold text-white mb-4">Standard Membership</h2>
                    
                    <div class="flex items-center gap-2 justify-center md:justify-start mb-6">
                        <div id="statusIndicator" class="h-3 w-3 rounded-full bg-slate-500"></div>
                        <span id="statusText" class="text-lg font-medium text-slate-300">Loading...</span>
                    </div>

                    <div class="space-y-2 text-slate-400">
                        <p><i class="far fa-calendar-alt w-6"></i> mulai: <span id="startDate" class="text-white">-</span></p>
                        <p><i class="far fa-calendar-check w-6"></i> berakhir: <span id="endDate" class="text-white">-</span></p>
                    </div>
                </div>

                <!-- Countdown Circle -->
                <div class="relative">
                    <svg class="transform -rotate-90 w-48 h-48">
                        <circle cx="96" cy="96" r="88" stroke="currentColor" stroke-width="12" fill="transparent" class="text-slate-800" />
                        <circle id="progressCircle" cx="96" cy="96" r="88" stroke="currentColor" stroke-width="12" fill="transparent" 
                            class="text-sky-500 transition-all duration-1000 ease-out" 
                            stroke-dasharray="552" 
                            stroke-dashoffset="552" />
                    </svg>
                    <div class="absolute top-0 left-0 w-full h-full flex flex-col items-center justify-center">
                        <span id="daysRemaining" class="text-4xl font-bold text-white">0</span>
                        <span class="text-xs text-slate-400 uppercase tracking-wide">Days Left</span>
                    </div>
                </div>
            </div>

            <!-- Action Area -->
            <div id="renewAction" class="mt-10 pt-8 border-t border-slate-700/50 text-center hidden">
                <p class="text-amber-400 mb-4"><i class="fas fa-exclamation-triangle mr-2"></i> Your membership has expired or is ending soon.</p>
                <button class="bg-slate-800 text-white px-6 py-3 rounded-xl font-medium hover:bg-slate-700 transition-colors cursor-not-allowed opacity-75">
                    Contact Admin to Renew
                </button>
            </div>
        </div>

    </main>

    <script src="assets/js/member.js"></script>
</body>
</html>
