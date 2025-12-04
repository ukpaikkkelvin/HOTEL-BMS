<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Register - BlueSky Hotel</title>
  <link rel="stylesheet" href="../assets/style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
  <link rel="stylesheet" href="../assets/css/password-toggle.css">
  <style>
    body { font-family: Poppins, sans-serif; background: #f4f7ff; display: flex; justify-content: center; align-items: center; height: 100vh; }
    .form-container { 
      
      background: white; 
      padding:20px 50px; width: 400px; border-radius: 12px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
    h2 { text-align: center; color: #004aad; margin-bottom: 20px; }
    input {
      width: 100%; 
      padding: 10px; margin: 15px -5px;
       border:none;
       border-bottom: 1px solid black;
       outline:none;
       color:black;
       box-sizing: border-box;
     }
    button {
       width: 100%; 
       padding: 10px;
       background: #004aad; 
       color: white; 
       border: none; 
       border-radius: 6px;
        cursor: pointer; 
       margin-top: 10px;
       }
    button:hover { 
      background: #003480; 
    }
    .alert { 
      text-align: center;
       padding: 10px;
       border-radius: 6px;
       margin-bottom: 10px; 
    }

    .alert.error { 
      background: #fdeaea; 
      color: #842029; 
      border: 1px solid #f5c2c7;
     }
    .alert.success { 
      background: #e7f9ee; 
      color: #0f5132;
      border: 1px solid #a3e4b9;
     }
  </style>
</head>
<body>
  <div class="form-container">
    <h2  contenteditable="true">Create Account</h2>

    <?php if (isset($_SESSION['error'])): ?>
      <div class="alert error"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
    <?php endif; ?>

    <?php if (isset($_SESSION['success'])): ?>
      <div class="alert success"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
    <?php endif; ?>

    <form action="../includes/signup.php" method="POST">

    <input type="text" name="name" placeholder="Full Name" required>

      <input type="email" name="email" placeholder="Email Address" required>

      <input type="text" name="phone" placeholder="Phone Number" required>
      
      <div class="password-wrap">
        <input type="password" name="password" placeholder="Password" required aria-describedby="register-password-live">
        <span class="password-toggle" role="button" aria-label="Show password" aria-pressed="false" tabindex="0" data-password-toggle>
          <i class="fa-solid fa-eye" aria-hidden="true"></i>
        </span>
        <span id="register-password-live" class="sr-only" aria-live="polite"></span>
      </div>
      <div class="password-wrap">
        <input type="password" name="confirm" placeholder="Confirm Password" required aria-describedby="register-confirm-live">
        <span class="password-toggle" role="button" aria-label="Show password" aria-pressed="false" tabindex="0" data-password-toggle>
          <i class="fa-solid fa-eye" aria-hidden="true"></i>
        </span>
        <span id="register-confirm-live" class="sr-only" aria-live="polite"></span>
      </div>
      <button type="submit">Register</button>
      <p style="text-align:center; margin-top:10px;">Already have an account? <a href="login.php" style="color:#004aad;">Login</a></p>
    </form>
  </div>
  <script src="../assets/js/password-toggle.js" defer></script>
</body>
</html>
