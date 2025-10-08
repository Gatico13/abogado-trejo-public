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
$casos = $conn->query("SELECT * FROM casos WHERE cliente_id = $usuario_id ORDER BY fecha DESC");
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <title>Estado del Caso - Abogados Trejo</title>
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
      margin-bottom: 30px;
    }

    .card-panel:hover {
      box-shadow: 0 10px 20px rgba(0,0,0,0.15);
      transform: translateY(-5px);
    }

    .estado {
      font-weight: bold;
      border-radius: 8px;
      padding: 5px 12px;
      display: inline-block;
    }

    .pendiente { background-color: #fff59d; color: #795548; }
    .en-proceso { background-color: #90caf9; color: #0d47a1; }
    .cerrado { background-color: #a5d6a7; color: #2e7d32; }

    /* Animación */
    @keyframes fadeInUp {
      from { opacity: 0; transform: translateY(30px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .animated-card {
      opacity: 0;
      animation: fadeInUp 0.8s ease-out forwards;
    }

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
  <li><a href="quienes_somos_cliente.php"><i class="material-icons">info</i>¿Quiénes Somos?</a></li>
  <li><div class="divider"></div></li>
  <li><a href="logout.php" class="red-text"><i class="material-icons">exit_to_app</i>Cerrar Sesión</a></li>
</ul>

<!-- Contenido principal -->
<div class="main-container">
  <h4 class="blue-text">Estado de tus Casos</h4>

  <?php if ($casos->num_rows > 0): ?>
    <?php while ($caso = $casos->fetch_assoc()): ?>
      <div class="card-panel white animated-card">
        <p><strong>Fecha de Registro:</strong> <?php echo htmlspecialchars($caso['fecha']); ?></p>
        <p><strong>Descripción:</strong></p>
        <p><?php echo nl2br(htmlspecialchars($caso['descripcion'])); ?></p>

        <p><strong>Estado:</strong> 
          <span class="estado 
            <?php echo $caso['estado'] == 'pendiente' ? 'pendiente' : ($caso['estado'] == 'en proceso' ? 'en-proceso' : 'cerrado'); ?>">
            <?php echo ucfirst($caso['estado']); ?>
          </span>
        </p>

<?php if (!empty($caso['archivo'])): ?>
  <p><strong>Archivo principal:</strong> <a href="<?php echo $caso['archivo']; ?>" target="_blank"><?php echo basename($caso['archivo']); ?></a></p>
<?php endif; ?>

<?php if (!empty($caso['solucion'])): ?>
  <p><strong>Solución:</strong><br><?php echo nl2br(htmlspecialchars($caso['solucion'])); ?></p>
<?php endif; ?>


        <?php if (!empty($caso['costo'])): ?>
          <p><strong>Costo del servicio:</strong> $<?php echo number_format($caso['costo'], 2); ?></p>
        <?php endif; ?>

        <?php
        $archivos = $conn->query("SELECT * FROM caso_archivos WHERE caso_id = {$caso['id']} ORDER BY fecha_subida DESC");
        if ($archivos->num_rows > 0):
        ?>
        <?php endif; ?>
      </div>
    <?php endwhile; ?>
  <?php else: ?>
    <p class="red-text">No tienes casos registrados aún.</p>
  <?php endif; ?>
</div>

<!-- JS Materialize -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js"></script>
<script>
  M.Sidenav.init(document.querySelectorAll('.sidenav'));
</script>
</body>
</html>