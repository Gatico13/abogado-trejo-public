<?php
session_start();
include "conexion/conexion.php";

if (!isset($_SESSION["usuario_id"]) || $_SESSION["rol"] !== "admin") {
    header("Location: login.html");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["id"]) && isset($_POST["estado"])) {
    $id = intval($_POST["id"]);
    $estado = $_POST["estado"];

    $conn->query("UPDATE citas SET estado='$estado' WHERE id=$id");
}

header("Location: citas_abogado.php");
exit();
?>