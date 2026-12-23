# Journal de la séance 2 : PHP à l'ancienne et SQLite

| | |
|---|---|
| **Numéro ETU** |ETU003162 |
| **Nom et prénom** |RALIJAONA Harena Mihajasoa Tiana |
| **Date** |23/12/2026 |
| **Durée réelle** | |
| **Dépôt public** |https://github.com/harenamihaja/Harmonisation_competences_ETU003162.git |
| **Chemin de ce journal** | `journal/seance-02/journal-seance-02.md` |
| **Dernier commit** | |
| **Système et version de PHP** |WSL Linux - PHP 8.5.4 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire du SQL (CREATE, INSERT, SELECT) |  | ☐ | ☐ | x |
| Connexion et requêtes avec PDO | ☐ | x | ☐ | ☐ |
| Requêtes préparées | ☐ | ☐ | x | ☐ |
| Traitement d'un formulaire POST | ☐ | ☐ | x | ☐ |
| Échappement et failles XSS | x | ☐ | ☐ | ☐ |

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
|11:04 | 1 | Complété `schema.sql`  | Aucune | — |
|12:47 | 1 | Partie 1 terminée (connexion PDO, exécution de `schema.sql` via `init.php`) | Plusieurs difficultés, notamment les syntaxes PHP/PDO que je ne connais pas | Recherche de la syntaxe et exemples partiels via l'IA, puis relecture du code |
| | 2 | | | |
| | 3 | | | |
| | 4 | | | |
| | 5 | | | |
| | 6 | | | |
| | 7 | | | |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `php init.php` lancé une première fois et une seconde fois ? Quel rôle joue `PDO::ERRMODE_EXCEPTION` ? Pourquoi le fichier `.sqlite` n'est-il pas versionné ?**

> Réponse : Je ne vois pas de différence lorsque je lance la commande une première et une deuxième fois, car dans `schema.sql`, le script de création de table, la table est supprimée (DROP) et recréée si elle existait déjà. Donc même si on relance `init.php`, le résultat sera toujours le même.


**Partie 2 : quelle différence entre `<?= ... ?>` et `<?php echo ... ?>` ? Pourquoi `(int)` devant `$eq['id']` ?**

> Réponse :

**Partie 3 : que se passe-t-il à l'actualisation (F5) après un enregistrement ? Le résultat serait-il le même sans redirection ?**

> Réponse :

**Partie 5 : combien de lignes étaient identiques entre vos pages avant la factorisation ? Quelle différence entre `include` et `require` ? Qu'y a-t-il de fragile dans le partage de variables entre fichiers ?**

> Réponse :

**Partie 6 : une requête préparée suffit-elle à elle seule à protéger l'application ? L'échappement HTML et la requête préparée sont-ils interchangeables ?**

> Réponse :

---

## 3. Tests du formulaire (partie 3)

| Test | Résultat observé | Conforme au cahier des charges ? |
|---|---|---|
| Formulaire vide | | |
| E-mail invalide | | |
| Retour antérieur à la sortie | | |
| Prêt valide : prêt enregistré, état de l'équipement modifié | | |
| Actualisation (F5) après enregistrement | | |
| Équipement déjà prêté, valeur du champ modifiée dans les outils de développement | | |

---

## 4. Expériences de sécurité (partie 6)

### Expérience A : injection SQL

- **Requête avec concaténation** (copiez la ligne de code) :
- **Recherche normale** (valeur saisie et résultat) :
- **Recherche `' OR '1'='1`** : requête obtenue, résultat affiché, explication :
- **Correction appliquée** (copiez la ligne de code) :
- **Résultat après correction** :

### Expérience B : faille XSS

