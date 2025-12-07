<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'client'){
    header("Location: ../index.php");
    exit;
}

include '../includes/db.php';
include '../includes/functions.php';

$error = '';
$success = '';

// Fetch client info
$stmt = $conn->prepare("SELECT * FROM users WHERE user_id=? LIMIT 1");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

// Fetch pending bills
$stmtBills = $conn->prepare("SELECT * FROM bills WHERE user_id=? AND status='pending'");
$stmtBills->bind_param("i", $_SESSION['user_id']);
$stmtBills->execute();
$bills = $stmtBills->get_result();

if(isset($_POST['pay_bill'])){
    $bill_id = intval($_POST['bill_id']);

    // Get bill info
    $stmtBill = $conn->prepare("SELECT * FROM bills WHERE bill_id=? AND user_id=? LIMIT 1");
    $stmtBill->bind_param("ii", $bill_id, $_SESSION['user_id']);
    $stmtBill->execute();
    $bill = $stmtBill->get_result()->fetch_assoc();

    if(!$bill){
        $error = "Bill not found.";
    } elseif($bill['amount'] > $user['balance']){
        $error = "Insufficient balance to pay this bill.";
    } else {
        $new_balance = $user['balance'] - $bill['amount'];

        // Update user balance
        $stmtUpdate = $conn->prepare("UPDATE users SET balance=? WHERE user_id=?");
        $stmtUpdate->bind_param("di", $new_balance, $_SESSION['user_id']);
        $stmtUpdate->execute();

        // Update bill status
        $stmtUpdateBill = $conn->prepare("UPDATE bills SET status='paid' WHERE bill_id=?");
        $stmtUpdateBill->bind_param("i", $bill_id);
        $stmtUpdateBill->execute();

        // Record transaction
        $stmtTx = $conn->prepare("INSERT INTO transactions (user_id, transaction_type, amount, balance_after, description) VALUES (?, 'bill', ?, ?, ?)");
        $description = "Paid bill: " . $bill['bill_name'];
        $stmtTx->bind_param("idds", $_SESSION['user_id'], $bill['amount'], $new_balance, $description);
        $stmtTx->execute();

        $success = "Bill paid successfully! Your new balance is $" . number_format($new_balance, 2);
        $user['balance'] = $new_balance;
        
        // Refresh pending bills
        $stmtBills->execute();
        $bills = $stmtBills->get_result();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Pay Bills</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="container">
    <a href="dashboard.php" class="logout-top"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>
    <header>
        <h1>Pay Bills</h1>
        <p>Balance: $<?php echo number_format($user['balance'], 2); ?></p>
    </header>

    <main>
        <?php if($error) echo "<p class='error'>$error</p>"; ?>
        <?php if($success) echo "<p class='success'>$success</p>"; ?>

        <?php if($bills->num_rows > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>Bill Name</th>
                        <th>Amount</th>
                        <th>Due Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                <?php while($bill = $bills->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($bill['bill_name']); ?></td>
                        <td>$<?php echo number_format($bill['amount'], 2); ?></td>
                        <td><?php echo $bill['due_date']; ?></td>
                        <td>
                            <form method="post">
                                <input type="hidden" name="bill_id" value="<?php echo $bill['bill_id']; ?>">
                                <button type="submit" name="pay_bill">Pay Now</button>
                            </form>
                        </td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>No pending bills.</p>
        <?php endif; ?>
    </main>
</div>
</body>
</html>
