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

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $cliente_id = $_SESSION["usuario_id"];
    $descripcion = mysqli_real_escape_string($conn, $_POST["descripcion"]);

    $archivo = "";
    if (isset($_FILES["archivo"]) && $_FILES["archivo"]["error"] == 0) {
        $nombre_temp = $_FILES["archivo"]["tmp_name"];
        $nombre_final = "uploads/" . time() . "_" . basename($_FILES["archivo"]["name"]);
        if (move_uploaded_file($nombre_temp, $nombre_final)) {
            $archivo = $nombre_final;
        }
    }

    $sql = "INSERT INTO casos (cliente_id, descripcion, archivo) VALUES ('$cliente_id', '$descripcion', '$archivo')";
    if ($conn->query($sql)) {
        $mensaje = "Caso registrado correctamente.";
    } else {
        $mensaje = "Error al guardar el caso: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <title>Registrar Caso</title>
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

    .main-container {
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      padding: 40px;
    }

    .card {
      width: 100%;
      max-width: 600px;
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

    .mensaje {
      margin-bottom: 20px;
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
  <li><a href="quienes_somos_cliente.php"><i class="material-icons">info</i>¿Quiénes Somos?</a></li>
  <li><div class="divider"></div></li>
  <li><a href="logout.php" class="red-text"><i class="material-icons">exit_to_app</i>Cerrar Sesión</a></li>
</ul>

<!-- Contenido Principal -->
<div class="main-container">
  <div class="card animated-card z-depth-3">
    <div class="card-content">
      <span class="card-title center-align blue-text">Registrar Nuevo Caso</span>

      <?php if (!empty($mensaje)): ?>
        <div class="card-panel mensaje <?php echo strpos($mensaje, "Error") === false ? 'green lighten-4 green-text text-darken-4' : 'red lighten-4 red-text text-darken-4'; ?> center-align">
          <?php echo $mensaje; ?>
        </div>
      <?php endif; ?>
      <form action="registrar_caso.php" method="POST" enctype="multipart/form-data">
        <div class="input-field">
          <textarea id="descripcion" name="descripcion" class="materialize-textarea" required></textarea>
          <label for="descripcion">Descripción del caso</label>
        </div>

        <div class="file-field input-field">
          <div class="btn blue">
            <span>Adjuntar Archivo</span>
            <input type="file" name="archivo" accept=".jpg,.jpeg,.png,.mp3,.pdf,.doc,.docx">
          </div>
          <div class="file-path-wrapper">
            <input class="file-path validate" type="text" placeholder="Sube una imagen o documento de prueba">
          </div>
        </div>

        <div class="center-align" style="margin-top: 20px;">
          <button type="submit" class="btn blue">Enviar Caso</button>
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