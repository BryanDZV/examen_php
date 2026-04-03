<?php
// ==========================================
// EJERCICIO 7: detalle.php
// ==========================================
require_once 'control.php';

use DBConnection;
use Producto;

session_start();

// 1. SEGURIDAD BÁSICA
if (!isset($_SESSION['usuario_id'])) {
    header("Location: index.php");
    exit();
}

$db = new DBConnection();
$pdo = $db->getConexion();
$pdo->exec("USE ecommerce");

$carrito = $_SESSION['carrito'];
$mensaje_error = "";
$producto_datos = null;

try {
    // 2. RECIBIR EL ID DEL PRODUCTO
    if (!isset($_GET['id']) || empty($_GET['id'])) {
        throw new Exception("Error: No se ha especificado ningún producto para ver su detalle.");
    }

    $id_producto_url = $_GET['id'];

    // 3. CONSULTAR EL PRODUCTO EN LA BASE DE DATOS
    // El enunciado pide "utilizar algún método de la clase producto". 
    // Para ser estrictos con esto, podríamos tener un método en la clase Producto que haga la consulta, 
    // pero lo normal en este patrón es que el Modelo (Producto) no sepa de la BD.
    // Vamos a hacer la consulta aquí para mantener la simplicidad y crear el objeto Producto después.
    $stmt = $pdo->prepare("SELECT id, nombre, precio, imagen FROM productos WHERE id = :id");
    $stmt->execute([':id' => $id_producto_url]);

    $producto_datos = $stmt->fetch(PDO::FETCH_ASSOC);

    // 4. REQUISITO EXAMEN: Si no existe, levantar excepción
    if (!$producto_datos) {
        throw new Exception("Error controlado: El producto que intentas comprar no existe en nuestra base de datos.");
    }

    // --- PROCESAMIENTO DEL FORMULARIO DE COMPRA (Si se ha pulsado el botón) ---
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['accion_carrito'])) {
        $cantidad = (int)$_POST['cantidad'];

        // Creamos la instancia de Producto que nos pide el método añadir del carrito
        // Usamos la clase que creamos en el Ejercicio 1
        $obj_producto = new Producto($producto_datos['id'], $producto_datos['precio']);

        // El método añadir del carrito se encarga de sumar o actualizar, y lanza excepción si es <= 0
        // Le pasamos el objeto entero y la cantidad, como diseñamos en la Fase 2
        $carrito->anadir($obj_producto, $cantidad);

        // Refrescamos la página para evitar reenvíos del formulario al actualizar
        header("Location: detalle.php?id=" . $id_producto_url);
        exit();
    }
} catch (Exception $e) {
    // Capturamos cualquier excepción (producto no existe, cantidad 0, etc.)
    $mensaje_error = $e->getMessage();
}

// 5. PREPARAR DATOS PARA LA VISTA
// Comprobamos si el producto actual ya está en el carrito para adaptar el formulario
$productos_en_carrito = $carrito->devolver_productos();
$ya_en_carrito = false;
$cantidad_actual = 0;

if ($producto_datos && isset($productos_en_carrito[$producto_datos['id']])) {
    $ya_en_carrito = true;
    $cantidad_actual = $productos_en_carrito[$producto_datos['id']]['cantidad'];
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Detalle de Producto</title>
    <style>
        .cabecera {
            display: flex;
            justify-content: space-between;
            border-bottom: 1px solid #ccc;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }

        .producto-detalle {
            display: flex;
            gap: 20px;
        }

        .producto-imagen {
            max-width: 200px;
            border: 1px solid #eee;
            padding: 10px;
        }

        .producto-info {
            flex-grow: 1;
        }

        .form-compra {
            background: #f9f9f9;
            padding: 15px;
            margin-top: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
    </style>
</head>

<body>

    <div class="cabecera">
        <div>
            <h2>Detalle de producto</h2>
            <p>Cliente: <strong><?php echo htmlspecialchars($_SESSION['usuario_nombre']); ?></strong></p>
        </div>
        <div style="text-align: right; margin-top: 20px;">
            <a href="listar_productos.php">&larr; Volver</a> |
            <a href="view_cart.php">🛒 Carrito (<?php echo $carrito->getNumProductos(); ?>)</a>
        </div>
    </div>

    <?php if ($mensaje_error != ""): ?>
        <p style="color: red; font-weight: bold; padding: 20px; border: 1px solid red;"><?php echo htmlspecialchars($mensaje_error); ?></p>

    <?php elseif ($producto_datos): ?>

        <div class="producto-detalle">
            <div>
                <img src="<?php echo htmlspecialchars($producto_datos['imagen']); ?>" alt="<?php echo htmlspecialchars($producto_datos['nombre']); ?>" class="producto-imagen">
            </div>

            <div class="producto-info">
                <h3><?php echo htmlspecialchars($producto_datos['nombre']); ?></h3>

                <p>Con nuestro logo podremos beber un cafe cada mañana en esta taza... (Descripción del producto)</p>

                <p><strong>Precio: <?php echo number_format($producto_datos['precio'], 2); ?> €</strong></p>

                <?php if (!$ya_en_carrito): ?>
                    <p><small>Aún no has añadido este producto</small></p>
                <?php endif; ?>

                <div class="form-compra">
                    <form action="detalle.php?id=<?php echo $producto_datos['id']; ?>" method="POST">
                        <label for="cantidad">Cantidad (0 elimina):</label><br>

                        <input type="number" id="cantidad" name="cantidad" value="<?php echo $cantidad_actual; ?>" min="0" required>

                        <?php if ($ya_en_carrito): ?>
                            <button type="submit" name="accion_carrito" style="margin-left: 20px;">Change Quantity</button>
                        <?php else: ?>
                            <button type="submit" name="accion_carrito" style="margin-left: 20px;">Add to Cart</button>
                        <?php endif; ?>
                    </form>
                </div>
            </div>
        </div>

    <?php endif; ?>

</body>

</html>