<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Members - Zoom Fitness</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="assets/css/style.css">
    <!-- FontAwesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-slate-900 text-slate-200 font-sans flex">
    
    <?php include 'includes/admin_sidebar.php'; ?>

    <main class="flex-1 md:ml-64 p-4 md:p-8 pt-20 md:pt-8 min-h-screen">
        
        <div class="mb-8 flex justify-between items-center">
            <div>
                <h1 class="text-2xl font-bold text-white">Member Management</h1>
                <p class="text-slate-400">View and manage all registered members.</p>
            </div>
            <button onclick="openModal('addMemberModal')" class="btn-primary px-4 py-2 rounded-xl text-white font-medium text-sm flex items-center gap-2 shadow-lg shadow-sky-500/20">
                <i class="fas fa-plus"></i> Add Member
            </button>
        </div>

        <!-- Members Table Section -->
        <div class="glass rounded-2xl overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-400">
                    <thead class="bg-slate-800/50 text-xs uppercase font-medium text-slate-300">
                        <tr>
                            <th class="px-6 py-4">Name</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4">Membership Period</th>
                            <th class="px-6 py-4">Remaining</th>
                            <th class="px-6 py-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="membersTableBody" class="divide-y divide-slate-800">
                        <!-- Rows will be populated by JS -->
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-slate-500">Loading members...</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

    </main>

    <!-- Add Member Modal -->
    <div id="addMemberModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 bg-slate-900/80 transition-opacity backdrop-blur-sm" aria-hidden="true" onclick="closeModal('addMemberModal')"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
            <div class="inline-block align-bottom glass rounded-2xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                <div class="px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                    <h3 class="text-lg leading-6 font-medium text-white mb-4" id="modal-title">Add New Member</h3>
                    <form id="addMemberForm" class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-slate-300 mb-1">Full Name</label>
                            <input type="text" id="newName" required class="w-full px-3 py-2 bg-slate-800 border border-slate-700 rounded-lg text-white focus:outline-none focus:border-sky-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-300 mb-1">Email</label>
                            <input type="email" id="newEmail" required class="w-full px-3 py-2 bg-slate-800 border border-slate-700 rounded-lg text-white focus:outline-none focus:border-sky-500">
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-slate-300 mb-1">Start Date</label>
                                <input type="date" id="newStartDate" required class="w-full px-3 py-2 bg-slate-800 border border-slate-700 rounded-lg text-white focus:outline-none focus:border-sky-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-300 mb-1">Amount (Rp)</label>
                                <input type="number" id="newAmount" required value="150000" class="w-full px-3 py-2 bg-slate-800 border border-slate-700 rounded-lg text-white focus:outline-none focus:border-sky-500">
                            </div>
                        </div>
                        <p class="text-xs text-slate-500 mt-1">Membership will expire automatically in 30 days.</p>
                    </form>
                </div>
                <div class="bg-slate-800/50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                    <button type="button" onclick="submitAddMember()" class="w-full inline-flex justify-center rounded-lg border border-transparent shadow-sm px-4 py-2 bg-sky-600 text-base font-medium text-white hover:bg-sky-700 focus:outline-none sm:ml-3 sm:w-auto sm:text-sm">
                        Add Member
                    </button>
                    <button type="button" onclick="closeModal('addMemberModal')" class="mt-3 w-full inline-flex justify-center rounded-lg border border-slate-700 shadow-sm px-4 py-2 bg-transparent text-base font-medium text-slate-300 hover:text-white hover:bg-slate-800 focus:outline-none sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                        Cancel
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script src="assets/js/admin.js?v=<?php echo time(); ?>"></script>
</body>
</html>
