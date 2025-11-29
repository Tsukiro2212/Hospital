<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta http-equiv="x-ua-compatible" content="ie=edge">
  <title>Inicio Recepcion</title>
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
                            <a href="IniRecepcion.html" class="nav-link fw-semibold px-3 active text-primary" aria-current="page">
                                Inicio
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="agendaCita.html" class="nav-link fw-semibold px-3 text-primary">
                                      Agenda de Citas
                            </a>    
                        </li>

                        <li class="nav-item">
                            <a href="ConsCitas.html" class="nav-link fw-semibold px-3 text-primary">
                                 Consultar Citas
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="ConfCancelacion.html" class="nav-link  fw-semibold px-3 text-primary">
                                Confirmación / Cancelación
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="entradas/salidas.html" class="nav-link  fw-semibold px-3 text-primary">
                                 Entradas / Salidas
                            </a>
                        </li>

                        
                     
                    </ul>
                </div>
            </div>
        </nav>
    </header>
 
    <style>
    body {
      background-color: #f8f9fa;
    }
    header {
      background: linear-gradient(90deg, #007bff 0%, #00bcd4 100%);
      color: white;
      padding: 2rem 0;
    }
    .card {
      border: none;
      border-radius: 1rem;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
      transition: transform 0.2s ease-in-out;
    }
    .card:hover {
      transform: translateY(-5px);
    }
  </style>
   <!-- Encabezado -->
  <header class="text-center">
    <div class="container">
      <h1 class="fw-bold">Área de Recepción Hospitalaria</h1>
      <p class="lead mb-0">Gestión eficiente de citas, atención al paciente y control administrativo.</p>
    </div>
  </header>

  <!-- Contenido principal -->
  <main class="container my-5">
    <div class="row align-items-center mb-4">
      <div class="col-md-7">
        <h3 class="fw-semibold mb-3">Bienvenido al módulo de Recepción</h3>
        <p class="text-muted">
          En esta sección, el personal de recepción puede consultar, confirmar o cancelar citas médicas, 
          además de registrar nuevos pacientes y mantener actualizada la agenda del hospital.  
          Este módulo permite una comunicación directa entre el área de admisión, médicos y pacientes, 
          garantizando un flujo de atención rápido y organizado.
        </p>
        <p>
          Desde aquí podrás acceder a las funciones principales del sistema, como la 
          <strong>consulta de citas</strong>, <strong>registro de pacientes</strong> y 
          <strong>seguimiento de agenda médica</strong>. 
        </p>
        <a href="ConsCitas.html" class="btn btn-primary mt-2">
          <i class="bi bi-calendar-check me-1"></i> Consultar Citas
        </a>
     
      </div>

      <div class="col-md-5 text-center">
        <img src="https://cdn-icons-png.flaticon.com/512/4625/4625724.png" 
             alt="Recepción hospitalaria" class="img-fluid" style="max-height: 280px;">
      </div>
    </div>

    <!-- Pequeña sección informativa -->
    <div class="card bg-light p-4">
      <div class="row align-items-center">
        <div class="col-md-9">
          <h5 class="fw-bold text-primary mb-2">¿Por qué es importante la recepción hospitalaria?</h5>
          <p class="text-secondary mb-0">
            La recepción es el primer punto de contacto con el paciente. Un registro rápido y organizado 
            ayuda a mejorar la experiencia del usuario y a reducir tiempos de espera.  
            Este módulo digital busca optimizar la atención, mantener un control exacto de las citas 
            y garantizar que cada paciente reciba el servicio adecuado en el momento oportuno.
          </p>
        </div>
        <div class="col-md-3 text-center">
          <i class="bi bi-clipboard-check display-4 text-primary"></i>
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

  <!--fin contenido-->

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