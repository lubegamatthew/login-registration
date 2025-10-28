<?php
session_start();
require_once 'config.php';
requireAdmin();

$conn = getDBConnection();
$message = "";
$type = "";

// Handle delete user
if (isset($_GET['delete'])) {
    $delete_id = intval($_GET['delete']);
    if ($delete_id !== $_SESSION['user_id']) {
        $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
        $stmt->bind_param("i", $delete_id);
        if ($stmt->execute()) {
            $message = "User deleted successfully!";
            $type = "success";
        } else {
            $message = "Error deleting user!";
            $type = "error";
        }
        $stmt->close();
    } else {
        $message = "You cannot delete your own account!";
        $type = "error";
    }
}

// Handle role change
if (isset($_POST['change_role'])) {
    $user_id = intval($_POST['user_id']);
    $new_role = $_POST['role'];
    
    if ($user_id !== $_SESSION['user_id']) {
        $stmt = $conn->prepare("UPDATE users SET role = ? WHERE id = ?");
        $stmt->bind_param("si", $new_role, $user_id);
        if ($stmt->execute()) {
            $message = "User role updated successfully!";
            $type = "success";
        } else {
            $message = "Error updating role!";
            $type = "error";
        }
        $stmt->close();
    } else {
        $message = "You cannot change your own role!";
        $type = "error";
    }
}

