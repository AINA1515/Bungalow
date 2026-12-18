<?php

declare(strict_types=1);

namespace Bungalows;

/** Calcul des remises applicables à un séjour. */
final class Reduction
{
    /** Prix de base temporaire utilisé pour les tests, en ariary par nuit. */
    public static int $base = 180000;

    /**
     * Retourne le pourcentage de remise longue durée.
     *
     * R8 : 10 % à partir de 7 nuits et 15 % à partir de 14 nuits.
     */
    public static function longueDuree(int $nuits): int
    {
        if ($nuits >= 14) {
            return 15;
        }

        if ($nuits >= 7) {
            return 10;
        }

        return 0;
    }
}
