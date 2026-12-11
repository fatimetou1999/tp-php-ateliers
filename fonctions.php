<?php

function placesRestantes(int $capacite, int $inscrits): int
{

    return $capacite - $inscrits;
}

function statutPlaces(int $places): string
{
    if ($places === 0) {
        return 'Complet';
    } elseif ($places === 1 || $places === 2) {
        return 'Dernières places';
    } else {
        return 'Disponible';
    }

}

function rechercherAtelier(array $ateliers, string $id): ?array
{
    foreach ($ateliers as $atelier) {
        if ($atelier['id'] === $id) {
            return $atelier;

        }

    }
    return null;
}