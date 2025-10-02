<?php 
// login.php

// 1. Start Output Buffering (Helps fix header/render issues)
ob_start();

// 2. Include the shared functions, which safely starts the session
include 'functions.php'; 
include 'header.php'; // Includes the HTML structure and CSS

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // ... (Your login processing logic, utilizing load_users() from functions.php)
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    
    $users = load_users();

    if (!isset($users[$username])) {
        $error = "Invalid username or password.";
    } else {
        $user = $users[$username];
        
        if (password_verify($password, $user['password_hash'])) {
            $_SESSION['logged_in'] = true;
            $_SESSION['username'] = $user['username'];
            $_SESSION['user_id'] = $user['id']; 
            
            // 3. Clean and redirect before any output is sent
            ob_end_clean(); 
            header('Location: dashboard.php');
            exit;
        } else {
            $error = "Invalid username or password.";
        }
    }
}
?>

<div class="container">
    <h2>Login</h2>
    <?php if ($error): ?><div class="msg error"><?php echo $error; ?></div><?php endif; ?>

    <form action="login.php" method="POST">
        <label for="log-username">Username:</label><br>
        <input type="text" id="log-username" name="username" value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>" required><br>
        
        <label for="log-password">Password:</label><br>
        <input type="password" id="log-password" name="password" required><br><br>
        
        <button type="submit">Login</button>
    </form>
    <p>Don't have an account? <a href="register.php">Register here</a></p>
</div>

<?php 
include 'footer.php'; 
// 4. End buffering for normal page display
ob_end_flush();
?>