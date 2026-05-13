<?php
session_start();

if (isset($_SESSION['usuario_id'])) {
    header("Location: views/perfil.php");
    exit();
} else {
    header("Location: views/login.php");
    exit();
}
?>