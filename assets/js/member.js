// Check Auth
const user = JSON.parse(localStorage.getItem('user'));
if (!user || user.role !== 'member') {
    window.location.href = 'index.php';
}

document.getElementById('memberName').textContent = user.name;

// Fetch Data
document.addEventListener('DOMContentLoaded', async () => {
    try {
        const res = await fetch(`api/dashboard.php?role=member&user_id=${user.id}`);
        const data = await res.json();

        if (data.message === "Member data not found") {
            // Handle new user with no membership
            updateUI({ status: 'inactive', days_remaining: 0 });
        } else {
            updateUI(data);
        }
    } catch (err) {
        console.error('Error fetching data:', err);
    }
});

function updateUI(data) {
    const statusText = document.getElementById('statusText');
    const statusIndicator = document.getElementById('statusIndicator');
    const statusGlow = document.getElementById('statusGlow');
    const startDate = document.getElementById('startDate');
    const endDate = document.getElementById('endDate');
    const daysRemaining = document.getElementById('daysRemaining');
    const progressCircle = document.getElementById('progressCircle');
    const renewAction = document.getElementById('renewAction');

    // Dates
    startDate.textContent = data.start_date || '-';
    endDate.textContent = data.end_date || '-';

    // Status
    if (data.status === 'active') {
        statusText.textContent = 'Active Membership';
        statusText.className = 'text-lg font-medium text-emerald-400';
        statusIndicator.className = 'h-3 w-3 rounded-full bg-emerald-500 shadow-[0_0_10px_rgba(16,185,129,0.5)]';
        statusGlow.className = 'absolute top-0 right-0 w-64 h-64 bg-emerald-500 rounded-full mix-blend-multiply filter blur-3xl opacity-10 animate-blob';
        progressCircle.classList.remove('text-rose-500', 'text-slate-500');
        progressCircle.classList.add('text-emerald-500');
    } else {
        statusText.textContent = data.status === 'expired' ? 'Expired' : 'Inactive';
        statusText.className = 'text-lg font-medium text-rose-400';
        statusIndicator.className = 'h-3 w-3 rounded-full bg-rose-500 shadow-[0_0_10px_rgba(244,63,94,0.5)]';
        statusGlow.className = 'absolute top-0 right-0 w-64 h-64 bg-rose-500 rounded-full mix-blend-multiply filter blur-3xl opacity-10 animate-blob';
        progressCircle.classList.remove('text-emerald-500');
        progressCircle.classList.add('text-rose-500');
        renewAction.classList.remove('hidden');
    }

    // Progress Circle
    const totalDays = 30;
    const remaining = Math.max(0, parseInt(data.days_remaining));
    daysRemaining.textContent = remaining;

    // Calculate stroke offset
    // Circumference = 2 * pi * r = 2 * 3.14159 * 88 ≈ 552
    const circumference = 552;
    const offset = circumference - (remaining / totalDays) * circumference;

    // Animate after a small delay
    setTimeout(() => {
        progressCircle.style.strokeDashoffset = offset;
    }, 100);
}

function logout() {
    localStorage.removeItem('user');
    window.location.href = 'index.php';
}
