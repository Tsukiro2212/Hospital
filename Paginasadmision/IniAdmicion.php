<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta http-equiv="x-ua-compatible" content="ie=edge">
  <title>Inicio Admisión</title>
  <link rel="icon" href="#" type="image/x-icon">
  <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.11.2/css/all.css">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700&display=swap">
  <link rel="stylesheet" href="css/bootstrap.min.css">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
  <style>
    .stat-card {
      transition: all 0.3s ease;
      border-left: 5px solid;
    }
    .stat-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
    }
    .stat-card.admitidos { border-left-color: #0d6efd; }
    .stat-card.alta { border-left-color: #198754; }
    .stat-card.espera { border-left-color: #ffc107; }
  </style>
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
                            <a href="IniAdmicion.html" class="nav-link fw-semibold px-3 active text-primary" aria-current="page">
                                Inicio
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="RegistrarPaciente.html" class="nav-link fw-semibold px-3 text-primary">
                                Registrar paciente
                            </a>    
                        </li>

                        <li class="nav-item">
                            <a href="EntradasYSalidas.html" class="nav-link fw-semibold px-3 text-primary">
                                Entradas y salidas
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="AsignarArea.html" class="nav-link  fw-semibold px-3 text-primary">
                                Asignar area
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="BuscarPaciente.html" class="nav-link  fw-semibold px-3 text-primary">
                                Buscar paciente
                            </a>
                        </li>

                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <section class="py-5 bg-light">
        <div class="container">
            <h1 class="text-center text-primary fw-bold mb-5">Admisión Hospitalaria</h1>
            
            <!-- Tarjetas de resumen -->
            <div class="row g-4 mb-5">
                <div class="col-md-4">
                    <div class="card stat-card admitidos">
                        <div class="card-body text-center">
                            <i class="fas fa-procedures fa-3x text-primary mb-3"></i>
                            <h3 class="fw-bold">28</h3>
                            <p class="text-muted mb-0">Pacientes Admitidos</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card stat-card alta">
                        <div class="card-body text-center">
                            <i class="fas fa-user-check fa-3x text-success mb-3"></i>
                            <h3 class="fw-bold">15</h3>
                            <p class="text-muted mb-0">Pacientes Dados de Alta Hoy</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card stat-card espera">
                        <div class="card-body text-center">
                            <i class="fas fa-clock fa-3x text-warning mb-3"></i>
                            <h3 class="fw-bold">7</h3>
                            <p class="text-muted mb-0">Pacientes en Espera de Asignación</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tabla de pacientes admitidos hoy -->
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0"><i class="fas fa-users me-2"></i>Pacientes Admitidos Hoy</h4>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-primary">
                                <tr>
                                    <th>#</th>
                                    <th>Nombre Completo</th>
                                    <th>Número de Seguro</th>
                                    <th>Área</th>
                                    <th>Hora de Entrada</th>
                                    <th>Estado</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>1</td>
                                    <td>Alejandro Luna Espejel</td>
                                    <td>223107252</td>
                                    <td>MED</td>
                                    <td>08:30 AM</td>
                                    <td>Asignado</td>
                                </tr>
                                <tr>
                                    <td>2</td>
                                    <td>Carlos Mendoza García</td>
                                    <td>223107254</td>
                                    <td>CIR</td>
                                    <td>09:15 AM</td>
                                    <td>Asignado</td>
                                </tr>
                                <tr>
                                    <td>3</td>
                                    <td>José Ramírez Castillo</td>
                                    <td>223107256</td>
                                    <td>UCI</td>
                                    <td>10:00 AM</td>
                                    <td>Asignado</td>
                                </tr>
                                <tr>
                                    <td>4</td>
                                    <td>Ana Patricia Vega Ruiz</td>
                                    <td>223107257</td>
                                    <td>OBSCORTA</td>
                                    <td>11:20 AM</td>
                                    <td>En Espera</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>

    
    <section class="py-5" style="background: linear-gradient(135deg, #00c3ff, #0400ff);">
        <div class="container">
            <h2 class="text-center text-white fw-bold mb-5">Distribución de Pacientes por Área</h2>
            <div class="row g-4">
                <div class="col-6 col-md-4 col-lg-3">
                    <div class="card text-center">
                        <div class="card-body">
                            <h3 class="text-primary fw-bold">5</h3>
                            <p class="mb-0">MED - Medicina Interna</p>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-4 col-lg-3">
                    <div class="card text-center">
                        <div class="card-body">
                            <h3 class="text-primary fw-bold">3</h3>
                            <p class="mb-0">CIR - Cirugía General</p>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-4 col-lg-3">
                    <div class="card text-center">
                        <div class="card-body">
                            <h3 class="text-primary fw-bold">4</h3>
                            <p class="mb-0">PED - Pediatría</p>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-4 col-lg-3">
                    <div class="card text-center">
                        <div class="card-body">
                            <h3 class="text-primary fw-bold">2</h3>
                            <p class="mb-0">OBS - Obstetricia</p>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-4 col-lg-3">
                    <div class="card text-center">
                        <div class="card-body">
                            <h3 class="text-danger fw-bold">6</h3>
                            <p class="mb-0">UCI - Cuidados Intensivos</p>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-4 col-lg-3">
                    <div class="card text-center">
                        <div class="card-body">
                            <h3 class="text-primary fw-bold">3</h3>
                            <p class="mb-0">NEON - Neonatología</p>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-4 col-lg-3">
                    <div class="card text-center">
                        <div class="card-body">
                            <h3 class="text-primary fw-bold">2</h3>
                            <p class="mb-0">TRAU - Traumatología</p>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-4 col-lg-3">
                    <div class="card text-center">
                        <div class="card-body">
                            <h3 class="text-primary fw-bold">3</h3>
                            <p class="mb-0">OBSCORTA - Observación</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <br><br><br>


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