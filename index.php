<?php
session_start();
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Abogados Trejo</title>

  <!-- Materialize CSS -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/css/materialize.min.css" rel="stylesheet">
  <!-- Iconos -->
  <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">

  <style>
    body {
      background: linear-gradient(to right, #e3f2fd, #bbdefb);
      font-family: 'Roboto', sans-serif;
      margin: 0;
      padding-left: 300px;
    }

    .sidenav {
      background-color: #1a237e;
    }

    .sidenav li a {
      color: #e3f2fd;
      transition: background-color 0.3s, padding-left 0.3s;
    }

    .sidenav li a:hover {
      background-color: #3949ab;
      padding-left: 24px;
    }

    .sidenav .user-view .background {
      background-image: url('https://www.transparenttextures.com/patterns/stardust.png');
      background-size: cover;
    }

    .main-container {
      display: flex;
      justify-content: center;
      align-items: center;
      height: calc(100vh - 50px);
    }

    .tarjetas {
      text-align: center;
      margin-top: 30px;
    }

    .tarjetas img {
      max-width: 90%;
      height: auto;
      margin: 10px;
      border-radius: 12px;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .tarjetas img:hover {
      transform: scale(1.03);
      box-shadow: 0 8px 16px rgba(0,0,0,0.2);
    }

="contenido {
      padding: 20px;
    }

    @media only screen and (max-width: 992px) {
      body {
        padding-left: 0;
      }
    }
  </style>
</head>
<body>

<!-- Menú lateral fijo -->
<ul id="slide-out" class="sidenav sidenav-fixed">
  <li>
    <div class="user-view">
      <div class="background blue darken-3"></div>
      <div class="perfil-info center-align" style="padding: 20px;">
        <h6 class="white-text">Abogados Trejo</h6>
        <p class="grey-text text-lighten-2">Defensa Penal Profesional</p>
      </div>
    </div>
  </li>
  <li><a href="index.php" class="waves-effect"><i class="material-icons">home</i>Inicio</a></li>
  <li><a href="preguntas_frecuentes.html" class="waves-effect"><i class="material-icons">help</i>Preguntas Frecuentes</a></li>
  <li><a href="quienes_somos.html" class="waves-effect"><i class="material-icons">info</i>¿Quiénes Somos?</a></li>
  <li><div class="divider"></div></li>
  <li><a href="login.php" class="waves-effect red-text"><i class="material-icons">login</i>Iniciar Sesión</a></li>
  <li><a href="registro.html" class="waves-effect red-text"><i class="material-icons">person_add</i>Regístrate</a></li>
</ul>

<!-- Tarjetas de presentación -->
<div class="tarjetas">
  <img src="imagenes/1.png" alt="Tarjeta de Presentación">
  <img src="imagenes/2.png" alt="Tarjeta Profesional">
</div>

<!-- Scripts -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js"></script>
<script src="script.js"></script>
<script>
  M.Sidenav.init(document.querySelectorAll('.sidenav'));
</script>
</body>
</html>