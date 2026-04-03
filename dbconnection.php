<?php
// ==========================================
// CLASE DE CONEXIÓN A BASE DE DATOS (MODELO)
// ==========================================

class DBConnection
{
    private $conexion;

    public function __construct()
    {
        // 1. Comprobamos que el archivo de configuración existe
        if (!file_exists('config.json')) {
            throw new Exception("No se encuentra el archivo config.json");
        }

        // 2. Leemos el archivo JSON y lo convertimos en un array de PHP
        $json_data = file_get_contents('config.json');
        $config = json_decode($json_data, true);

        // 3. Extraemos los datos del array
        $host = $config['host'];
        $user = $config['user'];
        $pass = $config['pass'];
        // No conectamos a $dbname todavía porque en crear.php nos piden crear la base de datos primero

        try {
            // 4. Creamos la conexión PDO (sin especificar base de datos de momento)
            // utf8mb4 es importante para que no haya problemas con acentos y caracteres especiales
            $dsn = "mysql:host=$host;charset=utf8mb4";

            $this->conexion = new PDO($dsn, $user, $pass);

            // 5. Le decimos a PDO que lance excepciones si hay errores SQL
            // Esto es magia pura: si falla una consulta, nuestro control.php lo atrapará y lo guardará en error.log
            $this->conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            // Si la conexión falla, lanzamos nuestra propia excepción
            throw new Exception("Fallo al conectar a MySQL: " . $e->getMessage());
        }
    }

    // Método para obtener el objeto de conexión y poder hacer consultas en otros archivos
    public function getConexion()
    {
        return $this->conexion;
    }
}
