<?php
session_start();
include "conexion/conexion.php";

// Verificar si el usuario está autenticado
if (!isset($_SESSION["usuario_id"]) || $_SESSION["rol"] !== "cliente") {
    header("Location: login.html");
    exit();
}

// Validar que se recibió el formulario
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $descripcion = mysqli_real_escape_string($conn, $_POST["descripcion"]);
    $cliente_id = $_SESSION["usuario_id"];
    $fecha = date("Y-m-d H:i:s");
    $archivo_path = "";

    // Manejo del archivo si se sube
    if (isset($_FILES["archivo"]) && $_FILES["archivo"]["error"] == 0) {
        $directorio = "uploads/";
        if (!is_dir($directorio)) {
            mkdir($directorio, 0755, true);
        }

        $nombre_archivo = time() . "_" . basename($_FILES["archivo"]["name"]);
        $ruta_completa = $directorio . $nombre_archivo;

        if (move_uploaded_file($_FILES["archivo"]["tmp_name"], $ruta_completa)) {
            $archivo_path = $ruta_completa;
        }
    }

    // Insertar en la base de datos
    $sql = "INSERT INTO casos (cliente_id, descripcion, archivo, fecha, estado)
            VALUES ('$cliente_id', '$descripcion', '$archivo_path', '$fecha', 'pendiente')";

    if ($conn->query($sql) === TRUE) {
        header("Location: cliente.php?caso=registrado");
        exit();
    } else {
        echo "Error al guardar el caso: " . $conn->error;
    }

    $conn->close();
} else {
    echo "Acceso no permitido.";
}
?>