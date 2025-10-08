<?php
session_start();
include "conexion/conexion.php";

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

if (!isset($_SESSION["usuario_id"]) || $_SESSION["rol"] !== "admin") {
    header("Location: login.html");
    exit();
}

$citas = $conn->query("SELECT c.id, c.fecha, c.hora, c.estado, u.nombre, u.email 
                       FROM citas c 
                       JOIN usuarios u ON c.cliente_id = u.id 
                       ORDER BY c.fecha ASC, c.hora ASC");
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <title>Gestionar Citas - Abogado</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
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
      transition: all 0.3s ease;
    }

    .sidenav li a:hover {
      transform: translateY(-3px);
      box-shadow: 0 3px 6px rgba(0, 0, 0, 0.2);
    }

    .perfil-info {
      text-align: center;
      padding: 20px;
    }

    .main-container {
      padding: 40px;
    }

    table.highlight tbody tr:hover {
      background-color: #e0f7fa;
    }

    .estado-badge {
      padding: 5px 10px;
      border-radius: 8px;
      font-size: 0.9em;
      font-weight: bold;
      display: inline-block;
    }

    .pendiente {
      background-color: #fff59d;
      color: #795548;
    }

    .aprobada {
      background-color: #a5d6a7;
      color: #2e7d32;
    }

    .rechazada {
      background-color: #ef9a9a;
      color: #b71c1c;
    }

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
  <li><a href="admin.php"><i class="material-icons">home</i>Inicio</a></li>
  <li><a href="citas_abogado.php"><i class="material-icons">event</i>Gestionar Citas</a></li>
  <li><a href="preguntas_frecuentes_admin.html"><i class="material-icons">help</i>Preguntas Frecuentes</a></li>
  <li><a href="quienes_somos_admin.html"><i class="material-icons">info</i>¿Quiénes Somos?</a></li>
  <li><div class="divider"></div></li>
  <li><a href="logout.php" class="red-text"><i class="material-icons">exit_to_app</i>Cerrar Sesión</a></li>
</ul>

<!-- Contenido principal -->
<div class="main-container">
  <h4 class="blue-text">Citas Agendadas</h4>

  <?php if ($citas->num_rows > 0): ?>
    <table class="highlight responsive-table animated-table">
      <thead>
        <tr>
          <th>Cliente</th>
          <th>Correo</th>
          <th>Fecha</th>
          <th>Hora</th>
          <th>Estado</th>
          <th>Acciones</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($cita = $citas->fetch_assoc()): ?>
          <tr>
            <td><?php echo htmlspecialchars($cita['nombre']); ?></td>
            <td><?php echo htmlspecialchars($cita['email']); ?></td>
            <td><?php echo htmlspecialchars($cita['fecha']); ?></td>
            <td><?php echo htmlspecialchars($cita['hora']); ?></td>
            <td>
              <span class="estado-badge 
                <?php echo $cita['estado'] == 'aprobada' ? 'aprobada' : ($cita['estado'] == 'rechazada' ? 'rechazada' : 'pendiente'); ?>">
                <?php echo ucfirst($cita['estado']); ?>
              </span>
            </td>
            <td>
              <form action="actualizar_cita.php" method="POST">
                <input type="hidden" name="id" value="<?php echo $cita['id']; ?>">
                <div class="input-field" style="margin: 0;">
                  <select name="estado" onchange="this.form.submit()">
                    <option value="pendiente" <?php if($cita['estado'] == 'pendiente') echo 'selected'; ?>>Pendiente</option>
                    <option value="aprobada" <?php if($cita['estado'] == 'aprobada') echo 'selected'; ?>>Aprobada</option>
                    <option value="rechazada" <?php if($cita['estado'] == 'rechazada') echo 'selected'; ?>>Rechazada</option>
                  </select>
                </div>
              </form>
            </td>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  <?php else: ?>
    <p class="red-text">No hay citas registradas aún.</p>
  <?php endif; ?>
</div>

<!-- Scripts -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js"></script>
<script>
  M.Sidenav.init(document.querySelectorAll('.sidenav'));
  M.FormSelect.init(document.querySelectorAll('select'));
</script>
</body>
</html>