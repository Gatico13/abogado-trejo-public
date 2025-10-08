<?php
include "conexion.php";
$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $nombre = $_POST["nombre"];
  $email = $_POST["email"];
  $password = password_hash($_POST["password"], PASSWORD_DEFAULT);

  $sql = "INSERT INTO clientes (nombre, email, password) VALUES ('$nombre', '$email', '$password')";

  if ($conn->query($sql) === TRUE) {
    $mensaje = "Cuenta creada con éxito. Ya puedes iniciar sesión.";
  } else {
    $mensaje = "Error: " . $conn->error;
  }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Registro Cliente</title>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/css/materialize.min.css" rel="stylesheet">
</head>
<body class="blue lighten-5">
  <div class="container" style="margin-top: 50px;">
    <h4 class="center-align">Registro de Cliente</h4>
    <?php if ($mensaje): ?>
      <div class="card-panel teal lighten-4 teal-text text-darken-4 center-align"><?php echo $mensaje; ?></div>
    <?php endif; ?>

    <form method="POST">
      <div class="input-field">
        <input type="text" name="nombre" required>
        <label>Nombre completo</label>
      </div>
      <div class="input-field">
        <input type="email" name="email" required>
        <label>Email</label>
      </div>
      <div class="input-field">
        <input type="password" name="password" required>
        <label>Contraseña</label>
      </div>
      <button class="btn blue" type="submit">Registrarse</button>
      <a href="login_cliente.php" class="btn-flat">Ya tengo cuenta</a>
    </form>
  </div>
</body>
</html>
