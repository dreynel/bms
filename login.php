<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Barangay Pulao Management System - Admin Login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background-color: #f8f9fa;
      display: flex;
      align-items: center;
      justify-content: center;
      height: 100vh;
    }

    .login-card {
      width: 100%;
      max-width: 400px;
      background: #fff;
      border: 1px solid #dee2e6;
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.05);
      padding: 30px;
    }

    .login-card h4 {
      font-weight: bold;
      color: #0d6efd;
    }

    .form-control {
      border-radius: 8px;
    }

    .btn-primary {
      border-radius: 8px;
      padding: 10px;
      font-weight: 500;
    }

    .logo-circle {
      width: 60px;
      height: 60px;
      background: #0d6efd;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      color: #fff;
      font-weight: bold;
      font-size: 1.5rem;
      margin: 0 auto 15px auto;
    }

    footer {
      position: fixed;
      bottom: 10px;
      left: 0;
      right: 0;
      text-align: center;
      color: #6c757d;
      font-size: 0.85rem;
    }
  </style>
</head>
<body>
  <div class="login-card">
    <div class="logo-circle my-3">
      <img src="logo.jpg" alt="Logo" class="img-fluid" style="max-width: 120px; height: auto;">
    </div>
    <h4 class="text-center mt-5 mb-4">Admin Login</h4>

    <!-- ✅ Form will be handled by jQuery -->
    <form id="loginForm">
      <div class="mb-3">
        <label for="username" class="form-label">Username</label>
        <div class="input-group">
          <span class="input-group-text"><i class="bi bi-person"></i></span>
          <input type="text" class="form-control" id="username" name="username" placeholder="Enter username" required>
        </div>
      </div>

      <div class="mb-3">
        <label for="password" class="form-label">Password</label>
        <div class="input-group">
          <span class="input-group-text"><i class="bi bi-lock"></i></span>
          <input type="password" class="form-control" id="password" name="password" placeholder="Enter password" required>
        </div>
      </div>

    <!--   <div class="d-flex justify-content-between align-items-center mb-3">
        <div class="form-check">
          <input class="form-check-input" type="checkbox" id="rememberMe" name="remember">
          <label class="form-check-label" for="rememberMe">Remember me</label>
        </div>
        <a href="#" class="text-decoration-none small">Forgot password?</a>
      </div> -->

      <button type="submit" class="btn btn-primary w-100">Login</button>
      <div id="loginMessage" class="mt-3 text-center"></div>
    </form>
  </div>

  <footer>
    <small>&copy; 2025 Barangay Pulao Management System. All rights reserved.</small>
  </footer>

  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script>
    $(document).ready(function(){
      $("#loginForm").submit(function(e){
        e.preventDefault(); // stop form from refreshing the page

        $.ajax({
          url: "login_action.php",   // backend file
          type: "POST",
          data: $(this).serialize(), // send username + password
          success: function(response){
            if(response.trim() === "success"){
              $("#loginMessage").html('<span class="text-success">Login successful! Redirecting...</span>');
              setTimeout(() => {
                window.location.href = "index.php"; // ✅ redirect after login
              }, 1500);
            } else {
              $("#loginMessage").html('<span class="text-danger">'+response+'</span>');
            }
          },
          error: function(){
            $("#loginMessage").html('<span class="text-danger">Error connecting to server.</span>');
          }
        });
      });
    });
  </script>
</body>
</html>
