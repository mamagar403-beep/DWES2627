<?php
// Usuarios de prueba, la clave es la misma para los tres
$usuarios_base = [
    'admin'   => ['clave' => '1234', 'rol' => 'admin',   'nombre' => 'Administrador'],
    'usuario' => ['clave' => '1234', 'rol' => 'cliente', 'nombre' => 'Usuario Cliente'],
    'editor'  => ['clave' => '1234', 'rol' => 'cliente', 'nombre' => 'Editor']
];

// Catálogo inicial: 6 productos repartidos en 3 categorías
$catalogo_base = [
    'P01' => ['nombre' => 'AMD Ryzen 5 7600',     'categoria' => 'Procesadores', 'precio' => 219.90, 'stock' => 8],
    'P02' => ['nombre' => 'Intel Core i5-14400F', 'categoria' => 'Procesadores', 'precio' => 189.50, 'stock' => 5],
    'P03' => ['nombre' => 'NVIDIA RTX 4060 8GB',  'categoria' => 'Graficas',     'precio' => 319.00, 'stock' => 4],
    'P04' => ['nombre' => 'AMD Radeon RX 7600',   'categoria' => 'Graficas',     'precio' => 279.95, 'stock' => 6],
    'P05' => ['nombre' => 'Teclado mecánico K70', 'categoria' => 'Perifericos',  'precio' => 89.90,  'stock' => 12],
    'P06' => ['nombre' => 'Ratón Logitech G502',  'categoria' => 'Perifericos',  'precio' => 54.99,  'stock' => 10]
];

$textos = [
    'es' => [
        'bienvenida' => 'Bienvenido/a',
        'catalogo' => 'Catálogo',
        'carrito' => 'Carrito',
        'admin' => 'Panel Admin',
        'salir' => 'Cerrar sesión',
        'visitas' => 'Visitas a la tienda'
    ],
    'en' => [
        'bienvenida' => 'Welcome',
        'catalogo' => 'Catalog',
        'carrito' => 'Cart',
        'admin' => 'Admin Panel',
        'salir' => 'Logout',
        'visitas' => 'Store visits'
    ]
];
