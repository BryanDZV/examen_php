<?php
// ==========================================
// EJERCICIO 1: carrito.php (MODELO)
// ==========================================
use Producto;

class Carrito
{
    // Atributo con un array de los productos comprados (Apartado a)
    private $productos;
    private $num_productos;

    public function __construct()
    {
        $this->productos = [];
        $this->num_productos = 0; // Se inicializa a 0 (Apartado d)
    }

    // Método para añadir (Apartados a y b)
    public function anadir(Producto $producto, $cantidad)
    {
        // Control de errores con excepciones (Apartado b)
        if ($cantidad <= 0) {
            throw new Exception("Error: No pueden entrar productos al carrito con cantidad 0 o menor.");
        }

        $id = $producto->getId();

        // Si ya existe, actualiza la cantidad. Si no, lo añade (Apartado a)
        if (isset($this->productos[$id])) {
            $this->productos[$id]['cantidad'] += $cantidad;
        } else {
            $this->productos[$id] = [
                'producto' => $producto,
                'cantidad' => $cantidad
            ];
        }

        // Aumenta el número total de artículos en el carrito
        $this->num_productos += $cantidad;
    }

    // Calcula el total a pagar (Apartado c)
    public function calcula_total()
    {
        $total = 0;
        foreach ($this->productos as $item) {
            $total += $item['producto']->getPrecio() * $item['cantidad'];
        }
        return $total;
    }

    // Eliminar un producto concreto (Apartado c)
    public function eliminar_producto($id)
    {
        if (isset($this->productos[$id])) {
            $this->num_productos -= $this->productos[$id]['cantidad'];
            unset($this->productos[$id]);
        }
    }

    // Eliminar el carrito total (Apartado c)
    public function eliminar_carrito()
    {
        $this->productos = [];
        $this->num_productos = 0;
    }

    // Devolver los productos del carrito (Apartado c)
    public function devolver_productos()
    {
        return $this->productos;
    }

    // Método extra útil para mostrar cuántos items hay en el icono del carrito
    public function getNumProductos()
    {
        return $this->num_productos;
    }
}
