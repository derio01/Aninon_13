<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin'){
    header("Location: ../index.php");
    exit;
}

include '../includes/db.php';

// Handle search
$search = $_GET['search'] ?? '';

// Prepare query
if($search){
    $stmt = $conn->prepare("SELECT user_id, username, first_name, last_name, email, balance, status 
                            FROM users 
                            WHERE role='client' AND (username LIKE ? OR first_name LIKE ? OR last_name LIKE ? OR email LIKE ?)");
    $like = "%$search%";
    $stmt->bind_param("ssss", $like, $like, $like, $like);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $result = $conn->query("SELECT user_id, username, first_name, last_name, email, balance, status FROM users WHERE role='client'");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Manage Clients</title>
<link rel="stylesheet" href="../assets/css/style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
/* Header */
header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
}
header h1 {
    font-size: 28px;
    color: #6c63ff;
}
.logout-btn {
    background: #ff4d4d;
    color: #fff;
    padding: 10px 15px;
    border-radius: 8px;
    text-decoration: none;
    transition: 0.3s;
}
.logout-btn:hover { background: #cc0000; }

/* Search input */
.search-bar {
    margin-bottom: 15px;
    text-align: right;
}
.search-bar input[type="text"] {
    padding: 8px 12px;
    border-radius: 6px;
    border: 1px solid #ccc;
    width: 250px;
}
.search-bar button {
    padding: 8px 12px;
    border-radius: 6px;
    border: none;
    background: #6c63ff;
    color: #fff;
    cursor: pointer;
    transition: 0.3s;
}
.search-bar button:hover { background: #5751d1; }

/* Client Table */
table {
    width: 100%;
    border-collapse: collapse;
}
table th, table td {
    padding: 10px;
    border: 1px solid #ccc;
    text-align: left;
}
table th {
    background: #f0f0f0;
}

/* Edit Button */
.edit-btn {
    background: #00bfa6;
    color: #fff;
    padding: 6px 10px;
    border-radius: 6px;
    text-decoration: none;
    transition: 0.3s;
}
.edit-btn:hover { background: #008c7e; }

/* Responsive */
@media (max-width: 800px) {
    .search-bar { text-align: center; }
    .search-bar input[type="text"] { width: 80%; margin-bottom: 10px; }
    .search-bar button { width: 80%; }
}
</style>
</head>
<body>
<div class="container">
    <header>
        <h1>Manage Clients</h1>
       <a href="dashboard.php" class="back-btn"><i class="fas fa-arrow-left"></i> Back</a>
    </header>

    <!-- Search Bar -->
    <div class="search-bar">
        <form method="get">
            <input type="text" name="search" placeholder="Search by username, name, email..." value="<?php echo htmlspecialchars($search); ?>">
            <button type="submit"><i class="fas fa-search"></i> Search</button>
        </form>
    </div>

    <!-- Clients Table -->
    <table>
        <thead>
            <tr>
                <th>Username</th>
                <th>Name</th>
                <th>Email</th>
                <th>Balance</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?php echo htmlspecialchars($row['username']); ?></td>
                <td><?php echo htmlspecialchars($row['first_name'].' '.$row['last_name']); ?></td>
                <td><?php echo htmlspecialchars($row['email']); ?></td>
                <td>$<?php echo number_format($row['balance'],2); ?></td>
                <td><?php echo ucfirst($row['status']); ?></td>
                <td>
                    <a href="edit_client.php?id=<?php echo $row['user_id']; ?>" class="edit-btn">
                        <i class="fas fa-edit"></i> Edit
                    </a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>
</body>
</html>
