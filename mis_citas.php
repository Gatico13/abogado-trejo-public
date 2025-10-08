<?php
session_start();
include "conexion/conexion.php";

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

if (!isset($_SESSION["usuario_id"]) || $_SESSION["rol"] !== "cliente") {
    header("Location: login.html");
    exit();
}

$usuario_id = $_SESSION["usuario_id"];
$citas = $conn->query("SELECT * FROM citas WHERE cliente_id = $usuario_id ORDER BY fecha ASC, hora ASC");
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <title>Mis Citas - Abogados Trejo</title>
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

    table.striped tbody tr:hover {
      background-color: #e0f7fa;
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

    .animated-table {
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
        <img src="<?php echo $_SESSION['perfil']; ?>" width="80" height="80" style="border-radius: 50%; border: 2px solid white;">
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
  <li><a href="quienes_somos.php"><i class="material-icons">info</i>¿Quiénes Somos?</a></li>
  <li><div class="divider"></div></li>
  <li><a href="logout.php" class="red-text"><i class="material-icons">exit_to_app</i>Cerrar Sesión</a></li>
</ul>

<!-- Contenido Principal -->
<div class="main-container">
  <h4 class="blue-text">Mis Citas</h4>

  <?php if ($citas->num_rows > 0): ?>
    <table class="striped animated-table">
      <thead>
        <tr>
          <th>Fecha</th>
          <th>Hora</th>
          <th>Estado</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($cita = $citas->fetch_assoc()): ?>
          <tr>
            <td><?php echo htmlspecialchars($cita['fecha']); ?></td>
            <td><?php echo htmlspecialchars($cita['hora']); ?></td>
            <td>
              <?php
                switch ($cita['estado']) {
                  case 'aprobada':
                    echo '<span class="green-text text-darken-2">Aprobada</span>';
                    break;
                  case 'rechazada':
                    echo '<span class="red-text text-darken-2">Rechazada</span>';
                    break;
                  default:
                    echo '<span class="orange-text text-darken-2">Pendiente</span>';
                    break;
                }
              ?>
            </td>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  <?php else: ?>
    <p class="red-text">No tienes citas registradas aún.</p>
  <?php endif; ?>
</div>

<!-- JS Materialize -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js"></script>
<script>
  M.Sidenav.init(document.querySelectorAll('.sidenav'));
</script>
</body>
</html>