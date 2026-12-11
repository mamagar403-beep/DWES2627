<?php
error_reporting(E_ALL);
session_start();
require_once 'includes/datos.php';
require_once 'includes/funciones.php';

if (!isset($_SESSION['usuario'])) {
    header('Location: index.php?redirigido=true');
    exit;
}

// Cambio de idioma y tema, y borrado de cookies
if (filter_input(INPUT_GET, 'lang') !== null) {
    $lang = filter_input(INPUT_GET, 'lang');
    if ($lang === 'es' || $lang === 'en') {
        setcookie('idioma', $lang, time() + 60 * 60 * 24 * 7, '/');
    }
    header('Location: catalogo.php');
    exit;
}

if (filter_input(INPUT_GET, 'tema') !== null) {
    $tema = filter_input(INPUT_GET, 'tema');
    if ($tema === 'claro' || $tema === 'oscuro') {
        setcookie('tema', $tema, time() + 60 * 60 * 24 * 7, '/');
    }
    header('Location: catalogo.php');
    exit;
}

if (filter_input(INPUT_GET, 'reset_cookies')) {
    setcookie('idioma', '', time() - 1000, '/');
    setcookie('tema', '', time() - 1000, '/');
    setcookie('visitas', '', time() - 1000, '/');
    header('Location: catalogo.php');
    exit;
}

// Contador de visitas
$visitas = (int) ($_COOKIE['visitas'] ?? 0) + 1;
setcookie('visitas', (string) $visitas, time() + 60 * 60 * 24 * 7, '/');
$_COOKIE['visitas'] = (string) $visitas;

$mensaje = '';
$error_msg = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_producto = filter_input(INPUT_POST, 'id_producto', FILTER_SANITIZE_SPECIAL_CHARS);
    $cantidad = filter_input(INPUT_POST, 'cantidad', FILTER_VALIDATE_INT);

    try {
        if (!isset($_SESSION['catalogo'][$id_producto])) {
            throw new Exception('Ese producto no existe.');
        }

        actualizarCarrito($_SESSION['carrito'], $id_producto, (int) $cantidad, $_SESSION['catalogo'][$id_producto]['stock']);
        $mensaje = 'Producto añadido al carrito.';
    } catch (Exception $e) {
        $error_msg = $e->getMessage();
    } finally {
        // el formulario ya está procesado, no hay nada que cerrar
    }
}

$categoria_filtro = filter_input(INPUT_GET, 'categoria') ?? 'Todas';

require_once 'includes/cabecera.php';
?>
<div class="contenedor">
    <h1>Catálogo de Productos</h1>

    <?php if ($mensaje): ?><div class="alerta alerta-ok"><?php echo $mensaje; ?></div><?php endif; ?>
    <?php if ($error_msg): ?><div class="alerta alerta-error"><?php echo $error_msg; ?></div><?php endif; ?>

    <form method="GET" action="catalogo.php" style="max-width: 300px;">
        <label>Filtrar por categoría:</label>
        <select name="categoria" onchange="this.form.submit()">
            <option value="Todas">Todas</option>
            <option value="Procesadores" <?php if($categoria_filtro=='Procesadores') echo 'selected'; ?>>Procesadores</option>
            <option value="Graficas" <?php if($categoria_filtro=='Graficas') echo 'selected'; ?>>Gráficas</option>
            <option value="Perifericos" <?php if($categoria_filtro=='Perifericos') echo 'selected'; ?>>Periféricos</option>
        </select>
    </form>

    <div class="grid">
        <?php foreach ($_SESSION['catalogo'] as $id => $prod): ?>
            <?php if ($categoria_filtro != 'Todas' && $prod['categoria'] != $categoria_filtro) continue; ?>
            <div class="card">
                <div>
                    <span class="badge"><?php echo $prod['categoria']; ?></span>
                    <h3><?php echo $prod['nombre']; ?></h3>
                    <p>Precio (IVA incl.): <strong><?php echo number_format(calcularPrecioConIVA($prod['precio']), 2, ',', '.'); ?> €</strong></p>
                    <p>Stock disponible: <strong><?php echo $prod['stock']; ?></strong> uds.</p>
                </div>
                <form method="POST" action="catalogo.php">
                    <input type="hidden" name="id_producto" value="<?php echo $id; ?>">
                    <input type="number" name="cantidad" value="1" min="1">
                    <button type="submit" class="btn btn-primary" style="width:100%">Añadir al carrito</button>
                </form>
            </div>
        <?php endforeach; ?>
    </div>
</div>
</body>
</html>
