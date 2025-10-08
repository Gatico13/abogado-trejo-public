<?php
session_start();
include "conexion/conexion.php";

if (!isset($_SESSION["usuario_id"]) || $_SESSION["rol"] !== "cliente") {
    header("Location: login.html");
    exit();
}

$cliente_id = $_SESSION["usuario_id"];
$fecha = $_POST["fecha"];
$hora = $_POST["hora"];
$mensaje = "";

// Verificar si ya existe una cita para la misma fecha y hora
$verificar = $conn->query("SELECT * FROM citas WHERE fecha = '$fecha' AND hora = '$hora'");

if ($verificar->num_rows > 0) {
    $mensaje = "Ya hay una cita registrada para esa fecha y hora. Intenta con otro horario.";
    $_SESSION['mensaje_cita'] = ["texto" => $mensaje, "tipo" => "error"];
    header("Location: agendar_cita.php");
    exit();
}

// Insertar la nueva cita
$sql = "INSERT INTO citas (cliente_id, fecha, hora) VALUES ('$cliente_id', '$fecha', '$hora')";
if ($conn->query($sql)) {
    $mensaje = "¡Tu cita fue registrada con éxito!";
    $_SESSION['mensaje_cita'] = ["texto" => $mensaje, "tipo" => "exito"];
} else {
    $mensaje = "Error al registrar la cita: " . $conn->error;
    $_SESSION['mensaje_cita'] = ["texto" => $mensaje, "tipo" => "error"];
}

header("Location: agendar_cita.php");
exit();
?>
