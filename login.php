<?php
session_start();

// Verificar si se ha enviado el formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = $_POST['password'] ?? '';

    // Validar la contraseña
    if ($password === 'salinas') {
        // Si la contraseña es correcta, establecer la sesión como iniciada
        $_SESSION['logged_in'] = true;
    } else {
        // Si la contraseña es incorrecta, redirigir al inicio
        $_SESSION['logged_in'] = false;
    }

    // Redirigir al index.php
    header('Location: index.php');
    exit();
}
