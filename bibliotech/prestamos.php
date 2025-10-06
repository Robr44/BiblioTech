<?php
require_once './services/Biblioteca.php';

$biblioteca = new Biblioteca();

function escapar($texto)
{
    return htmlspecialchars((string)$texto, ENT_QUOTES, 'UTF-8');
}

$mensaje = null;

// Registrar préstamo
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['accion']) && $_POST['accion'] === 'prestar') {
    $ok = $biblioteca->prestar((int)$_POST['libro_id'], trim($_POST['usuario']), $_POST['fecha_fin'] ?: null);
    $mensaje = $ok ? 'Préstamo registrado.' : 'Libro no existe o no disponible.';
}

// Registrar devolución
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['accion']) && $_POST['accion'] === 'devolver') {
    $ok = $biblioteca->devolver((int)$_POST['prestamo_id']);
    $mensaje = $ok ? 'Devolución registrada.' : 'No se pudo devolver.';
}

$librosDisponibles = $biblioteca->listarLibros();
$prestamosActivos  = $biblioteca->prestamosActivos();
$prestamosTodos    = $biblioteca->prestamosTodos();

?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Bibliotech Préstamos</title>
    <link rel="stylesheet" href="style/styles.css">
</head>

<body>
    <div class="container">
        <h1>Préstamos</h1>
        <p><a href="index.php">Volver a Libros</a></p>
        <?php if ($mensaje): ?><p><strong><?php echo escapar($mensaje); ?></strong></p><?php endif; ?>

        <h3>Nuevo préstamo</h3>
        <form method="POST" action="">
            <input type="hidden" name="accion" value="prestar">

            <label>Libro disponible</label>
            <select name="libro_id" required>
                <?php foreach ($librosDisponibles as $libro): if ($libro->getDisponible()): ?>
                        <option value="<?php echo $libro->getId(); ?>">
                            <?php echo escapar($libro->getTitulo() . ' — ' . $libro->getAutor()); ?>
                        </option>
                <?php endif;
                endforeach; ?>
            </select>

            <label>Usuario</label>
            <input name="usuario" required>

            <label>Fecha fin (opcional)</label>
            <input type="date" name="fecha_fin">

            <button type="submit">Prestar</button>
        </form>

        <h3>Devolución</h3>
        <form method="POST" action="">
            <input type="hidden" name="accion" value="devolver">

            <label>Préstamo activo</label>
            <select name="prestamo_id" required>
                <?php foreach ($prestamosActivos as $prestamo):
                    $libro = $biblioteca->obtenerLibro($prestamo['libroId']); ?>
                    <option value="<?php echo $prestamo['id']; ?>">
                        #<?php echo $prestamo['id']; ?> —
                        <?php echo escapar($libro ? $libro->getTitulo() : ('Libro ' . $prestamo['libroId'])); ?>
                        (<?php echo escapar($prestamo['usuario']); ?>)
                    </option>
                <?php endforeach; ?>
            </select>

            <button type="submit">Registrar devolución</button>
        </form>

        <h3>Historial de préstamos</h3>
        <table border="1" cellspacing="0" cellpadding="6">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Libro</th>
                    <th>Usuario</th>
                    <th>Inicio</th>
                    <th>Fin plan.</th>
                    <th>Devuelto</th>
                    <th>Fecha devolución</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($prestamosTodos) === 0): ?>
                    <tr>
                        <td colspan="7">Sin registros.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($prestamosTodos as $prestamo):
                        $libro = $biblioteca->obtenerLibro($prestamo['libroId']); ?>
                        <tr>
                            <td><?php echo $prestamo['id']; ?></td>
                            <td><?php echo escapar($libro ? $libro->getTitulo() : ('Libro ' . $prestamo['libroId'])); ?></td>
                            <td><?php echo escapar($prestamo['usuario']); ?></td>
                            <td><?php echo escapar($prestamo['inicio']); ?></td>
                            <td><?php echo escapar($prestamo['fin'] ?? '-'); ?></td>
                            <td><?php echo $prestamo['devuelto'] ? 'Sí' : 'No'; ?></td>
                            <td><?php echo escapar($prestamo['devolucion'] ?? '-'); ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>

</html>