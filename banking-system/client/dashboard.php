<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'client'){
    header("Location: ../index.php");
    exit;
}

include '../includes/db.php';
include '../includes/functions.php';

// Fetch client info
$stmt = $conn->prepare("SELECT * FROM users WHERE user_id=? LIMIT 1");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

// Calculate totals
$stmtTotal = $conn->prepare("
    SELECT 
        SUM(CASE WHEN transaction_type='deposit' THEN amount ELSE 0 END) AS total_deposit,
        SUM(CASE WHEN transaction_type='withdraw' THEN amount ELSE 0 END) AS total_withdraw,
        SUM(CASE WHEN transaction_type='transfer' THEN amount ELSE 0 END) AS total_transfer,
        SUM(CASE WHEN transaction_type='bill' THEN amount ELSE 0 END) AS total_bills
    FROM transactions
    WHERE user_id=? OR target_user_id=?
");
$stmtTotal->bind_param("ii", $_SESSION['user_id'], $_SESSION['user_id']);
$stmtTotal->execute();
$totals = $stmtTotal->get_result()->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Client Dashboard</title>
<link rel="stylesheet" href="../assets/css/style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
/* Logout button top-right */
.logout-top {
    position: absolute;
    top: 20px;
    right: 20px;
    background: #ff4d4d;
    color: #fff;
    padding: 10px 15px;
    border-radius: 8px;
    text-decoration: none;
    font-weight: bold;
    transition: 0.3s;
    display: flex;
    align-items: center;
    gap: 5px;
}
.logout-top:hover { background: #cc0000; }

/* Header */
header {
    text-align: center;
    margin-bottom: 20px;
}
header h1 {
    font-size: 28px;
    color: #6c63ff;
}
header p {
    font-size: 18px;
    color: #333;
    margin-top: 5px;
}

/* Summary cards */
.cards {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
    gap: 15px;
    margin: 20px 0;
}
.card {
    background: linear-gradient(135deg, #6c63ff, #00bfa6);
    color: #fff;
    padding: 20px;
    border-radius: 12px;
    text-align: center;
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    transition: all 0.3s;
    cursor: default;
    display: flex;
    flex-direction: column;
    align-items: center;
}
.card h3 { 
    margin-bottom: 10px; 
    font-size: 16px;
}
.card p { 
    font-size: 22px; 
    font-weight: bold; 
}
.card i {
    font-size: 30px;
    margin-bottom: 8px;
}
.card:hover {
    transform: translateY(-5px) scale(1.05);
    box-shadow: 0 15px 30px rgba(0,0,0,0.2);
}

/* Actions buttons */
.client-actions {
    display: flex;
    flex-wrap: wrap;
    gap: 15px;
    margin-top: 20px;
}
.action-btn {
    flex: 1 1 48%;
    padding: 15px;
    background: #00bfa6;
    color: #fff;
    text-decoration: none;
    text-align: center;
    border-radius: 10px;
    transition: all 0.3s;
    font-weight: bold;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
}
.action-btn:hover { background: #008c7e; }

/* Responsive adjustments */
@media (max-width: 600px){
    .cards { grid-template-columns: 1fr; }
    .action-btn { flex: 1 1 100%; }
}
</style>
</head>
<body>
<div class="container">
    <a href="../logout.php" class="logout-top"><i class="fas fa-sign-out-alt"></i> Logout</a>
    <header>
        <h1>Welcome, <?php echo htmlspecialchars($user['first_name']); ?></h1>
        <p>Balance: $<?php echo number_format($user['balance'], 2); ?></p>
    </header>

    <main>
        <!-- Summary Cards -->
        <div class="cards">
            <div class="card">
                <i class="fas fa-coins"></i>
                <h3>Total Deposits</h3>
                <p>$<?php echo number_format($totals['total_deposit'] ?? 0,2); ?></p>
            </div>
            <div class="card">
                <i class="fas fa-wallet"></i>
                <h3>Total Withdrawals</h3>
                <p>$<?php echo number_format($totals['total_withdraw'] ?? 0,2); ?></p>
            </div>
            <div class="card">
                <i class="fas fa-exchange-alt"></i>
                <h3>Total Transfers</h3>
                <p>$<?php echo number_format($totals['total_transfer'] ?? 0,2); ?></p>
            </div>
            <div class="card">
                <i class="fas fa-file-invoice-dollar"></i>
                <h3>Total Bills Paid</h3>
                <p>$<?php echo number_format($totals['total_bills'] ?? 0,2); ?></p>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="client-actions">
            <a href="deposit.php" class="action-btn"><i class="fas fa-plus-circle"></i> Deposit</a>
            <a href="withdraw.php" class="action-btn"><i class="fas fa-minus-circle"></i> Withdraw</a>
            <a href="transfer.php" class="action-btn"><i class="fas fa-exchange-alt"></i> Transfer</a>
            <a href="pay_bills.php" class="action-btn"><i class="fas fa-file-invoice-dollar"></i> Pay Bills</a>
            <a href="transactions.php" class="action-btn"><i class="fas fa-history"></i> Transaction History</a>
        </div>
    </main>
</div>
</body>
</html>
