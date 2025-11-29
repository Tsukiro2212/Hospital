<?php
session_start();
require 'CnexionBD.php';

if(isset($_POST['btn-login'])){
    $txtEmail = $_POST['mail'];
    $txtPass = $_POST['pass'];

    // Consulta solo por email
    $sql = "SELECT * FROM Usuarios WHERE Email = :email";
    $stmt = $conexion->prepare($sql);
    $stmt->bindParam(':email', $txtEmail);
    $stmt->execute();
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    // Verificar si existe el usuario y la contraseña coincide
    if($usuario && $usuario['Pass'] === $txtPass){
        
        // ⚠️ CORREGIDO: Era 'IdUusario' (con doble u)
        $_SESSION['IdUsuario'] = $usuario['IdUsuario'];
        $_SESSION['Nombre'] = $usuario['Nombre'];
        $_SESSION['IdRol'] = $usuario['IdRol'];

        // Redirección según rol
        switch($usuario['IdRol']){
            case 1: // Alimentación
                header("Location: ./Paginacomida/IniComida.php");
                break;
            case 2: // Administración
                header("Location: ./Paginasadministracion/IniAdministracion.php");
                break;
            case 3: // AdminSistema
                header("Location: ./PaginasAdminSitema/IniSistema.php");
                break;
            case 4: // Admisión
                header("Location: ./Paginasadmision/IniAdmision.php");
                break;
            case 5: // Enfermería
                header("Location: ./Paginasenfermeria/IniEnfermeria.php");
                break;
            case 6: // Farmacia
                header("Location: ./Paginasfarmacia/IniFarmacia.php");
                break;
            case 7: // Finanzas
                header("Location: ./Paginasfinanzas/IniFinanzas.php");
                break;
            case 8: // Médico
                header("Location: ./Paginasmedico/ImiMedico.php");
                break;
            case 9: // Recepción
                header("Location: ./Paginasrecepcion/IniRecepcion.php");
                break;
            default:
                echo "<script>alert('Rol no reconocido');</script>";
                exit;
        }
        exit;
    } else {
        echo "<script>alert('Email o contraseña incorrectos');</script>";
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta http-equiv="x-ua-compatible" content="ie=edge">
  <title>Pagina Personal</title>
  <!--  icon -->
  <link rel="icon" href="#" type="image/x-icon">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.11.2/css/all.css">
  <!-- Google Fonts Roboto -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700&display=swap">
  <!-- Bootstrap core CSS -->
  <link rel="stylesheet" href="css/bootstrap.min.css">
  <!-- Your custom styles (optional) -->
  <link rel="stylesheet" href="./css/istyleIndex.css">

  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">

</head>
 
 


<body class="d-flex align-items-center justify-content-center">
 
  <div class="container py-5">
    <div class="row g-4 align-items-center">
      
      <!-- Logo del hospital -->
      <div class="col-md-7 text-center">
        <img src="./Imagenes/Index/logosinfondo.png" alt="logo del hospital" class="img-fluid w-75">
      </div>

      <!-- Formulario -->
      <div class="col-md-5">
        <div class="card shadow-lg border-0">
          <div class="card-header text-center bg-black text-white">
            <h4 class="mb-0">HOSPITAL DE CIUDAD UNIVERSITARIA</h4>
          </div>
          <div class="card-body">
            <h5 class="card-title text-center mb-4">Iniciar sesión</h5>
            <form method="POST" action="index.php">

              <div class="form-floating mb-3">
                <input type="email" class="form-control" id="mail" name="mail" placeholder="Usuario">
                <label for="usuario"><i class="fa-solid fa-user me-2"></i>Usuario</label>
              </div>

              <div class="form-floating mb-4">
                <input type="password" class="form-control" id="pass" name="pass" placeholder="Contraseña">
                <label for="contrasena"><i class="fa-solid fa-lock me-2"></i>Contraseña</label>
              </div>

              <div class="d-grid mb-4">
                <button type="submit" name="btn-login" value="Login" class="btn btn-primary btn-lg">
                  <i class="fa-solid fa-right-to-bracket me-2"></i>Ingresar
                </button>
              </div>

              <div class="text-center">
                <a href="#" >Olvid&eacute; mi contraseña</a>
              </div>

            </form>
          </div>
        </div>
      </div>

    </div>
  </div>
   
  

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