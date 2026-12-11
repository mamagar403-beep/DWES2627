<?php
error_reporting(E_ALL);
session_start();
require_once 'includes/datos.php';
require_once 'includes/funciones.php';

if (!isset($_SESSION['usuario'])) {
    header('Location: index.php?redirigido=true');
    exit;
}

if ($_SESSION['usuario']['rol'] !== 'admin') {
    header('Location: catalogo.php');
    exit;
}

$mensaje = '';
$error_msg = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = filter_input(INPUT_POST, 'id_producto', FILTER_SANITIZE_SPECIAL_CHARS);
    $nuevo_stock = filter_input(INPUT_POST, 'stock', FILTER_VALIDATE_INT);

    try {
        if (!isset($_SESSION['catalogo'][$id])) {
            throw new Exception('Ese producto no existe.');
        }
        if ($nuevo_stock === false || $nuevo_stock === null || $nuevo_stock < 0) {
            throw new Exception('El stock no puede ser negativo.');
        }

        $_SESSION['catalogo'][$id]['stock'] = $nuevo_stock;
        $mensaje = 'Stock actualizado.';
    } catch (Exception $e) {
        $error_msg = $e->getMessage();
    }
}

require_once 'includes/cabecera.php';
?>
<div class="contenedor">
    <h1>Panel de Administración - Gestión de Stock</h1>

    <?php if ($mensaje): ?><div class="alerta alerta-ok"><?php echo $mensaje; ?></div><?php endif; ?>
    <?php if ($error_msg): ?><div class="alerta alerta-error"><?php echo $error_msg; ?></div><?php endif; ?>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Producto</th>
                <th>Categoría</th>
                <th>Stock Actual</th>
                <th>Actualizar Stock</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($_SESSION['catalogo'] as $id => $prod): ?>
                <tr>
                    <td><?php echo $id; ?></td>
                    <td><?php echo $prod['nombre']; ?></td>
                    <td><?php echo $prod['categoria']; ?></td>
                    <td><?php echo $prod['stock']; ?></td>
                    <td>
                        <form method="POST" action="admin.php" style="display:flex; gap:.5rem;">
                            <input type="hidden" name="id_producto" value="<?php echo $id; ?>">
                            <input type="number" name="stock" value="<?php echo $prod['stock']; ?>" min="0" style="width:90px;">
                            <button type="submit" class="btn btn-primary">Guardar</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
</body>
</html>
