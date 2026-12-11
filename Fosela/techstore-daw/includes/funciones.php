<?php
// Precio con IVA (21% por defecto)
function calcularPrecioConIVA($precio, $iva = 0.21) {
    return round($precio * (1 + $iva), 2);
}

// Añade unidades al carrito, que se pasa por referencia
function actualizarCarrito(&$carrito, $idProducto, $cantidad, $stockMax) {
    if ($cantidad <= 0) {
        throw new Exception('La cantidad tiene que ser mayor que cero.');
    }

    $actual = $carrito[$idProducto] ?? 0;

    if ($actual + $cantidad > $stockMax) {
        throw new Exception('No queda stock suficiente. Disponible: ' . $stockMax . ' uds.');
    }

    $carrito[$idProducto] = $actual + $cantidad;
}

// Total del carrito; el callback decide si hay descuento
function procesarTotalCarrito($carrito, $catalogo, $callbackDescuento) {
    $total = 0;

    foreach ($carrito as $id => $cantidad) {
        if (!isset($catalogo[$id])) {
            continue;
        }
        $total += calcularPrecioConIVA($catalogo[$id]['precio']) * $cantidad;
    }

    return $callbackDescuento($total);
}
