<?php

/**
 * 
 *  - Es una **constante mágica de PHP**
 *  - Devuelve la **ruta absoluta del directorio** donde está el archivo actual
 *  - En nuestro caso: `C:\xampp\htdocs\project_oop_products_mejorado\public`
 * 
 * 
 * 
 */


// Cargar archivos manualmente en el orden correcto
require_once __DIR__ . '/../src/config/config_products.php';
require_once __DIR__ . '/../src/database/db.class.php';
require_once __DIR__ . '/../src/models/product.class.php';
require_once __DIR__ . '/../src/models/product_repository.php';
require_once __DIR__ . '/../src/controllers/product_controller.php';


?>



