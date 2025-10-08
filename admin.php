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

$sql = "SELECT c.id, c.descripcion, c.archivo, c.fecha, c.estado, c.costo, u.nombre, u.email
        FROM casos c
        INNER JOIN usuarios u ON c.cliente_id = u.id
        ORDER BY c.fecha DESC";
$resultado = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Panel del Abogado</title>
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

    .card-caso {
      border-radius: 12px;
      padding: 20px;
      margin-bottom: 30px;
      transition: box-shadow 0.3s, transform 0.3s;
    }

    .card-caso:hover {
      box-shadow: 0 10px 20px rgba(0,0,0,0.15);
      transform: translateY(-5px);
    }

    .estado-badge {
      padding: 6px 12px;
      border-radius: 8px;
      font-weight: bold;
      display: inline-block;
      font-size: 0.9em;
    }

    .pendiente {
      background-color: #fff59d;
      color: #795548;
    }

    .en-proceso {
      background-color: #90caf9;
      color: #0d47a1;
    }

    .cerrado {
      background-color: #a5d6a7;
      color: #2e7d32;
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

    .animated-card {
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
  <h4 class="blue-text">Casos Registrados</h4>

  <?php if ($resultado->num_rows > 0): ?>
    <?php while ($caso = $resultado->fetch_assoc()): ?>
      <div class="card white animated-card card-caso">
        <div>
          <p><strong>Cliente:</strong> <?php echo htmlspecialchars($caso['nombre']); ?> (<?php echo $caso['email']; ?>)</p>
          <p><strong>Fecha:</strong> <?php echo $caso['fecha']; ?></p>
          <p><strong>Descripción:</strong><br><?php echo nl2br(htmlspecialchars($caso['descripcion'])); ?></p>

          <?php if (!empty($caso['archivo'])): ?>
            <p><strong>Archivo:</strong> 
              <a href="<?php echo $caso['archivo']; ?>" target="_blank">Ver archivo</a>
            </p>
          <?php endif; ?>

          <?php if (!empty($caso['costo'])): ?>
            <p><strong>Costo:</strong> $<?php echo number_format($caso['costo'], 2); ?></p>
          <?php endif; ?>

          <p><strong>Estado:</strong> 
            <span class="estado-badge 
              <?php echo $caso['estado'] == 'pendiente' ? 'pendiente' : ($caso['estado'] == 'en proceso' ? 'en-proceso' : 'cerrado'); ?>">
              <?php echo ucfirst($caso['estado']); ?>
            </span>
          </p>

          <form method="POST" action="actualizar_estado.php" style="margin-top: 10px;">
            <input type="hidden" name="caso_id" value="<?php echo $caso['id']; ?>">
            <div class="input-field">
              <select name="estado" onchange="this.form.submit()">
                <option value="pendiente" <?php if ($caso['estado'] == 'pendiente') echo 'selected'; ?>>Pendiente</option>
                <option value="en proceso" <?php if ($caso['estado'] == 'en proceso') echo 'selected'; ?>>En proceso</option>
                <option value="cerrado" <?php if ($caso['estado'] == 'cerrado') echo 'selected'; ?>>Cerrado</option>
              </select>
              <label>Cambiar estado</label>
            </div>
          </form>

          <div class="right-align" style="margin-top: 10px;">
            <a href="editar_caso.php?id=<?php echo $caso['id']; ?>" class="btn blue">Editar</a>
          </div>
        </div>
      </div>
    <?php endwhile; ?>
  <?php else: ?>
    <p class="red-text">No hay casos registrados aún.</p>
  <?php endif; ?>
</div>

<!-- JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js"></script>
<script>
  M.Sidenav.init(document.querySelectorAll('.sidenav'));
  M.FormSelect.init(document.querySelectorAll('select'));
  <script src="session.js"></script>
</script>
</body>
</html>