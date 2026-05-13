<?php
session_start();
/**
 * Función para proteger páginas privadas.
 * Si no hay sesión, expulsa al usuario al login.
 */
function verificar_sesion() {
    if (!isset($_SESSION['usuario_id'])) {
        header("Location: login.php");
        exit();
    }
}

/**
 * Función para redireccionar si ya está logueado.
 */
function redireccionar_si_logueado() {
    if (isset($_SESSION['usuario_id'])) {
        header("Location: perfil.php");
        exit();
    }
}
?>