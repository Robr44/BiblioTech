<?php
require_once './services/Biblioteca.php';

$biblioteca = new Biblioteca();

function escapar($texto)
{
    return htmlspecialchars((string)$texto, ENT_QUOTES, 'UTF-8');
}

// POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Crear libro
    if (isset($_POST['crear']) && isset($_POST['titulo'], $_POST['autor'], $_POST['categoria'])) {
        $anio = $_POST['anio'] !== '' ? (int)$_POST['anio'] : null;
        $biblioteca->agregarLibro(
            trim($_POST['titulo']),
            trim($_POST['autor']),
            trim($_POST['categoria']),
            $anio
        );
    }

    // Editar libro
    if (isset($_POST['editar'], $_POST['id'])) {
        $anio = $_POST['anio'] !== '' ? (int)$_POST['anio'] : null;
        $biblioteca->editarLibro(
            (int)$_POST['id'],
            trim($_POST['titulo']),
            trim($_POST['autor']),
            trim($_POST['categoria']),
            $anio
        );
    }

    // Eliminar libro (solo si no está prestado)
    if (isset($_POST['eliminar'], $_POST['id'])) {
        $biblioteca->eliminarLibro((int)$_POST['id']);
    }
}

// GET pa mosttrar
$busqueda = isset($_GET['q']) ? trim($_GET['q']) : null;

$libros = ($busqueda !== null && $busqueda !== '')
    ? $biblioteca->buscarLibros($busqueda, $busqueda, $busqueda)
    : $biblioteca->listarLibros();

// Editar libro
$idEditar = isset($_GET['edit']) ? (int)$_GET['edit'] : null;
$libroEditar = $idEditar ? $biblioteca->obtenerLibro($idEditar) : null;
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Bibliotech Libros</title>
    <link rel="stylesheet" href="style/styles.css">
</head>

<body>
    <div class="container">
        <h1>Bibliotech Gestión de Libros</h1>
        <p><a href="prestamos.php">Ir a Préstamos</a></p>

        <!-- Formulario para crear o editar -->
        <h3><?php echo $libroEditar ? 'Editar libro' : 'Agregar libro'; ?></h3>
        <form method="POST" action="">
            <?php if ($libroEditar): ?>
                <input type="hidden" name="editar" value="1">
                <input type="hidden" name="id" value="<?php echo $libroEditar->getId(); ?>">
            <?php else: ?>
                <input type="hidden" name="crear" value="1">
            <?php endif; ?>

            <label>Título</label>
            <input name="titulo" required value="<?php echo $libroEditar ? escapar($libroEditar->getTitulo()) : ''; ?>">

            <label>Autor</label>
            <input name="autor" required value="<?php echo $libroEditar ? escapar($libroEditar->getAutor()) : ''; ?>">

            <label>Categoría</label>
            <input name="categoria" required value="<?php echo $libroEditar ? escapar($libroEditar->getCategoria()) : ''; ?>">

            <label>Año (opcional)</label>
            <input type="number" name="anio" value="<?php echo $libroEditar && $libroEditar->getAnio() !== null ? escapar($libroEditar->getAnio()) : ''; ?>">

            <button type="submit"><?php echo $libroEditar ? 'Guardar cambios' : 'Agregar'; ?></button>
        </form>

        <h3>Buscar</h3>
        <form method="GET" action="">
            <label>Buscar por título, autor o categoría</label>
            <input name="q" placeholder="Ej: García Márquez, Novela, etc." value="<?php echo isset($busqueda) ? escapar($busqueda) : ''; ?>">
            <button type="submit">Buscar</button>
            <a href="index.php">Limpiar</a>
        </form>


        <!-- Tablita para mostrar los libros -->
        <h3>Libros registrados</h3>
        <table border="1" cellspacing="0" cellpadding="6">
            <thead>
                <tr>
                    <th># ID</th>
                    <th>Título</th>
                    <th>Autor</th>
                    <th>Categoría</th>
                    <th>Año</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($libros) === 0): ?>
                    <tr>
                        <td colspan="7">Sin registros.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($libros as $libro): ?>
                        <tr>
                            <td><?php echo $libro->getId(); ?></td>
                            <td><?php echo escapar($libro->getTitulo()); ?></td>
                            <td><?php echo escapar($libro->getAutor()); ?></td>
                            <td><?php echo escapar($libro->getCategoria()); ?></td>
                            <td><?php echo $libro->getAnio() !== null ? escapar($libro->getAnio()) : '-'; ?></td>
                            <td><?php echo $libro->getDisponible() ? 'Disponible' : 'Prestado'; ?></td>
                            <td>
                                <a href="?edit=<?php echo $libro->getId(); ?>">Editar</a>
                                <form method="POST" action="" style="display:inline" onsubmit="return confirm('¿Eliminar libro?');">
                                    <input type="hidden" name="eliminar" value="1"> <input type="hidden" name="id" value="<?php echo $libro->getId(); ?>
                                "> <button type="submit" <?php echo !$libro->getDisponible() ? 'disabled' : ''; ?>>Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>

</html>