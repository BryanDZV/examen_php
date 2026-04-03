<?php
// ==========================================
// EJERCICIO 2 y 5: index.php (VISTA PRINCIPAL)
// ==========================================
require_once 'control.php'; // Siempre cargamos nuestra infraestructura primero
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Ecommerce Examen</title>
</head>

<body>
    <div style="text-align: right;">
        <a href="crear.php"><button>Crear BD + cargar datos</button></a>
    </div>

    <h2>Ecommerce (examen)</h2>
    <h3>Acceso de clientes</h3>

    <h4>Login</h4>
    <form action="login.php" method="POST">
        <label>Usuario: nombreUser (ej. SMITH) - Password: email.</label><br><br>

        <label for="usuario">Usuario (nombreUser):</label><br>
        <input type="text" id="usuario" name="usuario" required><br><br>

        <label for="password">Password (email):</label><br>
        <input type="password" id="password" name="password"><br><br>

        <button type="submit">Entrar</button>
    </form>

    <p><small>Nota: el proceso de carga (crear.php -> cargar.php) debe ejecutarse antes del primer login.</small></p>
</body>

</html>