// Fetch all users
$result = $conn->query("SELECT id, name, email, role, created_at FROM users ORDER BY created_at DESC");
$users = $result->fetch_all(MYSQLI_ASSOC);

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Panel</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      min-height: 100vh;
    }
    .navbar {
      background: rgba(255, 255, 255, 0.95);
      padding: 1rem 2rem;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    .navbar h1 {
      color: #667eea;
      font-size: 1.5rem;
    }
    .navbar .nav-links {
      display: flex;
      gap: 1rem;
      align-items: center;
    }
    .btn {
      padding: 0.6rem 1.5rem;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      font-size: 0.9rem;
      font-weight: 500;
      text-decoration: none;
      display: inline-block;
      transition: all 0.3s ease;
    }
    .btn-primary {
      background: #007bff;
      color: white;
    }
    .btn-primary:hover {
      background: #0056b3;
      transform: translateY(-2px);
    }
    .btn-danger {
      background: #dc3545;
      color: white;
      padding: 0.4rem 1rem;
      font-size: 0.85rem;
    }
    .btn-danger:hover {
      background: #c82333;
    }
    .btn-logout {
      background: #6c757d;
      color: white;
    }
    .btn-logout:hover {
      background: #5a6268;
    }
    .container {
      max-width: 1400px;
      margin: 2rem auto;
      padding: 0 2rem;
    }
    .admin-header {
      background: white;
      border-radius: 15px;
      padding: 2rem;
      box-shadow: 0 10px 30px rgba(0,0,0,0.2);
      margin-bottom: 2rem;
      text-align: center;
    }
    .admin-header h2 {
      color: #333;
      margin-bottom: 0.5rem;
    }
    .admin-header p {
      color: #666;
    }
    .stats-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 1.5rem;
      margin-bottom: 2rem;
    }
    .stat-card {
      background: white;
      border-radius: 12px;
      padding: 1.5rem;
      box-shadow: 0 5px 15px rgba(0,0,0,0.1);
      text-align: center;
    }
    .stat-card .icon {
      font-size: 2.5rem;
      margin-bottom: 0.5rem;
    }
    .stat-card .number {
      font-size: 2rem;
      font-weight: 700;
      color: #333;
    }
    .stat-card .label {
      color: #666;
      font-size: 0.9rem;
    }
    .users-table {
      background: white;
      border-radius: 15px;
      padding: 2rem;
      box-shadow: 0 10px 30px rgba(0,0,0,0.2);
      overflow-x: auto;
    }
    .users-table h3 {
      color: #333;
      margin-bottom: 1.5rem;
    }
    table {
      width: 100%;
      border-collapse: collapse;
    }
    th {
      background: #f8f9fa;
      padding: 1rem;
      text-align: left;
      color: #333;
      font-weight: 600;
      border-bottom: 2px solid #dee2e6;
    }
    td {
      padding: 1rem;
      border-bottom: 1px solid #dee2e6;
      color: #666;
    }
    tr:hover {
      background: #f8f9fa;
    }
    .badge {
      padding: 0.4rem 0.8rem;
      border-radius: 20px;
      font-size: 0.8rem;
      font-weight: 500;
    }
    .badge-admin {
      background: #ffc107;
      color: #333;
    }
    .badge-user {
      background: #28a745;
      color: white;
    }
    select {
      padding: 0.4rem;
      border: 1px solid #ccc;
      border-radius: 6px;
      font-size: 0.85rem;
    }
    .action-buttons {
      display: flex;
      gap: 0.5rem;
    }
    .icon-blue { color: #007bff; }
    .icon-green { color: #28a745; }
    .icon-orange { color: #fd7e14; }
  </style>
</head>
<body>
  <nav class="navbar">
    <h1><i class="fas fa-user-shield"></i> Admin Panel</h1>
    <div class="nav-links">
      <a href="dashboard.php" class="btn btn-primary"><i class="fas fa-home"></i> Dashboard</a>
      <a href="logout.php" class="btn btn-logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>
  </nav>

  <div class="container">
    <div class="admin-header">
      <h2>User Management System</h2>
      <p>Manage all registered users, change roles, and moderate accounts</p>
    </div>

    <div class="stats-grid">
      <div class="stat-card">
        <div class="icon icon-blue"><i class="fas fa-users"></i></div>
        <div class="number"><?php echo count($users); ?></div>
        <div class="label">Total Users</div>
      </div>
      <div class="stat-card">
        <div class="icon icon-orange"><i class="fas fa-user-shield"></i></div>
        <div class="number"><?php echo count(array_filter($users, fn($u) => $u['role'] === 'admin')); ?></div>
        <div class="label">Admins</div>
      </div>
      <div class="stat-card">
        <div class="icon icon-green"><i class="fas fa-user"></i></div>
        <div class="number"><?php echo count(array_filter($users, fn($u) => $u['role'] === 'user')); ?></div>
        <div class="label">Regular Users</div>
      </div>
    </div>

    <div class="users-table">
      <h3><i class="fas fa-list"></i> All Users</h3>
      <table>
        <thead>
          <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Role</th>
            <th>Registered</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($users as $user): ?>
          <tr>
            <td>#<?php echo $user['id']; ?></td>
            <td><?php echo htmlspecialchars($user['name']); ?></td>
            <td><?php echo htmlspecialchars($user['email']); ?></td>
            <td>
              <span class="badge <?php echo $user['role'] === 'admin' ? 'badge-admin' : 'badge-user'; ?>">
                <?php echo ucfirst($user['role']); ?>
              </span>
            </td>
            <td><?php echo date('M d, Y', strtotime($user['created_at'])); ?></td>
            <td>
              <div class="action-buttons">
                <?php if ($user['id'] !== $_SESSION['user_id']): ?>
                  <form method="post" style="display: inline;">
                    <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                    <select name="role" onchange="this.form.submit()">
                      <option value="user" <?php echo $user['role'] === 'user' ? 'selected' : ''; ?>>User</option>
                      <option value="admin" <?php echo $user['role'] === 'admin' ? 'selected' : ''; ?>>Admin</option>
                    </select>
                    <input type="hidden" name="change_role" value="1">
                  </form>
                  <a href="?delete=<?php echo $user['id']; ?>" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this user?');">
                    <i class="fas fa-trash"></i> Delete
                  </a>
                <?php else: ?>
                  <span style="color: #999; font-size: 0.85rem;">Current User</span>
                <?php endif; ?>
              </div>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>

  <?php if (!empty($message)): ?>
  <script>
    Swal.fire({
      icon: '<?php echo $type; ?>',
      title: '<?php echo ucfirst($type); ?>',
      text: '<?php echo $message; ?>',
      confirmButtonColor: '#3085d6'
    });
  </script>
  <?php endif; ?>
</body>
</html>