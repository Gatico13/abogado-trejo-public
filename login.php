<?php
session_start();
include "conexion/conexion.php";

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST["email"];
    $password = $_POST["password"];

    $sql = "SELECT * FROM usuarios WHERE email='$email'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();

        if (password_verify($password, $user["password"])) {
            // Guardar en sesión
            $_SESSION["usuario_id"] = $user["id"];
            $_SESSION["email"] = $user["email"];
            $_SESSION["usuario"] = $user["nombre"];
            $_SESSION["perfil"] = $user["perfil"]; // si lo tienes
            $_SESSION["rol"] = $user["rol"];

            // Redirigir según el rol
            if ($user["rol"] === "admin") {
                header("Location: admin.php");
            } else {
                header("Location: cliente.php");
            }
            exit();
        } else {
            $error = "Contraseña incorrecta.";
        }
    } else {
        $error = "Usuario no encontrado.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Iniciar sesión</title>
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css?family=Open+Sans" rel="stylesheet">
  <!-- Estilo personalizado -->
  <style>
    @import url(https://fonts.googleapis.com/css?family=Open+Sans);
    .btn {
      display: inline-block;
      padding: 10px;
      font-size: 15px;
      line-height: normal;
      color: #fff;
      text-align: center;
      background-color: #4a77d4;
      background-image: linear-gradient(top, #6eb6de, #4a77d4);
      border: 1px solid #3762bc;
      border-radius: 5px;
      box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.2),
                  0 1px 2px rgba(0, 0, 0, 0.5);
      cursor: pointer;
      width: 100%;
    }

    .btn:hover {
      background-color: #3b66c1;
    }

    * {
      box-sizing: border-box;
    }

    html, body {
      width: 100%;
      height: 100%;
      margin: 0;
      font-family: 'Open Sans', sans-serif;
      background: linear-gradient(135deg, #670d10 0%, #092756 100%);
    }

    .login {
      position: absolute;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      width: 320px;
      padding: 40px;
      background: rgba(0, 0, 0, 0.6);
      border-radius: 8px;
      box-shadow: 0 0 20px rgba(255, 255, 255, 0.5);
    }

    .login h1 {
      color: #fff;
      text-align: center;
      margin-bottom: 20px;
      text-shadow: 0 0 10px rgba(0,0,0,0.3);
    }

    input {
      width: 100%;
      margin-bottom: 15px;
      padding: 10px;
      background: rgba(0,0,0,0.3);
      border: 1px solid rgba(255,255,255,0.2);
      border-radius: 4px;
      color: #fff;
      font-size: 14px;
      outline: none;
    }

    input:focus {
      box-shadow: 0 0 5px #6eb6de;
    }

    .register-link p{
      color: #ccc;
      text-align: center;
      margin-top: 15px;
    }

    .register-link a {
      color: #ccc;
      text-decoration: none;
    }

    .register-link a:hover {
      color: #fff;
    }
  </style>
</head>
<body>
  <div class="login">
    <h1>Iniciar Sesión</h1>
    <form action="login.php" method="POST">
      <input type="email" name="email" autocomplete="off" placeholder="Correo Electrónico" required>
      <input type="password" name="password" autocomplete="off" placeholder="Contraseña" required>
      <button type="submit" class="btn">Ingresar</button>
    </form>
    <div class="register-link">
      <p>¿No tienes cuenta? <a href="registro.html">Regístrate</a></p>
        <p><a href="password_forget.html">¿Olvidaste tu contraseña?</a></p>
    </div>
    <script>
    // Limpiar campos al cargar la página
    document.addEventListener("DOMContentLoaded", function() {
      document.getElementById("email").value = "";
      document.getElementById("password").value = "";
    });
  </script>
  </div>
</body>
</html>
