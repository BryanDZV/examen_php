<?php
// ==========================================
// EJERCICIO 3: cargar.php (CONTROLADOR/MODELO)
// ==========================================
require_once 'control.php';

use DBConnection;

try {
    $db = new DBConnection();
    $pdo = $db->getConexion();

    // Seleccionamos la base de datos que creamos en el paso anterior
    $pdo->exec("USE examen");

    // 1. Comprobamos que existe el archivo XML
    $fichero_xml = 'usuarios.xml';
    if (!file_exists($fichero_xml)) {
        throw new Exception("No se encuentra el archivo $fichero_xml");
    }

    // 2. Cargamos el archivo XML en un objeto que PHP pueda entender fácilmente
    $xml = simplexml_load_file($fichero_xml);

    // 3. Preparamos la consulta SQL (Usamos prepare para evitar Inyección SQL)
    $stmt_usuarios = $pdo->prepare("INSERT INTO ecomm_customers (nombre, correo, password) VALUES (:nombre, :correo, :password)");

    // 4. Recorremos cada <usuario> dentro del XML
    $usuarios_insertados = 0;
    foreach ($xml->usuario as $usuario) {
        // Convertimos a string para asegurarnos de que PHP no lo trate como un objeto XML
        $nombre = (string)$usuario->nombre;
        $correo = (string)$usuario->correo;

        // REQUISITO DEL EXAMEN: El correo es la contraseña, encriptada en MD5
        $password_md5 = md5($correo);

        try {
            // Ejecutamos la consulta con los datos de esta vuelta del bucle
            $stmt_usuarios->execute([
                ':nombre' => $nombre,
                ':correo' => $correo,
                ':password' => $password_md5
            ]);
            $usuarios_insertados++;
        } catch (PDOException $e) {
            // El código 23000 significa "Entrada duplicada". Si el correo ya existe, lo ignoramos para que no rompa.
            if ($e->getCode() != 23000) {
                throw $e;
            }
        }
    }

    // ---------------------------------------------------------
    // EXTRA: Insertamos productos de prueba para poder hacer los siguientes ejercicios
    // ---------------------------------------------------------
    $stmt_prod = $pdo->prepare("INSERT IGNORE INTO productos (id, nombre, imagen, precio) VALUES (:id, :nombre, :imagen, :precio)");
    $productos_demo = [
        ['id' => 1, 'nombre' => 'Camiseta de Zayas', 'imagen' => 'camiseta.jpg', 'precio' => 17.95],
        ['id' => 2, 'nombre' => 'Pegatina para parachoques', 'imagen' => 'pegatina.jpg', 'precio' => 5.95],
        ['id' => 3, 'nombre' => 'Taza de Cafe', 'imagen' => 'taza.jpg', 'precio' => 8.95]
    ];
    foreach ($productos_demo as $prod) {
        $stmt_prod->execute($prod);
    }

    // 5. Mostramos mensaje de éxito y el botón para volver al Login
    echo "<h2>Paso 2 completado: Datos cargados correctamente.</h2>";
    echo "<p>Se han insertado $usuarios_insertados usuarios en la base de datos.</p>";
    echo "<p>Base de datos lista. Ya puedes iniciar sesión.</p>";
    echo "<a href='index.php'><button>Ir al Login</button></a>";
} catch (Exception $e) {
    throw $e;
}
