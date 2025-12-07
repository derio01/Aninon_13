<?php
session_start();
include 'includes/db.php';
include 'includes/functions.php';

$error = '';
$success = '';

if(isset($_POST['signup'])){
    $username = trim($_POST['username']);
    $first_name = trim($_POST['first_name']);
    $last_name = trim($_POST['last_name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if($password !== $confirm_password){
        $error = "Passwords do not match.";
    } else {
        $stmt = $conn->prepare("SELECT * FROM users WHERE username=? OR email=? LIMIT 1");
        $stmt->bind_param("ss", $username, $email);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();

        if($user){
            $error = "Username or email already exists.";
        } else {
            $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
            $stmt = $conn->prepare("INSERT INTO users (username, first_name, last_name, email, password, role, balance, status) VALUES (?, ?, ?, ?, ?, 'client', 0.00, 'active')");
            $stmt->bind_param("sssss", $username, $first_name, $last_name, $email, $hashedPassword);
            if($stmt->execute()){
                $success = "Account created successfully! You can now login.";
            } else {
                $error = "Error creating account. Please try again.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Client Sign Up - Online Banking</title>
<link rel="stylesheet" href="assets/css/style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
<div class="container">
    <header>
        <h1>Client Sign Up</h1>
        <p>Create your account to start banking securely</p>
    </header>

    <main>
        <?php 
        if($error) echo "<p class='error'>$error</p>";
        if($success) echo "<p class='success'>$success</p>";
        ?>

        <!-- Sliding Sign Up Form -->
        <div id="signupForm" class="login-form visible">
            <form method="post">
                <input type="text" name="username" placeholder="Username" required>
                <input type="text" name="first_name" placeholder="First Name" required>
                <input type="text" name="last_name" placeholder="Last Name" required>
                <input type="email" name="email" placeholder="Email" required>
                <input type="password" name="password" placeholder="Password" required>
                <input type="password" name="confirm_password" placeholder="Confirm Password" required>

                <button type="submit" name="signup">Sign Up</button>
              <button type="button" class="back-btn" onclick="window.location.href='index.php'">Back</button>

            </form>
        </div>
    </main>

    <footer>
        <p>&copy; <?php echo date("Y"); ?> Online Banking System</p>
    </footer>
</div>

<script>
// Toggle slide animation for Sign Up form
function toggleSignup(show){
    const form = document.getElementById('signupForm');
    if(show){
        form.classList.add('visible');
    } else {
        form.classList.remove('visible');
    }
}
</script>
</body>
</html>
