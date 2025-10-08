<?php
include "conexion/conexion.php";
// Verifica conexión
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

// Recoge y valida los datos del formulario
$nombre     = trim($_POST['nombre']);
$email      = trim($_POST['email']);
$password   = $_POST['password'];
$cpassword  = $_POST['cpassword'];

// Validaciones básicas
if (empty($nombre) || empty($email) || empty($password) || empty($cpassword)) {
    die("Por favor, completa todos los campos requeridos.");
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die("El correo electrónico no es válido.");
}

if ($password !== $cpassword) {
    die("Las contraseñas no coinciden.");
}

// Hashear contraseña
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// Verificar si el correo ya existe
$stmt = $conn->prepare("SELECT id FROM usuarios WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    die("Ya existe una cuenta con este correo electrónico.");
}
$stmt->close();

// Insertar nuevo usuario
$stmt = $conn->prepare("INSERT INTO usuarios (nombre, email, password) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $nombre, $email, $hashed_password);

if ($stmt->execute()) {
    // Redirigir al login después de 2 segundos
    echo "<script>
        alert('Registro exitoso. Ahora puedes iniciar sesión.');
        window.location.href = 'login.html';
    </script>";
} else {
    echo "Error al registrar: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>