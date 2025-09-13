<?php
include 'db.php';

$users = [
    ['username' => 'Admin_Vivien', 'password' => 'Vpass'],
    ['username' => 'Admin_Glai', 'password' => 'Bpass'],
    ['username' => 'Admin_Kevin', 'password' => 'Kpass'],
    ['username' => 'Admin_Kim', 'password' => 'Mpass'],
    ['username' => 'Admin_Ivan', 'password' => 'Cpass'],
    ['username' => 'Guard-001', 'password' => 'Guardpass'],
    ['username' => 'Guard-002', 'password' => 'Guardpass'],
    ['username' => 'Guard-003', 'password' => 'Guardpass']
];

foreach ($users as $user) {
    $hashed = password_hash($user['password'], PASSWORD_DEFAULT);
    $stmt = $conn->prepare("UPDATE users SET password = ? WHERE username = ?");
    $stmt->bind_param("ss", $hashed, $user['username']);
    $stmt->execute();
}

echo "Passwords updated to hashed version successfully.";
$conn->close();
?>
