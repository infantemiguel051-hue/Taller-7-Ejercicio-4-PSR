<?php

namespace Model;

class Peliculas
{
    private string  $titulo;
    private string $genero;
    private int $duracionMinutos;
    private string $clasificacion;
    private array $calificaciones;

    public function __construct(string $titulo, string $genero, int $duracionMinutos, string $clasificacion, array $calificaciones = [])
    {
        $this->titulo = $titulo;
        $this->genero = $genero;
        $this->duracionMinutos = $duracionMinutos;
        $this->clasificacion = $clasificacion;
        $this->calificaciones = $calificaciones;
    }

    public function getTitulo()
    {
        return $this->titulo;
    }

    public function getGenero()
    {
        return $this->genero;
    }

    public function getDuracionMinutos()
    {
        return $this->duracionMinutos;
    }

    public function getClasificacion()
    {
        return $this->clasificacion;
    }

    public function getCalificaciones(): array
    {
        return $this->calificaciones;
    }

    public function getDuracionEnHoras(): string
    {
        $horas = intdiv($this->duracionMinutos, 60);
        $minutosRestantes = $this->duracionMinutos % 60;
        return "{$horas}h {$minutosRestantes}m";
    }

    public function calcularPromedioCalificaciones(): float
    {
        $totalCalificaciones = count($this->calificaciones);

        if ($totalCalificaciones === 0) {
            return 0.0;
        }

        $suma = array_sum($this->calificaciones);

        return $suma / $totalCalificaciones;
    }

    public function obtenerEstadoRecomendacion(): string
    {
        $promedio = $this->calcularPromedioCalificaciones();
        if ($promedio >= 4 && $promedio <= 5) {
            return "Recomendada";
        } else {
            return "No recomendada";
        }
    }
    
    public function mostrarInfo()
    {
        $promedio = number_format($this->calcularPromedioCalificaciones(), 1);
        return "Título: {$this->titulo} | Género: {$this->genero} | Duración: {$this->getDuracionEnHoras()} | Clasificación: {$this->clasificacion} | Calificación Promedio: {$promedio}/5";
    }
}