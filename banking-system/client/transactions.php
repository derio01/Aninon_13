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

// Initialize filters
$type_filter = $_GET['type'] ?? '';
$from_date = $_GET['from_date'] ?? '';
$to_date = $_GET['to_date'] ?? '';

// Build query dynamically
$query = "SELECT * FROM transactions WHERE user_id=? OR target_user_id=?";
$params = [$_SESSION['user_id'], $_SESSION['user_id']];
$types = "ii";

if($type_filter){
    $query .= " AND transaction_type=?";
    $params[] = $type_filter;
    $types .= "s";
}

if($from_date){
    $query .= " AND transaction_date >= ?";
    $params[] = $from_date;
    $types .= "s";
}

if($to_date){
    $query .= " AND transaction_date <= ?";
    $params[] = $to_date;
    $types .= "s";
}

$query .= " ORDER BY transaction_date DESC";

$stmt2 = $conn->prepare($query);
$stmt2->bind_param($types, ...$params);
$stmt2->execute();
$transactions = $stmt2->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Transaction History</title>
<link rel="stylesheet" href="../assets/css/style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
.container { max-width: 900px; padding: 30px; }

/* Back button */
.back-btn {
    display: inline-block;
    margin-bottom: 20px;
    background: #00bfa6;
    color: #fff;
    padding: 10px 15px;
    border-radius: 8px;
    text-decoration: none;
    transition: 0.3s;
}
.back-btn:hover { background: #008c7e; }

/* Filter form */
.filter-form {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin-bottom: 20px;
    justify-content: flex-start;
}
.filter-form select, .filter-form input[type="date"] {
    padding: 8px;
    border-radius: 6px;
    border: 1px solid #ccc;
}
.filter-form button {
    padding: 8px 12px;
    border-radius: 6px;
    border: none;
    background: #6c63ff;
    color: #fff;
    cursor: pointer;
}
.filter-form button:hover { background: #5751d1; }

/* Transactions Table */
table {
    width: 100%;
    border-collapse: collapse;
}
table th, table td {
    padding: 12px;
    border: 1px solid #ccc;
    text-align: center;
}
table th { background: #f0f0f0; }
@media (max-width: 600px){
    table th, table td { padding: 8px; font-size: 14px; }
}
</style>
</head>
<body>
<div class="container">
    <h1>Transaction History</h1>
    <a href="dashboard.php" class="back-btn"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>

    <!-- Filter Form -->
    <form class="filter-form" method="get">
        <select name="type">
            <option value="">All Types</option>
            <option value="deposit" <?php if($type_filter=='deposit') echo 'selected'; ?>>Deposit</option>
            <option value="withdraw" <?php if($type_filter=='withdraw') echo 'selected'; ?>>Withdraw</option>
            <option value="transfer" <?php if($type_filter=='transfer') echo 'selected'; ?>>Transfer</option>
            <option value="bill" <?php if($type_filter=='bill') echo 'selected'; ?>>Bill</option>
        </select>
        <input type="date" name="from_date" value="<?php echo htmlspecialchars($from_date); ?>">
        <input type="date" name="to_date" value="<?php echo htmlspecialchars($to_date); ?>">
        <button type="submit"><i class="fas fa-filter"></i> Filter</button>
    </form>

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
            <?php if($transactions->num_rows > 0): ?>
                <?php while($tx = $transactions->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $tx['transaction_date']; ?></td>
                        <td><?php echo ucfirst($tx['transaction_type']); ?></td>
                        <td>$<?php echo number_format($tx['amount'],2); ?></td>
                        <td>$<?php echo number_format($tx['balance_after'],2); ?></td>
                        <td><?php echo htmlspecialchars($tx['description']); ?></td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="5">No transactions found.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
</body>
</html>
