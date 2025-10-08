<?php
session_start();
include "conexion/conexion.php";

if (!isset($_SESSION["usuario_id"]) || $_SESSION["rol"] !== "admin") {
    header("Location: login.html");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id_caso = intval($_POST["caso_id"]);
    $nuevo_estado = $_POST["estado"];

    $sql = "UPDATE casos SET estado = '$nuevo_estado' WHERE id = $id_caso";
    $conn->query($sql);
}

header("Location: admin.php");
exit();
?>