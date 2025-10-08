<?php
session_start();
if (!isset($_SESSION["usuario_id"])) {
    header("Location: login.html");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>¿Quiénes Somos? - Abogado Trejo</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/css/materialize.min.css" rel="stylesheet">
  <style>
    body {
      background: #e3f2fd;
      padding: 30px;
    }
    .logo {
      max-width: 150px;
      display: block;
      margin: 0 auto 20px;
    }
  </style>
</head>
<body>

<div class="container center-align">
  <img src="imagenes/2.png" alt="Logo Abogado Trejo" class="logo">

  <h4 class="blue-text text-darken-3">¿Quiénes Somos?</h4>

  <p class="flow-text">
    <strong>Abogado Trejo</strong> es un despacho especializado en <strong>Derecho Penal</strong>. Nuestra misión es brindar asesoría legal experta, confidencial y humana a cada cliente, sin importar la complejidad del caso.
  </p>

  <p>
    Defendemos los derechos de nuestros clientes en cada etapa del proceso penal. Desde delitos menores hasta los más graves, cada caso es atendido con ética, compromiso y profesionalismo.
  </p>

  <ul class="collection">
    <li class="collection-item"><i class="material-icons left">gavel</i> Atención a víctimas y acusados</li>
    <li class="collection-item"><i class="material-icons left">verified_user</i> Confidencialidad garantizada</li>
    <li class="collection-item"><i class="material-icons left">event</i> Citas y asesoría en línea o presencial</li>
  </ul>

  <div class="section">
    <a href="<?php echo $_SESSION['rol'] === 'admin' ? 'admin.php' : 'cliente.php'; ?>" class="btn blue">Volver al Panel</a>
  </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js"></script>
</body>
</html>
