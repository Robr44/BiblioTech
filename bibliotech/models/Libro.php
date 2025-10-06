<?php
class Libro {
    private $id;
    private $titulo;
    private $autor;
    private $categoria;
    private $anio;
    private $disponible;

    function __construct($idParam, $tituloParam, $autorParam, $categoriaParam, $anioParam = null) {
        $this->id = $idParam;
        $this->titulo = $tituloParam;
        $this->autor = $autorParam;
        $this->categoria = $categoriaParam;
        $this->anio = $anioParam;
        $this->disponible = true;
    }

    // Getters
    public function getId() {
         return $this->id;
     }
    public function getTitulo() {
         return $this->titulo; 
        
    }
    public function getAutor() {
         return $this->autor;
    }
    public function getCategoria() {
         return $this->categoria;
    }
    public function getAnio() {
         return $this->anio;
    }
    public function getDisponible() {
         return $this->disponible;
    }

    // Setters
    public function setTitulo($titulo) {
         $this->titulo = $titulo;
     }
    public function setAutor($autor) {
         $this->autor = $autor; 
    }
    public function setCategoria($categorias) {
         $this->categoria = $categorias;
     }
    public function setAnio($anioPublicacion) { 
        $this->anio = $anioPublicacion;
     }

    // Cambiar el estado del libro cuando se haga un prestamo
    public function marcarNoDisponible() {
         $this->disponible = false;
     }
    public function marcarDisponible() {
         $this->disponible = true;
     }
}
