<?php
session_start();
require_once 'config.php';

// Vulnerable: Weak authorization check
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    die("Access denied");
}

$conn = getConnection();

// Vulnerable: SQL Injection in admin panel
if (isset($_POST['delete_user'])) {
    $user_id = $_POST['user_id'];
    $query = "DELETE FROM users WHERE id = $user_id";
    mysqli_query($conn, $query);
}

// Vulnerable: Arbitrary SQL execution
if (isset($_POST['sql_query'])) {
    $sql = $_POST['sql_query'];
    $result = mysqli_query($conn, $sql);
    $sql_message = "Query executed successfully";
    
    if ($result && mysqli_num_rows($result) > 0) {
        $sql_results = mysqli_fetch_all($result, MYSQLI_ASSOC);
    }
}

// Get all users
$users_query = "SELECT * FROM users";
$users_result = mysqli_query($conn, $users_query);

mysqli_close($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Panel - Quantum Core</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="./css/style.css">
  <style>
    .admin-container {
      min-height: 100vh;
      padding: 100px 20px 40px;
    }
    .admin-card {
      padding: 32px;
      border-radius: var(--radius-lg);
      background: var(--bg-card);
      border: 1px solid var(--border-subtle);
      margin-bottom: 24px;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 16px;
    }
    th, td {
      padding: 12px;
      text-align: left;
      border-bottom: 1px solid var(--border-subtle);
    }
    th {
      color: var(--accent-primary);
      font-weight: 600;
    }
  </style>
</head>
<body>
  <nav class="navbar scrolled">
    <div class="nav-container">
      <a href="index.php" class="nav-logo">
        <span>Quantum Core</span>
      </a>
      <div class="nav-actions">
        <a href="dashboard.php" class="btn btn-outline">Dashboard</a>
        <a href="logout.php" class="btn btn-primary">Logout</a>
      </div>
    </div>
  </nav>

  <div class="admin-container container">
    <h1 style="font-size: 2.5rem; font-weight: 700; margin-bottom: 32px;">Admin Panel</h1>

    <!-- SQL Query Executor -->
    <div class="admin-card">
      <h3 style="margin-bottom: 16px;">SQL Query Executor</h3>
      <form method="POST">
        <div class="form-group">
          <textarea name="sql_query" rows="4" placeholder="Enter SQL query..." style="font-family: monospace;"></textarea>
        </div>
        <button type="submit" class="btn btn-primary" style="margin-top: 12px;">Execute Query</button>
      </form>
      
      <?php if(isset($sql_message)): ?>
        <p style="color: #22c55e; margin-top: 16px;"><?php echo $sql_message; ?></p>
      <?php endif; ?>
      
      <?php if(isset($sql_results)): ?>
        <table>
          <tr>
            <?php foreach(array_keys($sql_results[0]) as $column): ?>
              <th><?php echo $column; ?></th>
            <?php endforeach; ?>
          </tr>
          <?php foreach($sql_results as $row): ?>
            <tr>
              <?php foreach($row as $value): ?>
                <td><?php echo $value; ?></td>
              <?php endforeach; ?>
            </tr>
          <?php endforeach; ?>
        </table>
      <?php endif; ?>
    </div>

    <!-- User Management -->
    <div class="admin-card">
      <h3 style="margin-bottom: 16px;">User Management</h3>
      <table>
        <tr>
          <th>ID</th>
          <th>Username</th>
          <th>Email</th>
          <th>Password</th>
          <th>Role</th>
          <th>Actions</th>
        </tr>
        <?php while($user = mysqli_fetch_assoc($users_result)): ?>
          <tr>
            <td><?php echo $user['id']; ?></td>
            <td><?php echo $user['username']; ?></td>
            <td><?php echo $user['email']; ?></td>
            <td><?php echo $user['password']; ?></td>
            <td><?php echo $user['role']; ?></td>
            <td>
              <form method="POST" style="display: inline;">
                <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                <button type="submit" name="delete_user" class="btn btn-outline" style="padding: 6px 12px; font-size: 0.75rem;">Delete</button>
              </form>
            </td>
          </tr>
        <?php endwhile; ?>
      </table>
    </div>
  </div>
</body>
</html>
