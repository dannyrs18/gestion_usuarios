<?php
session_start();
// SEGURIDAD: Verificar si el usuario está logueado
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit();
}

$nombre = $_SESSION['nombre'];
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel de Control - Bienvenida</title>
    <link rel="stylesheet" href="../public/css/perfil.css">
    <link rel="stylesheet" href="../public/css/style.css">
</head>
<body>
    <div class="dashboard">
        <h1 class="title">¡Hola, <?php echo htmlspecialchars($nombre); ?>!</h1>
        <p class="text">¿Qué deseas gestionar hoy en tu cuenta?</p>

        <div class="menu">
            <!-- Botón para editar Nombre y Correo -->
            <a href="editar_datos.php" class="menu-item">📝 Modificar Datos Personales</a>
            
            <!-- Botón para cambiar Contraseña -->
            <a href="cambiar_password.php" class="menu-item">🔒 Seguridad y Contraseña</a>
        </div>

        <a href="../auth/logout.php" class="logout">Cerrar sesión de forma segura</a>
    </div>
</body>
</html>