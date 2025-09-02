<?php
session_start();

$message = "";
$type = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email    = htmlspecialchars(trim($_POST['email']));
    $password = $_POST['password'];

    $servername = "localhost"; 
    $username   = "root"; 
    $dbpassword = ""; 
    $dbname     = "my_db"; 

    $conn = new mysqli($servername, $username, $dbpassword, $dbname);

    if ($conn->connect_error) {
        $message = "Connection failed: " . $conn->connect_error;
        $type = "error";
    } else {
        $sql = "SELECT id, name, password FROM users WHERE email = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($row = $result->fetch_assoc()) {
            if (password_verify($password, $row['password'])) {
                $_SESSION['user_id'] = $row['id'];
                $_SESSION['name'] = $row['name'];

                $message = "Login successful! Welcome, " . $row['name'];
                $type = "success";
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
  <title>Login</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f4f4f4;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
    }
    .form-container {
      background: #fff;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0px 4px 10px rgba(0,0,0,0.1);
      width: 300px;
    }
    .form-container h2 {
      text-align: center;
      margin-bottom: 20px;
      color: #333;
    }
    .form-container input {
      width: 100%;
      padding: 10px;
      margin: 8px 0;
      border: 1px solid #ccc;
      border-radius: 6px;
    }
    .form-container button {
      width: 100%;
      padding: 10px;
      border: none;
      background: #28a745;
      color: white;
      border-radius: 6px;
      cursor: pointer;
      font-size: 16px;
    }
    .form-container button:hover {
      background: #218838;
    }
    .form-container p {
      text-align: center;
      margin-top: 10px;
      font-size: 14px;
    }
  </style>
</head>
<body>
  <div class="form-container">
    <h2>Login</h2>
    <form method="post" action="">
      <input type="email" name="email" placeholder="Email Address" required>
      <input type="password" name="password" placeholder="Password" required>
      <button type="submit">Login</button>
    </form>
    <p>Don't have an account? <a href="index.php">Register</a></p>
  </div>

  <?php if (!empty($message)): ?>
  <script>
    Swal.fire({
      icon: '<?php echo $type; ?>',
      title: '<?php echo ucfirst($type); ?>',
      text: '<?php echo $message; ?>',
      showCancelButton: <?php echo ($type === "success") ? "true" : "false"; ?>,
      confirmButtonText: '<?php echo ($type === "success") ? "Yes, log me out" : "OK"; ?>',
      cancelButtonText: 'No, stay logged in',
      confirmButtonColor: '#d33',
      cancelButtonColor: '#3085d6'
    }).then((result) => {
      if (result.isConfirmed) {
        window.location.href = "logout.php";
      } else {
        <?php if ($type === "success"): ?>
          window.location.href = "dashboard.php";
        <?php endif; ?>
      }
    });
  </script>
  <?php endif; ?>
</body>
</html>
