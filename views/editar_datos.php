<?php
require_once '../includes/auth.php';
verificar_sesion();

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
    <form action="../auth/procesar_actualizacion.php" method="POST">
        <h2 class="text-align__center">📝 Editar Perfil</h2>
        <input 
            type="text" 
            placeholder="Cédula" 
            value="<?php echo htmlspecialchars($_SESSION['cedula']); ?>"
            class="input__disabled"
            readonly>
        <input 
            type="text" 
            name="nombre" 
            placeholder="Nombre Completo" 
            value="<?php echo htmlspecialchars($_SESSION['nombre']); ?>"
            required>
        <input 
            type="email" 
            name="correo" 
            placeholder="Correo Electrónico" 
            value="<?php echo htmlspecialchars($_SESSION['correo']); ?>"
            required>
        <button 
            style="margin: 15px auto"
            type="submit">
            Guardar Cambios
        </button>
        <?php
            if ($error == 'vacio') {
                echo '<p class="text-color__error" style="margin-top: 0px">⚠️ Todos los campos son obligatorios.</p>';
            }

            if ($error == 'correo') {
                echo '<p class="text-color__warning" style="margin-top: 0px">⚠️ El nuevo correo proporcionado ya existe.</p>';
            }
        ?>
        <a href="perfil.php">⬅️ Volver al Panel</a>
    </form>
</body>
</html>