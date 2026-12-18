<?php

declare(strict_types=1);

// Lancer : php -S localhost:8000 -t public   (depuis le dossier du projet)
require __DIR__ . '/../vendor/autoload.php';

use Bungalows\Base;
use Bungalows\Annulation;
use Bungalows\Dates;
use Bungalows\FunctionBase;
use Bungalows\Tarification;
use Bungalows\Validation;

Flight::set('flight.views.path', __DIR__ . '/../app/views');

/**
 * Affiche la page. Variables transmises à la vue (toutes facultatives) :
 *   saisie    : tableau des champs du formulaire, pour les réafficher
 *   resultat  : ['erreurs' => [textes], 'lignes' => [[libellé, valeur], ...],
 *                'detail' => [[nuit, prix], ...], 'reservable' => true|false]
 *   message   : ['type' => 'ok' | 'erreur', 'texte' => '...']
 */
function page(array $extra = []): void
{
    $db = Base::ouvrir();
    Flight::render('accueil', $extra + [
        'bungalows' => $db->query('SELECT * FROM bungalow ORDER BY id')->fetchAll(),
        'reservations' => $db->query('SELECT r.*, b.nom AS bungalow FROM reservation r JOIN bungalow b ON b.id = r.id_bungalow ORDER BY r.arrivee, r.id')->fetchAll(),
        'jour' => jourDuFormulaire(),
        'saisie' => [],
        'resultat' => null,
        'message' => null,
    ]);
}

/** Lit les champs du formulaire de demande de séjour. */
function demande(): array
{
    $d = Flight::request()->data;
    return [
        'id_bungalow' => (int) $d->id_bungalow,
        'nom_client' => trim((string) $d->nom_client),
        'email' => trim((string) $d->email),
        'arrivee' => (string) $d->arrivee,
        'depart' => (string) $d->depart,
        'adultes' => (int) $d->adultes,
        'enfants' => (int) $d->enfants,
    ];
}

/** Date du jour du formulaire (simulation). Par défaut : la vraie date du jour. */
function jourDuFormulaire(): string
{
    $jour = (string) (Flight::request()->data->jour ?: Flight::request()->query->jour);
    return $jour !== '' ? $jour : date('Y-m-d');
}

Flight::route('GET /', fn() => page());
Flight::route('POST /devis', function (): void {

    $db = Base::ouvrir();
    $fonctions = new FunctionBase($db);

    $saisie = demande();
    $jour = jourDuFormulaire();
    $refus = Validation::dates($saisie['arrivee'], $saisie['depart'], $jour);

    if ($refus !== []) {
        page([
            'saisie' => $saisie,
            'jour' => $jour,
            'resultat' => ['erreurs' => $refus],
        ]);
        return;
    }

    $refus = Validation::sejour(
        $saisie['arrivee'],
        $saisie['depart'],
        $saisie['adultes']
    );

    $capacite = $fonctions->capaciteDuBungalow($saisie['id_bungalow']);
    $prixBase = $fonctions->prixBaseDuBungalow($saisie['id_bungalow']);
    $nuits = Dates::ecartJours($saisie['arrivee'], $saisie['depart']);
    $pourcentageReduction = Tarification::longueDuree($nuits);
    $sejoursTermines = $fonctions->nombreSejoursTermines($saisie['email'], $jour);
    $hauteSaison = Tarification::contientHauteSaison($saisie['arrivee'], $saisie['depart']);
    $pourcentageFidelite = Tarification::fidelite($sejoursTermines, $hauteSaison);

    if ($capacite === null || $prixBase === null) {
        $refus[] = 'Le bungalow sélectionné n’existe pas.';
    } else {
        $refus = array_merge(
            $refus,
            Validation::capacite(
                $saisie['adultes'],
                $saisie['enfants'],
                $capacite
            )
        );
    }

    if ($refus !== []) {
        page([
            'saisie' => $saisie,
            'jour' => $jour,
            'resultat' => ['erreurs' => $refus],
        ]);
        return;
    }

    $nombreNuits = Dates::ecartJours($saisie['arrivee'], $saisie['depart']);
    $nuitsMinimum = Tarification::nuitsMinimum($saisie['arrivee'], $saisie['depart']);
    $refusR7 = $nombreNuits < $nuitsMinimum
        ? [sprintf('Séjour trop court : %d nuits minimum sont requises.', $nuitsMinimum)]
        : [];

    // On ne compare que les réservations et fermetures du bungalow demandé.
    $reservations = array_values(array_filter(
        $fonctions->listeReservations(),
        fn(array $reservation): bool => (int) $reservation['id_bungalow'] === $saisie['id_bungalow']
    ));
    $fermetures = array_values(array_filter(
        $fonctions->listeFermetures(),
        fn(array $fermeture): bool => (int) $fermeture['id_bungalow'] === $saisie['id_bungalow']
    ));

    $reservationDisponible = Validation::chevauchement(
        $reservations,
        $saisie['arrivee'],
        $saisie['depart']
    );
    $fermetureDisponible = Validation::fermetureDisponible(
        $fermetures,
        $saisie['arrivee'],
        $saisie['depart']
    );

    $refus = $refusR7;
    if (!$reservationDisponible) {
        $refus[] = 'Le bungalow est déjà réservé pour au moins une nuit du séjour.';
    }
    if (!$fermetureDisponible) {
        $refus[] = 'Une fermeture couvre au moins une nuit du séjour.';
    }

    if ($refus !== []) {
        page([
            'saisie' => $saisie,
            'jour' => $jour,
            'resultat' => ['erreurs' => $refus],
        ]);
        return;
    }

    $prixParNuit = Tarification::prixParNuit(
        $prixBase,
        $saisie['arrivee'],
        $saisie['depart']
    );
    $detail = [];
    foreach ($prixParNuit as $nuit => $prix) {
        $detail[] = [$nuit, $prix];
    }

    // Les remises ne se cumulent pas : on retient la plus élevée.
    $pourcentageApplique = max($pourcentageReduction, $pourcentageFidelite);
    $sousTotal = array_sum($prixParNuit);
    $montantReduction = intdiv($sousTotal * $pourcentageApplique + 50, 100);
    $net = $sousTotal - $montantReduction;
    $nuitsTaxees = min($nuits, 7);
    $taxeSejour = $saisie['adultes'] * $nuitsTaxees * Tarification::$taxeParAdulteParNuit;
    $total = $net + $taxeSejour;

    $joursAvantArrivee = Dates::ecartJours($jour, $saisie['arrivee']);
    if ($joursAvantArrivee < 7) {
        $acompte = $net;
    } else {
        $acompte = intdiv($net * Tarification::$acomptePourcentage + 99999, 100000) * 1000;
        $acompte = min($acompte, $net);
    }

    page([
        'saisie' => $saisie,
        'jour' => $jour,
        'resultat' => [
            'erreurs' => [],
            'lignes' => [
                ['Nombre de nuits', (string) $nuits],
                ['Remise longue durée', $pourcentageReduction . ' %'],
                ['Séjours terminés du client', (string) $sejoursTermines],
                ['Remise fidélité', $pourcentageFidelite . ' %'],
                ['Remise appliquée', $pourcentageApplique . ' %'],
                ['Sous-total', $sousTotal . ' Ar'],
                ['Net hors taxe', $net . ' Ar'],
                ['Taxe de séjour', $taxeSejour . ' Ar'],
                ['Total', $total . ' Ar'],
                ['Acompte', $acompte . ' Ar'],
                ['Réservation disponible', $reservationDisponible ? 'Oui' : 'Non'],
                ['Pas de fermeture pendant le séjour', $fermetureDisponible ? 'Oui' : 'Non'],
            ],
            'detail' => $detail,
            'reservable' => $reservationDisponible && $fermetureDisponible,
            'net' => $net,
            'taxe' => $taxeSejour,
            'acompte' => $acompte,
        ],
    ]);
});
//   POST /reserver       enregistre la réservation

