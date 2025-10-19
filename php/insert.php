<?php
include 'conex.php';

session_start();

// Validar token CSRF
if (!isset($_POST['csrf_token']) || !isset($_SESSION['csrf_token']) || 
    !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
    $_SESSION['mensaje_error'] = "Error de validación del formulario.";
    header("Location: ../index.php#contacto");
    exit;
}

// Limpiar el token usado
unset($_SESSION['csrf_token']);

if (isset($_POST['nombre']) && isset($_POST['email']) && isset($_POST['mensaje'])) {
    $nombre = $_POST['nombre'];
    $email = $_POST['email'];
    $mensaje = $_POST['mensaje'];

    $stmt = $conn->prepare("INSERT INTO contactos (nombre, email, mensaje) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $nombre, $email, $mensaje);

    if ($stmt->execute()) {
        $_SESSION['mensaje_exito'] = "¡Gracias! Tu mensaje ha sido enviado correctamente.";
    } else {
        $_SESSION['mensaje_error'] = "Error al enviar tu mensaje: " . $stmt->error;
    }

    $stmt->close();
} else {
    $_SESSION['mensaje_error'] = "Por favor, completa todos los campos del formulario.";
}

$conn->close();

// Redirigir de vuelta a la página principal
header("Location: ../index.php#contacto");
exit;
?>

