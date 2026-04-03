<?php
// ==========================================
// EJERCICIO 1: producto.php (MODELO)
// ==========================================

class Producto
{
    private $id;
    private $precio;

    // Constructor para inicializar el producto
    public function __construct($id, $precio)
    {
        $this->id = $id;
        $this->precio = $precio;
    }

    // Getters para poder leer los datos desde fuera
    public function getId()
    {
        return $this->id;
    }

    public function getPrecio()
    {
        return $this->precio;
    }
}
