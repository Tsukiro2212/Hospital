<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta http-equiv="x-ua-compatible" content="ie=edge">
  <title>Inicio Administracion</title>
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
        
      
                <div class="offcanvas offcanvas-start  fs-5 " id="offcanvasNavbar" tabindex="-1" aria-labelledby="offcanvasNavbar" style="background-color: #ff8c00;  width: 300px !important;"  >

                    <div class="offcanvas-header text-white">
                        <h5 class="offcanvas-title fs-2" id="offcanvasNavbar">M E N U</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                    </div>

                    <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                        <li class="nav-item">
                            <a href="IniAdministracion.html" class="nav-link fw-semibold px-3 active text-primary" aria-current="page">
                                Inicio
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="Informe.html" class="nav-link fw-semibold px-3 text-primary">
                                   Informe de Gastos
                            </a>    
                        </li>

                        <li class="nav-item">
                            <a href="InformeIngresos.html" class="nav-link fw-semibold px-3 text-primary">
                               Informe de Ingresos
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="GestdeFacturas.html" class="nav-link  fw-semibold px-3 text-primary">
                                Gestión de Facturas
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="Auditoria.html" class="nav-link  fw-semibold px-3 text-primary">
                                Auditorías
                            </a>
                        </li>

                     
                    </ul>
                </div>
            </div>
        </nav>
    </header>
 
    <!-- CONTENIDO PRINCIPAL -->
    <main class="container my-5">
        <!-- Título del Panel -->
        <div class="row mb-4">
            <div class="col-12">
                <h1 class="text-primary fw-bold">
                    <i class="fas fa-home me-2"></i>Panel de Control
                </h1>
                <p class="text-muted">Resumen de ingresos y egresos del sistema</p>
            </div>
        </div>

        <!-- Tarjetas de Resumen -->
        <div class="row g-4 mb-5">
            <!-- Tarjeta Ingresos -->
            <div class="col-md-6 col-lg-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body text-center p-4" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                        <i class="fas fa-arrow-up fa-3x text-white mb-3"></i>
                        <h5 class="card-title text-white fw-bold">Total Ingresos</h5>
                        <h2 class="text-white fw-bold mb-0">$125,450.00</h2>
                        <p class="text-white-50 mb-0 mt-2">
                            <i class="fas fa-arrow-up me-1"></i>+12.5% vs mes anterior
                        </p>
                    </div>
                </div>
            </div>

            <!-- Tarjeta Egresos -->
            <div class="col-md-6 col-lg-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body text-center p-4" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                        <i class="fas fa-arrow-down fa-3x text-white mb-3"></i>
                        <h5 class="card-title text-white fw-bold">Total Egresos</h5>
                        <h2 class="text-white fw-bold mb-0">$87,320.00</h2>
                        <p class="text-white-50 mb-0 mt-2">
                            <i class="fas fa-arrow-down me-1"></i>-5.3% vs mes anterior
                        </p>
                    </div>
                </div>
            </div>

            <!-- Tarjeta Balance -->
            <div class="col-md-12 col-lg-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body text-center p-4" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
                        <i class="fas fa-balance-scale fa-3x text-white mb-3"></i>
                        <h5 class="card-title text-white fw-bold">Balance Neto</h5>
                        <h2 class="text-white fw-bold mb-0">$38,130.00</h2>
                        <p class="text-white-50 mb-0 mt-2">
                            <i class="fas fa-check-circle me-1"></i>Positivo
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Detalles de Movimientos -->
        <div class="row g-4">
            <!-- Últimos Ingresos -->
            <div class="col-lg-6">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0">
                            <i class="fas fa-plus-circle me-2"></i>Últimos Ingresos
                        </h5>
                    </div>
                    <div class="card-body">
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <strong>Compra de alimentos</strong>
                                    <br>
                                    <small class="text-muted">08 Nov 2025</small>
                                </div>
                                <span class="badge bg-success rounded-pill fs-6">$15,200.00</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <strong>Servicios de menú</strong>
                                    <br>
                                    <small class="text-muted">07 Nov 2025</small>
                                </div>
                                <span class="badge bg-success rounded-pill fs-6">$28,500.00</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <strong>Dietas especiales</strong>
                                    <br>
                                    <small class="text-muted">06 Nov 2025</small>
                                </div>
                                <span class="badge bg-success rounded-pill fs-6">$12,750.00</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <strong>Presupuesto mensual</strong>
                                    <br>
                                    <small class="text-muted">01 Nov 2025</small>
                                </div>
                                <span class="badge bg-success rounded-pill fs-6">$69,000.00</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Últimos Egresos -->
            <div class="col-lg-6">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-danger text-white">
                        <h5 class="mb-0">
                            <i class="fas fa-minus-circle me-2"></i>Últimos Egresos
                        </h5>
                    </div>
                    <div class="card-body">
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <strong>Compra de insumos</strong>
                                    <br>
                                    <small class="text-muted">08 Nov 2025</small>
                                </div>
                                <span class="badge bg-danger rounded-pill fs-6">$22,450.00</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <strong>Pago a proveedores</strong>
                                    <br>
                                    <small class="text-muted">07 Nov 2025</small>
                                </div>
                                <span class="badge bg-danger rounded-pill fs-6">$35,200.00</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <strong>Mantenimiento cocina</strong>
                                    <br>
                                    <small class="text-muted">05 Nov 2025</small>
                                </div>
                                <span class="badge bg-danger rounded-pill fs-6">$8,670.00</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <strong>Nómina personal</strong>
                                    <br>
                                    <small class="text-muted">01 Nov 2025</small>
                                </div>
                                <span class="badge bg-danger rounded-pill fs-6">$21,000.00</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Estadísticas Adicionales -->
        <div class="row g-4 mt-3">
            <div class="col-md-3 col-sm-6">
                <div class="card border-0 shadow-sm text-center p-3">
                    <i class="fas fa-utensils fa-2x text-primary mb-2"></i>
                    <h6 class="text-muted mb-1">Menús Servidos</h6>
                    <h4 class="fw-bold mb-0">1,245</h4>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="card border-0 shadow-sm text-center p-3">
                    <i class="fas fa-users fa-2x text-success mb-2"></i>
                    <h6 class="text-muted mb-1">Pacientes Activos</h6>
                    <h4 class="fw-bold mb-0">342</h4>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="card border-0 shadow-sm text-center p-3">
                    <i class="fas fa-box fa-2x text-warning mb-2"></i>
                    <h6 class="text-muted mb-1">Productos en Stock</h6>
                    <h4 class="fw-bold mb-0">856</h4>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="card border-0 shadow-sm text-center p-3">
                    <i class="fas fa-chart-line fa-2x text-info mb-2"></i>
                    <h6 class="text-muted mb-1">Eficiencia</h6>
                    <h4 class="fw-bold mb-0">94%</h4>
                </div>
            </div>
        </div>
    </main>

    <footer class="text-white py-3" style="background: linear-gradient(90deg, #59d0ff, #4d7cff);">
        <div class="container">
          <div class="row align-items-center">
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

    
  <!-- jQuery -->
  <script type="text/javascript" src="js/jquery.min.js"></script>
  <!-- Bootstrap tooltips -->
  <script type="text/javascript" src="js/popper.min.js"></script>
  <!-- Bootstrap core JavaScript -->
  <script type="text/javascript" src="js/bootstrap.min.js"></script>
  <!--core JavaScript -->
  <script type="text/javascript" src="js/mdb.min.js"></script>
  <script type="text/javascript"></script>
</body>
</html>