<?php
declare(strict_types=1);

namespace Bungalows;

/** Validation de la règle R3 : le nombre de voyageurs doit respecter la capacité. */
final class ValidationCapacite
{
    /**
     * Retourne un refus si les voyageurs dépassent la capacité du bungalow.
     * Deux enfants comptent pour une place ; un enfant seul compte donc pour une place.
     *
     * @return string[]
     */
    public static function verifier(int $adultes, int $enfants, int $capacite): array
    {
        $placesNecessaires = $adultes + (int) ceil($enfants / 2);

        if ($placesNecessaires <= $capacite) {
            return [];
        }

        return [sprintf(
            'La capacité du bungalow est dépassée : %d places nécessaires pour %d disponibles.',
            $placesNecessaires,
            $capacite
        )];
    }
}
