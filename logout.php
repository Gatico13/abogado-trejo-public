<?php
session_start();

// Destruir la sesión
$_SESSION = array();
session_destroy();

// Redirigir al login
header("Location: login.php?info=sesion_cerrada");
exit();
?>
