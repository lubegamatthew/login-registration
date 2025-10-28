<?php
session_start();
require_once 'config.php';

// Redirect if already logged in
if (isLoggedIn()) {
    if (isAdmin()) {
        header("Location: admin.php");
    } else {
        header("Location: dashboard.php");
    }
    exit();
}

$message = "";
$type = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email    = htmlspecialchars(trim($_POST['email']));
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $message = "Please enter both email and password!";
        $type = "error";
    } else {
        $conn = getDBConnection();
        
        $sql = "SELECT id, name, email, password, role FROM users WHERE email = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($row = $result->fetch_assoc()) {
            if (password_verify($password, $row['password'])) {
                // Set session variables
                $_SESSION['user_id'] = $row['id'];
                $_SESSION['name'] = $row['name'];
                $_SESSION['email'] = $row['email'];
                $_SESSION['role'] = $row['role'];

                $message = "Login successful! Welcome, " . $row['name'];
                $type = "success";
                $redirect = ($row['role'] === 'admin') ? 'admin.php' : 'dashboard.php';
            } else {
                $message = "Invalid password!";
                $type = "error";
            }
        } else {
            $message = "No account found with this email.";
            $type = "error";
        }

        $stmt->close();
        $conn->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <title>Login - User Management System</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
      padding: 20px;
    }
    .form-container {
      background: rgba(255, 255, 255, 0.95);
      padding: 2.5rem;
      border-radius: 20px;
      box-shadow: 0 15px 35px rgba(0,0,0,0.3);
      width: 100%;
      max-width: 420px;
      backdrop-filter: blur(10px);
    }
    .form-header {
      text-align: center;
      margin-bottom: 2rem;
    }
    .form-header .icon {
      font-size: 3rem;
      color: #667eea;
      margin-bottom: 0.5rem;
    }
    .form-container h2 {
      text-align: center;
      margin-bottom: 0.5rem;
      color: #333;
      font-size: 1.8rem;
      font-weight: 600;
    }
    .form-container p {
      text-align: center;
      color: #666;
      font-size: 0.9rem;
      margin-bottom: 1.5rem;
    }
    .input-group {
      position: relative;
      margin-bottom: 1.5rem;
    }
    .input-group i {
      position: absolute;
      left: 15px;
      top: 50%;
      transform: translateY(-50%);
      color: #667eea;
      font-size: 1.1rem;
    }
    .form-container input {
      width: 100%;
      padding: 12px 15px 12px 45px;
      border: 2px solid #e0e0e0;
      border-radius: 10px;
      font-size: 0.95rem;
      transition: all 0.3s ease;
      font-family: 'Poppins', sans-serif;
    }
    .form-container input:focus {
      outline: none;
      border-color: #667eea;
      box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    }
    .form-container button {
      width: 100%;
      padding: 13px;
      border: none;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      color: white;
      border-radius: 10px;
      cursor: pointer;
      font-size: 1rem;
      font-weight: 600;
      transition: all 0.3s ease;
      margin-top: 0.5rem;
    }
    .form-container button:hover {
      transform: translateY(-2px);
      box-shadow: 0 10px 20px rgba(102, 126, 234, 0.4);
    }
    .form-container button:active {
      transform: translateY(0);
    }
    .register-link {
      text-align: center;
      margin-top: 1.5rem;
      color: #666;
      font-size: 0.9rem;
    }
    .register-link a {
      color: #667eea;
      text-decoration: none;
      font-weight: 600;
      transition: color 0.3s ease;
    }
    .register-link a:hover {
      color: #764ba2;
      text-decoration: underline;
    }
    .admin-note {
      background: #fff3cd;
      border: 1px solid #ffc107;
      border-radius: 8px;
      padding: 1rem;
      margin-top: 1.5rem;
      font-size: 0.85rem;
      color: #856404;
    }
    .admin-note strong {
      display: block;
      margin-bottom: 0.5rem;
    }
  </style>
</head>
<body>
  <div class="form-container">
    <div class="form-header">
      <div class="icon"><i class="fas fa-sign-in-alt"></i></div>
      <h2>Welcome Back</h2>
      <p>Login to access your account</p>
    </div>
    <form method="post" action="">
      <div class="input-group">
        <i class="fas fa-envelope"></i>
        <input type="email" name="email" placeholder="Email Address" required>
      </div>
      <div class="input-group">
        <i class="fas fa-lock"></i>
        <input type="password" name="password" placeholder="Password" required>
      </div>
      <button type="submit"><i class="fas fa-sign-in-alt"></i> Login</button>
    </form>
    <div class="register-link">
      Don't have an account? <a href="index.php">Register here</a>
    </div>
    <div class="admin-note">
      <strong><i class="fas fa-info-circle"></i> Demo Admin Account:</strong>
      Email: admin@example.com<br>
      Password: admin123
    </div>
  </div>

  <?php if (!empty($message)): ?>
  <script>
    Swal.fire({
      icon: '<?php echo $type; ?>',
      title: '<?php echo ucfirst($type); ?>',
      text: '<?php echo $message; ?>',
      confirmButtonColor: '#667eea'
    }).then(() => {
      <?php if ($type === "success" && isset($redirect)): ?>
        window.location.href = "<?php echo $redirect; ?>";
      <?php endif; ?>
    });
  </script>
  <?php endif; ?>
</body>
</html>
