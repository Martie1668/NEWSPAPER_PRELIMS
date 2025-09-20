<?php require_once 'classloader.php'; ?>

<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
    <script src="https://code.jquery.com/jquery-3.7.0.js"></script>
    <style>
      body {
        font-family: 'Inter', 'Segoe UI', -apple-system, BlinkMacSystemFont, sans-serif;
        background: linear-gradient(135deg, #6b7280 0%, #ffffff 100%);
        color: #2d3748;
        line-height: 1.6;
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
      }
      
      .register-container {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        border-radius: 20px;
        padding: 3rem;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        width: 100%;
        max-width: 500px;
        margin: 2rem;
      }
      
      .register-header {
        text-align: center;
        margin-bottom: 2rem;
      }
      
      .register-title {
        font-size: 2.5rem;
        font-weight: 700;
        color: #2d3748;
        margin-bottom: 0.5rem;
        text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
      }
      
      .register-subtitle {
        font-size: 1.1rem;
        color: #718096;
        margin-bottom: 0;
      }
      
      .form-group {
        margin-bottom: 1.5rem;
      }
      
      .form-label {
        font-weight: 600;
        color: #2d3748;
        margin-bottom: 0.5rem;
        font-size: 0.95rem;
      }
      
      .form-control {
        border: 2px solid #e2e8f0;
        border-radius: 12px;
        padding: 12px 16px;
        font-size: 1rem;
        transition: all 0.3s ease;
        background: rgba(255, 255, 255, 0.9);
      }
      
      .form-control:focus {
        border-color: #6b7280;
        box-shadow: 0 0 0 3px rgba(107, 114, 128, 0.1);
        background: white;
      }
      
      .register-btn {
        background: linear-gradient(135deg, #6b7280 0%, #9ca3af 100%);
        border: none;
        color: white;
        padding: 12px 32px;
        border-radius: 12px;
        font-weight: 600;
        font-size: 1rem;
        width: 100%;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(107, 114, 128, 0.4);
        margin-top: 1rem;
      }
      
      .register-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(107, 114, 128, 0.6);
        color: white;
      }
      
      .login-link {
        text-align: center;
        margin-top: 1.5rem;
        color: #718096;
      }
      
      .login-link a {
        color: #6b7280;
        text-decoration: none;
        font-weight: 600;
        transition: color 0.3s ease;
      }
      
      .login-link a:hover {
        color: #9ca3af;
        text-decoration: none;
      }
      
      .alert {
        border-radius: 12px;
        border: none;
        padding: 1rem;
        margin-bottom: 1.5rem;
        font-weight: 500;
      }
      
      .alert-success {
        background: linear-gradient(135deg, #48bb78 0%, #38a169 100%);
        color: white;
      }
      
      .alert-danger {
        background: linear-gradient(135deg, #f56565 0%, #e53e3e 100%);
        color: white;
      }
      
      .back-home {
        position: absolute;
        top: 2rem;
        left: 2rem;
        color: white;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s ease;
      }
      
      .back-home:hover {
        color: rgba(255, 255, 255, 0.8);
        text-decoration: none;
        transform: translateX(-5px);
      }
      
      @media (max-width: 768px) {
        .register-container {
          margin: 1rem;
          padding: 2rem;
        }
        
        .register-title {
          font-size: 2rem;
        }
        
        .back-home {
          position: relative;
          top: auto;
          left: auto;
          display: block;
          text-align: center;
          margin-bottom: 1rem;
        }
      }
    </style>
    <title>Writer Registration - School Newspaper</title>
  </head>
  <body>
    <a href="../index.php" class="back-home">← Back to Homepage</a>
    
    <div class="register-container">
      <div class="register-header">
        <h1 class="register-title">✍️ Writer Registration</h1>
        <p class="register-subtitle">Join our community of writers and start sharing your stories!</p>
      </div>
      
      <?php  
      if (isset($_SESSION['message']) && isset($_SESSION['status'])) {
        if ($_SESSION['status'] == "200") {
          echo "<div class='alert alert-success'>{$_SESSION['message']}</div>";
        } else {
          echo "<div class='alert alert-danger'>{$_SESSION['message']}</div>"; 
        }
      }
      unset($_SESSION['message']);
      unset($_SESSION['status']);
      ?>
      
      <form action="core/handleForms.php" method="POST">
        <div class="form-group">
          <label for="username" class="form-label">Username</label>
          <input type="text" class="form-control" name="username" id="username" placeholder="Choose a username" required>
        </div>
        
        <div class="form-group">
          <label for="email" class="form-label">Email Address</label>
          <input type="email" class="form-control" name="email" id="email" placeholder="Enter your email" required>
        </div>
        
        <div class="form-group">
          <label for="password" class="form-label">Password</label>
          <input type="password" class="form-control" name="password" id="password" placeholder="Create a password" required>
        </div>
        
        <div class="form-group">
          <label for="confirm_password" class="form-label">Confirm Password</label>
          <input type="password" class="form-control" name="confirm_password" id="confirm_password" placeholder="Confirm your password" required>
        </div>
        
        <button type="submit" class="register-btn" name="insertNewUserBtn">Register as Writer</button>
      </form>
      
      <div class="login-link">
        <p>Already have an account? <a href="login.php">Login here!</a></p>
      </div>
    </div>
  </body>
</html>