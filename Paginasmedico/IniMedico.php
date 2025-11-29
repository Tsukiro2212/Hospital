<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta http-equiv="x-ua-compatible" content="ie=edge">
  <title>Inicio Medico</title>
  <!--  icon -->
  <link rel="icon" href="#" type="image/x-icon">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.11.2/css/all.css">
  <!-- Google Fonts Roboto -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700&display=swap">
  <!-- Bootstrap core CSS -->
  <link rel="stylesheet" href="css/bootstrap.min.css">
  <!-- Your custom styles (optional) -->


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
                            <a href="IniMedico.html" class="nav-link fw-semibold px-3 active text-primary" aria-current="page">
                                Inicio
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="PacientesAsig.html" class="nav-link fw-semibold px-3 text-primary">
                                     Pacientes Asignados
                            </a>    
                        </li>

                        <li class="nav-item">
                            <a href="HistorialCli.html" class="nav-link fw-semibold px-3 text-primary">
                                Historial Clínico
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="NotMedicas.html" class="nav-link  fw-semibold px-3 text-primary">
                                Notas Médicas Diarias
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="RecetTrata.html" class="nav-link  fw-semibold px-3 text-primary">
                                 Recetas / Tratamientos
                            </a>
                        </li>

                         <li class="nav-item">
                            <a href="ResulEstudios.html" class="nav-link  fw-semibold px-3 text-primary">
                               Resultados / Estudios
                            </a>
                        </li>
                     
                    </ul>
                </div>
            </div>
        </nav>
    </header>
 
 
   
  <!-- Contenido Principal -->
    <main class="container my-4">
      

        <!-- Tarjetas de Estadísticas -->
        <div class="row g-4 mb-4">
            <div class="col-md-3 col-sm-6">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body text-center">
                        <div class="rounded-circle bg-primary bg-opacity-10 d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                            <i class="fas fa-user-injured fa-2x text-primary"></i>
                        </div>
                        <h3 class="fw-bold mb-1">12</h3>
                        <p class="text-muted mb-0">Pacientes Activos</p>
                    </div>
                </div>
            </div>

            <div class="col-md-3 col-sm-6">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body text-center">
                        <div class="rounded-circle bg-success bg-opacity-10 d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                            <i class="fas fa-calendar-check fa-2x text-success"></i>
                        </div>
                        <h3 class="fw-bold mb-1">8</h3>
                        <p class="text-muted mb-0">Citas Hoy</p>
                    </div>
                </div>
            </div>

            <div class="col-md-3 col-sm-6">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body text-center">
                        <div class="rounded-circle bg-warning bg-opacity-10 d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                            <i class="fas fa-exclamation-triangle fa-2x text-warning"></i>
                        </div>
                        <h3 class="fw-bold mb-1">3</h3>
                        <p class="text-muted mb-0">Casos Urgentes</p>
                    </div>
                </div>
            </div>

            <div class="col-md-3 col-sm-6">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body text-center">
                        <div class="rounded-circle bg-info bg-opacity-10 d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                            <i class="fas fa-clipboard-list fa-2x text-info"></i>
                        </div>
                        <h3 class="fw-bold mb-1">5</h3>
                        <p class="text-muted mb-0">Pendientes Revisar</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pacientes Asignados -->
        <div class="row">
            <div class="col-12">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white border-bottom">
                        <div class="d-flex justify-content-between align-items-center">
                            <h4 class="mb-0"><i class="fas fa-users text-primary me-2"></i>Pacientes Asignados</h4>
                            <div class="input-group" style="max-width: 300px;">
                                <input type="text" class="form-control" placeholder="Buscar paciente...">
                                <button class="btn btn-primary"><i class="fas fa-search"></i></button>
                            </div>
                        </div>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th class="px-4 py-3">ID</th>
                                        <th class="py-3">Paciente</th>
                                        <th class="py-3">Edad</th>
                                        <th class="py-3">Habitación</th>
                                        <th class="py-3">Diagnóstico</th>
                                        <th class="py-3">Estado</th>
                                        <th class="py-3 text-center">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td class="px-4 py-3 fw-bold">#001</td>
                                        <td class="py-3">
                                            <div class="d-flex align-items-center">
                                             
                                                <div>
                                                    <div class="fw-semibold">María González Pérez</div>
                                                    <small class="text-muted">F | NSS: 12345678901</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="py-3">45 años</td>
                                        <td class="py-3"><span class="badge bg-primary">301-A</span></td>
                                        <td class="py-3">Diabetes Mellitus Tipo 2</td>
                                        <td class="py-3"><span class="badge bg-success">Estable</span></td>
                                        <td class="py-3 text-center">
                                            <button class="btn btn-sm btn-outline-primary me-1" title="Ver detalles"><i class="fas fa-eye"></i></button>
                                            <button type="button" class="btn btn-sm btn-outline-success"  data-bs-toggle="modal" data-bs-target="#modal1" title="Historial"><i class="fas fa-file-medical"></i></button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="px-4 py-3 fw-bold">#002</td>
                                        <td class="py-3">
                                            <div class="d-flex align-items-center">
                                              
                                                <div>
                                                    <div class="fw-semibold">Carlos Ramírez López</div>
                                                    <small class="text-muted">M | NSS: 98765432109</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="py-3">62 años</td>
                                        <td class="py-3"><span class="badge bg-primary">305-B</span></td>
                                        <td class="py-3">Hipertensión Arterial</td>
                                        <td class="py-3"><span class="badge bg-warning text-dark">Observación</span></td>
                                        <td class="py-3 text-center">
                                            <button class="btn btn-sm btn-outline-primary me-1" title="Ver detalles"><i class="fas fa-eye"></i></button>
                                            <button class="btn btn-sm btn-outline-success" title="Historial"><i class="fas fa-file-medical"></i></button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="px-4 py-3 fw-bold">#003</td>
                                        <td class="py-3">
                                            <div class="d-flex align-items-center">
                                              
                                                <div>
                                                    <div class="fw-semibold">Ana Martínez Torres</div>
                                                    <small class="text-muted">F | NSS: 45678912301</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="py-3">38 años</td>
                                        <td class="py-3"><span class="badge bg-danger">UCI-102</span></td>
                                        <td class="py-3">Neumonía Severa</td>
                                        <td class="py-3"><span class="badge bg-danger">Crítico</span></td>
                                        <td class="py-3 text-center">
                                            <button class="btn btn-sm btn-outline-primary me-1" title="Ver detalles"><i class="fas fa-eye"></i></button>
                                            <button class="btn btn-sm btn-outline-success" title="Historial"><i class="fas fa-file-medical"></i></button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="px-4 py-3 fw-bold">#004</td>
                                        <td class="py-3">
                                            <div class="d-flex align-items-center">
                                              
                                                <div>
                                                    <div class="fw-semibold">Roberto Sánchez Díaz</div>
                                                    <small class="text-muted">M | NSS: 78912345601</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="py-3">55 años</td>
                                        <td class="py-3"><span class="badge bg-primary">208-C</span></td>
                                        <td class="py-3">Postoperatorio Apendicitis</td>
                                        <td class="py-3"><span class="badge bg-success">Estable</span></td>
                                        <td class="py-3 text-center">
                                            <button class="btn btn-sm btn-outline-primary me-1" title="Ver detalles"><i class="fas fa-eye"></i></button>
                                            <button class="btn btn-sm btn-outline-success" title="Historial"><i class="fas fa-file-medical"></i></button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="px-4 py-3 fw-bold">#005</td>
                                        <td class="py-3">
                                            <div class="d-flex align-items-center">
                                               
                                                <div>
                                                    <div class="fw-semibold">Laura Fernández Cruz</div>
                                                    <small class="text-muted">F | NSS: 32145698701</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="py-3">29 años</td>
                                        <td class="py-3"><span class="badge bg-primary">412-A</span></td>
                                        <td class="py-3">Embarazo de Alto Riesgo</td>
                                        <td class="py-3"><span class="badge bg-warning text-dark">Observación</span></td>
                                        <td class="py-3 text-center">
                                            <button class="btn btn-sm btn-outline-primary me-1" title="Ver detalles"><i class="fas fa-eye"></i></button>
                                            <button class="btn btn-sm btn-outline-success" title="Historial"><i class="fas fa-file-medical"></i></button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="card-footer bg-white border-top">
                        <div class="d-flex justify-content-between align-items-center">
                            <small class="text-muted">Mostrando 5 de 12 pacientes</small>
                            <nav>
                                <ul class="pagination pagination-sm mb-0">
                                    <li class="page-item disabled"><a class="page-link" href="#">Anterior</a></li>
                                    <li class="page-item active"><a class="page-link" href="#">1</a></li>
                                    <li class="page-item"><a class="page-link" href="#">2</a></li>
                                    <li class="page-item"><a class="page-link" href="#">3</a></li>
                                    <li class="page-item"><a class="page-link" href="#">Siguiente</a></li>
                                </ul>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </div>



        <!-- Alertas y Recordatorios -->
        <div class="row mt-4">
            <div class="col-md-6 mb-3">
                <div class="card shadow-sm border-0 border-start border-danger border-5">
                    <div class="card-body">
                        <h5 class="card-title text-danger"><i class="fas fa-bell me-2"></i>Alertas Urgentes</h5>
                        <ul class="list-unstyled mb-0">
                            <li class="mb-2 pb-2 border-bottom">
                                <div class="d-flex justify-content-between">
                                    <span><i class="fas fa-circle text-danger me-2" style="font-size: 8px;"></i>Ana Martínez - UCI requiere atención</span>
                                    <small class="text-muted">10:30 AM</small>
                                </div>
                            </li>
                            <li class="mb-2 pb-2 border-bottom">
                                <div class="d-flex justify-content-between">
                                    <span><i class="fas fa-circle text-warning me-2" style="font-size: 8px;"></i>Resultados de laboratorio pendientes</span>
                                    <small class="text-muted">11:15 AM</small>
                                </div>
                            </li>
                            <li class="mb-0">
                                <div class="d-flex justify-content-between">
                                    <span><i class="fas fa-circle text-info me-2" style="font-size: 8px;"></i>Junta médica a las 16:00 hrs</span>
                                    <small class="text-muted">Hoy</small>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="col-md-6 mb-3">
                <div class="card shadow-sm border-0 border-start border-info border-5">
                    <div class="card-body">
                        <h5 class="card-title text-info"><i class="fas fa-calendar-alt me-2"></i>Próximas Citas</h5>
                        <ul class="list-unstyled mb-0">
                            <li class="mb-2 pb-2 border-bottom">
                                <div class="d-flex justify-content-between">
                                    <span><strong>15:00</strong> - María González (Control)</span>
                                    <span class="badge bg-info">Hoy</span>
                                </div>
                            </li>
                            <li class="mb-2 pb-2 border-bottom">
                                <div class="d-flex justify-content-between">
                                    <span><strong>16:30</strong> - Carlos Ramírez (Seguimiento)</span>
                                    <span class="badge bg-info">Hoy</span>
                                </div>
                            </li>
                            <li class="mb-0">
                                <div class="d-flex justify-content-between">
                                    <span><strong>09:00</strong> - Roberto Sánchez (Alta médica)</span>
                                    <span class="badge bg-secondary">Mañana</span>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </main>


  <!--fin contenido-->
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