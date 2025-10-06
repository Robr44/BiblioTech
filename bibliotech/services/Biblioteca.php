<?php
require_once './models/Libro.php';

class Biblioteca {

    public function __construct() {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }
        if (!isset($_SESSION['libros'])) {
            $_SESSION['libros'] = [];   // Guardar los libros en la session
        }
        if (!isset($_SESSION['prestamos'])) {
            $_SESSION['prestamos'] = [];     // guardar los préstamos en la session
        }
    }

    // Crear libro
    public function agregarLibro($titulo, $autor, $categoria, $anio = null) {
        $id = rand(1, 1000);
        $libro = new Libro($id, $titulo, $autor, $categoria, $anio);
        $_SESSION['libros'][] = $libro;
        return $libro;
    }

    // Listar todos los libros
    public function listarLibros() {
        return $_SESSION['libros'];
    }

    // Obtener un libro por ID
    public function obtenerLibro($id) {
        foreach ($_SESSION['libros'] as $libro) {
            if ($libro->getId() == $id) {
                return $libro;
            }
        }
        return null;
    }

    // Editar un libro por ID
    public function editarLibro($id, $titulo, $autor, $categoria, $anio = null) {
        $libro = $this->obtenerLibro($id);
        if (!$libro) {
            return false;
        }
        $libro->setTitulo($titulo);
        $libro->setAutor($autor);
        $libro->setCategoria($categoria);
        $libro->setAnio($anio);
        return true;
    }

    // Eliminar un libro por ID solamente si está disponible
    public function eliminarLibro($id) {
        $nuevaLista = [];
        $eliminado = false;

        foreach ($_SESSION['libros'] as $libro) {
            if ($libro->getId() == $id) {
                if ($libro->getDisponible()) {
                    // se elimina
                    $eliminado = true;
                } else {
                    // no se elimina si está prestado
                    $nuevaLista[] = $libro;
                }
            } else {
                $nuevaLista[] = $libro;
            }
        }

        $_SESSION['libros'] = $nuevaLista;
        return $eliminado;
    }

    // Buscar un libto ya sea por título, autor o categoria
    public function buscarLibros($qTitulo = null, $qAutor = null, $qCategoria = null) {
        // buscar por cualquiera de los tres campos
        $termino = $qTitulo ?? $qAutor ?? $qCategoria;
        $termino = trim((string)$termino);

        if ($termino === '') {
            return $this->listarLibros();
        }
        // Mostrar el libro que coincidan en cualquiera de los campos
        $resultado = [];
        foreach ($_SESSION['libros'] as $libro) {
            $texto = $libro->getTitulo() . ' ' . $libro->getAutor() . ' ' . $libro->getCategoria();
            if (stripos($texto, $termino) !== false) {
                $resultado[] = $libro;
            }
        }
        return $resultado;
    }

    // Registrar un préstamo 
    public function prestar($libroId, $usuario, $fechaFin = null) {
        $libro = $this->obtenerLibro($libroId);
        if (!$libro) {
            return false;
        }
        // Cambiar el estado del libro a no disponible
        if (!$libro->getDisponible()) {
            return false;
        }

        $prestamo = [
            'id'         => rand(1, 1000),
            'libroId'    => $libroId,
            'usuario'    => $usuario,
            'inicio'     => date('Y-m-d'),
            'fin'        => $fechaFin ?: null,
            'devuelto'   => false,
            'devolucion' => null,
        ];

        $_SESSION['prestamos'][] = $prestamo;
        $libro->marcarNoDisponible();
        return true;
    }

    // Registrar devolución (
    public function devolver($prestamoId) {
        // Buscamos el préstamo
        for ($i = 0; $i < count($_SESSION['prestamos']); $i++) {
            $prestamo = $_SESSION['prestamos'][$i];
            if ($prestamo['id'] == $prestamoId && $prestamo['devuelto'] === false) {

                // Marcar préstamo como devuelto
                $_SESSION['prestamos'][$i]['devuelto']   = true;
                $_SESSION['prestamos'][$i]['devolucion'] = date('Y-m-d');

                // Cambiar el libro como disponible
                $libro = $this->obtenerLibro($prestamo['libroId']);
                if ($libro) {
                    $libro->marcarDisponible();
                }
                return true;
            }
        }
        return false;
    }

    // Listar solo préstamos activos
    public function prestamosActivos() {
        $activos = [];
        foreach ($_SESSION['prestamos'] as $p) {
            if ($p['devuelto'] === false) {
                $activos[] = $p;
            }
        }
        return $activos;
    }

    // Listar todos los préstamos
    public function prestamosTodos() {
        return $_SESSION['prestamos'];
    }
}