- **Ligne de code sans échappement** :
- **Valeur enregistrée** :
- **Comportement observé dans la page** :
- **Explication** :
- **Correction appliquée et résultat** :

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : 1 
- **Essai seul avant le prompt** (durée, résultat) : 10 min
- **Prompt envoyé** : Comment fonctionne le PDO ? Quels sont les attributs nécessaires ? Que faut-il connaître ? Donne un exemple,
ne donne pas le code en entier
- **Réponse retenue** (résumé) : 
Rôle de PDO : couche d'abstraction PHP permettant d'interagir avec différents SGBD via une API unique, tout en sécurisant les requêtes contre les injections SQL grâce aux requêtes préparées.
Fonctionnement en 3 étapes :
Connexion (new PDO(...), généralement dans un try / catch).
Préparation (prepare() avec des marqueurs :nom ou ?).
Exécution et lecture (execute() puis fetch() / fetchAll()).
3 attributs essentiels (via $options) :
PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION (gestion des erreurs par exceptions).
PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC (résultats en tableaux associatifs).
PDO::ATTR_EMULATE_PREPARES => false (vraies requêtes préparées natives).
- **Réponse rejetée ou modifiée**, avec la raison :
- **Vérification effectuée** (documentation PHP, test dans le navigateur, relecture du code) : relecture du code 
- **Apprentissage** (une phrase, avec vos mots) :
PDO est la couche d'accès qui permet de communiquer avec des BDD ; elle fonctionne en 3 étapes : connexion, préparation, exécution.
Ses attributs sont : PDO::ATTR_ERRMODE avec la valeur recommandée => PDO::ATTR_ERRMODE et PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC (tableaux associatifs propres) qui est le format des données

### Échange n° 2 

- **Partie / niveau** : 1
- **Essai seul avant le prompt** : 10 min, j'ai écrit prepare au lieu de exec
- **Prompt envoyé** : Après avoir connecté le PDO, j'ai ensuite un fichier SQL qui me permettra de créer les tables de ma base, donc je dois me connecter avec et ensuite effectuer une requête SQL. Comment se présente la syntaxe de cela ? Donne un exemple sans donner le code en entier
- **Réponse retenue** : Pour exécuter un fichier .sql de création de tables après la connexion PDO, la syntaxe générale consiste à lire le fichier en chaîne de caractères puis à le passer à $pdo->exec()
- **Réponse rejetée ou modifiée** : 
- **Vérification effectuée** : relecture de code 
- **Apprentissage** : $pdo->exec() permet d'exécuter le script qui est dans le fichier SQL défini


### Échange n° 3

- **Partie / niveau** : 1
- **Essai seul avant le prompt** : 10 min, j'ai écrit prepare au lieu de exec
- **Prompt envoyé** : Lorsque je lance init, le fichier .sqlite est généré. Comment se comporte ce type de fichier (versionné...) ?
- **Réponse retenue** :
Un fichier .sqlite (ou .db) est une base de données binaire locale contenue dans un seul fichier.
A ne pas versionner : diffs binaires illisibles, conflits de fusion impossibles, historique qui gonfle vite et risque de fuite de données locales.
bonne pratique : versionner plutôt schema.sql (et éventuellement seed.sql), puis ajouter dans .gitignore :
  .sqlite
- **Réponse rejetée ou modifiée** : 
- **Vérification effectuée** : relecture de code 
- **Apprentissage** : le fichier .sqlite n'est pas versionné car c'est la BDD binaire locale non modifiable manuellement ; c'est le schema.sql qu'il faut versionner





*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur PHP ou SQL copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| | | | |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) :
- **Démarche suivie** :
- **Résultat** (captures dans `journal/seance-02/captures/`) :
- **Limites constatées** :

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Différence entre GET et POST, avec un usage de chacun dans l'application**

> 

**2. Pourquoi une requête préparée plutôt qu'une concaténation ?**

> 

**3. Rôle de `htmlspecialchars`, et faille évitée**

> 

**4. Pourquoi rediriger après un POST réussi ?**

> 

**5. Différence entre `include` et `require`**

> 

**6. Deux défauts de l'organisation actuelle du code (une page, un fichier)**

> 

---

## 9. Bilan

- **Une notion maintenant claire** :
- **Une notion encore floue** :
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) :
- **Trois répétitions ou défauts repérés dans mon code actuel** (pour la séance 3) :
  1.
  2.
  3.
- **Question à poser en début de séance 3** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☐ | ☐ |
| Connexion et requêtes avec PDO | ☐ | ☐ | ☐ | ☐ |
| Requêtes préparées | ☐ | ☐ | ☐ | ☐ |
| Traitement d'un formulaire POST | ☐ | ☐ | ☐ | ☐ |
| Échappement et failles XSS | ☐ | ☐ | ☐ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [ ] `php init.php` recrée la base sans erreur
- [ ] Numéro ETU renseigné en tête de journal
- [ ] Journal placé dans `journal/seance-02/` du dépôt public
- [ ] Captures dans `journal/seance-02/captures/`
- [ ] Sources placées dans `seance-02/`, fichier `.sqlite` non versionné, commits poussés
- [ ] Tag `seance-02` créé et poussé
