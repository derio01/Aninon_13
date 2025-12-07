<?php
session_start();
include 'includes/create_admin.php';
include 'includes/db.php';
include 'includes/functions.php';

$error = '';
$success = '';

// Handle login
if(isset($_POST['login'])){
    $username = $_POST['username'];
    $password = $_POST['password'];
    $pin = $_POST['pin'] ?? null;

    $stmt = $conn->prepare("SELECT * FROM users WHERE username=? LIMIT 1");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();

    if($user){
        if(password_verify($password, $user['password'])){
            if($user['status'] !== 'active'){
                $error = "Account is not active.";
            } else {
                if($user['role'] === 'admin'){
                    if(!$pin || $pin !== $user['admin_pin']){
                        $error = "Invalid admin PIN.";
                    } else {
                        $_SESSION['user_id'] = $user['user_id'];
                        $_SESSION['role'] = 'admin';
                        $_SESSION['username'] = $user['username'];
                        header("Location: admin/dashboard.php");
                        exit;
                    }
                } else {
                    $_SESSION['user_id'] = $user['user_id'];
                    $_SESSION['role'] = 'client';
                    $_SESSION['username'] = $user['username'];
                    header("Location: client/dashboard.php");
                    exit;
                }
            }
        } else {
            $error = "Incorrect password.";
        }
    } else {
        $error = "User not found.";
    }
}

// Handle client sign up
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
<title>Online Banking System</title>
<link rel="stylesheet" href="assets/css/style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
<div class="container">
    <header>
        <h1>Online Banking</h1>
        <p>Secure, fast, and easy banking at your fingertips</p>
    </header>

    <main>
        <?php 
        if($error) echo "<p class='error'>$error</p>";
        if($success) echo "<p class='success'>$success</p>";
        ?>

        <!-- Main Buttons -->
        <div id="mainButtons" class="login-buttons">
            <button class="client-btn" onclick="showForm('clientForm')"><i class="fas fa-user"></i> Client Login</button>
            <button class="admin-btn" onclick="showForm('adminForm')"><i class="fas fa-user-shield"></i> Admin Login</button>
            <button class="signup-btn" onclick="showForm('signupForm')"><i class="fas fa-user-plus"></i> Sign Up</button>
        </div>

        <!-- Client Login Form -->
        <div id="clientForm" class="login-form hidden">
            <form method="post">
                <h2>Client Login</h2>
                <input type="text" name="username" placeholder="Username" required>
                <div class="password-wrapper">
                    <input type="password" name="password" placeholder="Password" required>
                    <i class="fas fa-eye toggle-password"></i>
                </div>
                <button type="submit" name="login">Login</button>
                <button type="button" class="back-btn" onclick="backToMain()">Back</button>
            </form>
        </div>

     <!-- Admin Login Form -->
<div id="adminForm" class="login-form hidden">
    <form method="post">
        <h2>Admin Login</h2>
        <input type="text" name="username" placeholder="Admin Username" required>

        <!-- Password field with toggle -->
        <div class="password-wrapper">
            <input type="password" name="password" placeholder="Password" required>
            <i class="fas fa-eye toggle-password"></i>
        </div>

        <!-- Admin PIN field with toggle -->
        <div class="password-wrapper">
            <input type="password" name="pin" placeholder="Admin PIN" required>
            <i class="fas fa-eye toggle-password"></i>
        </div>

        <button type="submit" name="login">Login</button>
        <button type="button" class="back-btn" onclick="backToMain()">Back</button>
    </form>
</div>

        <!-- Sign Up Form -->
        <div id="signupForm" class="login-form hidden">
            <form method="post">
                <h2>Client Sign Up</h2>
                <input type="text" name="username" placeholder="Username" required>
                <input type="text" name="first_name" placeholder="First Name" required>
                <input type="text" name="last_name" placeholder="Last Name" required>
                <input type="email" name="email" placeholder="Email" required>
                <div class="password-wrapper">
                    <input type="password" name="password" placeholder="Password" required>
                    <i class="fas fa-eye toggle-password"></i>
                </div>
                <div class="password-wrapper">
                    <input type="password" name="confirm_password" placeholder="Confirm Password" required>
                    <i class="fas fa-eye toggle-password"></i>
                </div>
                <button type="submit" name="signup">Sign Up</button>
                <button type="button" class="back-btn" onclick="backToMain()">Back</button>
            </form>
        </div>
    </main>

    <footer>
        <p>&copy; <?php echo date("Y"); ?> Online Banking System</p>
    </footer>
</div>

<script>
// Show/hide forms
function showForm(formId){
    const forms = document.querySelectorAll('.login-form');
    forms.forEach(f => {
        if(f.id === formId){
            f.classList.add('visible');
            f.classList.remove('hidden');
        } else {
            f.classList.remove('visible');
            f.classList.add('hidden');
        }
    });
    document.getElementById('mainButtons').style.display = 'none';
}

// Back to main buttons
function backToMain(){
    const forms = document.querySelectorAll('.login-form');
    forms.forEach(f => {
        f.classList.remove('visible');
        f.classList.add('hidden');
    });
    document.getElementById('mainButtons').style.display = 'flex';
}

// Toggle password/pin visibility
document.querySelectorAll('.toggle-password').forEach(icon => {
    icon.addEventListener('click', () => {
        const input = icon.previousElementSibling;
        if(input.type === 'password'){
            input.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    });
});

  
</script>
</body>
</html>
