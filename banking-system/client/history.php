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

// Fetch all transactions (including transfers sent or received)
$stmtTx = $conn->prepare("SELECT * FROM transactions WHERE user_id=? OR target_user_id=? ORDER BY transaction_date DESC");
$stmtTx->bind_param("ii", $_SESSION['user_id'], $_SESSION['user_id']);
$stmtTx->execute();
$transactions = $stmtTx->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Transaction History</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="container">
    <a href="dashboard.php" class="logout-top"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>
    <header>
        <h1>Transaction History</h1>
        <p>Account: <?php echo htmlspecialchars($user['username']); ?></p>
        <p>Current Balance: $<?php echo number_format($user['balance'], 2); ?></p>
    </header>

    <main>
        <?php if($transactions->num_rows > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Type</th>
                        <th>Amount</th>
                        <th>Balance After</th>
                        <th>Description</th>
                    </tr>
                </thead>
                <tbody>
                <?php while($tx = $transactions->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $tx['transaction_date']; ?></td>
                        <td><?php echo ucfirst($tx['transaction_type']); ?></td>
                        <td>
                            <?php 
                            if($tx['transaction_type'] === 'withdraw' || ($tx['transaction_type'] === 'transfer' && $tx['user_id'] == $user['user_id'])){
                                echo "-$" . number_format($tx['amount'], 2);
                            } else {
                                echo "$" . number_format($tx['amount'], 2);
                            }
                            ?>
                        </td>
                        <td>$<?php echo number_format($tx['balance_after'], 2); ?></td>
                        <td><?php echo htmlspecialchars($tx['description']); ?></td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>No transactions found.</p>
        <?php endif; ?>
    </main>
</div>
</body>
</html>
