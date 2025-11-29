// Check Auth
const user = JSON.parse(localStorage.getItem('user'));
if (!user || user.role !== 'admin') {
    window.location.href = 'index.php';
}

// Update Sidebar Name
const adminNameEl = document.getElementById('sidebarAdminName');
if (adminNameEl) {
    adminNameEl.textContent = user.name;
}

// Fetch Data on Load
document.addEventListener('DOMContentLoaded', () => {
    console.log('DOM Loaded. Checking page type...');

    // Add timestamp to prevent caching
    const timestamp = new Date().getTime();

    // Check for Dashboard elements
    if (document.getElementById('totalMembers')) {
        console.log('Dashboard detected. Fetching stats...');
        fetchStats(timestamp);
    }

    // Check for Members elements
    if (document.getElementById('membersTableBody')) {
        console.log('Members page detected. Fetching members...');
        fetchMembers(timestamp);
    }
});

async function fetchStats(timestamp = Date.now()) {
    try {
        const res = await fetch(`api/dashboard.php?role=admin&user_id=${user.id}&t=${timestamp}`);
        if (!res.ok) throw new Error(`HTTP error! status: ${res.status}`);

        const data = await res.json();

        document.getElementById('totalMembers').textContent = data.total_members;
        document.getElementById('activeMembers').textContent = data.active_members;
        document.getElementById('expiredMembers').textContent = data.expired_members;

        // Income Stats
        const formatter = new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 });
        document.getElementById('monthlyIncome').textContent = formatter.format(data.monthly_income);

        const growthEl = document.getElementById('incomeGrowth');
        const growthVal = data.income_growth;
        if (growthVal >= 0) {
            growthEl.innerHTML = `<span class="text-emerald-400"><i class="fas fa-arrow-up"></i> ${growthVal}%</span> vs last month`;
        } else {
            growthEl.innerHTML = `<span class="text-rose-400"><i class="fas fa-arrow-down"></i> ${Math.abs(growthVal)}%</span> vs last month`;
        }

        // Render Chart
        renderChart(data.chart_data);

        // Render Recent Transactions
        renderTransactions(data.recent_payments);

    } catch (err) {
        console.error('Error fetching stats:', err);
        // Update UI to show error
        document.getElementById('recentTransactions').innerHTML = `<div class="text-rose-500 text-center text-sm py-4">Error loading data. Please refresh.</div>`;
    }
}

let incomeChartInstance = null;

function renderChart(chartData) {
    const ctx = document.getElementById('incomeChart').getContext('2d');

    // Process data
    const labels = chartData.map(item => item.month);
    const values = chartData.map(item => item.total);

    if (incomeChartInstance) {
        incomeChartInstance.destroy();
    }

    incomeChartInstance = new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [{
                label: 'Income (IDR)',
                data: values,
                borderColor: '#0ea5e9', // Sky 500
                backgroundColor: 'rgba(14, 165, 233, 0.1)',
                borderWidth: 2,
                tension: 0.4,
                fill: true,
                pointBackgroundColor: '#0f172a',
                pointBorderColor: '#38bdf8',
                pointBorderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    mode: 'index',
                    intersect: false,
                    backgroundColor: 'rgba(15, 23, 42, 0.9)',
                    titleColor: '#e2e8f0',
                    bodyColor: '#e2e8f0',
                    borderColor: 'rgba(255,255,255,0.1)',
                    borderWidth: 1
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { color: 'rgba(255, 255, 255, 0.05)' },
                    ticks: { color: '#94a3b8' }
                },
                x: {
                    grid: { display: false },
                    ticks: { color: '#94a3b8' }
                }
            }
        }
    });
}

function renderTransactions(payments) {
    const container = document.getElementById('recentTransactions');
    container.innerHTML = '';

    if (payments.length === 0) {
        container.innerHTML = '<div class="text-slate-500 text-center text-sm py-4">No recent transactions.</div>';
        return;
    }

    const formatter = new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 });

    payments.forEach(p => {
        const div = document.createElement('div');
        div.className = 'flex items-center justify-between p-3 rounded-xl bg-slate-800/50 hover:bg-slate-800 transition-colors';

        const iconClass = p.type === 'new' ? 'text-emerald-400 bg-emerald-400/10' : 'text-sky-400 bg-sky-400/10';
        const icon = p.type === 'new' ? 'fa-user-plus' : 'fa-sync-alt';

        div.innerHTML = `
            <div class="flex items-center gap-3">
                <div class="h-8 w-8 rounded-lg ${iconClass} flex items-center justify-center">
                    <i class="fas ${icon} text-xs"></i>
                </div>
                <div>
                    <p class="text-sm font-medium text-white">${p.name}</p>
                    <p class="text-xs text-slate-500">${p.description || p.type}</p>
                </div>
            </div>
            <div class="text-right">
                <p class="text-sm font-bold text-white">${formatter.format(p.amount)}</p>
                <p class="text-xs text-slate-500">${new Date(p.payment_date).toLocaleDateString()}</p>
            </div>
        `;
        container.appendChild(div);
    });
}

