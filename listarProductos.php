<?php
// ==========================================
// EJERCICIO 6: listarProductos.php
// ==========================================
require_once 'control.php';

use DBConnection;

session_start();

// 1. SEGURIDAD: Comprobar que el usuario está logueado
if (!isset($_SESSION['usuario_id'])) {
    header("Location: index.php");
    exit();
}

$db = new DBConnection();
$pdo = $db->getConexion();
$pdo->exec("USE examen");

// 2. CONFIGURACIÓN DE LA PAGINACIÓN
// Obtenemos los parámetros de la URL, o ponemos valores por defecto
$limite = isset($_GET['limit']) ? $_GET['limit'] : '4'; // Por defecto, de 4 en 4
$pagina = isset($_GET['pag']) ? (int)$_GET['pag'] : 1;

// Si nos piden 'todos', ponemos un límite muy alto y no hay offset
if ($limite === 'todos') {
    $limite_sql = "1000"; // Un número grande
    $offset = 0;
} else {
    // Si es un número (2 o 4), calculamos el offset
    $limite_sql = (int)$limite;
    $offset = ($pagina - 1) * $limite_sql;
}

// 3. OBTENER LOS PRODUCTOS DE LA BASE DE DATOS
$stmt = $pdo->prepare("SELECT id, nombre, imagen, precio FROM productos LIMIT :offset, :limite");

// ¡Ojo! Al usar LIMIT con variables en prepare, hay que forzar que sean enteros con PDO::PARAM_INT
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->bindValue(':limite', $limite_sql, PDO::PARAM_INT);
$stmt->execute();

$productos_lista = $stmt->fetchAll(PDO::FETCH_ASSOC);

// 4. PREPARAR INFORMACIÓN DEL CARRITO
// Obtenemos el objeto carrito de la sesión
$carrito = $_SESSION['carrito'];
$num_items_carrito = $carrito->getNumProductos();

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Listado de Productos</title>
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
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
            margin-bottom: 20px;
        }

        .opciones-paginacion a {
            margin-left: 10px;
        }

        img.prod-img {
            max-width: 50px;
        }
    </style>
</head>

<body>

    <div class="cabecera">
        <div>
            <h2>examen (examen)</h2>
            <p>Cliente: <strong><?php echo htmlspecialchars($_SESSION['usuario_nombre']); ?></strong></p>
        </div>
        <div style="text-align: right; margin-top: 20px;">
            <a href="view_cart.php">🛒 Carrito (<?php echo $num_items_carrito; ?>)</a> |
            <a href="logout.php">Salir</a>
        </div>
    </div>

    <div class="cabecera" style="align-items: baseline;">
        <h3>Listado de productos</h3>
        <div class="opciones-paginacion">
            Ver:
            <a href="listarProductos.php?limit=2&pag=1">2 en 2</a> |
            <a href="listarProductos.php?limit=4&pag=1">4 en 4</a> |
            <a href="listarProductos.php?limit=todos&pag=1">Todos</a>
        </div>
    </div>
    <p><small>Para comprar, entra al detalle pinchando la imagen (según el enunciado).</small></p>

    <table>
        <thead>
            <tr>
                <th>PRODUCTO</th>
                <th>IMAGEN</th>
                <th>PRECIO</th>
                <th>CANTIDAD EN CARRITO</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($productos_lista as $prod): ?>
                <tr>
                    <td><?php echo htmlspecialchars($prod['nombre']); ?></td>
                    <td>
                        <a href="detalle.php?id=<?php echo $prod['id']; ?>">
                            <img src="<?php echo htmlspecialchars($prod['imagen']); ?>" alt="Imagen de <?php echo htmlspecialchars($prod['nombre']); ?>" class="prod-img">
                            <br>Ver detalle
                        </a>
                    </td>
                    <td><?php echo number_format($prod['precio'], 2); ?> €</td>
                    <td style="text-align: center;">
                        <?php
                        // Calculamos si este producto ya está en el carrito para mostrar la cantidad
                        $productos_en_carrito = $carrito->devolver_productos();
                        $cantidad_actual = isset($productos_en_carrito[$prod['id']]) ? $productos_en_carrito[$prod['id']]['cantidad'] : 0;
                        echo $cantidad_actual;
                        ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div style="margin-top: 20px; text-align: right;">
        <?php if ($limite !== 'todos'): ?>

            <?php if ($pagina > 1): ?>
                <a href="listarProductos.php?limit=<?php echo $limite; ?>&pag=<?php echo $pagina - 1; ?>"><button>Anterior</button></a>
            <?php endif; ?>

            <?php
            // Si nos ha devuelto tantos productos como el límite, probablemente haya más en la siguiente página
            if (count($productos_lista) == $limite_sql):
            ?>
                <a href="listarProductos.php?limit=<?php echo $limite; ?>&pag=<?php echo $pagina + 1; ?>"><button>Siguiente</button></a>
            <?php endif; ?>

        <?php endif; ?>
    </div>

</body>

</html>