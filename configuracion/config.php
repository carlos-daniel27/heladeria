<?php
// config.php

// Configuración de la base de datos
define('DB_HOST', 'localhost'); // Cambia si es necesario
define('DB_USER', 'root'); // Cambia si es necesario
define('DB_PASS', ''); // Cambia si es necesario
define('DB_NAME', 'uno'); // Cambia si es necesario

// Configuración general de la aplicación
define('APP_NAME', 'Mi Tienda Online');
define('APP_VERSION', '1.0.0');
define('DEBUG_MODE', true); // Establece en false para producción

// Ruta de imágenes de productos
define('PRODUCT_IMAGES_PATH', 'imagenes/');

// Conexión a la base de datos
function getDbConnection() {
    $enlace = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

    // Verifica la conexión
    if ($enlace->connect_error) {
        die('Error de conexión: ' . $enlace->connect_error);
    }

    return $enlace;
}

// Otras funciones útiles

/**
 * Función para escapar cadenas de texto
 * @param $input string La cadena a escapar
 * @return string La cadena escapada
 */
function escape($input) {
    $enlace = getDbConnection();
    return mysqli_real_escape_string($enlace, $input);
}

// Puedes agregar más funciones y configuraciones aquí según necesites

?>
