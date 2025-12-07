<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin'){
    header("Location: ../index.php");
    exit;
}

include '../includes/db.php';

// Fetch total clients
$result = $conn->query("SELECT COUNT(*) AS total_clients FROM users WHERE role='client'");
$totalClients = $result->fetch_assoc()['total_clients'];

// Fetch total deposits
$result = $conn->query("SELECT SUM(amount) AS total_deposits FROM transactions WHERE transaction_type='deposit'");
$totalDeposits = $result->fetch_assoc()['total_deposits'];

?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="container">
    <header>
        <h1>Admin Dashboard</h1>
        <a href="../logout.php" class="logout-btn">Logout</a>
    </header>

    <main>
        <div class="cards">
            <div class="card">
                <h3>Total Clients</h3>
                <p><?php echo $totalClients; ?></p>
            </div>
            <div class="card">
                <h3>Total Deposits</h3>
                <p>$<?php echo number_format($totalDeposits,2); ?></p>
            </div>
        </div>

        <div class="client-actions">
            <a href="clients.php" class="action-btn">Manage Clients</a>
            <a href="logs.php" class="action-btn">View Admin Logs</a>
            <a href="logs.php" class="action-btn"><i class="fas fa-file-alt"></i> View Admin Logs</a>

        </div>
    </main>
</div>
</body>
</html>
