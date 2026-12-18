<?php
declare(strict_types=1);

namespace Bungalows;

/** Fonctions d'accès aux données des bungalows. */
final class FunctionAcc
{
    /** Retourne la capacité du bungalow, ou null si son identifiant n'existe pas. */
    public static function capaciteDuBungalow(int $id): ?int
    {
        $db = Base::ouvrir();
        $requete = $db->prepare('SELECT capacite FROM bungalow WHERE id = :id');
        $requete->execute(['id' => $id]);
        $capacite = $requete->fetchColumn();

        return $capacite === false ? null : (int) $capacite;
    }
}
