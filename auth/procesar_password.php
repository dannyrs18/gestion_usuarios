<?php
include '../config/db.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_SESSION['usuario_id'];
    $pass_actual = $_POST['pass_actual'];
    $pass_nueva = $_POST['pass_nueva'];

    $sql = "SELECT password FROM usuarios WHERE id = '$id'";
    $res = $conexion->query($sql);
    $user = $res->fetch_assoc();

    if (password_verify($pass_actual, $user['password'])) {
        
        $nuevo_hash = password_hash($pass_nueva, PASSWORD_DEFAULT);
        
        $update = "UPDATE usuarios SET password = '$nuevo_hash' WHERE id = '$id'";
        if ($conexion->query($update)) {
            header("Location: ../views/perfil.php?exito=password");
        } else {
            header("Location: ../views/cambiar_password.php?error=db");
        }
    } else {
        header("Location: ../views/cambiar_password.php?error=clave_incorrecta");
    }
    $conexion->close();
}
?>