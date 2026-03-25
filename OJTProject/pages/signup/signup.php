<?php
include "../../include/config.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname = trim($_POST['full_name']); 
    // Bagong line para sa position
    $position = trim($_POST['position']); 
    $user = trim($_POST['username']);
    $pass = $_POST['password'];
    $confirm_pass = $_POST['confirm_password'];

    // Check if empty (added $position sa validation)
    if (!empty($fullname) && !empty($position) && !empty($user) && !empty($pass) && !empty($confirm_pass)) {
        if ($pass !== $confirm_pass) {
            $message = "<div class='error-msg'>Passwords do not match!</div>";
        } else {
            $hashed_password = password_hash($pass, PASSWORD_DEFAULT);
            
            // In-update ang query para isama ang 'position'
            $stmt = $conn->prepare("INSERT INTO users (full_name, position, username, password) VALUES (?, ?, ?, ?)");
            
            // In-update ang binding (Apat na "s" na ngayon para sa apat na strings)
            $stmt->bind_param("ssss", $fullname, $position, $user, $hashed_password);

            if ($stmt->execute()) {
                $message = "<div class='success-msg'>Success! You can now login <a href='../../index.php'>here</a>.</div>";
            } else {
                if ($conn->errno == 1062) {
                    $message = "<div class='error-msg'>Error: Username already taken.</div>";
                } else {
                    $message = "<div class='error-msg'>Error: Something went wrong.</div>";
                }
            }
            $stmt->close();
        }
    } else {
        $message = "<div class='error-msg'>Please fill in all fields.</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HEPC JIG IMS | Sign Up</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
    <link rel="stylesheet" href="../../style.css">
    <link rel="stylesheet" href="signup.css">
    <style>
        .error-msg { background: #ffebee; color: #d32f2f; padding: 8px; border-radius: 8px; margin-bottom: 10px; font-size: 0.8rem; border-left: 4px solid #d32f2f; }
        .success-msg { background: #e8f5e9; color: #2e7d32; padding: 8px; border-radius: 8px; margin-bottom: 10px; font-size: 0.8rem; border-left: 4px solid #2e7d32; }
    </style>
</head>
<body>

 <div class="login-container"> 
    <div class="login-wrapper">
        <div class="brand-side hide-on-mobile">
            <div style="flex: 1; display: flex; flex-direction: column; align-items: center; justify-content: center;">
                <img src="../../src/hepc.jpg" alt="HEPC Logo" style="width: 80px; height: auto; margin-bottom: 10px;">
                <p style="font-size: 1.2rem; font-weight: 500; text-align: center;">Inventory Management System</p>
            </div>
            
            <footer style="width: 100%; text-align: center; color: rgba(255,255,255,0.6); font-size: 0.75rem;">
                <p style="margin: 0; font-size: 10px;">&copy; <?= date("Y"); ?> JIG IMS</p>
                <p style="margin-top: 2px; font-size: 10px;">Developed by Elijah Boon & Chaz Honrada</p>
            </footer>
        </div>

        <div class="form-side">
            <div class="form-header">
                <img src="../../src/hepc.jpg" alt="www" style="width: 70px; height: auto;" class="mobile-logo">
                <h2 style="margin: 0;">Sign Up</h2>
                <p style="color: #999; font-size: 0.9rem;">Create your account</p>
            </div>

            <?= $message ?>

            <form action="" method="POST">

                <div class="input-box">
                    <span class="material-symbols-outlined">badge</span>
                    <input type="text" name="full_name" placeholder="Full Name" required>
                </div>

                <div class="input-box">
                    <span class="material-symbols-outlined">business_center</span>
                    <input type="text" name="position" placeholder="Position" required>
                </div>

                <div class="input-box">
                    <span class="material-symbols-outlined">person</span>
                    <input type="text" name="username" placeholder="Username" required>
                </div>

                <div class="input-box">
                    <span class="material-symbols-outlined">lock</span>
                    <input type="password" name="password" placeholder="Password" required>
                </div>

                <div class="input-box">
                    <span class="material-symbols-outlined">lock_reset</span>
                    <input type="password" name="confirm_password" placeholder="Confirm Password" required>
                </div>

                <button type="submit" class="login-btn">
                    SIGN UP
                    <span class="material-symbols-outlined">double_arrow</span>
                </button>
            </form> 
            
            <p style="text-align:center; margin-top:15px; font-size:0.85rem; color:#666;">
                Already have an account? <a href="../../index.php" style="color:#d32f2f; text-decoration:none; font-weight:bold;">Login</a>
            </p>
        </div>
    </div>
</div>
</body>
</html>