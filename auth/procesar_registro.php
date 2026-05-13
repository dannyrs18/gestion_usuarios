<?php
include '../config/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $cedula = trim($_POST['cedula']);
    $nombre = trim($_POST['nombre']);
    $correo = trim($_POST['correo']);
    $password_plana = $_POST['password'];

    $datos_recuperados = [
        'cedula' => $cedula,
        'nombre' => $nombre,
        'correo' => $correo
    ];

    if (empty($cedula) || empty($nombre) || empty($correo) || empty($password_plana)) {
        $datos_recuperados['error'] = 'vacio';
        $query_string = http_build_query($datos_recuperados);
        header("Location: ../views/registro.php?" . $query_string);
        exit();
    }

    $password_hash = password_hash($password_plana, PASSWORD_DEFAULT);

    $buscar = "SELECT * FROM usuarios WHERE correo = '$correo'";
    $resultado = $conexion->query($buscar);

    if ($resultado->num_rows > 0) {
        $datos_recuperados['error'] = 'correo';
        $query_string = http_build_query($datos_recuperados);
        header("Location: ../views/registro.php?" . $query_string);
        exit();
    } else {
        $sql = "INSERT INTO usuarios (cedula, nombre, correo, password) 
                VALUES ('$cedula', '$nombre', '$correo', '$password_hash')";

        if ($conexion->query($sql) === TRUE) {
            header("Location: ../views/login.php");
        } else {
            echo "Error al registrar: " . $conexion->error;
        }
    }

    $conexion->close();
}
?>