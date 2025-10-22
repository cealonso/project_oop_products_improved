<?php

require_once __DIR__ . '/../src/config/config_products.php';
require_once __DIR__ . '/../src/database/db.class.php';
// 1. REQUIRE: Carga el archivo (OBLIGATORIO)
require_once __DIR__ . '/../src/models/product.class.php';

// 2. USE: Crea atajo (OPCIONAL, pero recomendado)
use App\Models\Product;

$new_product=new Product(1000,'Fanta Zero',4500);

// Mostrar datos
echo "ID: " . $new_product->getId() . "<br>";
echo "Nombre: " . $new_product->getDescription() . "<br>";
echo "Precio: $" . $new_product->getPrice() . "<br>";



?>