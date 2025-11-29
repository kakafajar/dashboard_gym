<?php
require_once 'config.php';

$method = $_SERVER['REQUEST_METHOD'];
$input = file_get_contents("php://input");
$data = json_decode($input);

// Debug Logging
file_put_contents('debug_log.txt', date('Y-m-d H:i:s') . " - Method: $method - Input: $input\n", FILE_APPEND);

// Helper to update expired statuses
function updateExpiredMemberships($pdo) {
    $today = date('Y-m-d');
    $query = "UPDATE memberships SET status = 'expired' WHERE end_date < :today AND status = 'active'";
    $stmt = $pdo->prepare($query);
    $stmt->execute(['today' => $today]);
}

// Basic Auth Check (In a real app, use JWT or Session)
// For this demo, we'll assume the frontend sends a 'user_id' and 'role' in the body or query for simplicity,
// OR we just trust the requests for now as per the "simple" requirement, but let's try to be slightly secure.
// We'll check for a 'user_id' in the request to simulate context.

if ($method == 'GET') {
    updateExpiredMemberships($pdo);

    // List all members (Admin only)
    // Query parameters: role=admin (to verify), or just return all for now.
    
    $query = "
        SELECT u.id, u.name, u.email, u.role, 
               m.start_date, m.end_date, m.status,
               DATEDIFF(m.end_date, CURDATE()) as days_remaining
        FROM users u
        LEFT JOIN memberships m ON u.id = m.user_id
        WHERE u.role = 'member'
        ORDER BY u.created_at DESC
    ";
    $stmt = $pdo->query($query);
    $members = $stmt->fetchAll();
    echo json_encode($members);

} elseif ($method == 'POST') {
    // Add new member (Admin)
    if (!isset($data->name) || !isset($data->email) || !isset($data->start_date)) {
        echo json_encode(["message" => "Incomplete data"]);
        exit;
    }

    $name = htmlspecialchars(strip_tags($data->name));
    $email = htmlspecialchars(strip_tags($data->email));
    $password = password_hash("123456", PASSWORD_BCRYPT); // Default password
    $start_date = $data->start_date;
    $end_date = date('Y-m-d', strtotime($start_date . ' + 30 days'));
    
    try {
        $pdo->beginTransaction();

        // 1. Create User
        $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role) VALUES (:name, :email, :password, 'member')");
        $stmt->execute(['name' => $name, 'email' => $email, 'password' => $password]);
        $user_id = $pdo->lastInsertId();

        // 2. Create Membership
        $stmt = $pdo->prepare("INSERT INTO memberships (user_id, start_date, end_date, status) VALUES (:uid, :start, :end, 'active')");
        $stmt->execute(['uid' => $user_id, 'start' => $start_date, 'end' => $end_date]);

        // 3. Record Payment (Optional but good)
        // Assuming a fixed price or passed in data
        $amount = isset($data->amount) ? $data->amount : 0;
        $description = "New Membership - " . $name;
        $stmt = $pdo->prepare("INSERT INTO payments (user_id, amount, type, description) VALUES (:uid, :amount, 'new', :desc)");
        $stmt->execute(['uid' => $user_id, 'amount' => $amount, 'desc' => $description]);

        $pdo->commit();
        echo json_encode(["message" => "Member added successfully"]);

    } catch (Exception $e) {
        $pdo->rollBack();
        echo json_encode(["message" => "Failed to add member: " . $e->getMessage()]);
    }

} elseif ($method == 'PUT') {
    // Edit Member or Renew
    if (!isset($data->id) || !isset($data->action)) {
        echo json_encode(["message" => "ID and Action required"]);
        exit;
    }

    if ($data->action == 'renew') {
        // Renew Membership
        $start_date = date('Y-m-d'); // Start from today
        $end_date = date('Y-m-d', strtotime($start_date . ' + 30 days'));
        
        try {
            $pdo->beginTransaction();
            
            // Update Membership
            // Check if membership exists, if not insert
            $check = $pdo->prepare("SELECT id FROM memberships WHERE user_id = :uid");
            $check->execute(['uid' => $data->id]);
            
            if ($check->rowCount() > 0) {
                $stmt = $pdo->prepare("UPDATE memberships SET start_date = :start, end_date = :end, status = 'active' WHERE user_id = :uid");
                $stmt->execute(['start' => $start_date, 'end' => $end_date, 'uid' => $data->id]);
            } else {
                $stmt = $pdo->prepare("INSERT INTO memberships (user_id, start_date, end_date, status) VALUES (:uid, :start, :end, 'active')");
                $stmt->execute(['uid' => $data->id, 'start' => $start_date, 'end' => $end_date]);
            }

            // Record Payment
            $amount = isset($data->amount) ? $data->amount : 0;
            $description = "Membership Renewal";
            $stmt = $pdo->prepare("INSERT INTO payments (user_id, amount, type, description) VALUES (:uid, :amount, 'renewal', :desc)");
            $stmt->execute(['uid' => $data->id, 'amount' => $amount, 'desc' => $description]);

            $pdo->commit();
            echo json_encode(["message" => "Membership renewed successfully"]);

        } catch (Exception $e) {
            $pdo->rollBack();
            echo json_encode(["message" => "Failed to renew: " . $e->getMessage()]);
        }

    } elseif ($data->action == 'edit') {
        // Edit User Details
        $name = htmlspecialchars(strip_tags($data->name));
        $email = htmlspecialchars(strip_tags($data->email));
        
        $stmt = $pdo->prepare("UPDATE users SET name = :name, email = :email WHERE id = :id");
        if ($stmt->execute(['name' => $name, 'email' => $email, 'id' => $data->id])) {
            echo json_encode(["message" => "Member updated successfully"]);
        } else {
            echo json_encode(["message" => "Failed to update member"]);
        }
    }

} elseif ($method == 'DELETE') {
    if (!isset($data->id)) {
        echo json_encode(["message" => "ID required"]);
        exit;
    }

    $stmt = $pdo->prepare("DELETE FROM users WHERE id = :id");
    if ($stmt->execute(['id' => $data->id])) {
        echo json_encode(["message" => "Member deleted successfully"]);
    } else {
        echo json_encode(["message" => "Failed to delete member"]);
    }
}
?>
