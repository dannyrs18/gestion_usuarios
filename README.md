# 🛡️ Sistema de Autenticación y Gestión de Usuarios

Este sistema es una aplicación web desarrollada en PHP que implementa un flujo completo de autenticación y gestión de perfiles. El proyecto se centra en la seguridad de los datos y el manejo de sesiones.

## 📖 Descripción del Sistema

El sistema permite la administración de cuentas de usuario a través de los siguientes módulos:

- Registro e Inicio de Sesión: Validación de credenciales y protección contra correos duplicados.

- Panel de Bienvenida: Un Dashboard que redirige al usuario según su estado de autenticación.

- Gestión de Perfil: Módulo para actualizar información personal (nombre y correo) asegurando la integridad de la base de datos.

- Seguridad: Cambio de contraseña con verificación de clave actual y encriptación mediante algoritmos hash.

- Control de Acceso: Middleware centralizado que protege las rutas privadas de accesos no autorizados.

## 💻 Requisitos del Sistema

Para ejecutar este proyecto localmente, asegúrate de cumplir con lo siguiente:

- Servidor Web: Apache (incluido en XAMPP).

- Lenguaje: PHP 8.x o superior.

- Base de Datos: MySQL / MariaDB.

- Gestor de BD: phpMyAdmin o cualquier cliente SQL.

## 🛠️ Pasos para Instalar y Probar Localmente

### 1. Clonar o Descargar el Proyecto

Descarga los archivos y colócalos en la carpeta de tu servidor local (ejemplo: C:/xampp/htdocs/tu-proyecto/).

### 2. Configurar la Base de Datos

1. Abre phpMyAdmin y crea una base de datos llamada sistema_usuarios (o el nombre que prefieras).

2. Ejecuta la siguiente sentencia SQL para crear la tabla necesaria:
```
CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    cedula VARCHAR(15) NOT NULL UNIQUE,
    nombre VARCHAR(100) NOT NULL,
    correo VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

### 3. Ajustar la Conexión


Edita el archivo config/db.php con las credenciales de tu servidor local:
```
$host = "localhost";    
$user = "root";         
$pass = "";             
$db   = "sistema_usuarios"; 
```

### 4. Pruebas del Sistema

1. Inicia los módulos de Apache y MySQL en tu panel de control (XAMPP).

2. Accede desde tu navegador a: http://localhost/tu-proyecto/.

3. Registro: Crea una cuenta nueva para probar la encriptación.

4. Login: Ingresa con tus credenciales.

5. Perfil: Intenta modificar tus datos y verifica que la sesión se actualice automáticamente.

6. Logout: Cierra sesión y verifica que ya no puedes acceder al perfil escribiendo la URL directamente.