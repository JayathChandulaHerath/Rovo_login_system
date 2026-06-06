<?php
    include_once 'header.php'
?>


<!-- Login Section -->
  <div class="container login-container">
    <div class="card login-card">
      
      <div class="card-header">
        <i class="bi bi-person-circle"></i>
        <h3>Welcome Back</h3>
        <p class="mb-0">Login to your account</p>
      </div>

      <div class="card-body p-4">

        <!-- Form -->
        <form action="includes/login.inc.php" method="post">

         <!-- Username -->
          <div class="mb-3">
            <label class="form-label">username</label>
            <input type="text" class="form-control" name="username" placeholder="Enter your username"/>
          </div>

          <!-- Password -->
          <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" class="form-control" name="password" placeholder="Enter your password"/>
          </div>

          <!-- Login Button -->
          <button type="submit" class="btn btn-custom w-100 py-2" name="submit">Login</button>
        </form>

        <!-- Error Handlings -->
        <?php
          if (isset($_GET["error"])) {
            if($_GET["error"] == "emptyinputlogin"){
              echo '<div class="text-danger text-center border border-danger p-2 mt-2">All fields are required</div>';
            }elseif ($_GET["error"] == "wronglogin"){
              echo '<div class="text-danger text-center border border-danger p-2 mt-2">Invalid credentials !!</div>';
            }elseif ($_GET["error"] == "stmtfailed"){
              echo '<div class="text-danger text-center border border-danger p-2 mt-2">Something went wrong !!</div>';
            }elseif ($_GET["error"] == "wrongpassword"){
              echo '<div class="text-danger text-center border border-danger p-2 mt-2">Invalid credentials !!</div>';
            }
          }
        ?>

        <!-- Don't have account -->
        <div class="footer-text">
          <p>Don't have an account? <a href="signup.php" class="text-decoration-none">Register</a></p>       
        </div>

      </div>
    </div>
  </div>

<?php
    include_once 'footer.php'
?>