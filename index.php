<?php
// Enable error reporting for development
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Include database connection
include 'db.php';

// Start session
session_start();

// Get current hour (24-hour format)
$currentHour = date('H'); // Get current hour (0-23)

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $selectedRole = $_POST['role']; // Hidden input value from JS

    if (empty($selectedRole)) {
        $error = "Please select a role.";
    } else {
        // Secure SQL with prepared statements
        $stmt = $conn->prepare("SELECT * FROM users WHERE username = ? AND password = ?");
        $stmt->bind_param("ss", $username, $password);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();

            // Validate selected role
            if ($selectedRole !== $user['role']) {
                $error = "Incorrect role selected for this account.";
            } else {
                // Get the guard's shift schedule from the security_personnel table
                if ($user['role'] == 'Security Personnel') {
                    // Get the guard's shift schedule
                    $guardShiftQuery = "SELECT shift_schedule FROM security_personnel WHERE personnel_name = ?";
                    $stmt2 = $conn->prepare($guardShiftQuery);
                    $stmt2->bind_param("s", $username);
                    $stmt2->execute();
                    $shiftResult = $stmt2->get_result();
                    $shiftData = $shiftResult->fetch_assoc();

                    // Time check for Night Shift (only login between 6 PM to 6 AM)
                    if ($shiftData['shift_schedule'] == 'Night Shift') {
                        // Allow login between 6 PM and 6 AM
                        if ($currentHour >= 6 && $currentHour < 18) { // Daytime (6 AM - 6 PM)
                            $error = "You cannot log in during the day if you are on a night shift.";
                        }
                    }
                    // Time check for Day Shift (only login between 6 AM to 6 PM)
                    elseif ($shiftData['shift_schedule'] == 'Day Shift') {
                        // Allow login between 6 AM and 6 PM
                        if ($currentHour >= 18 || $currentHour < 6) { // Nighttime (6 PM - 6 AM)
                            $error = "You cannot log in during the night if you are on a day shift.";
                        }
                    }
                }

                // If no errors, proceed to login
                if (!isset($error)) {
                    $_SESSION['userID'] = $user['userID'];
                    $_SESSION['name'] = $user['name'];
                    $_SESSION['username'] = $user['username'];
                    $_SESSION['role'] = $user['role'];

                    if ($user['role'] == 'admin') {
                        header('Location: dashboard_admin.php');
                    } else {
                        header('Location: dashboard_security.php');
                    }
                    exit();
                }
            }
        } else {
            $error = "Invalid username or password.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Login - CampusSentinel</title>
    <link rel="stylesheet" href="styles.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" />
    <style>
        * { 
            margin: 0; 
            padding: 0; 
            box-sizing: border-box; 
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background-color: #f4f7fa;
        }

        .container {
            display: flex;
            justify-content: center;
            align-items: center;
            width: 100%; height: 100%;
        }

        .left {
            background-color: #ffffff;
            color: #333333;
            width: 600px;
            padding: 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            border-radius: 10px;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
        }

        .login-heading { 
            font-size: 1.2rem; 
            margin-bottom: 1px; 
            color: #333; 
        }

        .campus-heading { 
            color: #158b33; 
        }

        .left h2 { 
            font-size: 2.5rem; 
            margin-bottom: 15px; 
        }

        .left p { 
            font-size: 1rem; 
            margin-bottom: 10px; 
            margin-top: 25px; 
        }

        .roles {
            display: flex; 
            justify-content: center; 
            margin-bottom: 20px;
        }

        .role-box {
            background-color: #f3eeee;
            padding: 15px 25px; 
            margin: 0 20px;
            border-radius: 10px;
            display: flex; 
            align-items: center; 
            cursor: pointer;
            transition: background-color 0.3s; 
            text-align: center; 
            width: 150px;
        }

        .role-box i { 
            font-size: 1.8rem; 
            margin-right: 10px; 
        }

        .role-box span { 
            font-size: 1rem; 
        }

        .role-box:hover { 
            background-color: #d0d4d6; 
        }

        .role-box.active { 
            background-color:#036127; 
            color: white; 
        }
        
        form label { 
            font-size: 1.1rem; 
            color: #333; 
            margin-bottom: 1px; 
            text-align: left; 
            width: 100%; 
        }

        form input {
            width: 100%; 
            padding: 12px; 
            margin: 8px 0;
            border: 2px solid #ccc; 
            border-radius: 5px;
            font-size: 1rem; 
            transition: border-color 0.3s;
            margin-bottom: 10px;
        }

        form input:focus { 
            border-color: #076b2f; 
            outline: none; 
        }

        form button {
            width: 100%; 
            padding: 12px;
            background-color: #117126; 
            color: white;
            border: none; 
            border-radius: 5px;
            cursor: pointer; 
            font-size: 1rem;
            transition: background-color 0.3s;
            margin-top: 10px;
        }

        form button:hover { 
            background-color: #094d12; 
        }

        a {
            display: block; 
            margin-top: 10px;
            text-decoration: none; 
            color: #036127; 
            font-size: 0.9rem;
        }

        a:hover { 
            text-decoration: underline; 
        }
        
        .error { 
            color: red; 
            margin: 10px 0; 
            font-size: 0.95rem; 
        }

        /* Add necessary CSS for the popup */
        .popup {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background-color: #fff;
            border: 2px solid #117126;
            padding: 20px;
            width: 300px;
            text-align: center;
            display: none;
            z-index: 9999;
            box-shadow: 0 4px 12px rgba(0,0,0,0.2);
        }
        .popup p {
            margin: 20px 0;
        }
        .popup button {
            padding: 10px 20px;
            background-color: #117126;
            color: white;
            border: none;
            cursor: pointer;
        }
        .popup button:hover {
            background-color: #0d5c1f;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="left">
            <h1 class="login-heading">Login to</h1>
            <h2 class="campus-heading">CampusSentinel</h2>
            <p>Please select your role</p>
            <div class="roles">
                <div class="role-box" id="adminRole">
                    <i class="fas fa-user-tie"></i>
                    <span>Admin</span>
                </div>
                <div class="role-box" id="securityRole">
                    <i class="fas fa-user-secret"></i>
                    <span>Security Personnel</span>
                </div>
            </div>
            <?php if (isset($error)) echo "<p class='error'>$error</p>"; ?>
            <form action="index.php" method="POST">
                <input type="hidden" name="role" id="roleInput">
                <label for="username">Username</label>
                <input type="text" name="username" id="username" placeholder="Type your username" required />
                <label for="password">Password</label>
                <input type="password" name="password" id="password" placeholder="Type your password" required />
                <button type="submit">Login</button>
            </form>
            <a href="forgot_password.php">Forgot your password?</a>
        </div>
    </div>

    <!-- Popup Message for Daytime Login Attempt -->
    <div class="popup" id="popupMessage">
        <p>You cannot log in during the day if you are on a night shift.</p>
        <button onclick="closePopup()">OK</button>
    </div>

    <script>
        const adminRole = document.getElementById('adminRole');
        const securityRole = document.getElementById('securityRole');
        const roleInput = document.getElementById('roleInput');

        adminRole.addEventListener('click', () => {
            adminRole.classList.add('active');
            securityRole.classList.remove('active');
            roleInput.value = 'admin';
        });

        securityRole.addEventListener('click', () => {
            securityRole.classList.add('active');
            adminRole.classList.remove('active');
            roleInput.value = 'security';
        });

        // Show popup if it's daytime and the role is "Security Personnel" with "Night Shift"
        <?php if (isset($error) && strpos($error, 'night shift') !== false) : ?>
            document.getElementById('popupMessage').style.display = 'block';
        <?php endif; ?>

        function closePopup() {
            document.getElementById('popupMessage').style.display = 'none';
        }
    </script>
</body>
</html>
