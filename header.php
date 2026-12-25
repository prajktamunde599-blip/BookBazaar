<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
  <title>BookBazaar | A World of Books</title>

  <!-- Fonts and CSS -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
  
  <link rel="stylesheet" href="CSS/style.css">

  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/bxslider/4.2.12/jquery.bxslider.css">

  <style>
    .btn-maroon {
      background-color: #800000;
      color: white;
      border: none;
    }
    .btn-maroon:hover {
      background-color: #660000;
    }
  </style>


  <!-- Move bxSlider JS here instead of inside <head> -->
<script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/bxslider/4.2.12/jquery.bxslider.min.js"></script>

<script>
  $(document).ready(function(){
    $('.slider').bxSlider({ 
      auto: true, 
      mode: 'fade', 
      controls: false, 
      pager: true, 
      touchEnabled: false, 
      speed: 1000 
    });
  });
</script>
</head>
<body style="background-color:white;">

  <!-- Sticky Navigation Bar -->
  <header>
  <nav class="navbar navbar-expand-lg navbar-light shadow-sm fixed-top" >
    <div class="container">
      <a class="navbar-brand d-flex align-items-center" href="#">
        <img src="IMG/logo.jpg" alt="BookBazaar Logo" class="logo-img" />
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
        <ul class="navbar-nav">
          <li class="nav-item"><a class="nav-link active" href="index.php">Home</a></li>
          <li class="nav-item"><a class="nav-link active" href="all-books.php">Products</a></li>
          <li class="nav-item"><a class="nav-link active" href="about.php">About Us</a></li>
          <li class="nav-item"><a class="nav-link active" href="contact.php">Contact Us</a></li>
          <li> 
           <a class="nav-link" href="cart.php"> <i class="fa fa-shopping-cart" aria-hidden="true"></i>
<span id='cart-item'> </span></a>
          </li>
          <li><a class="nav-link" href="hms/registration.php"><button style="border: 0.5%; border: radius 1px; background-color:beige">Register/Login</button></a></li>
        </ul>
      </div>
    </div>
  </nav>
</header>