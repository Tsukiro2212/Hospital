<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta http-equiv="x-ua-compatible" content="ie=edge">
  <title>Inicio Finanzas</title>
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
                            <a href="IniFinanzas.html" class="nav-link fw-semibold px-3 active text-primary" aria-current="page">
                                Inicio
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="Compras.html" class="nav-link fw-semibold px-3 text-primary">
                                Compras
                            </a>    
                        </li>

                        <li class="nav-item">
                            <a href="Tramitacion.html" class="nav-link fw-semibold px-3 text-primary">
                                Tramitacion de Pago
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="Metodos.html" class="nav-link  fw-semibold px-3 text-primary">
                                Metodos
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="Reportes.html" class="nav-link  fw-semibold px-3 text-primary">
                                Reportes Finanzas
                            </a>
                        </li>

                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <div class="row mb-4">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header bg-info text-white">
                        <h5><i class="bi bi-clock-history"></i> Transacciones Recientes</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover table-striped">
                                <thead class="table-dark">
                                    <tr>
                                        <th>Hora</th>
                                        <th>Paciente</th>
                                        <th>Servicio</th>
                                        <th>Método de Pago</th>
                                        <th>Monto</th>
                                        <th>Estado</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>11:45</td>
                                        <td>Juan Pérez Rodríguez</td>
                                        <td>Consulta General</td>
                                        <td><span class="badge bg-success">Efectivo</span></td>
                                        <td>$450.00</td>
                                        <td><span class="badge bg-success">Pagado</span></td>
                                    </tr>
                                    <tr>
                                        <td>11:30</td>
                                        <td>María González Martínez</td>
                                        <td>Estudios de Laboratorio</td>
                                        <td><span class="badge bg-primary">Tarjeta</span></td>
                                        <td>$1,200.00</td>
                                        <td><span class="badge bg-success">Pagado</span></td>
                                    </tr>
                                    <tr>
                                        <td>11:15</td>
                                        <td>Roberto Sánchez López</td>
                                        <td>Hospitalización - 3 días</td>
                                        <td><span class="badge bg-info">Seguro</span></td>
                                        <td>$8,500.00</td>
                                        <td><span class="badge bg-warning">Pendiente</span></td>
                                    </tr>
                                    <tr>
                                        <td>10:50</td>
                                        <td>Ana Hernández Flores</td>
                                        <td>Urgencias - Sutura</td>
                                        <td><span class="badge bg-success">Efectivo</span></td>
                                        <td>$850.00</td>
                                        <td><span class="badge bg-success">Pagado</span></td>
                                    </tr>
                                    <tr>
                                        <td>10:20</td>
                                        <td>Luis Ramírez Castro</td>
                                        <td>Consulta Especializada</td>
                                        <td><span class="badge bg-primary">Tarjeta</span></td>
                                        <td>$950.00</td>
                                        <td><span class="badge bg-success">Pagado</span></td>
                                    </tr>
                                    <tr>
                                        <td>09:45</td>
                                        <td>Carmen Torres Morales</td>
                                        <td>Estudios - Radiografía</td>
                                        <td><span class="badge bg-info">Seguro</span></td>
                                        <td>$680.00</td>
                                        <td><span class="badge bg-success">Pagado</span></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-4">
                <div class="card border-warning">
                    <div class="card-header bg-warning text-dark">
                        <h5><i class="bi bi-exclamation-circle"></i> Facturas Pendientes</h5>
                    </div>
                    <div class="card-body">
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item d-flex justify-content-between">
                                <span>FAC-0245</span>
                                <span class="text-danger">$2,450.00</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between">
                                <span>FAC-0238</span>
                                <span class="text-danger">$3,800.00</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between">
                                <span>FAC-0231</span>
                                <span class="text-danger">$1,250.00</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between">
                                <span>FAC-0227</span>
                                <span class="text-danger">$5,670.00</span>
                            </li>
                        </ul>
                        <div class="mt-3 text-center">
                            <strong>Total Pendiente: $18,920.00</strong>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-success">
                    <div class="card-header bg-success text-white">
                        <h5><i class="bi bi-cart-check"></i> Compras del Día</h5>
                    </div>
                    <div class="card-body">
                        <p class="mb-2"><strong>Órdenes Recibidas:</strong> 8</p>
                        <p class="mb-2"><strong>Órdenes Procesadas:</strong> 5</p>
                        <p class="mb-2"><strong>Órdenes Pendientes:</strong> 3</p>
                        <hr>
                        <p class="mb-2"><strong>Total en Compras:</strong> $12,340.00</p>
                        <p class="mb-0"><strong>Proveedores:</strong> 4</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-primary">
                    <div class="card-header bg-primary text-white">
                        <h5><i class="bi bi-calendar-week"></i> Resumen Semanal</h5>
                    </div>
                    <div class="card-body">
                        <p class="mb-2"><strong>Ingresos Totales:</strong> $287,560.00</p>
                        <p class="mb-2"><strong>Egresos:</strong> $45,230.00</p>
                        <p class="mb-2"><strong>Facturas Emitidas:</strong> 847</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <br><br>
    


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