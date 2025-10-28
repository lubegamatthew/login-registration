<?php
session_start();
require_once 'config.php';
requireLogin();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>User Dashboard</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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
    .navbar .user-info {
      display: flex;
      align-items: center;
      gap: 1rem;
    }
    .navbar .user-name {
      font-weight: 500;
      color: #333;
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
    .btn-logout {
      background: #dc3545;
      color: white;
    }
    .btn-logout:hover {
      background: #c82333;
      transform: translateY(-2px);
    }
    .btn-admin {
      background: #ffc107;
      color: #333;
      margin-right: 0.5rem;
    }
    .btn-admin:hover {
      background: #e0a800;
      transform: translateY(-2px);
    }
    .container {
      max-width: 1200px;
      margin: 2rem auto;
      padding: 0 2rem;
    }
    .welcome-card {
      background: white;
      border-radius: 15px;
      padding: 3rem;
      box-shadow: 0 10px 30px rgba(0,0,0,0.2);
      text-align: center;
      margin-bottom: 2rem;
    }
    .welcome-card h2 {
      color: #333;
      margin-bottom: 1rem;
      font-size: 2rem;
    }
    .welcome-card p {
      color: #666;
      font-size: 1.1rem;
      line-height: 1.6;
    }
    .welcome-card .icon {
      font-size: 4rem;
      color: #667eea;
      margin-bottom: 1rem;
    }
    .info-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 1.5rem;
      margin-top: 2rem;
    }
    .info-card {
      background: white;
      border-radius: 12px;
      padding: 2rem;
      box-shadow: 0 5px 15px rgba(0,0,0,0.1);
      transition: transform 0.3s ease;
    }
    .info-card:hover {
      transform: translateY(-5px);
    }
    .info-card .card-icon {
      font-size: 2.5rem;
      margin-bottom: 1rem;
    }
    .info-card h3 {
      color: #333;
      margin-bottom: 0.5rem;
    }
    .info-card p {
      color: #666;
      font-size: 0.9rem;
    }
    .card-blue { color: #007bff; }
    .card-green { color: #28a745; }
    .card-orange { color: #fd7e14; }
  </style>
</head>
<body>
  <nav class="navbar">
    <h1><i class="fas fa-home"></i> Dashboard</h1>
    <div class="user-info">
      <span class="user-name"><i class="fas fa-user-circle"></i> <?php echo htmlspecialchars($_SESSION['name']); ?></span>
      <?php if (isAdmin()): ?>
        <a href="admin.php" class="btn btn-admin"><i class="fas fa-cog"></i> Admin Panel</a>
      <?php endif; ?>
      <a href="logout.php" class="btn btn-logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>
  </nav>

  <div class="container">
    <div class="welcome-card">
      <div class="icon"><i class="fas fa-hand-sparkles"></i></div>
      <h2>Welcome back, <?php echo htmlspecialchars($_SESSION['name']); ?>!</h2>
      <p>You are successfully logged into your account. This is your personal dashboard where you can manage your profile and view your information.</p>
    </div>

    <div class="info-grid">
      <div class="info-card">
        <div class="card-icon card-blue"><i class="fas fa-shield-alt"></i></div>
        <h3>Account Secured</h3>
        <p>Your account is protected with encrypted password and secure session management.</p>
      </div>
      <div class="info-card">
        <div class="card-icon card-green"><i class="fas fa-check-circle"></i></div>
        <h3>Active Session</h3>
        <p>You are currently logged in. Remember to logout when you're done for security.</p>
      </div>
      <div class="info-card">
        <div class="card-icon card-orange"><i class="fas fa-user-cog"></i></div>
        <h3>Profile Settings</h3>
        <p>Manage your profile settings and update your information as needed.</p>
      </div>
    </div>
  </div>
</body>
</html>