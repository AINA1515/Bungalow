# Notes du binôme

**Binôme :**  ANDRIANTSEHENO Anja Famenontsoa Claudia (A) et  HERIMAHEFASOA Aina Mbolatiana Nasolo (B)
**Groupe / classe :** group A /Prom 18

## Répartition du travail

| Niveau | Personne A | Personne B |
|---|---|---|
| 1 | R1-R3-R4| R2|
| 2 | | |
| 3 | | |

## Architecture choisie

Classes créées dans `src/` et rôle de chacune (une ligne par classe).

- `Base` : ouvre la base SQLite du projet et prépare la base en mémoire.
- `Dates` : lit et manipule les dates au format `AAAA-MM-JJ` et calcule les nuits d’un séjour.
- `FunctionBase` : lit dans la base les réservations, les fermetures et la capacité d’un bungalow.
- `Validation` : vérifie les dates, la capacité, les règles de séjour et les conflits de réservation ou de fermeture.

## Cas limites repérés (au moins 5)

| N° | Exigence | Cas limite | Décision prise | Comment vérifié |
|---|---|---|---|---|
| 1 | | | | |

## Table de décision de l'annulation

| Jours avant l'arrivée | Hors haute saison | Haute saison |
|---|---|---|
| | | |

## Réponses aux questions

1. Deux séjours se chevauchent si `arrivee1 < depart2` et `arrivee2 < depart1`. Les comparaisons sont strictes : si le premier départ est le même jour que la deuxième arrivée, il n’y a pas de nuit commune.
2. Un séjour occupe les nuits de la date d’arrivée incluse jusqu’à la date de départ exclue. Ainsi, une arrivée le jour du départ précédent ne partage aucune nuit avec lui. Exemple : un client quitte le bungalow le matin du 14 janvier et le client suivant arrive l’après-midi du 14 janvier ; le bungalow peut être loué aux deux clients.

## Bogue le plus instructif

Cinq lignes : le symptôme, la cause, la correction.
