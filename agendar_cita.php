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
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Agendar Cita</title>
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

    .main-container {
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      padding: 40px;
    }

    .card {
      width: 100%;
      max-width: 500px;
      border-radius: 12px;
      box-shadow: 0 10px 20px rgba(0,0,0,0.15);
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

    /* Animación fade + slide up */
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
      animation-delay: 0.2s;
    }

    @media only screen and (max-width: 992px) {
      body {
        padding-left: 0;
      }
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
  <div class="card animated-card z-depth-3">
    <div class="card-content">
      <?php if (isset($_SESSION['mensaje_cita'])): ?>
  <div class="card-panel center-align
    <?php echo $_SESSION['mensaje_cita']['tipo'] === 'exito' ? 'green lighten-4 green-text text-darken-4' : 'red lighten-4 red-text text-darken-4'; ?>">
    <?php 
      echo $_SESSION['mensaje_cita']['texto']; 
      unset($_SESSION['mensaje_cita']); 
    ?>
  </div>
<?php endif; ?>

      <span class="card-title center-align blue-text">Agendar Cita</span>
      <form action="guardar_cita.php" method="POST">
        <div class="input-field">
          <input id="fecha" type="date" name="fecha" required>
          <label for="fecha">Fecha</label>
        </div>
        <div class="input-field">
          <input id="hora" type="time" name="hora" required>
          <label for="hora">Hora</label>
        </div>
        <div class="center-align" style="margin-top: 20px;">
          <button type="submit" class="btn blue">Agendar</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- JS Materialize -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js"></script>
<script>
  M.Sidenav.init(document.querySelectorAll('.sidenav'));
</script>
</body>
</html>