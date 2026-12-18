<?php
declare(strict_types=1);

namespace Bungalows;

/** Validation de la règle R1 pour les dates d'un séjour. */
final class ValidationDates
{
    /**
     * Retourne les refus R1. Une date invalide bloque les autres contrôles
     * de dates, car les comparaisons ne seraient alors pas fiables.
     *
     * @return string[]
     */
    public static function verifier(string $arrivee, string $depart, string $jour): array
    {
        $dateArrivee = Dates::lire($arrivee);
        $dateDepart = Dates::lire($depart);
        $dateJour = Dates::lire($jour);

        if ($dateArrivee === null || $dateDepart === null) {
            return ['Les dates d’arrivée et de départ doivent être de vraies dates au format AAAA-MM-JJ.'];
        }

        if ($dateJour === null) {
            return ['La date du jour utilisée pour la validation est invalide.'];
        }

        $refus = [];

        if ($dateArrivee < $dateJour) {
            $refus[] = 'La date d’arrivée ne peut pas être dans le passé.';
        }

        if ($dateDepart <= $dateArrivee) {
            $refus[] = 'La date de départ doit être strictement après la date d’arrivée.';
        }

        return $refus;
    }
}
