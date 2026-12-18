<?php
declare(strict_types=1);

namespace Bungalows;

/** Orchestration des règles de l'annulation logique d'une réservation. */
final class Annulation
{
    /**
     * Valide l'annulation, calcule les montants R13/R14 et enregistre la suppression logique.
     *
     * @return array<string, mixed>
     */
    public static function traiter(FunctionBase $base, int $id, string $jour): array
    {
        if (Dates::lire($jour) === null) {
            return ['erreurs' => ['La date d’annulation est invalide.']];
        }

        $reservation = $base->reservationParId($id);
        if ($reservation === null) {
            return ['erreurs' => ['Réservation inconnue.']];
        }

        if ($reservation['statut'] !== 'CONFIRMEE') {
            return ['erreurs' => ['Cette réservation est déjà annulée.']];
        }

        if ($jour >= $reservation['depart']) {
            return ['erreurs' => ['Le séjour est terminé : la date d’annulation doit précéder le départ.']];
        }

        $joursAvantArrivee = Dates::ecartJours($jour, $reservation['arrivee']);
        $arriveeHauteSaison = Tarification::coefficientSaison($reservation['arrivee']) === 150;
        $calcul = Tarification::calculerAnnulation(
            (int) $reservation['net'],
            (int) $reservation['verse'],
            $joursAvantArrivee,
            $arriveeHauteSaison
        );

        if (!$base->enregistrerAnnulation(
            $id,
            $calcul['penalite'],
            $calcul['remboursement'],
            $jour
        )) {
            return ['erreurs' => ['La réservation a déjà été annulée.']];
        }

        return ['erreurs' => [], ...$calcul];
    }
}
