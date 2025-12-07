<?php
include '../includes/db.php';
include '../includes/functions.php';
redirectIfNotLoggedIn('../index.php');
redirectIfNotAdmin('../client/dashboard.php');

// Fetch admin logs with client info
$query = "
    SELECT al.log_id, al.admin_id, al.client_id, al.action, al.created_at, u1.username AS admin_username, u2.username AS client_username
    FROM admin_logs al
    JOIN users u1 ON al.admin_id = u1.user_id
    JOIN users u2 ON al.client_id = u2.user_id
    ORDER BY al.created_at DESC
";
$logs = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Logs</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <header>
        <h1>Admin Logs</h1>
        <a href="dashboard.php">Dashboard</a> | <a href="../logout.php">Logout</a>
    </header>
    <main>
        <table border="1" cellpadding="5">
            <tr>
                <th>#</th>
                <th>Admin</th>
                <th>Client</th>
                <th>Action</th>
                <th>Date & Time</th>
            </tr>
            <?php if($logs->num_rows > 0): ?>
                <?php while($log = $logs->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $log['log_id']; ?></td>
                        <td><?php echo htmlspecialchars($log['admin_username']); ?></td>
                        <td><?php echo htmlspecialchars($log['client_username']); ?></td>
                        <td><?php echo htmlspecialchars($log['action']); ?></td>
                        <td><?php echo $log['created_at']; ?></td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5" style="text-align:center;">No logs found.</td>
                </tr>
            <?php endif; ?>
        </table>
    </main>
</body>
</html>
