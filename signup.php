<?php
    include_once 'header.php'
?>


<!-- Signup Section -->
  <div class="container login-container">
    <div class="card login-card mt-5 col-12">
      
      <div class="card-header">
        <i class="bi bi-person-circle"></i>
        <h3>Welcome to Rovo</h3>
        <p class="mb-0">Sign Up</p>
      </div>

      <div class="card-body p-4">

        <form action="includes/signup.inc.php" method="post">
        
        <!-- Firstname / Lastname -->
        <div class="mb-3 row">
            <div class="col-6">
                <label class="form-label">Firstname</label>
                <input type="text" class="form-control" name="firstname" placeholder="Enter your firstname"/>
            </div>

            <div class="col-6">
                <label class="form-label">Lastname</label>
                <input type="text" class="form-control" name="lastname" placeholder="Enter your lastname"/>
            </div>  
        </div>

        <!-- Email / Username -->
        <div class="mb-3 row">
            <div class="col-6">
                <label class="form-label">Email Address</label>
                <input type="email" class="form-control" name="email" placeholder="Enter your email"/>
            </div>

            <div class="col-6">
                <label class="form-label">Username</label>
                <input type="text" class="form-control" name="username" placeholder="Enter username"/>
            </div>  
        </div>

        <!-- Password / Re-enter Password -->
        <div class="mb-3 row">
            <div class="col-6">
                <label class="form-label">Password</label>
                <input type="password" class="form-control" name="password" placeholder="Enter your password"/>
            </div>

            <div class="col-6">
                <label class="form-label">Re-Enter Password</label>
                <input type="password" class="form-control" name="reenterpassword" placeholder="Re-Enter your password"/>
            </div>  
        </div>

        <!-- Register Button -->
        <button type="submit" class="btn btn-custom w-100 py-2" name="submit">Register</button>
        </form>
        
        <!-- Error Handling Signup -->
        <?php
          if (isset($_GET["error"])) {
            if($_GET["error"] == "emptyinput"){
              echo '<div class="text-danger text-center border border-danger p-2 mt-2">All fields are required</div>';
            }elseif ($_GET["error"] == "invalidusername"){
              echo '<div class="text-danger text-center border border-danger p-2 mt-2">Invalid username !!</div>';
            }elseif ($_GET["error"] == "invalidemail"){
              echo '<div class="text-danger text-center border border-danger p-2 mt-2">Invalid email !!</div>';
            }elseif ($_GET["error"] == "passwordsdontmatch"){
              echo '<div class="text-danger text-center border border-danger p-2 mt-2">Passwords not matching !!</div>';
            }elseif ($_GET["error"] == "usernameexists"){
              echo '<div class="text-danger text-center border border-danger p-2 mt-2">Username already exists !!</div>';
            }elseif ($_GET["error"] == "stmtfailed"){
              echo '<div class="text-danger text-center border border-danger p-2 mt-2">Something went wrong !!</div>';
            }elseif ($_GET["error"] == "passwordsdontmatch"){
              echo '<div class="text-danger text-center border border-danger p-2 mt-2">Passwords not matching !!</div>';
            }elseif ($_GET["error"] == "emailexists"){
              echo '<div class="text-danger text-center border border-danger p-2 mt-2">Email has already been taken !!</div>';
            }
          }
        ?>

        <div class="footer-text">
          <p>Already have an account?<a href="login.php" class="text-decoration-none">Sign in</a></p>
        </div>

      </div>
    </div>
  </div>

<?php
    include_once 'footer.php'
?>