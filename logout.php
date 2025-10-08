<?php
session_start();

// Destruir la sesión
$_SESSION = array();
session_destroy();

// Redirigir al login
header("Location: login.html?info=sesion_cerrada");
exit();
?>
