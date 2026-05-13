<?php
require_once '../includes/auth.php';
redireccionar_si_logueado();

$error = $_GET['error'] ?? '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro de Usuario</title>
    <link rel="stylesheet" href="../public/css/form.css">
    <link rel="stylesheet" href="../public/css/style.css">
</head>
<body>
    <form action="../auth/procesar_registro.php" method="POST">
        <h2 class="text-align__center">Registro</h2>
        <input 
            type="text" 
            name="cedula" 
            placeholder="Cédula" 
            value="<?php echo htmlspecialchars($_GET['cedula'] ?? ''); ?>"
            required>
        <input 
            type="text" 
            name="nombre" 
            placeholder="Nombre Completo" 
            value="<?php echo htmlspecialchars($_GET['nombre'] ?? ''); ?>"
            required>
        <input 
            type="email" 
            name="correo" 
            placeholder="Correo Electrónico" 
            value="<?php echo htmlspecialchars($_GET['correo'] ?? ''); ?>"
            required>
        <input 
            type="password" 
            name="password" 
            placeholder="Contraseña" 
            required>
        <button 
            style="margin-top: 15px"
            type="submit">
            Crear Cuenta
        </button>
        <?php
            if ($error == 'vacio') {
                echo '<p class="text-color__error">⚠️ Todos los campos son obligatorios.</p>';
            }
            
            if ($error == 'correo') {
                echo '<p class="text-color__warning">⚠️ El correo ya está registrado.</p>';
            }
        ?>
        <p>¿Ya tienes cuenta? <a href="login.php">Loguéate</a></p>
    </form>
</body>
</html>