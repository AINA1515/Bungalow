<?php

declare(strict_types=1);

namespace Bungalows;

use PDO;

/** Fonctions d'accès aux données de l'application. */
final class FunctionBase
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    /**
     * Retourne la liste des réservations avec le nom du bungalow associé.
     *
     *
     * @return list<array<string, mixed>>
     */
    public function listeReservations(): array
    {
        $requete = $this->db->query(
            'SELECT r.*, b.nom AS bungalow
             FROM reservation r
             JOIN bungalow b ON b.id = r.id_bungalow
             ORDER BY r.arrivee, r.id'
        );

        return $requete->fetchAll();
    }

    /**
     * Retourne la liste des périodes de fermeture des bungalows.
     *
     * @return list<array<string, mixed>>
     */
    public function listeFermetures(): array
    {
        $requete = $this->db->query(
            'SELECT f.*, b.nom AS bungalow
             FROM fermeture f
             JOIN bungalow b ON b.id = f.id_bungalow
             ORDER BY f.debut, f.id'
        );

        return $requete->fetchAll();
    }
}
