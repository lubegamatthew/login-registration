<?php
$message = "";
$type = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name     = htmlspecialchars(trim($_POST['name']));
    $email    = htmlspecialchars(trim($_POST['email']));
    $password = $_POST['password'];
    $confirm  = $_POST['confirm_password'];

    if ($password !== $confirm) {
        $message = "Passwords do not match!";
        $type = "error";
    } else {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $servername = "localhost"; 
        $username   = "root"; 
        $dbpassword = ""; 
        $dbname     = "my_db"; 

        $conn = new mysqli($servername, $username, $dbpassword, $dbname);

        if ($conn->connect_error) {
            $message = "Connection failed: " . $conn->connect_error;
            $type = "error";
        } else {
            $sql = "INSERT INTO users (name, email, password) VALUES (?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sss", $name, $email, $hashedPassword);

            if ($stmt->execute()) {
                $message = "Registration successful!";
                $type = "success";
            } else {
                $message = "Error: " . $stmt->error;
                $type = "error";
            }

            $stmt->close();
            $conn->close();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <title>Registration Form</title>
  <style>
    body {
      font-family: Poppins, sans-serif;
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
      background: #007bff;
      color: white;
      border-radius: 6px;
      cursor: pointer;
      font-size: 16px;
    }
    .form-container button:hover {
      background: #0056b3;
    }
  </style>
</head>
<body>
  <div class="form-container">
    <h2>Register with us</h2>
    <form method="post" action="">
      <input type="text" name="name" placeholder="Full Name" required>
      <input type="email" name="email" placeholder="Email Address" required>
      <input type="password" name="password" placeholder="Password" required>
      <input type="password" name="confirm_password" placeholder="Confirm Password" required>
      <button type="submit">Register</button>
    </form>
  </div>

  <?php if (!empty($message)): ?>
  <script>
    Swal.fire({
      icon: '<?php echo $type; ?>',
      title: '<?php echo ucfirst($type); ?>',
      text: '<?php echo $message; ?>',
      confirmButtonColor: '#3085d6'
    }).then(() => {
      <?php if ($type === "success"): ?>
        window.location.href = "login.php"; 
      <?php endif; ?>
    });
  </script>
  <?php endif; ?>
</body>
</html>
