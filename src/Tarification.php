<?php

declare(strict_types=1);

namespace Bungalows;

use InvalidArgumentException;

/** Calcul des coefficients saisonniers utilisés pour le prix des nuits. */
final class Tarification
{
    /** Valeurs de tarification utilisées par le devis. */
    public static int $base = 180000;
    public static int $taxeParAdulteParNuit = 2000;
    public static int $acomptePourcentage = 30;

    /** Retourne le coefficient R5 (100, 120 ou 150) pour la date d'une nuit. */
    public static function coefficientSaison(string $nuit): int
    {
        $date = Dates::lire($nuit);
        if ($date === null) {
            throw new InvalidArgumentException('La date de la nuit doit être une vraie date au format AAAA-MM-JJ.');
        }

        // Le format fixe MM-JJ permet de comparer les bornes de saison, y compris à cheval sur le Nouvel An.
        $jourMois = $date->format('m-d');

        if (
            ($jourMois >= '07-15' && $jourMois <= '09-15')
            || $jourMois >= '12-15'
            || $jourMois <= '01-05'
        ) {
            return 150;
        }

        if (
            ($jourMois >= '05-01' && $jourMois <= '07-14')
            || ($jourMois >= '09-16' && $jourMois <= '11-30')
        ) {
            return 120;
        }

        return 100;
    }

    /**
     * Retourne le coefficient saisonnier de chaque nuit, de l'arrivée incluse au départ exclu.
     *
     * @return array<string, int> Dates des nuits associées à leur coefficient R5.
     */
    public static function coefficientsParNuit(string $arrivee, string $depart): array
    {
        $dateArrivee = Dates::lire($arrivee);
        $dateDepart = Dates::lire($depart);

        if ($dateArrivee === null || $dateDepart === null || $dateDepart <= $dateArrivee) {
            throw new InvalidArgumentException('Les dates du séjour doivent être valides et le départ après l’arrivée.');
        }

        $coefficients = [];
        foreach (Dates::nuits($arrivee, $depart) as $nuit) {
            $coefficients[$nuit] = self::coefficientSaison($nuit);
        }

        return $coefficients;
    }

    /** Retourne le coefficient R6 : 120 le vendredi/samedi, 100 les autres jours. */
    public static function coefficientWeekend(string $nuit): int
    {
        $date = Dates::lire($nuit);
        if ($date === null) {
            throw new InvalidArgumentException('La date de la nuit doit être une vraie date au format AAAA-MM-JJ.');
        }

        return in_array((int) $date->format('N'), [5, 6], true) ? 120 : 100;
    }

    /** Calcule le prix d'une nuit avec R5 et R6, arrondi à l'ariary le plus proche. */
    public static function prixNuit(int $prixBase, string $nuit): int
    {
        $prix = $prixBase
            * self::coefficientSaison($nuit)
            * self::coefficientWeekend($nuit)
            / 10000;

        return (int) round($prix, 0, PHP_ROUND_HALF_UP);
    }

    /**
     * Retourne le prix de chaque nuit, de l'arrivée incluse au départ exclu.
     *
     * @return array<string, int> Dates des nuits associées à leur prix en ariary.
     */
    public static function prixParNuit(int $prixBase, string $arrivee, string $depart): array
    {
        $prixParNuit = [];
        foreach (self::coefficientsParNuit($arrivee, $depart) as $nuit => $_coefficientSaison) {
            $prixParNuit[$nuit] = self::prixNuit($prixBase, $nuit);
        }

        return $prixParNuit;
    }

    /** Retourne le minimum R7 : 5 nuits pour Noël, sinon 3 en haute saison, sinon 1. */
    public static function nuitsMinimum(string $arrivee, string $depart): int
    {
        $hauteSaison = false;

        foreach (self::coefficientsParNuit($arrivee, $depart) as $nuit => $coefficientSaison) {
            $jourMois = substr($nuit, 5, 5);

            if ($jourMois >= '12-24' || $jourMois <= '01-01') {
                return 5;
            }

            if ($coefficientSaison === 150) {
                $hauteSaison = true;
            }
        }

        return $hauteSaison ? 3 : 1;
    }

    /** Retourne la remise longue durée. */
    public static function longueDuree(int $nuits): int
    {
        if ($nuits >= 14) {
            return 15;
        }

        return $nuits >= 7 ? 10 : 0;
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

        return $sejoursTermines >= 2 ? 5 : 0;
    }

    /** Vérifie si au moins une nuit est en haute saison. */
    public static function contientHauteSaison(string $arrivee, string $depart): bool
    {
        foreach (self::coefficientsParNuit($arrivee, $depart) as $coefficient) {
            if ($coefficient === 150) {
                return true;
            }
        }

        return false;
    }

    /**
     * Retourne le pourcentage de pénalité R13, avec les seuils R14 selon la nuit d'arrivée.
     * $arriveeHauteSaison doit être calculé à partir de la seule date d'arrivée.
     */
    public static function pourcentagePenalite(int $joursAvantArrivee, bool $arriveeHauteSaison): int
    {
        if ($arriveeHauteSaison) {
            if ($joursAvantArrivee >= 28) {
                return 0;
            }
            if ($joursAvantArrivee >= 14) {
                return 30;
            }
            if ($joursAvantArrivee >= 4) {
                return 70;
            }

            return 100;
            
        }

        if ($joursAvantArrivee >= 14) {
            return 0;
        }
        if ($joursAvantArrivee >= 7) {
            return 30;
        }
        if ($joursAvantArrivee >= 2) {
            return 70;
        }

        return 100;
    }

    /**
     * Calcule la pénalité, le remboursement et le reste dû selon R13.
     *
     * @return array{pourcentage:int, penalite:int, remboursement:int, reste_du:int}
     */
    public static function calculerAnnulation(
        int $net,
        int $verse,
        int $joursAvantArrivee,
        bool $arriveeHauteSaison
    ): array {
        $pourcentage = self::pourcentagePenalite($joursAvantArrivee, $arriveeHauteSaison);
        $penalite = (int) round($net * $pourcentage / 100, 0, PHP_ROUND_HALF_UP);

        return [
            'pourcentage' => $pourcentage,
            'penalite' => $penalite,
            'remboursement' => max(0, $verse - $penalite),
            'reste_du' => max(0, $penalite - $verse),
        ];
    }
}
