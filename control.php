<?php
function controlErrores($exception)
{
    $mensaje = "Error: " . $exception->getMessage() . "<br>" . $exception->getCode();
    error_log($mensaje, 3, "errores.log");
}
// Le decimos a PHP que use nuestra función cuando haya una excepción no controlada
set_exception_handler('controlErrores');

function cargaAutomatica($class_name)
{
    $fichero = $class_name . ".php";
    if (file_exists($fichero)) {
        require_once $fichero;
    } else {
        throw new Exception("No se ha encontrado la clase: " . $class_name, 404);
    }
}

spl_autoload_register("cargaAutomatica");
