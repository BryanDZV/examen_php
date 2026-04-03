<?php
// ==========================================
// EJERCICIO 9: facturar.php
// ==========================================
require_once 'control.php';
session_start();

// 1. SEGURIDAD Y COMPROBACIONES
if (!isset($_SESSION['usuario_id'])) {
    header("Location: index.php");
    exit();
}

$carrito = $_SESSION['carrito'];
$productos_carrito = $carrito->devolver_productos();

if (empty($productos_carrito)) {
    // Si intentan facturar un carrito vacío, los devolvemos atrás
    header("Location: view_cart.php");
    exit();
}

try {
    $db = new DBConnection();
    $pdo = $db->getConexion();
    $pdo->exec("USE ecommerce");

    // 2. OBTENER DATOS DEL CLIENTE
    // Necesitamos el email para la factura, así que lo buscamos por el ID de la sesión
    $stmt = $pdo->prepare("SELECT nombre, correo FROM ecomm_customers WHERE id = :id");
    $stmt->execute([':id' => $_SESSION['usuario_id']]);
    $cliente = $stmt->fetch(PDO::FETCH_ASSOC);

    $nombre_cliente = strtolower($cliente['nombre']);
    $email_cliente = $cliente['correo'];
    $fecha_actual = date('d/m/Y');

    // Para el nombre del archivo usamos un formato de fecha sin barras para que sea válido en Windows/Linux
    $fecha_archivo = date('Ymd');

    // 3. LEER LA PREFERENCIA DE LA COOKIE
    $formato = isset($_COOKIE['formato_factura']) ? $_COOKIE['formato_factura'] : 'xml';

    // El nombre del archivo según el enunciado: cliente_fecha.xml/json
    $nombre_fichero = "{$nombre_cliente}_{$fecha_archivo}.{$formato}";
    $contenido_fichero = "";

    // 4. GENERAR EL CONTENIDO SEGÚN EL FORMATO ELEGIDO
    if ($formato === 'xml') {
        // --- GENERACIÓN DE XML ---
        // Usamos una cadena de texto para montarlo exactamente como pide el examen
        $contenido_fichero = "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n";
        $contenido_fichero .= "<factura>\n";
        $contenido_fichero .= "    <fecha>{$fecha_actual}</fecha>\n";
        $contenido_fichero .= "    <cliente>{$cliente['nombre']}</cliente>\n";
        $contenido_fichero .= "    <email>{$email_cliente}</email>\n";
        // Simulamos la dirección vacía ya que no está en la BD como dice el examen
        $contenido_fichero .= "    <direccion></direccion>\n";
        $contenido_fichero .= "    <productos>\n";

        foreach ($productos_carrito as $id => $item) {
            $prod = $item['producto'];
            $cantidad = $item['cantidad'];
            $precio = $prod->getPrecio();
            $total_linea = $precio * $cantidad;

            // Suponemos que el ID que guardamos tiene el nombre real para cuadrar con el enunciado
            $nombre_prod = htmlspecialchars($prod->getId());

            $contenido_fichero .= "        <producto>\n";
            $contenido_fichero .= "            <nombre>{$nombre_prod}</nombre>\n";
            $contenido_fichero .= "            <cantidad>{$cantidad}</cantidad>\n";
            $contenido_fichero .= "            <precio>{$precio}</precio>\n";
            $contenido_fichero .= "            <total>{$total_linea}</total>\n";
            $contenido_fichero .= "        </producto>\n";
        }

        $contenido_fichero .= "    </productos>\n";
        $contenido_fichero .= "    <total>" . $carrito->calcula_total() . "</total>\n";
        $contenido_fichero .= "</factura>";
    } else {
        // --- GENERACIÓN DE JSON ---
        // Para JSON es mucho más fácil: creamos un array de PHP y lo convertimos
        $datos_factura = [
            'factura' => [
                'fecha' => $fecha_actual,
                'cliente' => $cliente['nombre'],
                'email' => $email_cliente,
                'direccion' => '',
                'productos' => [],
                'total' => $carrito->calcula_total()
            ]
        ];

        foreach ($productos_carrito as $id => $item) {
            $prod = $item['producto'];
            $datos_factura['factura']['productos'][] = [
                'nombre' => $prod->getId(),
                'cantidad' => $item['cantidad'],
                'precio' => $prod->getPrecio(),
                'total' => $prod->getPrecio() * $item['cantidad']
            ];
        }

        // json_encode con JSON_PRETTY_PRINT lo formatea bonito con saltos de línea
        $contenido_fichero = json_encode($datos_factura, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    }

    // 5. GUARDAR EL ARCHIVO FÍSICO EN EL SERVIDOR
    // file_put_contents crea el archivo si no existe y le mete la cadena de texto que hemos preparado
    file_put_contents($nombre_fichero, $contenido_fichero);

    // 6. LIMPIAR EL CARRITO TRAS LA COMPRA
    $carrito->eliminar_carrito();
} catch (Exception $e) {
    throw $e;
}

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Factura Generada</title>
</head>

<body>
    <h2>¡Compra completada con éxito!</h2>
    <p>Se ha generado el archivo de facturación correctamente.</p>

    <div style="background: #e6ffe6; padding: 15px; border: 1px solid #4CAF50; margin-bottom: 20px;">
        <p><strong>Archivo generado:</strong> <?php echo htmlspecialchars($nombre_fichero); ?></p>
        <p><em>(El archivo se ha guardado en la carpeta de tu proyecto)</em></p>
    </div>

    <h3>Vista previa del contenido:</h3>
    <pre style="background: #f4f4f4; padding: 10px; border: 1px solid #ccc;">
<?php echo htmlspecialchars($contenido_fichero); ?>
    </pre>

    <a href="listar_productos.php"><button>Volver a la tienda</button></a>
</body>

</html>