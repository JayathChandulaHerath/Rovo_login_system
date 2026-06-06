<?php
    include_once 'header.php'
?>

  <!-- Welcome -->
  <section class="hero">
    <div class="container">
      <h1>Hello <?php
      if (isset($_SESSION["name"])) {
        echo $_SESSION["name"].'!';
      }else{
        echo 'user !';
      }
      ?>
      </h1>

      <!-- Slogan -->
      <p>Connect Beyond Boundaries</p>

      <!-- Login / Signup  -->
      <?php
        if (!isset($_SESSION["name"])) {
            echo '<div class="mt-4"><a href="login.php" class="btn btn-custom me-3">Login</a><a href="signup.php" class="btn btn-outline-light rounded-pill px-4 py-2">Register</a></div>';
        }
      ?>

      
    </div>
  </section>

<?php
    include_once 'footer.php'
?>
