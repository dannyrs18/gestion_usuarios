<?php
require_once '../includes/auth.php';
verificar_sesion();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Cambiar Contraseña</title>
    <link rel="stylesheet" href="../public/css/form.css">
    <link rel="stylesheet" href="../public/css/style.css">
</head>
<body>
    <form action="../auth/procesar_password.php" method="POST">
        <h2 class="text-align__center">🔑 Cambiar Clave</h2>
        <input 
            type="password" 
            name="pass_actual" 
            placeholder="Contraseña Actual" 
            value="<?php echo htmlspecialchars($_GET['correo'] ?? ''); ?>"
            required>
        <input 
            type="password" 
            name="pass_nueva" 
            placeholder="Contraseña nueva" 
            required>
        <button 
            style="margin: 15px auto"
            type="submit">
            Entrar
        </button>

        <?php if(isset($_GET['error'])): ?>
            <p class="text-color__error" style="margin-top: 0px">⚠️ <?php echo $_GET['error'] == 'clave_incorrecta' ? 'La clave actual no coincide.' : 'Error al actualizar.'; ?></p>
        <?php endif; ?>

        <a href="perfil.php">⬅️ Volver al Panel</a></p>
    </form>
</body>
</html>