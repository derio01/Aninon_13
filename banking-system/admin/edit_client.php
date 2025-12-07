<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin'){
    header("Location: ../index.php");
    exit;
}

include '../includes/db.php';

if(!isset($_GET['id'])){
    header("Location: clients.php");
    exit;
}

$client_id = intval($_GET['id']);

// Fetch client
$stmt = $conn->prepare("SELECT username, first_name, last_name, email, balance, status FROM users WHERE user_id=? LIMIT 1");
$stmt->bind_param("i", $client_id);
$stmt->execute();
$client = $stmt->get_result()->fetch_assoc();

if(!$client){
    header("Location: clients.php");
    exit;
}

$message = "";

if(isset($_POST['update'])){
    $last_name = trim($_POST['last_name']);
    $status = strtolower(trim($_POST['status']));

    // ✅ FORCE VALID VALUE
    if($status !== "active" && $status !== "inactive"){
        $status = "inactive"; // SAFETY FALLBACK
    }

    $stmt2 = $conn->prepare("UPDATE users SET last_name=?, status=? WHERE user_id=?");
    $stmt2->bind_param("ssi", $last_name, $status, $client_id);

    if($stmt2->execute()){
        $message = "Client updated successfully.";

        // ✅ RELOAD DATA AFTER UPDATE
        $stmt = $conn->prepare("SELECT username, first_name, last_name, email, balance, status FROM users WHERE user_id=? LIMIT 1");
        $stmt->bind_param("i", $client_id);
        $stmt->execute();
        $client = $stmt->get_result()->fetch_assoc();
    } else {
        $message = "Update failed.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Edit Client</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="container">
    <h2>Edit Client</h2>

    <?php if($message): ?>
        <p style="color:green;"><?php echo $message; ?></p>
    <?php endif; ?>

    <form method="post">

        <!-- READ ONLY -->
        <label>Username</label>
        <input type="text" value="<?php echo htmlspecialchars($client['username']); ?>" disabled>

        <label>First Name</label>
        <input type="text" value="<?php echo htmlspecialchars($client['first_name']); ?>" disabled>

        <label>Email</label>
        <input type="email" value="<?php echo htmlspecialchars($client['email']); ?>" disabled>

        <label>Balance</label>
        <input type="text" value="$<?php echo number_format($client['balance'],2); ?>" disabled>

        <!-- EDITABLE -->
        <label>Last Name</label>
        <input type="text" name="last_name" value="<?php echo htmlspecialchars($client['last_name']); ?>" required>

        <label>Status</label>
        <select name="status" required>
            <option value="active"  <?php if($client['status'] === 'active') echo 'selected'; ?>>Active</option>
            <option value="inactive"<?php if($client['status'] === 'inactive') echo 'selected'; ?>>Inactive</option>
        </select>

        <button type="submit" name="update">Update</button>
    </form>

    <br>
    <a href="clients.php">← Back to Manage Clients</a>
</div>

</body>
</html>
