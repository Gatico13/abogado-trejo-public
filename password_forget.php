<?php
include "session_config.php";
include "conexion/conexion.php";

// Controlar el cache
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST["email"]);

    // Validar correo
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "<script>alert('Por favor, ingresa un correo válido.'); window.location.href = 'forgot_password.html';</script>";
        exit();
    }

    // Verificar si el correo existe
    $stmt = $conn->prepare("SELECT id FROM usuarios WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows == 0) {
        echo "<script>alert('No se encontró una cuenta con ese correo.'); window.location.href = 'forgot_password.html';</script>";
        exit();
    }

    $stmt->bind_result($user_id);
    $stmt->fetch();
    $stmt->close();

    // Generar token único
    $token = bin2hex(random_bytes(32));
    $hashed_token = hash('sha256', $token);
    $created_at = date('Y-m-d H:i:s');
    $expires_at = date('Y-m-d H:i:s', strtotime('+1 hour'));

    // Guardar token en la base de datos
    $stmt = $conn->prepare("INSERT INTO password_reset_tokens (user_id, token, created_at, expires_at) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("isss", $user_id, $hashed_token, $created_at, $expires_at);
    if (!$stmt->execute()) {
        echo "<script>alert('Error al procesar la solicitud. Intenta de nuevo.'); window.location.href = 'forgot_password.html';</script>";
        exit();
    }
    $stmt->close();

    // Enviar correo
    $reset_link = "http://localhost/Proyecto%20Abogado/reset_password.html?token=$token&email=" . urlencode($email);
    $subject = "Recuperar Contraseña - Abogados Trejo";
    $message = "Hola,\n\nPara restablecer tu contraseña, haz clic en el siguiente enlace:\n$reset_link\n\nEste enlace expira en 1 hora.\n\nSi no solicitaste esto, ignora este correo.\n\nSaludos,\nAbogados Trejo";
    $headers = "From: no-reply@http://localhost/Proyecto%20Abogado.com\r\n";

    if (mail($email, $subject, $message, $headers)) {
        echo "<script>alert('Se ha enviado un enlace de restablecimiento a tu correo.'); window.location.href = 'login.html';</script>";
    } else {
        echo "<script>alert('Error al enviar el correo. Intenta de nuevo.'); window.location.href = 'forgot_password.html';</script>";
    }
}
?>