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
| 1 | 18/12 12h42 | Codex, GPT-5 | Demander une proposition pour la fonction de chevauchement des réservations | Partiellement utilisée (environ 40 %) | J’ai repris l’idée des périodes `[arrivée, départ[` et de la condition de chevauchement ; j’ai écrit et intégré le reste du code | Tests avec séjours qui se suivent et qui se chevauchent | `8aa24ab` |
| 2 | 18/12 12h54 | Codex, GPT-5 | Demander une proposition pour récupérer et contrôler les fermetures | Partiellement utilisée (environ 40 %) | J’ai conservé l’idée générale de `listeFermetures()` et du contrôle des bornes ; j’ai réalisé l’intégration et les adaptations | Test du 01/03 au 08/03/2027 : période bloquée, arrivée le 08/03 acceptée | `3c17569` |
| 3 | 18/12 13h00 | Codex, GPT-5 | Demander comment appeler les contrôles dans `/devis` | Partiellement utilisée (environ 40 %) | J’ai utilisé l’idée du filtrage par bungalow et de l’affichage Oui/Non ; j’ai effectué le développement principal de la route | Vérification de syntaxe PHP et test de la logique Baobab | `b41b537` |
| 4 | 18/12 13h21 | Codex, GPT-5 | Demander de l’aide pour rechercher une erreur | Conseil utilisé | J’ai vérifié moi-même les fichiers, la base SQLite et la casse de l’autoload ; l’assistant a seulement aidé à orienter le diagnostic | `php -l`, lecture des réservations et test direct de Baobab | `0f0c129` |
| 5 | 18/12 14h33-14h53 | Codex, GPT-5 | Aide sur les remises longue durée, fidélité et la taxe de séjour | Partiellement utilisée (environ 40 %) | J’ai repris les principes proposés puis j’ai réalisé l’intégration, les adaptations et le code principal | Vérification des seuils de remise, des séjours terminés et des 7 premières nuits | `b3f4085`, `2de06b2`, `04bec05` |

## Bilan personnel (trois à cinq lignes)

1. Un cas où l'IA s'est trompée, et comment vous l'avez repéré : elle a d'abord attribué une plus grande part du code à l'IA ; j’ai corrigé le journal pour distinguer mes adaptations et mon intégration.
2. Une chose comprise grâce à elle : une période se teste avec `[arrivée, départ[` ; le départ et une nouvelle arrivée le même jour ne se chevauchent donc pas.
3. Une règle (R1 à R15) que vous savez maintenant expliquer sans elle : R2, car deux séjours se chevauchent exactement quand `arrivée1 < départ2` et `arrivée2 < départ1`.

## Déclaration

- [x] Ce journal est complet : tous les usages de l'IA qui ont influencé mon travail y figurent.
- [x] Je peux expliquer l'ensemble du code livré.
