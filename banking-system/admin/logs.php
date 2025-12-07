<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin'){
    header("Location: ../index.php");
    exit;
}

include '../includes/db.php';

// Fetch all logs with admin and client info
$query = "
    SELECT l.log_id, a.username AS admin_name, c.username AS client_name, l.action, l.timestamp
    FROM admin_logs l
    JOIN users a ON l.admin_id = a.user_id
    JOIN users c ON l.client_id = c.user_id
    ORDER BY l.timestamp DESC
";
$result = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Logs</title>
<link rel="stylesheet" href="../assets/css/style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}
table th, table td {
    padding: 10px;
    border: 1px solid #ccc;
    text-align: left;
}
table th {
    background: #f0f0f0;
}
.logout-btn {
    background: #ff4d4d;
    color: #fff;
    padding: 8px 12px;
    border-radius: 6px;
    text-decoration: none;
    float: right;
}
.logout-btn:hover { background: #cc0000; }
</style>
</head>
<body>
<div class="container">
    <header>
        <h1>Admin Logs</h1>
        <a href="../logout.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </header>
    <main>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Admin</th>
                    <th>Client</th>
                    <th>Action</th>
                    <th>Timestamp</th>
                </tr>
            </thead>
            <tbody>
                <?php while($log = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $log['log_id']; ?></td>
                    <td><?php echo htmlspecialchars($log['admin_name']); ?></td>
                    <td><?php echo htmlspecialchars($log['client_name']); ?></td>
                    <td><?php echo htmlspecialchars($log['action']); ?></td>
                    <td><?php echo $log['timestamp']; ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </main>
</div>
</body>
</html>
