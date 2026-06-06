<?php
  session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Rovo</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"/>

  <!-- Bootstrap Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"/>

  <!-- Link Fontawesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

  <style>

        * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        }

        body {
        font-family: Arial, sans-serif;
        background: #f8f9fa;
        color: #333;
        }

        .navbar {
        box-shadow: 0 2px 10px rgba(0,0,0,0.15);
        padding: 12px 20px;
        }

        .navbar-brand {
        font-size: 24px;
        font-weight: bold;
        }

        .nav-link {
        transition: 0.3s;
        }

        .nav-link:hover {
        color: #0d6efd !important;
        }

        /* -------- Buttons --------- */

        .btn-custom {
        background: #0d6efd;
        color: white;
        border-radius: 30px;
        padding: 10px 25px;
        border: none;
        transition: 0.3s;
        }

        .btn-custom:hover {
        background: #084298;
        color: white;
        transform: scale(1.05);
        }

        .hero {
        height: 100vh;
        background:
            linear-gradient(rgba(0,0,0,0.5),
            rgba(0,0,0,0.5)),
            url('media/home.png');

        background-size: cover;
        background-position: center;

        display: flex;
        align-items: center;
        justify-content: center;

        text-align: center;
        color: white;
        }

        .hero h1 {
        font-size: 60px;
        font-weight: bold;
        }

        .hero p {
        font-size: 20px;
        margin-top: 15px;
        }

        /* -------- Login Page --------- */

        .login-container {
        min-height: 100vh;

        display: flex;
        justify-content: center;
        align-items: center;

        background:
            linear-gradient(135deg, #4e73df, #1cc88a);
        }

        .login-card {
        width: 100%;
        max-width: 420px;

        border: none;
        border-radius: 20px;
        overflow: hidden;

        box-shadow: 0 10px 25px rgba(0,0,0,0.2);

        animation: fadeIn 1s ease;
        }

        .card-header {
        background: #0d6efd;
        color: white;
        text-align: center;
        padding: 25px;
        }

        .card-header i {
        font-size: 50px;
        margin-bottom: 10px;
        }

        .form-control {
        border-radius: 12px;
        padding: 10px;
        }

        .form-control:focus {
        box-shadow: none;
        border-color: #0d6efd;
        }

        section {
        padding: 80px 0;
        }

        /* -------- Footer --------- */
        footer {
        background: #212529;
        color: white;
        text-align: center;
        padding: 20px;
        }

        /* -------- Animations --------- */

        @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(20px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
        }

        @media (max-width: 768px) {

        .hero h1 {
            font-size: 40px;
        }

        .hero p {
            font-size: 16px;
        }

        .navbar-brand {
            font-size: 20px;
        }

        .login-card {
            margin: 20px;
        }
        }
  </style>
</head>
<body>

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top px-4">
    <a class="navbar-brand fw-bold" href="index.php">
      <i class="fa-thin fa-people-arrows"></i>Rovo
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"><span class="navbar-toggler-icon"></span></button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">

        <!-- <li class="nav-item">
          <a class="nav-link active" href="index.php">Home</a>
        </li> -->

        <!-- Login / Logout -->
        <li class="nav-item ms-2">
          <?php
              if (isset($_SESSION["name"])) {
                echo '<a class="btn btn-primary rounded-pill px-4" href="#">'.$_SESSION["name"].'</a>';
                echo '<a class="btn btn-danger rounded-pill px-4 m-2" href="includes/logout.inc.php">Logout</a>';
              }else{
                echo '<a class="btn btn-primary rounded-pill px-4" href="login.php">Login</a>';
              }
          ?>
        </li>

      </ul>
    </div>
  </nav>