Flight::route('POST /reserver', function (): void {
    $saisie = demande();
    $jour = jourDuFormulaire();
    $db = Base::ouvrir();
    $fonctions = new FunctionBase($db);

    $refus = Validation::dates($saisie['arrivee'], $saisie['depart'], $jour);
    if ($refus === []) {
        $refus = Validation::sejour($saisie['arrivee'], $saisie['depart'], $saisie['adultes']);
        $capacite = $fonctions->capaciteDuBungalow($saisie['id_bungalow']);
        if ($capacite === null) {
            $refus[] = 'Le bungalow sélectionné n’existe pas.';
        } else {
            $refus = array_merge(
                $refus,
                Validation::capacite($saisie['adultes'], $saisie['enfants'], $capacite)
            );
        }

        $nuits = Dates::ecartJours($saisie['arrivee'], $saisie['depart']);
        $minimum = Tarification::nuitsMinimum($saisie['arrivee'], $saisie['depart']);
        if ($nuits < $minimum) {
            $refus[] = sprintf('Séjour trop court : %d nuits minimum sont requises.', $minimum);
        }
    }

    if ($refus !== []) {
        page(['saisie' => $saisie, 'jour' => $jour, 'resultat' => ['erreurs' => $refus]]);
        return;
    }

    try {
        $id = $fonctions->enregistrerReservation([
            ...$saisie,
            'net' => (int) Flight::request()->data->net,
            'taxe' => (int) Flight::request()->data->taxe,
            'verse' => (int) Flight::request()->data->acompte,
            'cree_le' => $jour,
        ]);
        page(['message' => ['type' => 'ok', 'texte' => 'Réservation enregistrée (n° ' . $id . ').']]);
    } catch (RuntimeException $exception) {
        page(['saisie' => $saisie, 'jour' => $jour, 'message' => ['type' => 'erreur', 'texte' => $exception->getMessage()]]);
    }
});

Flight::route('POST /annuler/@id', function (string $id): void {
    $jour = jourDuFormulaire();
    $base = new FunctionBase(Base::ouvrir());
    $annulation = Annulation::traiter($base, (int) $id, $jour);

    if ($annulation['erreurs'] !== []) {
        page([
            'jour' => $jour,
            'resultat' => ['erreurs' => $annulation['erreurs']],
        ]);
        return;
    }

    page([
        'jour' => $jour,
        'message' => ['type' => 'ok', 'texte' => 'Annulation enregistrée.'],
        'resultat' => [
            'erreurs' => [],
            'lignes' => [
                ['Pénalité (' . $annulation['pourcentage'] . ' %)', (int) $annulation['penalite']],
                ['Remboursement', (int) $annulation['remboursement']],
                ['Reste dû', (int) $annulation['reste_du']],
            ],
            'detail' => [],
        ],
    ]);
});

Flight::start();
