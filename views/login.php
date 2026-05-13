<?php
require_once '../includes/auth.php';
redireccionar_si_logueado();

$error = $_GET['error'] ?? '';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Iniciar Sesión</title>
    <link rel="stylesheet" href="../public/css/form.css">
    <link rel="stylesheet" href="../public/css/style.css">
</head>
<body>
    <form action="../auth/procesar_login.php" method="POST">
        <h2 class="text-align__center">Login</h2>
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
            Entrar
        </button>
        <?php
            if ($error == 'vacio') {
                echo '<p class="text-color__error">⚠️ Todos los campos son obligatorios.</p>';
            }

            if ($error == 'error') {
                echo '<p class="text-color__error">⚠️ Correo o contraseña incorrectos.</p>';
            }
        ?>
        <p>¿No tienes cuenta? <a href="registro.php">Regístrate aquí</a></p>
    </form>
</body>
</html>