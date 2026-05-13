<?php
include '../config/db.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_actual = $_SESSION['usuario_id'];
    $nuevo_nombre = trim($_POST['nombre']);
    $nuevo_correo = trim($_POST['correo']);

    if (empty($nuevo_nombre) || empty($nuevo_correo)) {
        header("Location: ../views/editar_datos.php?error=vacio");
        exit();
    }

    $sql_check = "SELECT id FROM usuarios WHERE correo = '$nuevo_correo' AND id != '$id_actual'";
    $resultado_check = $conexion->query($sql_check);

    if ($resultado_check->num_rows > 0) {
        header("Location: ../views/editar_datos.php?error=correo_duplicado&nombre=$nuevo_nombre&correo=$nuevo_correo");
        exit();
    }

    $sql_update = "UPDATE usuarios SET nombre = '$nuevo_nombre', correo = '$nuevo_correo' WHERE id = '$id_actual'";

    if ($conexion->query($sql_update) === TRUE) {
        $_SESSION['nombre'] = $nuevo_nombre;
        $_SESSION['correo'] = $nuevo_correo;

        header("Location: ../views/perfil.php?exito=datos");
    } else {
        echo "Error: " . $conexion->error;
    }

    $conexion->close();
}
?>