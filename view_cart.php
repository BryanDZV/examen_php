<?php
// ==========================================
// EJERCICIO 8 y 9: view_cart.php
// ==========================================
require_once 'control.php';
session_start();

// 1. SEGURIDAD: Comprobar que el usuario está logueado
if (!isset($_SESSION['usuario_id'])) {
    header("Location: index.php");
    exit();
}

$carrito = $_SESSION['carrito'];

// 2. GESTIÓN DE LA COOKIE DE FORMATO DE FACTURA (Ejercicio 8/9)
// Si el usuario envía el formulario de formato, guardamos/actualizamos la cookie
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['guardar_formato'])) {
    $formato_elegido = $_POST['formato']; // Será 'xml' o 'json'

    // Eliminamos la cookie anterior (poniéndole tiempo en el pasado)
    if (isset($_COOKIE['formato_factura'])) {
        setcookie('formato_factura', '', time() - 3600, '/');
    }

    // Creamos la nueva cookie (dura 30 días, por ejemplo)
    setcookie('formato_factura', $formato_elegido, time() + (86400 * 30), '/');

    // Recargamos la página para que PHP detecte la nueva cookie en $_COOKIE
    header("Location: view_cart.php");
    exit();
}

// Leemos la cookie actual para saber qué 'radio button' debe estar marcado por defecto
$formato_actual = isset($_COOKIE['formato_factura']) ? $_COOKIE['formato_factura'] : 'xml';


// 3. PROCESAR ACCIONES DEL CARRITO (Eliminar producto / Borrar todo)
if (isset($_GET['accion'])) {
    if ($_GET['accion'] === 'eliminar_prod' && isset($_GET['id'])) {
        $id_borrar = $_GET['id'];
        $carrito->eliminar_producto($id_borrar); // Método del Ejercicio 1c
    } elseif ($_GET['accion'] === 'borrar_todo') {
        $carrito->eliminar_carrito(); // Método del Ejercicio 1c
    }

    // Redirigir para limpiar la URL de acciones
    header("Location: view_cart.php");
    exit();
}

// 4. PREPARAR DATOS PARA LA VISTA
$productos_carrito = $carrito->devolver_productos();
$total_carrito = $carrito->calcula_total();

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Ver Carrito</title>
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th,
        td {
            border-bottom: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }

        .cabecera {
            display: flex;
            justify-content: space-between;
            border-bottom: 1px solid #ccc;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }

        .formato-box {
            background: #f0f8ff;
            padding: 15px;
            border: 1px dashed #aaa;
            margin-bottom: 20px;
        }

        .acciones-finales {
            text-align: right;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #ccc;
        }
    </style>
</head>

<body>

    <div class="cabecera">
        <div>
            <h2>Carrito</h2>
            <p>Cliente: <strong><?php echo htmlspecialchars($_SESSION['usuario_nombre']); ?></strong></p>
        </div>
        <div style="text-align: right; margin-top: 20px;">
            <a href="listar_productos.php">&larr; Seguir comprando</a> |
            <a href="logout.php">Salir</a>
        </div>
    </div>

    <div class="formato-box">
        <h3>Formato de facturación</h3>
        <p><small>Se guarda en una cookie para recordar tu preferencia.</small></p>

        <form action="view_cart.php" method="POST">
            <input type="radio" id="xml" name="formato" value="xml" <?php if ($formato_actual == 'xml') echo 'checked'; ?>>
            <label for="xml">XML</label>

            <input type="radio" id="json" name="formato" value="json" <?php if ($formato_actual == 'json') echo 'checked'; ?>>
            <label for="json">JSON</label>

            <button type="submit" name="guardar_formato" style="margin-left: 15px;">Guardar</button>
        </form>
    </div>

    <?php if (empty($productos_carrito)): ?>
        <p>Tu carrito está vacío.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>NOMBRE</th>
                    <th>PRECIO</th>
                    <th>CANTIDAD</th>
                    <th>TOTAL</th>
                    <th>ACCIÓN</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($productos_carrito as $id => $item):
                    $prod = $item['producto']; // Este es el objeto Producto que instanciamos en detalle.php
                    $cantidad = $item['cantidad'];
                    // Para sacar el precio total por producto, usamos el método getPrecio() de nuestra clase Producto
                    $total_linea = $prod->getPrecio() * $cantidad;
                ?>
                    <tr>
                        <td><?php echo str_pad($id, 5, "0", STR_PAD_LEFT); ?></td>
                        <td><?php echo htmlspecialchars($prod->getId()); // Asumiendo que el ID guarda el nombre para simplificar según el enuciado 1a
                            ?></td>
                        <td><?php echo number_format($prod->getPrecio(), 2); ?> €</td>
                        <td><?php echo $cantidad; ?></td>
                        <td><?php echo number_format($total_linea, 2); ?> €</td>
                        <td>
                            <a href="view_cart.php?accion=eliminar_prod&id=<?php echo $id; ?>"><button>Eliminar</button></a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div class="acciones-finales">
            <p style="text-align: left;"><strong>Total carrito: <?php echo number_format($total_carrito, 2); ?> €</strong></p>

            <a href="view_cart.php?accion=borrar_todo"><button>Borrar todo</button></a>

            <a href="facturar.php"><button style="font-weight: bold; padding: 5px 15px;">Facturar</button></a>
        </div>
    <?php endif; ?>

</body>

</html>