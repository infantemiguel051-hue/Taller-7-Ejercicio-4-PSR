<?php

namespace View;
use Model\Peliculas;

class PeliculasVista
{
public function mostrarPelicula(Peliculas $pelicula): void
{
    echo "- " . $pelicula->mostrarInfo() . "<br>" . "- Estado: " . $pelicula->obtenerEstadoRecomendacion() . "<br><br>";
}

public function mostrarTotal(int $totalPeliculas): void
{
    echo "<br>Total de películas registradas: " . $totalPeliculas . "<br>";
}

    /**
     * @param string $titulo
     */
    public function mostrarTitulo($titulo)
    {
        echo "=== {$titulo} ===" . "<br><br>";
    }
}
