<?php
include '../config/db.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $correo = trim($_POST['correo']);
    $password_plana = $_POST['password'];

    if (empty($correo) || empty($password_plana)) {
        header("Location: ../views/login.php?error=vacio&correo=$correo");
        exit();
    }

    $sql = "SELECT * FROM usuarios WHERE correo = '$correo'";
    $resultado = $conexion->query($sql);

    if ($resultado->num_rows === 1) {
        $usuario = $resultado->fetch_assoc();

        if (password_verify($password_plana, $usuario['password'])) {
            
            $_SESSION['usuario_id'] = $usuario['id'];
            $_SESSION['nombre'] = $usuario['nombre'];
            $_SESSION['correo'] = $usuario['correo'];
            $_SESSION['cedula'] = $usuario['cedula'];

            header("Location: ../views/perfil.php");
            exit();
        } else {
            header("Location: ../views/login.php?error=error&correo=$correo");
            exit();
        }
    } else {
        header("Location: ../views/login.php?error=error&correo=$correo");
        exit();
    }

    $conexion->close();
}
?>