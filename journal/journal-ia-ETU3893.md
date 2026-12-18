# Journal d'usage de l'IA individuel

**Nom et prénom :** HERIMAHEFASOA Aina Mbolatiana Nasolo
**Numéro étudiant :** ETU3893
**Binôme avec :** ANDRIANTSEHENO Anja Famentsoa Claudia (ETU4370)

## Règle

L'usage d'un assistant IA est **autorisé, à condition de le déclarer** dans ce journal. Vous restez responsable du code livré : vous devez pouvoir l'expliquer et le modifier en séance.

À déclarer : chaque échange qui a influencé le code, les jeux d'essai, la table de décision, les notes ou les réponses aux questions. Une ligne par échange important (pas par message). Si vous n'avez pas utilisé d'IA, écrivez-le en une phrase dans la section « Journal ».

## Mode d'emploi

Copiez ce modèle sous le nom `journal-ia-ETU` suivi de **votre** numéro, par exemple `journal/journal-ia-ETU1234.md`. Chaque personne du binôme tient son propre fichier. Validez-le et poussez-le avec le reste (`git push`) : il fait partie du dépôt public.

## Journal

| N° | Heure | Outil et modèle | Demande (résumé en une phrase) | Réponse : gardée, modifiée ou rejetée | Vos modifications | Vérification faite (jeu d'essai, relecture) | Hash du commit |
|---|---|---|---|---|---|---|---|
| 1 | 18/12 12h42 | Codex, GPT-5 | Demander une proposition pour la fonction de chevauchement des réservations | modifiee | J’ai repris l’idée des périodes `[arrivée, départ[` et de la condition de chevauchement ; j’ai écrit et intégré le reste du code | Tests avec séjours qui se suivent et qui se chevauchent | `8aa24ab` |
| 2 | 18/12 12h54 | Codex, GPT-5 | Demander une proposition pour récupérer et contrôler les fermetures | modifiee | J’ai conservé l’idée générale de `listeFermetures()` et du contrôle des bornes ; j’ai réalisé l’intégration et les adaptations | Test du 01/03 au 08/03/2027 : période bloquée, arrivée le 08/03 acceptée | `3c17569` |
| 3 | 18/12 13h00 | Codex, GPT-5 | Demander comment appeler les contrôles dans `/devis` | modifiee | J’ai utilisé l’idée du filtrage par bungalow et de l’affichage Oui/Non ; j’ai effectué le développement principal de la route | Vérification de syntaxe PHP et test de la logique Baobab | `b41b537` |
| 4 | 18/12 13h21 | Codex, GPT-5 | Demander de l’aide pour rechercher une erreur | Conseil utilisé | J’ai vérifié moi-même les fichiers, la base SQLite et la casse de l’autoload ; l’assistant a seulement aidé à orienter le diagnostic | `php -l`, lecture des réservations et test direct de Baobab | `0f0c129` |
| 5 | 18/12 14h33-14h53 | Codex, GPT-5 | Aide sur les remises longue durée, fidélité et la taxe de séjour | modifiee | J’ai repris les principes proposés puis j’ai réalisé l’intégration, les adaptations et le code principal | Vérification des seuils de remise, des séjours terminés et des 7 premières nuits | `b3f4085`, `2de06b2`, `04bec05` |
| 6 | 18/12 15h35 | Codex, GPT-5 | Demander de l’aide pour regrouper la tarification et supprimer les doublons | modifiee (environ 40 %) | J’ai appliqué les idées retenues, corrigé les imports et réalisé le regroupement final | Vérification de la route `/devis` après fusion | `e412f29` |
| 7 | 18/12 16h01 | Codex, GPT-5 | Demander la création de la route `/reserver` | modifiee (environ 40 %) | J’ai repris la structure générale puis j’ai adapté les validations et les données du formulaire | Test d’une réservation confirmée et des contrôles de disponibilité | `81d8a65` |
| 8 | 18/12 16h01 | Codex, GPT-5 | Demander la sécurisation de l’insertion par transaction SQLite | modifiee (environ 40 %) | J’ai intégré `BEGIN IMMEDIATE`, les vérifications, l’insertion et la gestion `COMMIT`/`ROLLBACK` | Vérification d’un chevauchement et correction de l’erreur de transaction PDO | `81d8a65` |

## Bilan personnel (trois à cinq lignes)

1. Un cas où l'IA s'est trompée, et comment vous l'avez repéré : elle a d'abord attribué une plus grande part du code à l'IA ; j’ai corrigé le journal pour distinguer mes adaptations et mon intégration.
2. Une chose comprise grâce à elle : une période se teste avec `[arrivée, départ[` ; le départ et une nouvelle arrivée le même jour ne se chevauchent donc pas.
3. Une règle (R1 à R15) que vous savez maintenant expliquer sans elle : R2, car deux séjours se chevauchent exactement quand `arrivée1 < départ2` et `arrivée2 < départ1`.

## Déclaration

- [x] Ce journal est complet : tous les usages de l'IA qui ont influencé mon travail y figurent.
- [x] Je peux expliquer l'ensemble du code livré.
