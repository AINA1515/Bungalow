# Journal d'usage de l'IA individuel

**Nom et prénom :** ANDRIANTSEHENO Anja Famenontsoa Claudia
**Numéro étudiant :** ETU4370
**Binôme avec :**  HERIMAHEFASOA Aina Mbolatiana Nasolo (ETU3893)

## Règle

L'usage d'un assistant IA est **autorisé, à condition de le déclarer** dans ce journal. Vous restez responsable du code livré : vous devez pouvoir l'expliquer et le modifier en séance.

À déclarer : chaque échange qui a influencé le code, les jeux d'essai, la table de décision, les notes ou les réponses aux questions. Une ligne par échange important (pas par message). Si vous n'avez pas utilisé d'IA, écrivez-le en une phrase dans la section « Journal ».

## Mode d'emploi

Copiez ce modèle sous le nom `journal-ia-ETU` suivi de **votre** numéro, par exemple `journal/journal-ia-ETU1234.md`. Chaque personne du binôme tient son propre fichier. Validez-le et poussez-le avec le reste (`git push`) : il fait partie du dépôt public.

## Journal

| N° | Heure | Outil et modèle | Demande (résumé en une phrase) | Réponse : gardée, modifiée ou rejetée | Vos modifications | Vérification faite (jeu d'essai, relecture) | Hash du commit |
|---|---|---|---|---|---|---|---|
| 1 | 11h50 | ChatGPT (Codex) | Aide à l'ajout de la route `/devis` pour valider R1 | Code proposé puis gardé | Route intégrée et commitée par moi, avec aide de ChatGPT pour l'implémentation et la syntaxe | `curl` avec `2027-02-30` : refus date invalide affiché | `c6018cf` |
| 2 | 12h14 | ChatGPT (Codex) | Aide à la création de la fonction de validation de capacité R3 | Code proposé puis gardé | Fonction `ValidationCapacite` intégrée et commitée par moi, avec aide de ChatGPT pour l'implémentation et la syntaxe | Non exécuté | `03c5022` |
| 3 | 12h16 | ChatGPT (Codex) | Aide au branchement de la validation R3 dans la route `/devis` | Code proposé puis gardé | Route intégrée et commitée par moi, avec aide de ChatGPT pour l'implémentation et la syntaxe | Non exécuté | `988139e` |
| 4 | 12h22 | ChatGPT (Codex) | Aide à l'extraction de la requête SQL de capacité dans une fonction | Code proposé puis gardé | Méthode `Base::capaciteDuBungalow()` intégrée et commitée par moi, avec aide de ChatGPT pour l'implémentation et la syntaxe | Non exécuté | `988139e` |
| 5 | 12h43 | ChatGPT (Codex) | Réalisation de la validation R4 et déplacement de `capaciteDuBungalow()` dans `FunctionAcc.php` | conseil | Fonction R4 et déplacement réalisés dans mon projet avec l'aide de ChatGPT pour l'implémentation et la syntaxe | Non exécuté | `75f911e` |
| 6 | 12h56 | ChatGPT (Codex) | Branchement du contrôle R4 dans la route `/devis` | modifier | Contrôle de durée et d'adulte ajouté ; refus R3 et R4 regroupés | `curl` : 31 nuits, 0 adulte/5 enfants → refus durée, adulte et capacité affichés | `fdeb57f` |
| 7 | 14h10 | ChatGPT (Codex) | Aide à la méthode du coefficient saisonnier R5 | modifier | Méthode `Tarification::coefficientSaison()` intégrée avec l'aide de ChatGPT sur la logique et la syntaxe | Non exécuté | `470579c` |
| 8 | 14h17 | ChatGPT (Codex) | Aide au calcul du coefficient R5 pour chaque nuit du séjour | modifiee | Méthode `Tarification::coefficientsParNuit()` ajoutée au projet ; aide de ChatGPT sur l'implémentation et la syntaxe | Non exécuté | `e3813ee` |
| 9 | 14h24 | ChatGPT (Codex) | une petit syntaxe pendant la  Branchement des coefficients saisonniers R5 à la route `/devis` pour les vérifier | modifier |  une petit syntaxe pendant la Coefficients affichés nuit par nuit ; références corrigées vers `Validation` et `FunctionBase` | `curl` : libellés des nuits visibles ; pourcentages non capturés par le `grep` utilisé | `36e1a37` |
| 10 | 14h38 | ChatGPT (Codex) | syntaxe du coefficient week-end R6 | Code proposé,puis modifier | Méthode `Tarification::coefficientWeekend()` ajoutée au projet avec l'aide de ChatGPT pour l'implémentation et la syntaxe | Non exécuté | `20eeed6` |
| 11 | 14h43 | ChatGPT (Codex) | Fonction de lecture de `prix_base` pour R6 | modifiee | Méthode `FunctionBase::prixBaseDuBungalow()` ajoutée | Non exécuté | `f9063e1` |
| 12 | 14h46 | ChatGPT (Codex) | Calcul du prix par nuit avec coefficients R5/R6 et arrondi | conseil | Prix calculés et affichés nuit par nuit | `curl` Ylang du 14 au 19 juillet : montants attendus affichés ; `php -r` confirme l'arrondi de 1,5 à 2 Ar | `2d103f9` |
| 13 | 15h00 | ChatGPT (Codex) | une petit syntaxe de la Fonction de calcul du séjour minimum R7 | Code proposé,puis modifier | Méthode `Tarification::nuitsMinimum()` ajoutée au projet avec l'aide de ChatGPT pour l'implémentation | Non exécuté | `5a82291` |
| 14 | 15h09 | ChatGPT (Codex) | Intégration de R7 dans la route `/devis` | modifiee | Vérification de la durée minimale et combinaison des refus R7/R2 ajoutées | `curl` : Vanille du 24 au 27 décembre 2027 refusé, minimum de 5 nuits affiché | `642dddf` |
| 15 | 15h48 | ChatGPT (Codex) | Fonction de choix du taux de pénalité R13 selon le délai et R14 | modifiee | Méthode `Tarification::pourcentagePenalite()` ajoutée au projet avec l'aide de ChatGPT pour l'implémentation | `php -r` vérifie les seuils normaux, haute saison et arrivée dépassée | `a480318` |
| 16 | 15h52 | ChatGPT (Codex) | Calcul R13 de la pénalité, du remboursement et du reste dû | modifiee | Méthode `Tarification::calculerAnnulation()` ajoutée au projet avec l'aide de ChatGPT pour l'implémentation | `php -r` vérifie pénalité, remboursement, reste dû et arrondi de 1,5 à 2 Ar | `873115b` |
| 17 | 16h02 | ChatGPT (Codex) | Intégration du traitement R13/R14 à `/annuler/@id` | modifiee | Ajout des vérifications et de l’annulation logique avec calcul du remboursement et du reste dû | Méthodes vérifiées avec `php -r` ; route non testée sur la base | `6a1f52a` |

## Bilan personnel (trois à cinq lignes)

1. Un cas où l'IA s'est trompée, et comment vous l'avez repéré : Pour le niveau 1, je n'ai pas constaté d'erreur factuelle de l'IA dans les contrôles R1, R3 et R4. J'ai vérifié avec `curl` que la date impossible `2027-02-30` est refusée.
2. Une chose comprise grâce à elle : Les enfants occupent une place par paire, avec arrondi au supérieur ; 5 enfants comptent pour 3 places.
3. Une règle (R1 à R15) que vous savez maintenant expliquer sans elle : R4 limite le séjour à 30 nuits et exige au moins un adulte.

## Déclaration

- [x] Ce journal est complet : tous les usages de l'IA qui ont influencé mon travail y figurent.
- [x] Je peux expliquer l'ensemble du code livré.
