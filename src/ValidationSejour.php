<?php
declare(strict_types=1);

namespace Bungalows;

/** Validation de la règle R4 : durée maximale et présence d'un adulte. */
final class ValidationSejour
{
    /**
     * Retourne les refus R4. Les dates invalides ou un ordre incorrect relèvent de R1.
     *
     * @return string[]
     */
    public static function verifier(string $arrivee, string $depart, int $adultes): array
    {
        $dateArrivee = Dates::lire($arrivee);
        $dateDepart = Dates::lire($depart);

        if ($dateArrivee === null || $dateDepart === null || $dateDepart <= $dateArrivee) {
            return [];
        }

        $nuits = Dates::ecartJours($arrivee, $depart);
        $refus = [];

        if ($nuits > 30) {
            $refus[] = 'Le séjour ne peut pas dépasser 30 nuits.';
        }

        if ($adultes < 1) {
            $refus[] = 'La réservation doit comprendre au moins un adulte.';
        }

        return $refus;
    }
}
