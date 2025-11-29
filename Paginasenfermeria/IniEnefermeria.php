<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta http-equiv="x-ua-compatible" content="ie=edge">
  <title>Inicio Enfermería</title>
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
                            <a href="IniEnefermeria.html" class="nav-link fw-semibold px-3 active text-primary" aria-current="page">
                                Inicio
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="Pacientes.html" class="nav-link fw-semibold px-3 text-primary">
                                Pacientes
                            </a>    
                        </li>

                        <li class="nav-item">
                            <a href="Signos.html" class="nav-link  fw-semibold px-3 text-primary">
                                Signos Vitales
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="Registro.html" class="nav-link  fw-semibold px-3 text-primary">
                                Registro Clinico
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="Material.html" class="nav-link  fw-semibold px-3 text-primary">
                                Material Medico
                            </a>
                        </li>

                    </ul>
                </div>
            </div>
        </nav>
    </header>

     <div class="container-fluid mt-4">
        <h2 class="mb-4"><i class="bi bi-speedometer2"></i> Panel de Control - Enfermería</h2>
        
        <div class="row mb-4">
            <div class="col-md-12">
                <div class="alert alert-info">
                    <i class="bi bi-person-badge"></i> <strong>Turno Actual:</strong> Matutino (6:00 - 14:00) | <strong>Enfermero(a):</strong> Gabriela Morales Díaz
                </div>
            </div>
        </div>

        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card text-white bg-primary">
                    <div class="card-body">
                        <h5 class="card-title"><i class="bi bi-people"></i> Pacientes Activos</h5>
                        <h2 class="card-text">156</h2>
                        <small>Pacientes hospitalizados</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-white bg-success">
                    <div class="card-body">
                        <h5 class="card-title"><i class="bi bi-person-check"></i> Estables</h5>
                        <h2 class="card-text">128</h2>
                        <small>Estado estable</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-white bg-warning">
                    <div class="card-body">
                        <h5 class="card-title"><i class="bi bi-exclamation-triangle"></i> En Observación</h5>
                        <h2 class="card-text">23</h2>
                        <small>Requieren monitoreo</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-white bg-danger">
                    <div class="card-body">
                        <h5 class="card-title"><i class="bi bi-heart-pulse"></i> Estado Crítico</h5>
                        <h2 class="card-text">5</h2>
                        <small>Atención prioritaria</small>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mb-4">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-info text-white">
                        <h5><i class="bi bi-hospital"></i> Pacientes por Área</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Área</th>
                                        <th>Pacientes</th>
                                        <th>Capacidad</th>
                                        <th>Estado</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td><i class="bi bi-activity text-danger"></i> Urgencias</td>
                                        <td><strong>18</strong></td>
                                        <td>20</td>
                                        <td><span class="badge bg-success">Normal</span></td>
                                    </tr>
                                    <tr>
                                        <td><i class="bi bi-person-hearts text-primary"></i> Pediatría</td>
                                        <td><strong>24</strong></td>
                                        <td>30</td>
                                        <td><span class="badge bg-success">Normal</span></td>
                                    </tr>
                                    <tr>
                                        <td><i class="bi bi-heart text-info"></i> UCI</td>
                                        <td><strong>12</strong></td>
                                        <td>15</td>
                                        <td><span class="badge bg-success">Normal</span></td>
                                    </tr>
                                    <tr>
                                        <td><i class="bi bi-bandaid text-success"></i> Cirugía</td>
                                        <td><strong>28</strong></td>
                                        <td>30</td>
                                        <td><span class="badge bg-warning">Casi Lleno</span></td>
                                    </tr>
                                    <tr>
                                        <td><i class="bi bi-hospital-bed text-secondary"></i> Medicina Interna</td>
                                        <td><strong>42</strong></td>
                                        <td>50</td>
                                        <td><span class="badge bg-success">Normal</span></td>
                                    </tr>
                                    <tr>
                                        <td><i class="bi bi-gender-female text-warning"></i> Maternidad</td>
                                        <td><strong>32</strong></td>
                                        <td>35</td>
                                        <td><span class="badge bg-warning">Casi Lleno</span></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h5><i class="bi bi-clock"></i> Personal de Enfermería por Turno</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <h6>Turno Matutino (6:00 - 14:00)</h6>
                            <div class="progress mb-2">
                                <div class="progress-bar bg-success" style="width: 95%">95% Ocupado</div>
                            </div>
                            <small class="text-muted">58 enfermeros activos de 61</small>
                        </div>
                        <div class="mb-3">
                            <h6>Turno Vespertino (14:00 - 22:00)</h6>
                            <div class="progress mb-2">
                                <div class="progress-bar bg-info" style="width: 85%">85% Ocupado</div>
                            </div>
                            <small class="text-muted">45 enfermeros programados</small>
                        </div>
                        <div class="mb-3">
                            <h6>Turno Nocturno (22:00 - 6:00)</h6>
                            <div class="progress mb-2">
                                <div class="progress-bar bg-warning" style="width: 80%">80% Ocupado</div>
                            </div>
                            <small class="text-muted">35 enfermeros programados</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mb-4">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header bg-warning text-dark">
                        <h5><i class="bi bi-exclamation-circle"></i> Alertas y Notificaciones</h5>
                    </div>
                    <div class="card-body">
                        <div class="alert alert-danger">
                            <i class="bi bi-heart-pulse"></i> <strong>5 pacientes</strong> en estado crítico requieren monitoreo constante
                        </div>
                        <div class="alert alert-warning">
                            <i class="bi bi-clock-history"></i> <strong>12 pacientes</strong> pendientes de toma de signos vitales
                        </div>
                        <div class="alert alert-info">
                            <i class="bi bi-clipboard-check"></i> <strong>8 medicamentos</strong> pendientes de administrar
                        </div>
                        <div class="alert alert-secondary">
                            <i class="bi bi-box-seam"></i> Material médico bajo en Urgencias y Pediatría
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-success text-white">
                        <h5><i class="bi bi-activity"></i> Actividades Recientes</h5>
                    </div>
                    <div class="card-body">
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item">
                                <i class="bi bi-thermometer text-danger"></i> <strong>Signos vitales registrados</strong> - Paciente Juan Pérez
                                <span class="badge bg-success float-end">11:45</span>
                            </li>
                            <li class="list-group-item">
                                <i class="bi bi-capsule text-primary"></i> <strong>Medicamento administrado</strong> - Paciente María González
                                <span class="badge bg-info float-end">11:30</span>
                            </li>
                            <li class="list-group-item">
                                <i class="bi bi-journal-medical text-warning"></i> <strong>Registro clínico actualizado</strong> - Paciente Roberto Sánchez
                                <span class="badge bg-warning float-end">11:15</span>
                            </li>
                            <li class="list-group-item">
                                <i class="bi bi-arrow-left-right text-info"></i> <strong>Cambio de área</strong> - Paciente Ana Hernández a UCI
                                <span class="badge bg-danger float-end">10:50</span>
                            </li>
                            <li class="list-group-item">
                                <i class="bi bi-box text-success"></i> <strong>Material solicitado</strong> - Jeringas 10ml (50 unidades)
                                <span class="badge bg-secondary float-end">10:20</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-danger text-white">
                        <h5><i class="bi bi-clipboard-pulse"></i> Pacientes Prioritarios</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Paciente</th>
                                        <th>Área</th>
                                        <th>Estado</th>
                                        <th>Última Revisión</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr class="table-danger">
                                        <td>Luis Ramírez Castro</td>
                                        <td>UCI</td>
                                        <td><span class="badge bg-danger">Crítico</span></td>
                                        <td>11:30</td>
                                    </tr>
                                    <tr class="table-danger">
                                        <td>Carmen Torres Morales</td>
                                        <td>UCI</td>
                                        <td><span class="badge bg-danger">Crítico</span></td>
                                        <td>11:15</td>
                                    </tr>
                                    <tr class="table-warning">
                                        <td>Jorge Díaz Ruiz</td>
                                        <td>Cirugía</td>
                                        <td><span class="badge bg-warning">Observación</span></td>
                                        <td>10:45</td>
                                    </tr>
                                    <tr class="table-warning">
                                        <td>Sofía Méndez Ortega</td>
                                        <td>Urgencias</td>
                                        <td><span class="badge bg-warning">Observación</span></td>
                                        <td>10:30</td>
                                    </tr>
                                    <tr class="table-danger">
                                        <td>Fernando Núñez Valdez</td>
                                        <td>UCI</td>
                                        <td><span class="badge bg-danger">Crítico</span></td>
                                        <td>10:00</td>
                                    </tr>
                                </tbody>
                            </table>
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