<?php

declare(strict_types=1);

namespace Bungalows;

/** Validations des règles R1, R3 et R4 d'une demande de séjour. */
final class Validation
{
    /** @return string[] */
    public static function dates(string $arrivee, string $depart, string $jour): array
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

    /** @return string[] */
    public static function sejour(string $arrivee, string $depart, int $adultes): array
    {
        $dateArrivee = Dates::lire($arrivee);
        $dateDepart = Dates::lire($depart);

        if ($dateArrivee === null || $dateDepart === null || $dateDepart <= $dateArrivee) {
            return [];
        }

        $refus = [];
        if (Dates::ecartJours($arrivee, $depart) > 30) {
            $refus[] = 'Le séjour ne peut pas dépasser 30 nuits.';
        }

        if ($adultes < 1) {
            $refus[] = 'La réservation doit comprendre au moins un adulte.';
        }

        return $refus;
    }

    /** @return string[] */
    public static function capacite(int $adultes, int $enfants, int $capacite): array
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


    /**
     * Vérifie qu'un séjour demandé ne chevauche aucune réservation confirmée.
     *
     * @param list<array<string, mixed>> $reservations
     */
    public static function chevauchement(
        array $reservations,
        string $dateArrivee,
        string $dateDepart,
        ?int $idIgnore = null
    ): bool {
        foreach ($reservations as $reservation) {
            if ($idIgnore !== null && (int) $reservation['id'] === $idIgnore) {
                continue;
            }

            if (
                ($reservation['statut'] ?? '') === 'CONFIRMEE'
                && $dateArrivee < $reservation['depart']
                && $reservation['arrivee'] < $dateDepart
            ) {
                return false;
            }
        }

        return true;
    }

    /**
     * Vérifie qu'un séjour ne tombe dans aucune période de fermeture.
     * Retourne false si le séjour partage au moins une nuit avec une fermeture.
     *
     * @param list<array<string, mixed>> $fermetures
     */
    public static function fermetureDisponible(
        array $fermetures,
        string $dateArrivee,
        string $dateDepart
    ): bool {
        foreach ($fermetures as $fermeture) {
            $debut = (string) ($fermeture['debut'] ?? '');
            $fin = (string) ($fermeture['fin'] ?? '');

            if ($dateArrivee < $fin && $debut < $dateDepart) {
                return false;
            }
        }

        return true;
    }
}
