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

if(isset($_POST['transfer'])){
    $recipient_username = trim($_POST['recipient']);
    $amount = floatval($_POST['amount']);
    $description = htmlspecialchars($_POST['description']);

    if($amount <= 0){
        $error = "Please enter a valid amount.";
    } elseif($recipient_username === $user['username']){
        $error = "You cannot transfer to yourself.";
    } else {
        // Check if recipient exists
        $stmtRecipient = $conn->prepare("SELECT * FROM users WHERE username=? LIMIT 1");
        $stmtRecipient->bind_param("s", $recipient_username);
        $stmtRecipient->execute();
        $recipient = $stmtRecipient->get_result()->fetch_assoc();

        if(!$recipient){
            $error = "Recipient not found.";
        } elseif($amount > $user['balance']){
            $error = "Insufficient balance.";
        } else {
            // Deduct from sender
            $new_balance_sender = $user['balance'] - $amount;
            $stmtUpdateSender = $conn->prepare("UPDATE users SET balance=? WHERE user_id=?");
            $stmtUpdateSender->bind_param("di", $new_balance_sender, $user['user_id']);
            $stmtUpdateSender->execute();

            // Add to recipient
            $new_balance_recipient = $recipient['balance'] + $amount;
            $stmtUpdateRecipient = $conn->prepare("UPDATE users SET balance=? WHERE user_id=?");
            $stmtUpdateRecipient->bind_param("di", $new_balance_recipient, $recipient['user_id']);
            $stmtUpdateRecipient->execute();

            // Record sender transaction
            $stmtTxSender = $conn->prepare("INSERT INTO transactions (user_id, target_user_id, transaction_type, amount, balance_after, description) VALUES (?, ?, 'transfer', ?, ?, ?)");
            $stmtTxSender->bind_param("iidds", $user['user_id'], $recipient['user_id'], $amount, $new_balance_sender, $description);
            $stmtTxSender->execute();

            // Record recipient transaction
            $stmtTxRecipient = $conn->prepare("INSERT INTO transactions (user_id, target_user_id, transaction_type, amount, balance_after, description) VALUES (?, ?, 'transfer', ?, ?, ?)");
            $stmtTxRecipient->bind_param("iidds", $recipient['user_id'], $user['user_id'], $amount, $new_balance_recipient, "Received: " . $description);
            $stmtTxRecipient->execute();

            $success = "Transfer successful! Your new balance is $" . number_format($new_balance_sender, 2);
            $user['balance'] = $new_balance_sender; // update local balance
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Transfer Funds</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="container">
    <a href="dashboard.php" class="logout-top"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>
    <header>
        <h1>Transfer Funds</h1>
        <p>Balance: $<?php echo number_format($user['balance'], 2); ?></p>
    </header>

    <main>
        <?php if($error) echo "<p class='error'>$error</p>"; ?>
        <?php if($success) echo "<p class='success'>$success</p>"; ?>

        <form method="post">
            <input type="text" name="recipient" placeholder="Recipient Username" required>
            <input type="number" step="0.01" name="amount" placeholder="Amount to Transfer" required>
            <input type="text" name="description" placeholder="Description (optional)">
            <button type="submit" name="transfer">Transfer</button>
        </form>
    </main>
</div>
</body>
</html>
