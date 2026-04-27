<?php
session_start();
require_once 'config.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    
    // Vulnerable: Storing passwords in plain text
    // Vulnerable: SQL Injection
    $conn = getConnection();
    $query = "INSERT INTO users (username, email, password, role) VALUES ('$username', '$email', '$password', 'user')";
    
    if (DEBUG_MODE) {
        echo "<!-- Debug Query: $query -->";
    }
    
    if (mysqli_query($conn, $query)) {
        $success = "Account created successfully! <a href='login.php'>Login here</a>";
    } else {
        // Vulnerable: Information disclosure
        $error = "Error: " . mysqli_error($conn);
    }
    
    mysqli_close($conn);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register - Quantum Core</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="./css/style.css">
  <style>
    .login-container {
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 40px 20px;
    }
    .login-card {
      max-width: 420px;
      width: 100%;
      padding: 48px;
      border-radius: var(--radius-xl);
      background: var(--bg-card);
      border: 1px solid var(--border-subtle);
    }
    .login-header {
      text-align: center;
      margin-bottom: 32px;
    }
    .login-header h1 {
      font-size: 1.875rem;
      font-weight: 700;
      margin-bottom: 8px;
    }
    .error-message {
      padding: 12px;
      background: rgba(239, 68, 68, 0.1);
      border: 1px solid rgba(239, 68, 68, 0.3);
      border-radius: var(--radius-md);
      color: #ef4444;
      font-size: 0.875rem;
      margin-bottom: 20px;
    }
    .success-message {
      padding: 12px;
      background: rgba(34, 197, 94, 0.1);
      border: 1px solid rgba(34, 197, 94, 0.3);
      border-radius: var(--radius-md);
      color: #22c55e;
      font-size: 0.875rem;
      margin-bottom: 20px;
    }
  </style>
</head>
<body>
  <div class="login-container">
    <div class="login-card">
      <div class="login-header">
        <h1>Create Account</h1>
        <p style="color: var(--text-secondary);">Join Quantum Core today</p>
      </div>
      
      <?php if($error): ?>
        <div class="error-message"><?php echo $error; ?></div>
      <?php endif; ?>
      
      <?php if($success): ?>
        <div class="success-message"><?php echo $success; ?></div>
      <?php endif; ?>
      
      <form method="POST" action="">
        <div class="form-group">
          <label for="username">Username</label>
          <input type="text" id="username" name="username" required>
        </div>
        <div class="form-group">
          <label for="email">Email</label>
          <input type="email" id="email" name="email" required>
        </div>
        <div class="form-group">
          <label for="password">Password</label>
          <input type="password" id="password" name="password" required>
        </div>
        <button type="submit" class="btn btn-primary btn-lg btn-full" style="margin-top: 24px;">
          Create Account
        </button>
      </form>
      
      <p style="text-align: center; margin-top: 24px; color: var(--text-secondary); font-size: 0.875rem;">
        Already have an account? <a href="login.php" style="color: var(--accent-primary);">Sign in</a>
      </p>
    </div>
  </div>
</body>
</html>
