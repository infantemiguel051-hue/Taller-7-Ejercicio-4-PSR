<?php

namespace Controller;

use Model\Peliculas;
use View\PeliculasVista;

class PeliculaController
{
    private PeliculasVista $vista;
    /**
     * @param PeliculasVista $vista
     */
    public function __construct(PeliculasVista $vista)
    {
        $this->vista = $vista;
    }
    public function gestionarCatalogo()
    {
        $this->vista->mostrarTitulo("CATÁLOGO DE PELÍCULAS CINEPLUS");
        $peliculas = array(
            new Peliculas("Inception", "Ciencia Ficción", 148, "PG-13", [5, 4, 5]),
            new Peliculas("Titanic", "Romance", 195, "PG-13", [3, 2]),
            new Peliculas("Matrix", "Acción", 136, "R", [5, 5, 4])
        );

        $totalPeliculas = count($peliculas);

        foreach ($peliculas as $pelicula) {
            $this->vista->mostrarPelicula($pelicula);
        }

        $this->vista->mostrarTotal($totalPeliculas);
    }
}
