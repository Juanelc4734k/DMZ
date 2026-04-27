<?php
session_start();
require_once 'config.php';

// Vulnerable: No authentication check
if (!isset($_SESSION['user_id'])) {
    // Weak redirect - can be bypassed
    header('Location: login.php');
    exit();
}

$conn = getConnection();

// Vulnerable: XSS - no output encoding
$username = $_SESSION['username'];
$user_id = $_SESSION['user_id'];

// Vulnerable: IDOR - Direct object reference
if (isset($_GET['user'])) {
    $view_user_id = $_GET['user'];
    $query = "SELECT * FROM users WHERE id = $view_user_id";
    $result = mysqli_query($conn, $query);
    $view_user = mysqli_fetch_assoc($result);
}

// Vulnerable: SQL Injection in search
if (isset($_GET['search'])) {
    $search = $_GET['search'];
    $query = "SELECT * FROM users WHERE username LIKE '%$search%' OR email LIKE '%$search%'";
    $search_results = mysqli_query($conn, $query);
    
    if (DEBUG_MODE) {
        echo "<!-- Search Query: $query -->";
    }
}

// Vulnerable: Command Injection
if (isset($_POST['ping'])) {
    $host = $_POST['host'];
    $output = shell_exec("ping -c 4 " . $host);
}

// Vulnerable: File Upload without validation
if (isset($_FILES['avatar'])) {
    $target_dir = "uploads/";
    $target_file = $target_dir . basename($_FILES["avatar"]["name"]);
    move_uploaded_file($_FILES["avatar"]["tmp_name"], $target_file);
    $upload_message = "File uploaded: " . $target_file;
}

mysqli_close($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard - Quantum Core</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="./css/style.css">
  <style>
    .dashboard-container {
      min-height: 100vh;
      padding: 100px 20px 40px;
    }
    .dashboard-header {
      margin-bottom: 40px;
    }
    .dashboard-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
      gap: 24px;
      margin-bottom: 40px;
    }
    .dashboard-card {
      padding: 32px;
      border-radius: var(--radius-lg);
      background: var(--bg-card);
      border: 1px solid var(--border-subtle);
    }
    .dashboard-card h3 {
      font-size: 1.125rem;
      margin-bottom: 16px;
    }
    .user-list {
      list-style: none;
      margin-top: 16px;
    }
    .user-list li {
      padding: 8px 0;
      border-bottom: 1px solid var(--border-subtle);
    }
    .command-output {
      background: var(--bg-primary);
      padding: 16px;
      border-radius: var(--radius-md);
      font-family: monospace;
      font-size: 0.875rem;
      white-space: pre-wrap;
      margin-top: 16px;
    }
  </style>
</head>
<body>
  <nav class="navbar scrolled" id="navbar">
    <div class="nav-container">
      <a href="index.php" class="nav-logo">
        <span>Quantum Core</span>
      </a>
      <div class="nav-actions">
        <span class="btn btn-ghost">Welcome, <?php echo $username; ?></span>
        <?php if($_SESSION['role'] == 'admin'): ?>
          <a href="admin.php" class="btn btn-outline">Admin Panel</a>
        <?php endif; ?>
        <a href="logout.php" class="btn btn-primary">Logout</a>
      </div>
    </div>
  </nav>

  <div class="dashboard-container container">
    <div class="dashboard-header">
      <h1 style="font-size: 2.5rem; font-weight: 700; margin-bottom: 8px;">Dashboard</h1>
      <p style="color: var(--text-secondary);">Welcome back, <?php echo $username; ?>!</p>
    </div>

    <div class="dashboard-grid">
      <!-- User Profile Card -->
      <div class="dashboard-card">
        <h3>Your Profile</h3>
        <p style="color: var(--text-secondary); margin-bottom: 16px;">User ID: <?php echo $user_id; ?></p>
        
        <!-- Vulnerable: File upload without validation -->
        <form method="POST" enctype="multipart/form-data">
          <div class="form-group">
            <label>Upload Avatar</label>
            <input type="file" name="avatar">
          </div>
          <button type="submit" class="btn btn-primary" style="margin-top: 12px;">Upload</button>
        </form>
        
        <?php if(isset($upload_message)): ?>
          <p style="color: #22c55e; margin-top: 12px;"><?php echo $upload_message; ?></p>
        <?php endif; ?>
      </div>

      <!-- Search Users Card -->
      <div class="dashboard-card">
        <h3>Search Users</h3>
        <form method="GET" action="">
          <div class="form-group">
            <input type="text" name="search" placeholder="Search by username or email" 
                   value="<?php echo isset($_GET['search']) ? $_GET['search'] : ''; ?>">
          </div>
          <button type="submit" class="btn btn-primary" style="margin-top: 12px;">Search</button>
        </form>
        
        <?php if(isset($search_results)): ?>
          <ul class="user-list">
            <?php while($user = mysqli_fetch_assoc($search_results)): ?>
              <li>
                <a href="?user=<?php echo $user['id']; ?>" style="color: var(--accent-primary);">
                  <?php echo $user['username']; ?> (<?php echo $user['email']; ?>)
                </a>
              </li>
            <?php endwhile; ?>
          </ul>
        <?php endif; ?>
      </div>

      <!-- Network Tools Card -->
      <div class="dashboard-card">
        <h3>Network Tools</h3>
        <form method="POST" action="">
          <div class="form-group">
            <label>Ping Host</label>
            <input type="text" name="host" placeholder="example.com" required>
          </div>
          <button type="submit" name="ping" class="btn btn-primary" style="margin-top: 12px;">Ping</button>
        </form>
        
        <?php if(isset($output)): ?>
          <div class="command-output"><?php echo $output; ?></div>
        <?php endif; ?>
      </div>

      <!-- View User Details -->
      <?php if(isset($view_user)): ?>
      <div class="dashboard-card">
        <h3>User Details</h3>
        <p><strong>Username:</strong> <?php echo $view_user['username']; ?></p>
        <p><strong>Email:</strong> <?php echo $view_user['email']; ?></p>
        <p><strong>Role:</strong> <?php echo $view_user['role']; ?></p>
        <p><strong>Password:</strong> <?php echo $view_user['password']; ?></p>
      </div>
      <?php endif; ?>
    </div>
  </div>
</body>
</html>
