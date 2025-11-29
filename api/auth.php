<?php
require_once 'config.php';

$data = json_decode(file_get_contents("php://input"));

if (!isset($data->action)) {
    echo json_encode(["message" => "Action required"]);
    exit;
}

if ($data->action == 'register') {
    if (!isset($data->name) || !isset($data->email) || !isset($data->password)) {
        echo json_encode(["message" => "Incomplete data"]);
        exit;
    }

    $name = htmlspecialchars(strip_tags($data->name));
    $email = htmlspecialchars(strip_tags($data->email));
    $password = password_hash($data->password, PASSWORD_BCRYPT);
    $role = 'member'; // Default role

    // Check if email exists
    $check_query = "SELECT id FROM users WHERE email = :email";
    $stmt = $pdo->prepare($check_query);
    $stmt->execute(['email' => $email]);
    if ($stmt->rowCount() > 0) {
        echo json_encode(["message" => "Email already exists"]);
        exit;
    }

    $query = "INSERT INTO users (name, email, password, role) VALUES (:name, :email, :password, :role)";
    $stmt = $pdo->prepare($query);

    if ($stmt->execute(['name' => $name, 'email' => $email, 'password' => $password, 'role' => $role])) {
        echo json_encode(["message" => "User registered successfully"]);
    } else {
        echo json_encode(["message" => "Unable to register user"]);
    }
} elseif ($data->action == 'login') {
    if (!isset($data->email) || !isset($data->password)) {
        echo json_encode(["message" => "Incomplete data"]);
        exit;
    }

    $email = htmlspecialchars(strip_tags($data->email));
    $query = "SELECT id, name, email, password, role FROM users WHERE email = :email";
    $stmt = $pdo->prepare($query);
    $stmt->execute(['email' => $email]);

    if ($stmt->rowCount() > 0) {
        $row = $stmt->fetch();
        if (password_verify($data->password, $row['password'])) {
            unset($row['password']); // Remove password from response
            echo json_encode(["message" => "Login successful", "user" => $row]);
        } else {
            echo json_encode(["message" => "Invalid password"]);
        }
    } else {
        echo json_encode(["message" => "User not found"]);
    }
} else {
    echo json_encode(["message" => "Invalid action"]);
}
?>
