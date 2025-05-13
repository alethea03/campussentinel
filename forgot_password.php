<!-- forgot_password.php -->
<?php
include 'db.php';
session_start();
$message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // Option 1: Show the password (not secure, but simple for offline/local use)
        $user = $result->fetch_assoc();
        $message = "Your password is: <strong>" . htmlspecialchars($user['password']) . "</strong>";
    } else {
        $message = "Username not found.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Forgot Password - CampusSentinel</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            display: flex; justify-content: center; align-items: center;
            height: 100vh; background-color: #f4f6fb;
        }
        .container {
            background: #fff; padding: 30px; border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1); width: 400px;
        }
        h2 { text-align: center; color: #117126; }
        input[type="text"], button {
            width: 100%; padding: 10px; margin: 10px 0;
            border: 1px solid #ccc; border-radius: 5px;
        }
        button {
            background-color: #117126; color: white;
            border: none; cursor: pointer;
        }
        button:hover {
            background-color: #0d5c1f;
        }
            .back-btn {
        display: block;
        text-align: center;
        margin-top: 20px;
        color: #036127;
        text-decoration: none;
        font-size: 0.95rem;
    }
    .back-btn:hover {
        text-decoration: underline;
    }

        .message {
            margin-top: 10px; text-align: center; color: #333;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Forgot Password</h2>
        <form method="POST">
            <label for="username">Enter your username:</label>
            <input type="text" name="username" required>
            <button type="submit">Retrieve Password</button>
        </form>
        <?php if ($message): ?>
            <p class="message"><?= $message ?></p>
        <?php endif; ?>
        <a href="index.php" class="back-btn">← Back to Login</a>
    </div>
</body>
</html>