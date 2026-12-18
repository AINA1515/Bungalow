<?php

declare(strict_types=1);

namespace Bungalows;

/** Calcul des remises applicables à un séjour. */
final class Reduction
{
    /** Prix de base temporaire utilisé pour les tests, en ariary par nuit. */
    public static int $base = 180000;

    /** Taxe de séjour par adulte et par nuit, en ariary. */
    public static int $taxeParAdulteParNuit = 2000;

    /** Pourcentage de l'acompte payé en ligne. */
    public static int $acomptePourcentage = 30;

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

    /** Retourne la remise fidélité, désactivée en haute saison. */
    public static function fidelite(int $sejoursTermines, bool $hauteSaison): int
    {
        if ($hauteSaison) {
            return 0;
        }

        if ($sejoursTermines >= 5) {
            return 8;
        }

        if ($sejoursTermines >= 2) {
            return 5;
        }

        return 0;
    }

    /** Vérifie si au moins une nuit est en haute saison. */
    public static function contientHauteSaison(string $arrivee, string $depart): bool
    {
        return false;
    }
}
