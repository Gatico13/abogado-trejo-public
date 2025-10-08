<?php
session_start();
header('Content-Type: application/json');

// Controlar el cache
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

$isLoggedIn = isset($_SESSION['usuario_id']) && !empty($_SESSION['usuario_id']);
echo json_encode(['isLoggedIn' => $isLoggedIn]);
?>