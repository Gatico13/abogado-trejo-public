<?php
// Configuración segura de sesiones
ini_set('session.cookie_secure', '1');     // Solo HTTPS
ini_set('session.cookie_httponly', '1');   // No accesible desde JS
ini_set('session.cookie_samesite', 'Strict'); // Previene CSRF
ini_set('session.use_strict_mode', '1');   // Modo estricto para IDs de sesión

// Iniciar sesión con opciones (PHP 7.3+)
session_start([
    'cookie_secure' => true,
    'cookie_httponly' => true,
    'cookie_samesite' => 'Strict',
]);

// Timeout de sesión en servidor (5 minutos = 300 segundos)
$session_timeout = 300;
if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > $session_timeout)) {
    // Sesión expirada por inactividad
    session_unset();
    session_destroy();
    header("Location: index.php");
    exit();
}
$_SESSION['last_activity'] = time(); // Actualizar timestamp de actividad

// Validar User-Agent para prevenir hijacking
if (!isset($_SESSION['user_agent'])) {
    $_SESSION['user_agent'] = $_SERVER['HTTP_USER_AGENT'];
} elseif ($_SESSION['user_agent'] !== $_SERVER['HTTP_USER_AGENT']) {
    // User-Agent cambió: posible hijacking
    session_unset();
    session_destroy();
    header("Location: index.php?error=sesion_invalida");
    exit();
}
?>