<?php
require_once 'config.php';

$user_id = isset($_GET['user_id']) ? $_GET['user_id'] : null;
$role = isset($_GET['role']) ? $_GET['role'] : null;

if (!$user_id || !$role) {
    echo json_encode(["message" => "User ID and Role required"]);
    exit;
}

// Update statuses globally on dashboard load
$today = date('Y-m-d');
$pdo->query("UPDATE memberships SET status = 'expired' WHERE end_date < '$today' AND status = 'active'");

if ($role == 'admin') {
    // Admin Stats
    $stats = [];
    
    // Total Members
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM users WHERE role = 'member'");
    $stats['total_members'] = $stmt->fetch()['count'];

    // Active Members
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM memberships WHERE status = 'active'");
    $stats['active_members'] = $stmt->fetch()['count'];

    // Expired Members
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM memberships WHERE status = 'expired'");
    $stats['expired_members'] = $stmt->fetch()['count'];

    // --- Monthly Income Logic ---
    
    // Current Month Income
    $stmt = $pdo->query("
        SELECT SUM(amount) as total 
        FROM payments 
        WHERE MONTH(payment_date) = MONTH(CURRENT_DATE()) 
        AND YEAR(payment_date) = YEAR(CURRENT_DATE())
    ");
    $stats['monthly_income'] = $stmt->fetch()['total'] ?? 0;

    // Previous Month Income
    $stmt = $pdo->query("
        SELECT SUM(amount) as total 
        FROM payments 
        WHERE MONTH(payment_date) = MONTH(CURRENT_DATE() - INTERVAL 1 MONTH) 
        AND YEAR(payment_date) = YEAR(CURRENT_DATE() - INTERVAL 1 MONTH)
    ");
    $stats['last_month_income'] = $stmt->fetch()['total'] ?? 0;

    // Percentage Change
    if ($stats['last_month_income'] > 0) {
        $stats['income_growth'] = round((($stats['monthly_income'] - $stats['last_month_income']) / $stats['last_month_income']) * 100, 1);
    } else {
        $stats['income_growth'] = $stats['monthly_income'] > 0 ? 100 : 0;
    }

    // Chart Data (Last 12 Months)
    $stmt = $pdo->query("
        SELECT DATE_FORMAT(payment_date, '%Y-%m') as month, SUM(amount) as total
        FROM payments
        WHERE payment_date >= DATE_SUB(NOW(), INTERVAL 12 MONTH)
        GROUP BY month
        ORDER BY month ASC
    ");
    $stats['chart_data'] = $stmt->fetchAll();

    // Recent Transactions (Last 5)
    $stmt = $pdo->query("
        SELECT p.amount, p.payment_date, p.type, p.description, u.name 
        FROM payments p 
        JOIN users u ON p.user_id = u.id 
        ORDER BY p.payment_date DESC LIMIT 5
    ");
    $stats['recent_payments'] = $stmt->fetchAll();

    echo json_encode($stats);

} elseif ($role == 'member') {
    // Member Stats
    $query = "
        SELECT u.name, m.start_date, m.end_date, m.status,
               DATEDIFF(m.end_date, CURDATE()) as days_remaining
        FROM users u
        LEFT JOIN memberships m ON u.id = m.user_id
        WHERE u.id = :uid
    ";
    $stmt = $pdo->prepare($query);
    $stmt->execute(['uid' => $user_id]);
    $data = $stmt->fetch();

    if (!$data) {
        echo json_encode(["message" => "Member data not found"]);
    } else {
        // Handle case where no membership exists yet
        if (!$data['status']) {
            $data['status'] = 'inactive';
            $data['days_remaining'] = 0;
        }
        echo json_encode($data);
    }
}
?>
