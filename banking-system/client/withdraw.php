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

if(isset($_POST['withdraw'])){
    $amount = floatval($_POST['amount']);
    $description = htmlspecialchars($_POST['description']);

    if($amount <= 0){
        $error = "Please enter a valid amount.";
    } elseif($amount > $user['balance']){
        $error = "Insufficient balance.";
    } else {
        // Update user balance
        $new_balance = $user['balance'] - $amount;
        $stmtUpdate = $conn->prepare("UPDATE users SET balance=? WHERE user_id=?");
        $stmtUpdate->bind_param("di", $new_balance, $_SESSION['user_id']);
        if($stmtUpdate->execute()){
            // Insert transaction record
            $stmtTx = $conn->prepare("INSERT INTO transactions (user_id, transaction_type, amount, balance_after, description) VALUES (?, 'withdraw', ?, ?, ?)");
            $stmtTx->bind_param("idds", $_SESSION['user_id'], $amount, $new_balance, $description);
            $stmtTx->execute();

            $success = "Withdrawal successful! Your new balance is $" . number_format($new_balance, 2);
            $user['balance'] = $new_balance; // Update local variable
        } else {
            $error = "Error updating balance. Please try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Withdraw</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="container">
    <a href="dashboard.php" class="logout-top"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>
    <header>
        <h1>Withdraw Funds</h1>
        <p>Balance: $<?php echo number_format($user['balance'], 2); ?></p>
    </header>

    <main>
        <?php if($error) echo "<p class='error'>$error</p>"; ?>
        <?php if($success) echo "<p class='success'>$success</p>"; ?>

        <form method="post">
            <input type="number" step="0.01" name="amount" placeholder="Amount to Withdraw" required>
            <input type="text" name="description" placeholder="Description (optional)">
            <button type="submit" name="withdraw">Withdraw</button>
        </form>
    </main>
</div>
</body>
</html>
