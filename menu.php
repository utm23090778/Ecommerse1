<link rel="stylesheet" href="styles/menu.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

<nav class="navbar navbar-expand-md navbar-light fixed-top" style="z-index:99;">
  <div class="container-fluid containernav" style="margin: 0px 45px;">
    
    <!-- Logo versión Escritorio -->
    <a class="navbar-brand" href="tienda-en-linea.php">
      <div class="row justify-content-center align-items-center">
        <img src="logo.svg" 
             class="h-8 logomenu" 
             style="max-height: 50px; width: auto; object-fit: contain;" 
             alt="Moto Performance Logo">
      </div>
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasNavbar" aria-controls="offcanvasNavbar">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="offcanvas offcanvas-start" tabindex="-1" id="offcanvasNavbar" aria-labelledby="offcanvasNavbarLabel">
      <div class="offcanvas-header">
        <img src="logo.svg" 
             class="offcanvas-title" 
             style="max-width: 150px; height: auto;" 
             alt="Moto Performance Logo">
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
      </div>

      <div class="offcanvas-body">
        <div class="navbar-nav ms-auto menucanvass">
          <a class="nav-item nav-link" href="login.php">Intranet</a>
          <a class="nav-item nav-link" href="tienda-en-linea.php">Refacciones & Tienda</a>
          <a class="nav-item nav-link" href="carrito-de-compras.php"><i class="fas fa-shopping-cart"></i></a>
        </div>
      </div>
    </div>

  </div>
</nav>

<script src="script/menu.js"></script>