<?php
session_start();
require_once '../../include/config.php';

// Kunin ang ID mula sa session, default sa 1 para sa testing
$user_id = $_SESSION['id'] ?? 1; 

// 1. Fetch User Data
$sql = "SELECT * FROM users WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

if (!$user) { die("User not found!"); }

$full_name = $user['full_name'];

// 2. Performance Summary: Items Issued (Stock Out) this month
$issued_sql = "SELECT SUM(quantity_out) as total_issued FROM history 
               WHERE name = ? AND MONTH(date) = MONTH(CURRENT_DATE()) 
               AND YEAR(date) = YEAR(CURRENT_DATE())";
$stmt_issued = $conn->prepare($issued_sql);
$stmt_issued->bind_param("s", $full_name);
$stmt_issued->execute();
$issued_count = $stmt_issued->get_result()->fetch_assoc()['total_issued'] ?? 0;

// 3. Performance Summary: Total Transactions (Stock In/Out counts)
$trans_sql = "SELECT COUNT(*) as total_trans FROM history 
              WHERE name = ? AND MONTH(date) = MONTH(CURRENT_DATE())";
$stmt_trans = $conn->prepare($trans_sql);
$stmt_trans->bind_param("s", $full_name);
$stmt_trans->execute();
$trans_count = $stmt_trans->get_result()->fetch_assoc()['total_trans'] ?? 0;

// 4. Fetch Recent Activity Logs (Limit 5)
$logs_sql = "SELECT * FROM history WHERE name = ? ORDER BY date DESC LIMIT 5";
$stmt_logs = $conn->prepare($logs_sql);
$stmt_logs->bind_param("s", $full_name);
$stmt_logs->execute();
$logs_result = $stmt_logs->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff Profile | HEPC JIG IMS</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../../style.css">
    <link rel="stylesheet" href="profile.css">
    <link rel="stylesheet" href="profileTables.css">
    <link rel="stylesheet" href="profileComponents.css">
    <link rel="stylesheet" href="../../component/navbar/nav-bar.css">
</head>
<body>
<?php include '../../component/navbar/nav-bar.php'; ?>

<div class="profile-container">
    <div class="profile-main-wrapper">
        
         <?php include "../../component/adminprofileCard/adminProfileCard.php"?>

        <div class="content-column">
            
            <div class="content-card">
                <div class="box-title">
                    <span><i class="fas fa-chart-bar"></i> My Performance Summary</span>
                </div>
                <div class="card-inner" style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                    <div class="stat-box-staff">
                        <h1 style="color: var(--primary-blue-solid); font-size: 2.5rem;"><?php echo number_format($issued_count); ?></h1>
                        <p>Total Items Issued</p>
                    </div>
                    <div class="stat-box-staff">
                        <h1 style="color: var(--excel-green); font-size: 2.5rem;"><?php echo number_format($trans_count); ?></h1>
                        <p>Total Transactions</p>
                    </div>
                </div>
                <div style="padding: 0 20px 20px 20px; font-size: 0.8rem; color: var(--text-muted);">
                    <i class="fas fa-info-circle"></i> Stats are based on your activity for the current month.
                </div>
            </div>

            <div class="content-card">
                <div class="box-title">
                    <span><i class="fas fa-history"></i> My Recent Activity Logs</span>
                </div>
                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>Action</th>
                                <th>Transaction Details</th>
                                <th>Ref No.</th>
                                <th>Date & Time</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($logs_result->num_rows > 0): ?>
                                <?php while($h = $logs_result->fetch_assoc()): ?>
                                <tr>
                                    <td>
                                        <?php if ($h['quantity_in'] > 0): ?>
                                            <span class="badge badge-green">STOCK-IN</span>
                                        <?php elseif ($h['quantity_out'] > 0): ?>
                                            <span class="badge badge-admin" style="background: #e74c3c;">STOCK-OUT</span>
                                        <?php else: ?>
                                            <span class="badge badge-blue">UPDATED</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <strong><?php echo htmlspecialchars($h['item']); ?></strong><br>
                                        <small style="color:#666;"><?php echo htmlspecialchars($h['description']); ?></small>
                                    </td>
                                    <td><strong>#TRS-<?php echo $h['id']; ?></strong></td>
                                    <td style="white-space: nowrap;">
                                        <i class="far fa-clock" style="font-size: 0.7rem; color: #999;"></i>
                                        <?php echo date('M d, Y | h:i A', strtotime($h['date'])); ?>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="4" style="text-align:center; padding: 30px; color: #999;">
                                        No recent inventory activities recorded.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div> 
    </div>
</div>

<div id="settingsModal" class="modal-overlay">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Update Profile Info</h3>
            <span onclick="closeModal()" style="cursor:pointer; font-size: 1.5rem;">&times;</span>
        </div>
        <form id="profileForm">
            <div class="modal-body">
                <label style="font-size: 0.8rem; color: var(--text-muted);">New Display Name</label>
                <input type="text" name="full_name" id="edit-name" value="<?php echo htmlspecialchars($user['full_name']); ?>" required>
                
                <label style="font-size: 0.8rem; color: var(--text-muted); margin-top: 10px; display: block;">Update Password</label>
                <input type="password" name="password" id="edit-password" placeholder="Leave blank if no change">
                
                <button type="submit" class="btn-save" id="saveBtn" style="margin-top: 15px;">Update Account</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openModal() { document.getElementById('settingsModal').style.display = 'flex'; }
    function closeModal() { document.getElementById('settingsModal').style.display = 'none'; }

    document.getElementById('profileForm').onsubmit = function(e) {
        e.preventDefault();
        const saveBtn = document.getElementById('saveBtn');
        saveBtn.innerText = "Updating...";
        saveBtn.disabled = true;

        const formData = new FormData(this);

        fetch('update_profile.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if(data.status === 'success') {
                document.getElementById('display-name').innerText = document.getElementById('edit-name').value;
                alert('Profile Updated Successfully!');
                closeModal();
                location.reload(); // Reload para mag-reflect sa lahat
            } else {
                alert('Error: ' + data.message);
            }
        })
        .finally(() => {
            saveBtn.innerText = "Update Account";
            saveBtn.disabled = false;
        });
    };
</script>
</body>
</html> 