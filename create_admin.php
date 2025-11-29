<?php
require_once 'api/config.php';

// Configuration for the new admin
$name = 'Super Admin';
$email = 'admin@gym.com';
$password = 'admin123'; // Change this if you want a different password

// Hash the password
$hashed_password = password_hash($password, PASSWORD_BCRYPT);
$role = 'admin';

try {
    // Check if user exists
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = :email");
    $stmt->execute(['email' => $email]);
    
    if ($stmt->rowCount() > 0) {
        // Update existing user
        $query = "UPDATE users SET password = :password, role = :role, name = :name WHERE email = :email";
        $stmt = $pdo->prepare($query);
        $stmt->execute(['password' => $hashed_password, 'role' => $role, 'name' => $name, 'email' => $email]);
        echo "User '$email' updated successfully to Admin with password '$password'.";
    } else {
        // Insert new user
        $query = "INSERT INTO users (name, email, password, role) VALUES (:name, :email, :password, :role)";
        $stmt = $pdo->prepare($query);
        $stmt->execute(['name' => $name, 'email' => $email, 'password' => $hashed_password, 'role' => $role]);
        echo "Admin user '$email' created successfully with password '$password'.";
    }
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
