<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta http-equiv="x-ua-compatible" content="ie=edge">
  <title>Inicio Comida</title>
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
                            <a href="IniComida.html" class="nav-link fw-semibold px-3 active text-primary" aria-current="page">
                                Inicio
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="MenuDiarios.html" class="nav-link fw-semibold px-3 text-primary">
                                    Menús Diarios
                            </a>    
                        </li>

                        <li class="nav-item">
                            <a href="DietaPaciente.html" class="nav-link fw-semibold px-3 text-primary">
                                Dietas Pacientes
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="EntregHab.html" class="nav-link  fw-semibold px-3 text-primary">
                                Entrega por Habitación
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="InventAlim.html" class="nav-link  fw-semibold px-3 text-primary">
                                Inventario de Alimentos
                            </a>
                        </li>

                         <li class="nav-item">
                            <a href="RepdeConsumo.html" class="nav-link  fw-semibold px-3 text-primary">
                               Reportes de Consumo
                            </a>
                        </li>
                     
                    </ul>
                </div>
            </div>
        </nav>
    </header>
 
    <!-- Contenido Principal -->
    <main class="container my-5">
        <!-- Sección de Bienvenida -->
        <div class="row mb-5">
            <div class="col-12 text-center">
                <h1 class="display-4 text-primary fw-bold mb-3">
                    <i class="fas fa-utensils me-3"></i>Bienvenido al Servicio de Alimentación
                </h1>
                <p class="lead text-secondary mb-4">Hospital Central Universitario</p>
                <hr class="w-50 mx-auto border-primary border-2">
            </div>
        </div>

        <!-- Información del Servicio -->
        <div class="row mb-5">
            <div class="col-lg-8 mx-auto">
                <div class="alert alert-primary border-primary shadow-sm" role="alert">
                    <h4 class="alert-heading">
                        <i class="fas fa-info-circle me-2"></i>Sobre Nuestro Servicio
                    </h4>
                    <p class="mb-0">
                        Nuestro departamento de nutrición se encarga de proporcionar alimentación de calidad, 
                        equilibrada y adaptada a las necesidades específicas de cada paciente. Trabajamos 
                        diariamente para garantizar que cada comida cumpla con los más altos estándares 
                        nutricionales y de higiene.
                    </p>
                </div>
            </div>
        </div>

        <!-- Horarios de Comida -->
        <div class="row mb-5">
            <div class="col-lg-10 mx-auto">
                <h3 class="text-center mb-4 text-primary">
                    <i class="fas fa-clock me-2"></i>Horarios de Servicio
                </h3>
                <table class="table table-bordered table-striped table-hover shadow-sm">
                    <thead class="table-primary">
                        <tr>
                            <th scope="col" class="text-center">
                                <i class="fas fa-coffee me-2"></i>Comida
                            </th>
                            <th scope="col" class="text-center">
                                <i class="fas fa-clock me-2"></i>Horario
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><strong>Desayuno</strong></td>
                            <td class="text-center">7:00 AM - 9:00 AM</td>
                        </tr>
                        <tr>
                            <td><strong>Comida</strong></td>
                            <td class="text-center">12:00 PM - 2:00 PM</td>
                        </tr>
                        <tr>
                            <td><strong>Cena</strong></td>
                            <td class="text-center">6:00 PM - 8:00 PM</td>
                        </tr>
                        <tr>
                            <td><strong>Colación (opcional)</strong></td>
                            <td class="text-center">10:00 AM y 4:00 PM</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Tipos de Dietas -->
        <div class="row mb-5">
            <div class="col-lg-10 mx-auto">
                <h3 class="text-center mb-4 text-primary">
                    <i class="fas fa-book-medical me-2"></i>Tipos de Dietas Disponibles
                </h3>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <div class="border border-primary rounded p-3 h-100">
                            <h5 class="text-primary">
                                <i class="fas fa-check-circle me-2"></i>Dieta Normal
                            </h5>
                            <p class="mb-0 text-secondary">
                                Alimentación balanceada y completa para pacientes sin restricciones dietéticas especiales.
                            </p>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="border border-primary rounded p-3 h-100">
                            <h5 class="text-primary">
                                <i class="fas fa-heart me-2"></i>Dieta Blanda
                            </h5>
                            <p class="mb-0 text-secondary">
                                Alimentos de fácil digestión para pacientes en recuperación o con problemas gastrointestinales.
                            </p>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="border border-primary rounded p-3 h-100">
                            <h5 class="text-primary">
                                <i class="fas fa-tint me-2"></i>Dieta Líquida
                            </h5>
                            <p class="mb-0 text-secondary">
                                Alimentos en forma líquida para pacientes con dificultades para masticar o tragar.
                            </p>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="border border-primary rounded p-3 h-100">
                            <h5 class="text-primary">
                                <i class="fas fa-carrot me-2"></i>Dietas Especiales
                            </h5>
                            <p class="mb-0 text-secondary">
                                Diabética, hiposódica, hipolipídica, entre otras, según prescripción médica.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Información Adicional -->
        <div class="row mb-5">
            <div class="col-lg-10 mx-auto">
                <div class="bg-light border rounded p-4 shadow-sm">
                    <h4 class="text-primary mb-3">
                        <i class="fas fa-lightbulb me-2"></i>Información Importante
                    </h4>
                    <ul class="list-unstyled mb-0">
                        <li class="mb-2">
                            <i class="fas fa-chevron-right text-primary me-2"></i>
                            Todos los menús son supervisados por nutriólogos certificados
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-chevron-right text-primary me-2"></i>
                            Las dietas se adaptan según las necesidades médicas de cada paciente
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-chevron-right text-primary me-2"></i>
                            Contamos con opciones para alergias e intolerancias alimentarias
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-chevron-right text-primary me-2"></i>
                            El servicio está disponible los 365 días del año
                        </li>
                    </ul>
                </div>
            </div>
        </div>

    
    </main>

  <!--fin contenido-->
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