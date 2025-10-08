<?php
session_start();

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

if (!isset($_SESSION["usuario_id"]) || $_SESSION["rol"] !== "cliente") {
    header("Location: login.html");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Panel del Cliente - Abogados Trejo</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/css/materialize.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(to right, #f3f4f6, #e3f2fd);
      font-family: 'Roboto', sans-serif;
      margin: 0;
      padding-left: 300px;
    }

    .sidenav {
      background-color: #0d47a1;
    }

    .sidenav li a {
      color: #e3f2fd;
      transition: background-color 0.2s ease;
    }

    .sidenav li a:hover {
      background-color: #1565c0;
      padding-left: 20px;
    }

    .perfil-info {
      text-align: center;
      padding: 20px;
    }

    .main-container {
      padding: 40px;
    }

    .card-panel {
      border-radius: 12px;
      transition: box-shadow 0.3s, transform 0.3s;
    }

    .card-panel:hover {
      box-shadow: 0 10px 20px rgba(0,0,0,0.15);
      transform: translateY(-5px);
    }

    .estado-badge {
      padding: 5px 10px;
      border-radius: 8px;
      font-size: 0.9em;
      font-weight: bold;
      display: inline-block;
    }

    .pendiente { background-color: #fff59d; color: #795548; }
    .en-proceso { background-color: #90caf9; color: #0d47a1; }
    .cerrado { background-color: #a5d6a7; color: #2e7d32; }

    /* Animaciones */
    @keyframes fadeInUp {
      from {
        opacity: 0;
        transform: translateY(30px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .animated-card {
      opacity: 0;
      animation: fadeInUp 0.8s ease-out forwards;
    }

    .animated-delay-1 { animation-delay: 0.2s; }
    .animated-delay-2 { animation-delay: 0.4s; }

    @media only screen and (max-width: 992px) {
      body { padding-left: 0; }
    }
  </style>
</head>
<body>

<!-- Menú lateral -->
<ul id="slide-out" class="sidenav sidenav-fixed">
  <li>
    <div class="user-view">
      <div class="background blue darken-3"></div>
      <div class="perfil-info">
        <img src="<?php echo $_SESSION['perfil']; ?>" alt="Perfil" width="80" height="80" style="border-radius: 50%; border: 2px solid white;">
        <p class="white-text"><?php echo $_SESSION['usuario']; ?></p>
        <p class="grey-text text-lighten-3"><?php echo $_SESSION['email']; ?></p>
      </div>
    </div>
  </li>
  <li><a href="cliente.php"><i class="material-icons">home</i>Inicio</a></li>
  <li><a href="agendar_cita.php"><i class="material-icons">event</i>Agendar Cita</a></li>
  <li><a href="registrar_caso.php"><i class="material-icons">description</i>Registrar Caso</a></li>
  <li><a href="mis_citas.php"><i class="material-icons">today</i>Mis Citas</a></li>
  <li><a href="ver_estado.php"><i class="material-icons">visibility</i>Estado del Caso</a></li>
  <li><a href="preguntas_frecuentes_cliente.html"><i class="material-icons">help</i>Preguntas Frecuentes</a></li>
  <li><a href="quienes_somos_cliente.html"><i class="material-icons">info</i>¿Quiénes Somos?</a></li>
  <li><div class="divider"></div></li>
  <li><a href="logout.php" class="red-text"><i class="material-icons">exit_to_app</i>Cerrar Sesión</a></li>
</ul>

<!-- Contenido Principal -->
<div class="main-container">
  <h4 class="blue-text">Bienvenido al panel, <?php echo $_SESSION['usuario']; ?></h4>

  <!-- Tarjeta de presentación -->
<div class="center-align" style="margin-top: 30px;">
  <img src="imagenes/2.png" alt="Tarjeta de Presentación"
       class="animated-card animated-delay-logo"
       style="max-width: 90%; border-radius: 15px; box-shadow: 0 8px 20px rgba(0,0,0,0.2);">
</div>


  <!-- Panel de resumen -->
  <div class="row" style="margin-top: 40px;">
    <div class="col s12 m6">
      <div class="card-panel white z-depth-1 animated-card animated-delay-1">
        <span class="blue-text text-darken-2"><i class="material-icons left">assignment</i> Casos activos</span>
        <p>Tus casos registrados están en proceso de revisión por el abogado.</p>
        <a href="ver_estado.php" class="btn blue">Ver detalles</a>
      </div>
    </div>
    <div class="col s12 m6">
      <div class="card-panel white z-depth-1 animated-card animated-delay-2">
        <span class="blue-text text-darken-2"><i class="material-icons left">event</i> Próximas citas</span>
        <p>Consulta el estado de tus citas agendadas.</p>
        <a href="mis_citas.php" class="btn blue">Ver citas</a>
      </div>
    </div>
  </div>
</div>

<!-- JS Materialize -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js"></script>
<script>
  M.Sidenav.init(document.querySelectorAll('.sidenav'));
</script>
<script src="session.js"></script>
</body>
</html>