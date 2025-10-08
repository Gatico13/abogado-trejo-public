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

if (!isset($_GET["id"])) {
    die("ID de caso no especificado.");
}

$id = intval($_GET["id"]);
$mensaje = "";

// Obtener datos actuales del caso
$caso = $conn->query("SELECT * FROM casos WHERE id = $id")->fetch_assoc();
if (!$caso) {
    die("Caso no encontrado.");
}

// Guardar cambios
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["estado"])) {
    $estado = $_POST["estado"];
    $costo = floatval($_POST["costo"]);
    $solucion = mysqli_real_escape_string($conn, $_POST["solucion"]);

    $sql = "UPDATE casos SET estado='$estado', costo='$costo', solucion='$solucion' WHERE id = $id";
    if ($conn->query($sql)) {
        $mensaje = "El caso ha sido actualizado correctamente.";
        $caso = $conn->query("SELECT * FROM casos WHERE id = $id")->fetch_assoc();
    } else {
        $mensaje = "Error al actualizar: " . $conn->error;
    }
}

// Subir archivo adicional
if (isset($_POST['subir_archivo']) && isset($_FILES['archivo_extra'])) {
    if ($_FILES['archivo_extra']['error'] == 0) {
        $ruta = "uploads/" . time() . "_" . basename($_FILES['archivo_extra']['name']);
        $tipo = pathinfo($ruta, PATHINFO_EXTENSION);

        if (move_uploaded_file($_FILES['archivo_extra']['tmp_name'], $ruta)) {
            $stmt = $conn->prepare("INSERT INTO caso_archivos (caso_id, archivo, tipo) VALUES (?, ?, ?)");
            $stmt->bind_param("iss", $id, $ruta, $tipo);
            $stmt->execute();
            $mensaje = "Archivo adicional subido correctamente.";
        } else {
            $mensaje = "Error al subir el archivo.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Editar Caso</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <link href="https://fonts.googleapis.com/css?family=Roboto:400,700&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/css/materialize.min.css" rel="stylesheet">

  <style>
    body {
      background: linear-gradient(to right, #f3f4f6, #e3f2fd);
      font-family: 'Roboto', sans-serif;
      padding-left: 300px;
      margin: 0;
    }

    .main-container {
      padding: 40px;
    }

    .card {
      border-radius: 12px;
      animation: fadeInUp 0.7s ease-out;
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

    @keyframes fadeInUp {
      from { opacity: 0; transform: translateY(30px); }
      to { opacity: 1; transform: translateY(0); }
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

    .collection-item a {
      font-weight: bold;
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
      <div class="perfil-info" style="text-align: center; padding: 20px;">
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

<!-- Contenido -->
<div class="main-container">
  <div class="card z-depth-3">
    <div class="card-content">
      <span class="card-title center-align">Editar Caso</span>

      <?php if ($mensaje): ?>
        <div class="card-panel teal lighten-4 teal-text text-darken-4 center-align">
          <?php echo $mensaje; ?>
        </div>
      <?php endif; ?>

      <!-- Formulario de edición -->
      <form method="POST" enctype="multipart/form-data">
        <div class="input-field">
          <select name="estado" required>
            <option value="pendiente" <?php if($caso["estado"] == "pendiente") echo "selected"; ?>>Pendiente</option>
            <option value="en proceso" <?php if($caso["estado"] == "en proceso") echo "selected"; ?>>En proceso</option>
            <option value="cerrado" <?php if($caso["estado"] == "cerrado") echo "selected"; ?>>Cerrado</option>
          </select>
          <label>Estado del caso</label>
        </div>

        <div class="input-field">
          <input type="number" step="0.01" name="costo" id="costo" value="<?php echo $caso['costo']; ?>" required>
          <label for="costo">Costo del servicio</label>
        </div>

        <div class="input-field">
          <textarea name="solucion" class="materialize-textarea" required><?php echo htmlspecialchars($caso['solucion']); ?></textarea>
          <label for="solucion">Solución alcanzada</label>
        </div>

        <div class="center-align">
          <button type="submit" class="btn blue">Guardar cambios</button>
          <a href="admin.php" class="btn-flat">Cancelar</a>
        </div>

        <br><br>

        <h6 class="blue-text">Subir archivo adicional (documento o audio)</h6>
        <div class="file-field input-field">
          <div class="btn blue">
            <span>Archivo</span>
            <input type="file" name="archivo_extra" accept=".pdf,.doc,.docx,.mp3,.wav,.jpg,.png,.jpeg">
          </div>
          <div class="file-path-wrapper">
            <input class="file-path validate" type="text" placeholder="Selecciona un archivo para subir">
          </div>
        </div>
        <div class="center-align">
          <button type="submit" name="subir_archivo" class="btn orange">Subir Archivo</button>
        </div>
      </form>
      </ul>
    </div>
  </div>
</div>

<!-- Scripts -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js"></script>
<script>
  M.Sidenav.init(document.querySelectorAll('.sidenav'));
  M.FormSelect.init(document.querySelectorAll('select'));
</script>
</body>
</html>