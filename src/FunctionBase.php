<?php

declare(strict_types=1);

namespace Bungalows;

use PDO;
use RuntimeException;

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
    public function prixBaseDuBungalow(int $id): ?int
    {
        $requete = $this->db->prepare('SELECT prix_base FROM bungalow WHERE id = :id');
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

    /**
     * Enregistre une réservation avec vérification et insertion dans la même transaction.
     *
     * @param array<string, int|string> $reservation
     */
    public function enregistrerReservation(array $reservation): int
    {
        $this->db->exec('BEGIN IMMEDIATE');

        try {
            $parametres = [
                'id_bungalow' => (int) $reservation['id_bungalow'],
                'arrivee' => (string) $reservation['arrivee'],
                'depart' => (string) $reservation['depart'],
            ];

            $requete = $this->db->prepare(
                "SELECT COUNT(*) FROM reservation
                 WHERE id_bungalow = :id_bungalow
                   AND statut = 'CONFIRMEE'
                   AND arrivee < :depart
                   AND depart > :arrivee"
            );
            $requete->execute($parametres);
            if ((int) $requete->fetchColumn() > 0) {
                throw new RuntimeException('Le bungalow est déjà réservé pour au moins une nuit du séjour.');
            }

            $requete = $this->db->prepare(
                'SELECT COUNT(*) FROM fermeture
                 WHERE id_bungalow = :id_bungalow
                   AND debut < :depart
                   AND fin > :arrivee'
            );
            $requete->execute($parametres);
            if ((int) $requete->fetchColumn() > 0) {
                throw new RuntimeException('Une fermeture couvre au moins une nuit du séjour.');
            }

            $requete = $this->db->prepare(
                'INSERT INTO reservation
                 (id_bungalow, nom_client, email, arrivee, depart, adultes, enfants,
                  statut, net, taxe, verse, cree_le)
                 VALUES
                 (:id_bungalow, :nom_client, :email, :arrivee, :depart, :adultes, :enfants,
                  \'CONFIRMEE\', :net, :taxe, :verse, :cree_le)'
            );
            $requete->execute([
                'id_bungalow' => (int) $reservation['id_bungalow'],
                'nom_client' => (string) $reservation['nom_client'],
                'email' => (string) $reservation['email'],
                'arrivee' => (string) $reservation['arrivee'],
                'depart' => (string) $reservation['depart'],
                'adultes' => (int) $reservation['adultes'],
                'enfants' => (int) $reservation['enfants'],
                'net' => (int) $reservation['net'],
                'taxe' => (int) $reservation['taxe'],
                'verse' => (int) $reservation['verse'],
                'cree_le' => (string) $reservation['cree_le'],
            ]);

            $id = (int) $this->db->lastInsertId();
            // BEGIN IMMEDIATE a été lancé manuellement : on termine aussi
            // la transaction SQLite manuellement.
            $this->db->exec('COMMIT');
            return $id;
        } catch (\Throwable $exception) {
            try {
                $this->db->exec('ROLLBACK');
            } catch (\Throwable $rollbackException) {
                // La transaction peut déjà avoir été fermée par SQLite.
            }
            throw $exception;
        }
    }
    /** Retourne une réservation par son identifiant, ou null si elle n'existe pas. */
    public function reservationParId(int $id): ?array
    {
        $requete = $this->db->prepare('SELECT * FROM reservation WHERE id = :id');
        $requete->execute(['id' => $id]);
        $reservation = $requete->fetch();

        return $reservation === false ? null : $reservation;
    }

    /** Enregistre une annulation logique seulement si la réservation est encore confirmée. */
    public function enregistrerAnnulation(
        int $id,
        int $penalite,
        int $remboursement,
        string $jour
    ): bool {
        $requete = $this->db->prepare(
            'UPDATE reservation
             SET statut = :statut,
                 penalite = :penalite,
                 remboursement = :remboursement,
                 annulee_le = :jour
             WHERE id = :id AND statut = :statut_actuel'
        );
        $requete->execute([
            'statut' => 'ANNULEE',
            'penalite' => $penalite,
            'remboursement' => $remboursement,
            'jour' => $jour,
            'id' => $id,
            'statut_actuel' => 'CONFIRMEE',
        ]);

        return $requete->rowCount() === 1;
    }
}
