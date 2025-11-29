<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta http-equiv="x-ua-compatible" content="ie=edge">
  <title>Inicio Farmacia</title>
  <link rel="icon" href="#" type="image/x-icon">
  <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.11.2/css/all.css">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700&display=swap">
  <link rel="stylesheet" href="css/bootstrap.min.css">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">

</head>
<body>
    <header>
        <div class="container">
            <img src="../Imagenes/banner/banner.png" class="img-fluid" alt="Banner de pagina Personal">
        </div>

        <nav class="navbar navbar-expand-lg navbar-light border-bottom border-body shadow-sm bg-white text-primary" >
            <div class="container">
                <a href="index.html" class="navbar-brand text-primary fw-bold fs-4 text-uppercase letter-spacing">
                    HCU
                </a> 

                <button class="navbar-toggler" type="button"  data-bs-toggle="offcanvas" data-bs-target="#offcanvasNavbar" aria-controls="offcanvasNavbar" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
        
      
                <div class="offcanvas offcanvas-start  fs-5 " id="offcanvasNavbar" tabindex="-1" aria-labelledby="offcanvasNavbar" style="background-color: white;  width: 300px !important;"  >

                    <div class="offcanvas-header text-primary">
                        <h5 class="offcanvas-title fs-2" id="offcanvasNavbar">M E N U</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                    </div>

                    <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                        <li class="nav-item">
                            <a href="IniFarmacia.html" class="nav-link fw-semibold px-3 active text-primary" aria-current="page">
                                Inicio
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="Inventario.html" class="nav-link fw-semibold px-3 text-primary">
                                Inventario
                            </a>    
                        </li>

                        <li class="nav-item">
                            <a href="Alertas.html" class="nav-link fw-semibold px-3 text-primary">
                                Alertas de Stock
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="Pedidos.html" class="nav-link  fw-semibold px-3 text-primary">
                                Pedidos
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="EntradasYSalidas.html" class="nav-link  fw-semibold px-3 text-primary">
                                Entradas y salidas
                            </a>
                        </li>

                    </ul>
                </div>
            </div>
        </nav>
    </header>
    
     <div class="container-fluid mt-4">
        <h2 class="mb-4"><i class="bi bi-house-door"></i> Panel de Control - Farmacia</h2>
        
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card text-white bg-success">
                    <div class="card-body">
                        <h5 class="card-title"><i class="bi bi-box-seam"></i> Stock Total</h5>
                        <h2 class="card-text">8,542</h2>
                        <small>Unidades disponibles</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-white bg-warning">
                    <div class="card-body">
                        <h5 class="card-title"><i class="bi bi-exclamation-triangle"></i> Alertas</h5>
                        <h2 class="card-text">12</h2>
                        <small>Productos con stock bajo</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-white bg-danger">
                    <div class="card-body">
                        <h5 class="card-title"><i class="bi bi-calendar-x"></i> Por Vencer</h5>
                        <h2 class="card-text">5</h2>
                        <small>Medicamentos próximos a caducar</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-white bg-info">
                    <div class="card-body">
                        <h5 class="card-title"><i class="bi bi-receipt"></i> Pedidos</h5>
                        <h2 class="card-text">7</h2>
                        <small>Pedidos pendientes</small>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h5><i class="bi bi-clock-history"></i> Actividad Reciente</h5>
                    </div>
                    <div class="card-body">
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item">
                                <strong>Entrada:</strong> Paracetamol 500mg - 200 unidades
                                <span class="badge bg-success float-end">Hoy 10:30</span>
                            </li>
                            <li class="list-group-item">
                                <strong>Salida:</strong> Ibuprofeno 400mg - 50 unidades
                                <span class="badge bg-info float-end">Hoy 09:15</span>
                            </li>
                            <li class="list-group-item">
                                <strong>Pedido:</strong> Amoxicilina 500mg
                                <span class="badge bg-warning float-end">Ayer</span>
                            </li>
                            <li class="list-group-item">
                                <strong>Entrada:</strong> Omeprazol 20mg - 100 unidades
                                <span class="badge bg-success float-end">Ayer</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-danger text-white">
                        <h5><i class="bi bi-exclamation-circle"></i> Acciones Requeridas</h5>
                    </div>
                    <div class="card-body">
                        <div class="alert alert-warning">
                            <i class="bi bi-exclamation-triangle"></i> <strong>12 productos</strong> con stock bajo
                        </div>
                        <div class="alert alert-danger">
                            <i class="bi bi-calendar-x"></i> <strong>5 medicamentos</strong> próximos a caducar
                        </div>
                        <div class="alert alert-info">
                            <i class="bi bi-receipt"></i> <strong>7 pedidos</strong> pendientes de aprobación
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <footer class="text-white py-3" style="background: linear-gradient(90deg, #59d0ff, #4d7cff);">
    <div class="container">
      <div class="row align-items-center">
        <!-- Logo -->
        <div class="col-md-2 col-12 text-center text-md-start mb-2 mb-md-0">
          <img src="./Imagenes/footer/footer logo.png" alt="mi logo" class="img-fluid" style="max-width: 80px; height: auto;">
        </div>
        
        
        <div class="col-md-10 col-12 text-center">
          
          <div class="d-flex justify-content-center gap-3 mb-2">
            <a href="https://www.facebook.com/alejandro.luna.jr.2025?locale=es_LA" class="text-white" aria-label="Facebook">
              <i class="fab fa-facebook-f fa-lg"></i>
            </a>
            <a href="https://www.instagram.com/alex.lues22?igsh=MXV6dXJ1YWVvMmtydA==" class="text-white" aria-label="Instagram">
              <i class="fab fa-instagram fa-lg"></i>
            </a>
            <a href="https://www.tiktok.com/@tu_usuario" class="text-white" aria-label="TikTok">
              <i class="fab fa-tiktok fa-lg"></i>
            </a>
            <a href="https://wa.me/tu_numero" class="text-white" aria-label="WhatsApp">
              <i class="fab fa-whatsapp fa-lg"></i>
            </a>
          </div>
  
          <div>
            <small>&copy;Todos los derechos reservados a Familia Hestia futuro programador fullstack</small>
          </div>
        </div>
      </div>
    </div>
  </footer>

    <script src="js/jquery.min.js"></script>
    <script src="js/popper.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
</body>
</html>