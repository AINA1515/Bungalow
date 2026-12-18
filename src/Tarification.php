<?php
declare(strict_types=1);

namespace Bungalows;

use InvalidArgumentException;

/** Calcul des coefficients saisonniers utilisés pour le prix des nuits. */
final class Tarification
{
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
}
