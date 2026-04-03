<?php
// ==========================================
// EJERCICIO 5: login.php (CONTROLADOR)
// ==========================================
require_once 'control.php';

use DBConnection;
use Carrito;
// Iniciamos la sesión SIEMPRE antes de enviar cualquier HTML al navegador
session_start();

$mensaje_error = "";

// Comprobamos si nos llegan datos del formulario por el método POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $db = new DBConnection();
        $pdo = $db->getConexion();
        $pdo->exec("USE examen");

        // 1. REQUISITO: Comprobar si hay datos cargados (Ejercicio 3)
        $stmt_check = $pdo->query("SELECT COUNT(*) FROM ecomm_customers");
        if ($stmt_check->fetchColumn() == 0) {
            throw new Exception("Error: No hay datos en la base de datos. Ejecuta primero crear.php y cargar.php");
        }

        // Recogemos los datos del formulario
        $usuario = $_POST['usuario'];
        $email = $_POST['password'];

        // REQUISITO: La contraseña se guardó en MD5, así que encriptamos lo que pone el usuario para comparar
        $password_md5 = md5($email);

        // Preparamos la consulta para buscar al usuario
        $stmt = $pdo->prepare("SELECT id, nombre FROM ecomm_customers WHERE nombre = :nombre AND password = :password");
        $stmt->execute([
            ':nombre' => $usuario,
            ':password' => $password_md5
        ]);

        // Intentamos sacar los datos
        $cliente = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($cliente) {
            // LOGIN CORRECTO

            // 2. REQUISITO: Guardar ID y nombre en sesión (Ejercicio 6)
            $_SESSION['usuario_id'] = $cliente['id'];
            $_SESSION['usuario_nombre'] = $cliente['nombre'];

            // 3. REQUISITO: Guardar instancia de Carrito en sesión si no existe (Ejercicio 1e)
            if (!isset($_SESSION['carrito'])) {
                $_SESSION['carrito'] = new Carrito();
            }

            // Redirigimos al listado de productos
            header("Location: listarProductos.php");
            exit(); // Siempre ponemos exit después de un header Location

        } else {
            // LOGIN INCORRECTO
            throw new Exception("Usuario o contraseña incorrectos.");
        }
    } catch (Exception $e) {
        // 4. REQUISITO: Capturar la excepción y pintar en rojo
        $mensaje_error = $e->getMessage();
    }
} else {
    // Si alguien entra a login.php escribiéndolo en la URL sin enviar el formulario, lo devolvemos al index
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Error de Login</title>
</head>

<body>
    <h2>examen (examen)</h2>
    <h3>Acceso de clientes</h3>

    <h4>Login</h4>

    <?php if ($mensaje_error != ""): ?>
        <p style="color: red; font-weight: bold;"><?php echo htmlspecialchars($mensaje_error); ?></p>
    <?php endif; ?>

    <form action="login.php" method="POST">
        <label>Usuario: nombreUser (ej. SMITH) - Password: email.</label><br><br>

        <label for="usuario">Usuario (nombreUser):</label><br>
        <input type="text" id="usuario" name="usuario" required><br><br>

        <label for="password">Password (email):</label><br>
        <input type="password" id="password" name="password" required><br><br>

        <button type="submit">Entrar</button>
    </form>
</body>

</html>