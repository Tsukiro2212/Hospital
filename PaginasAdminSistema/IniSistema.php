<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta http-equiv="x-ua-compatible" content="ie=edge">
  <title>Inicio Admin</title>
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
                            <a href="IniSistema.html" class="nav-link fw-semibold px-3 active text-primary" aria-current="page">
                                Inicio
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="Medicos.html" class="nav-link fw-semibold px-3 text-primary">
                                Gestion de Medicos
                            </a>    
                        </li>

                        <li class="nav-item">
                            <a href="Enfermeros.html" class="nav-link fw-semibold px-3 text-primary">
                                Gestion de Enfermeros
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="Pacientes.html" class="nav-link  fw-semibold px-3 text-primary">
                                Gestion de Pacientes
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="UsuariosRoles.html" class="nav-link  fw-semibold px-3 text-primary">
                                Usuarios y Roles
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="Reportes.html" class="nav-link  fw-semibold px-3 text-primary">
                                Reportes del Sistema
                            </a>
                        </li>

                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <div class="container-fluid mt-4">
        <h2 class="mb-4"><i class="bi bi-speedometer2"></i> Panel de Control - Administrador</h2>
        
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card text-white bg-primary">
                    <div class="card-body">
                        <h5 class="card-title"><i class="bi bi-heart-pulse"></i> Médicos</h5>
                        <h2 class="card-text">48</h2>
                        <small>Personal médico activo</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-white bg-info">
                    <div class="card-body">
                        <h5 class="card-title"><i class="bi bi-bandaid"></i> Enfermeros</h5>
                        <h2 class="card-text">120</h2>
                        <small>Personal de enfermería</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-white bg-success">
                    <div class="card-body">
                        <h5 class="card-title"><i class="bi bi-person"></i> Pacientes</h5>
                        <h2 class="card-text">1,847</h2>
                        <small>Pacientes registrados</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-white bg-warning">
                    <div class="card-body">
                        <h5 class="card-title"><i class="bi bi-people"></i> Usuarios</h5>
                        <h2 class="card-text">245</h2>
                        <small>Usuarios del sistema</small>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mb-4">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h5><i class="bi bi-activity"></i> Actividad Reciente del Sistema</h5>
                    </div>
                    <div class="card-body">
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item">
                                <i class="bi bi-person-plus text-success"></i> <strong>Nuevo médico:</strong> Dr. Juan Pérez - Cardiología
                                <span class="badge bg-success float-end">Hoy 11:30</span>
                            </li>
                            <li class="list-group-item">
                                <i class="bi bi-person-check text-info"></i> <strong>Actualización:</strong> Enf. María López - Turno modificado
                                <span class="badge bg-info float-end">Hoy 10:15</span>
                            </li>
                            <li class="list-group-item">
                                <i class="bi bi-person-add text-success"></i> <strong>Nuevo paciente:</strong> Carlos Ramírez Gómez
                                <span class="badge bg-success float-end">Hoy 09:45</span>
                            </li>
                            <li class="list-group-item">
                                <i class="bi bi-shield-check text-warning"></i> <strong>Permisos actualizados:</strong> Usuario admin_enfermeria
                                <span class="badge bg-warning float-end">Ayer 16:20</span>
                            </li>
                            <li class="list-group-item">
                                <i class="bi bi-person-dash text-danger"></i> <strong>Baja médico:</strong> Dr. Roberto Sánchez - Jubilación
                                <span class="badge bg-danger float-end">Ayer 14:00</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-info text-white">
                        <h5><i class="bi bi-clock-history"></i> Estado del Personal por Turno</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <h6>Turno Matutino (6:00 - 14:00)</h6>
                            <div class="progress mb-2">
                                <div class="progress-bar bg-success" style="width: 85%">85% Ocupado</div>
                            </div>
                            <small class="text-muted">42 médicos / 58 enfermeros activos</small>
                        </div>
                        <div class="mb-3">
                            <h6>Turno Vespertino (14:00 - 22:00)</h6>
                            <div class="progress mb-2">
                                <div class="progress-bar bg-warning" style="width: 70%">70% Ocupado</div>
                            </div>
                            <small class="text-muted">35 médicos / 45 enfermeros activos</small>
                        </div>
                        <div class="mb-3">
                            <h6>Turno Nocturno (22:00 - 6:00)</h6>
                            <div class="progress mb-2">
                                <div class="progress-bar bg-info" style="width: 60%">60% Ocupado</div>
                            </div>
                            <small class="text-muted">28 médicos / 35 enfermeros activos</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row ">
            <div class="col-md-4 mx-auto">
                <div class="card border-primary ">
                    <div class="card-header bg-primary text-white">
                        <h5><i class="bi bi-hospital"></i> Ocupación del Hospital</h5>
                    </div>
                    <div class="card-body">
                        <h3 class="text-center">78%</h3>
                        <div class="progress mb-3">
                            <div class="progress-bar bg-primary" style="width: 78%"></div>
                        </div>
                        <p class="mb-1"><strong>Camas ocupadas:</strong> 156 de 720</p>
                        <p class="mb-0"><strong>Disponibles:</strong> 564 camas</p>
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