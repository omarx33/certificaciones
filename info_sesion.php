<?php
require_once __DIR__ . '/config/session_config.php';

echo "<h2>Información de la Sesión</h2>";
echo "<pre>";
echo "ID de Sesión: " . session_id() . "\n";
echo "Usuario ID: " . ($_SESSION['ID'] ?? 'No autenticado') . "\n";
echo "Huella digital: " . ($_SESSION['session_fingerprint'] ?? 'No definida') . "\n";
echo "User Agent: " . $_SERVER['HTTP_USER_AGENT'] . "\n";
echo "IP: " . $_SERVER['REMOTE_ADDR'] . "\n";
echo "</pre>";
?>
