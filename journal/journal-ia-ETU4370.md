# Journal d'usage de l'IA individuel

**Nom et prénom :** ANDRIANTSEHENO Anja Famenontsoa Claudia
**Numéro étudiant :** ETU4370
**Binôme avec :** Aina Randrianasolo (ETU3893)

## Règle

L'usage d'un assistant IA est **autorisé, à condition de le déclarer** dans ce journal. Vous restez responsable du code livré : vous devez pouvoir l'expliquer et le modifier en séance.

À déclarer : chaque échange qui a influencé le code, les jeux d'essai, la table de décision, les notes ou les réponses aux questions. Une ligne par échange important (pas par message). Si vous n'avez pas utilisé d'IA, écrivez-le en une phrase dans la section « Journal ».

## Mode d'emploi

Copiez ce modèle sous le nom `journal-ia-ETU` suivi de **votre** numéro, par exemple `journal/journal-ia-ETU1234.md`. Chaque personne du binôme tient son propre fichier. Validez-le et poussez-le avec le reste (`git push`) : il fait partie du dépôt public.

## Journal

| N° | Heure | Outil et modèle | Demande (résumé en une phrase) | Réponse : gardée, modifiée ou rejetée | Vos modifications | Vérification faite (jeu d'essai, relecture) | Hash du commit |
|---|---|---|---|---|---|---|---|
| 0 | *(exemple)* 11h10 | Assistant X, modèle Y | Condition de chevauchement de deux périodes | Modifiée | `<=` remplacé par `<` après le tableau à la main | Tableau de l'énoncé : 4 cas sur 4 | `a1b2c3d` |
| 1 | 11h50 | ChatGPT (Codex) | Aide sur la syntaxe de la route `/devis` dans `public/index.php` | Gardée | Syntaxe de la route intégrée dans `index.php` | `curl` avec `2027-02-30` : refus date invalide affiché | `a39eb52` |
| 2 | 12h14 | ChatGPT (Codex) | Création de la fonction de validation de capacité R3 | Gardée | Fonction `ValidationCapacite` ajoutée dans `src/` | Non exécuté | `03c5022` |
| 3 | 12h16 | ChatGPT (Codex) | Branchement de la validation R3 dans la route `/devis` | Gardée | Recherche de la capacité du bungalow et affichage du refus R3 | Non exécuté | À compléter après commit |
| 4 | 12h17 | ChatGPT (Codex) | Extraction de la requête SQL de capacité dans une fonction | Gardée | Ajout de `Base::capaciteDuBungalow()` et appel depuis la route | Non exécuté | À compléter après commit |

## Bilan personnel (trois à cinq lignes)

1. Un cas où l'IA s'est trompée, et comment vous l'avez repéré :
2. Une chose comprise grâce à elle :
3. Une règle (R1 à R15) que vous savez maintenant expliquer sans elle :

## Déclaration

- [ ] Ce journal est complet : tous les usages de l'IA qui ont influencé mon travail y figurent.
- [ ] Je peux expliquer l'ensemble du code livré.
