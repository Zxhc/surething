<?php
session_start();
require_once '../../include/config.php';
require_once '../../include/function.php';


$user_id = $_SESSION['id'] ?? 1; 


if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$sql = "SELECT * FROM users WHERE id = ?";
$stmt = $conn->prepare($sql);

if ($stmt) {

    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    

    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if (!$user) {
        die("User not found in database!");
    }
} else {
    die("Database Error: " . $conn->error);
}

$users_sql = "SELECT id, username, position, full_name FROM users WHERE id != ? ORDER BY id DESC";
$users_stmt = $conn->prepare($users_sql);
$users_stmt->bind_param("i", $user_id);
$users_stmt->execute();
$users_result = $users_stmt->get_result();


$current_full_name = $user['full_name']; 
$history_sql = "SELECT item, description, date, quantity_in, quantity_out, remaining, date
                FROM history 
                WHERE name = ? 
                ORDER BY date DESC, id DESC LIMIT 5";

$history_stmt = $conn->prepare($history_sql);
$history_stmt->bind_param("s", $current_full_name);
$history_stmt->execute();
$history_logs = $history_stmt->get_result();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile | HEPC JIG IMS</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../../style.css">
    <link rel="stylesheet" href="./profile.css">
    <link rel="stylesheet" href="../../component/navbar/nav-bar.css">
</head>
<body>
<?php include '../../component/navbar/nav-bar.php'; ?>

<div class="profile-container">
    <div class="profile-main-wrapper">
        
      <?php include "../../component/adminprofileCard/adminProfileCard.php"?>

        <div class="content-column">
            <div class="content-card">
                <div class="box-title"><span><i class="fas fa-chart-line"></i> System Performance</span></div>
                <div class="card-inner" style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 15px;">
                    <div class="stat-box">
                        <h2 style="color: var(--primary-blue-solid);">12</h2>
                        <p>Active Staff</p>
                    </div>
                    <div class="stat-box">
                        <h2 style="color: var(--excel-green);">48</h2>
                        <p>Logs Today</p>
                    </div>
                    <div class="stat-box">
                        <h2 style="color: var(--danger-red);">03</h2>
                        <p>Alerts</p>
                    </div>
                    <div class="stat-box">
                        <h2 style="color: var(--fab-main-bg);">09</h2>
                        <p>Pending</p>
                    </div>
                </div>
            </div>

           <?php include "../../component/userAcountManagement/userAccountManagement.php"?> 
            <?php include "../../component/myRecentTransaction/myRecentTransaction.php"?>
        </div> 
    </div>
</div>
<?php include "../../component/adminprofileCard/profileModal.php"?>

<script src="profile.js"></script>
<div id="adminViewModal" class="modal-overlay">
    <div class="modal-content" style="max-width: 380px;">
        <div class="modal-header">
            <h3>Manage Credentials: <span id="target-user-display" style="color: var(--primary-blue-solid);"></span></h3>
            <span class="close-modal" onclick="closeAdminViewModal()">&times;</span>
        </div>
        <div class="modal-body">
            <p style="font-size: 12px; color: #666; margin-bottom: 10px;">Note: Old password is encrypted. Set a new one to view.</p>
            <div class="form-group" style="position: relative;">
                <label>Set & View New Password</label>
                <input type="password" id="new-pass-input" class="form-control" placeholder="Enter new password">
                <i class="fas fa-eye" id="eye-toggle" style="position: absolute; right: 15px; top: 38px; cursor: pointer;"></i>
            </div>
            <input type="hidden" id="target-id-input">
            <button class="btn-save" onclick="processAdminUpdate()" style="width: 100%; margin-top: 20px;">
                <i class="fas fa-sync-alt"></i> Update & Save
            </button>
        </div>
    </div>
</div>
</body>
</html>