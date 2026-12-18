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

    /** Retourne la capacité du bungalow, ou null si son identifiant n'existe pas. */
    public function capaciteDuBungalow(int $id): ?int
    {
        $requete = $this->db->prepare('SELECT capacite FROM bungalow WHERE id = :id');
        $requete->execute(['id' => $id]);
        $capacite = $requete->fetchColumn();

        return $capacite === false ? null : (int) $capacite;
    }

    /** Retourne le prix de base du bungalow, ou null si son identifiant n'existe pas. */
    public static function prixBaseDuBungalow(int $id): ?int
    {
        $db = Base::ouvrir();
        $requete = $db->prepare('SELECT prix_base FROM bungalow WHERE id = :id');
        $requete->execute(['id' => $id]);
        $prixBase = $requete->fetchColumn();

        return $prixBase === false ? null : (int) $prixBase;
    }


    /** Compte les séjours confirmés déjà terminés pour un client. */
    public function nombreSejoursTermines(string $email, string $jour): int
    {
        $requete = $this->db->prepare(
            'SELECT COUNT(*)
             FROM reservation
             WHERE statut = :statut
               AND depart <= :jour
               AND UPPER(TRIM(email)) = UPPER(TRIM(:email))'
        );
        $requete->execute([
            'statut' => 'CONFIRMEE',
            'jour' => $jour,
            'email' => $email,
        ]);

        return (int) $requete->fetchColumn();
    }
}