async function fetchMembers(timestamp = Date.now()) {
    try {
        const res = await fetch(`api/members.php?t=${timestamp}`);
        if (!res.ok) throw new Error(`HTTP error! status: ${res.status}`);

        const members = await res.json();

        const tbody = document.getElementById('membersTableBody');
        tbody.innerHTML = '';

        if (members.length === 0) {
            tbody.innerHTML = '<tr><td colspan="5" class="px-6 py-8 text-center text-slate-500">No members found.</td></tr>';
            return;
        }

        members.forEach(member => {
            const statusClass = member.status === 'active'
                ? 'bg-emerald-500/10 text-emerald-500 border-emerald-500/20'
                : 'bg-rose-500/10 text-rose-500 border-rose-500/20';

            const daysClass = member.days_remaining < 5 && member.days_remaining >= 0 ? 'text-amber-500' : 'text-slate-300';

            const tr = document.createElement('tr');
            tr.className = 'hover:bg-slate-800/30 transition-colors';
            tr.innerHTML = `
                <td class="px-6 py-4">
                    <div class="flex items-center">
                        <div class="h-10 w-10 rounded-full bg-slate-700 flex items-center justify-center text-slate-300 font-bold text-sm mr-3">
                            ${member.name.charAt(0).toUpperCase()}
                        </div>
                        <div>
                            <div class="font-medium text-white">${member.name}</div>
                            <div class="text-xs text-slate-500">${member.email}</div>
                        </div>
                    </div>
                </td>
                <td class="px-6 py-4">
                    <span class="px-2 py-1 rounded-full text-xs font-medium border ${statusClass}">
                        ${member.status ? member.status.toUpperCase() : 'INACTIVE'}
                    </span>
                </td>
                <td class="px-6 py-4">
                    <div class="text-sm text-slate-300">${member.start_date || '-'}</div>
                    <div class="text-xs text-slate-500">to ${member.end_date || '-'}</div>
                </td>
                <td class="px-6 py-4">
                    <span class="font-medium ${daysClass}">${member.days_remaining !== null ? member.days_remaining + ' days' : '-'}</span>
                </td>
                <td class="px-6 py-4 text-right">
                    <button onclick="renewMembership(${member.id})" class="text-sky-400 hover:text-sky-300 mr-3" title="Renew Membership">
                        <i class="fas fa-sync-alt"></i>
                    </button>
                    <button onclick="deleteMember(${member.id})" class="text-rose-400 hover:text-rose-300" title="Delete Member">
                        <i class="fas fa-trash"></i>
                    </button>
                </td>
            `;
            tbody.appendChild(tr);
        });
    } catch (err) {
        console.error('Error fetching members:', err);
        document.getElementById('membersTableBody').innerHTML = '<tr><td colspan="5" class="px-6 py-8 text-center text-rose-500">Error loading members. Please refresh.</td></tr>';
    }
}

// Modal Functions
function openModal(id) {
    document.getElementById(id).classList.remove('hidden');
    // Set default date to today for add member
    if (id === 'addMemberModal') {
        document.getElementById('newStartDate').valueAsDate = new Date();
    }
}

function closeModal(id) {
    document.getElementById(id).classList.add('hidden');
}

// Actions
async function submitAddMember() {
    const name = document.getElementById('newName').value;
    const email = document.getElementById('newEmail').value;
    const start_date = document.getElementById('newStartDate').value;
    const amount = document.getElementById('newAmount').value;

    if (!name || !email || !start_date || !amount) {
        Swal.fire({
            icon: 'warning',
            title: 'Missing Fields',
            text: 'Please fill all fields',
            confirmButtonColor: '#0ea5e9'
        });
        return;
    }

    try {
        const res = await fetch('api/members.php', {
            method: 'POST',
            body: JSON.stringify({ name, email, start_date, amount })
        });
        const data = await res.json();

        Swal.fire({
            icon: 'success',
            title: 'Success',
            text: data.message,
            timer: 1500,
            showConfirmButton: false
        });

        closeModal('addMemberModal');
        fetchMembers();
        fetchStats();

        // Reset form
        document.getElementById('addMemberForm').reset();
    } catch (err) {
        console.error(err);
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'Failed to add member',
            confirmButtonColor: '#0ea5e9'
        });
    }
}

async function renewMembership(id) {
    // Ask for amount using SweetAlert
    const { value: amount } = await Swal.fire({
        title: 'Renew Membership',
        input: 'number',
        inputLabel: 'Enter renewal amount (Rp)',
        inputValue: 150000,
        showCancelButton: true,
        confirmButtonText: 'Renew',
        confirmButtonColor: '#0ea5e9',
        cancelButtonColor: '#ef4444',
        inputValidator: (value) => {
            if (!value) {
                return 'You need to write an amount!'
            }
        }
    });

    if (amount) {
        try {
            const res = await fetch('api/members.php', {
                method: 'PUT',
                body: JSON.stringify({ id, action: 'renew', amount })
            });
            const data = await res.json();

            Swal.fire({
                icon: 'success',
                title: 'Renewed!',
                text: data.message,
                timer: 1500,
                showConfirmButton: false
            });

            fetchMembers();
            fetchStats();
        } catch (err) {
            console.error(err);
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Failed to renew membership',
                confirmButtonColor: '#0ea5e9'
            });
        }
    }
}

async function deleteMember(id) {
    const result = await Swal.fire({
        title: 'Are you sure?',
        text: "You won't be able to revert this!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#64748b',
        confirmButtonText: 'Yes, delete it!'
    });

    if (result.isConfirmed) {
        try {
            const res = await fetch('api/members.php', {
                method: 'DELETE',
                body: JSON.stringify({ id })
            });
            const data = await res.json();

            Swal.fire({
                icon: 'success',
                title: 'Deleted!',
                text: data.message,
                timer: 1500,
                showConfirmButton: false
            });

            fetchMembers();
            fetchStats();
        } catch (err) {
            console.error(err);
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Failed to delete member',
                confirmButtonColor: '#0ea5e9'
            });
        }
    }
}

function logout() {
    localStorage.removeItem('user');
    window.location.href = 'index.php';
}
