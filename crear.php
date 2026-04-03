<?php
// ==========================================
// EJERCICIO 2: crear.php (CONTROLADOR/MODELO)
// ==========================================
require_once 'control.php';

use DBConnection;

try {
    // 1. Instanciamos nuestra conexión
    $db = new DBConnection();
    $pdo = $db->getConexion();

    // 2. Creamos la base de datos si no existe
    $pdo->exec("CREATE DATABASE IF NOT EXISTS examen DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");

    // 3. Le decimos a PDO que a partir de ahora use esa base de datos
    $pdo->exec("USE examen");

    // 4. Simulamos el archivo tablas.sql creando la tabla de clientes
    $sql_clientes = "CREATE TABLE IF NOT EXISTS ecomm_customers (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nombre VARCHAR(100) NOT NULL,
        correo VARCHAR(100) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL
    )";
    $pdo->exec($sql_clientes);

    // 5. Simulamos la tabla de productos
    $sql_productos = "CREATE TABLE IF NOT EXISTS productos (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nombre VARCHAR(150) NOT NULL,
        imagen VARCHAR(255) NOT NULL,
        precio DECIMAL(10, 2) NOT NULL
    )";
    $pdo->exec($sql_productos);

    // 6. Mensaje de éxito y enlace al siguiente paso (cargar.php)
    echo "<h2>Paso 1 completado: Base de datos y tablas creadas correctamente.</h2>";
    echo "<p>Siguiente paso: Cargar los datos desde el archivo XML.</p>";
    echo "<a href='cargar.php'><button>Ir a cargar.php</button></a>";
} catch (Exception $e) {
    // Si algo falla, se usará nuestro manejador de excepciones de control.php
    throw $e;
}
