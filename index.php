<?php
// saludo_v2.php

$nombre = $_GET['n'] ?? 'amigo';
$saludos = ['Hola', 'Buenos días', '¿Qué tal?', 'Saludos'];
echo $saludos[array_rand($saludos)] . ', ' . htmlspecialchars($nombre) . '!';
?>