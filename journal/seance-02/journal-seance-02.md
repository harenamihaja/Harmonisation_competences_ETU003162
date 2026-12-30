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
|13:11 | 2 | Création de `index.php` (redirection `header('Location: liste.php')` + `exit`) et renommage des liens de navigation en `.php` | Aucune | — |
|13:50 | 2 | `liste.php` : `require` de `inc/db.php`, connexion via `connecter()`, `SELECT * FROM equipements ORDER BY reference`, remplacement des lignes en dur par une boucle `foreach` avec `<?= ... ?>` | Ne savais pas comment mélanger PHP et HTML proprement dans le tableau (`foreach ... : ... endforeach;`) | Syntaxe alternative des boucles PHP dans les templates, vérifiée en relisant le code |
|14:20 | 2 | Badge d'état coloré selon `etat` via la fonction `badgeEtatClass()`, lien « Voir » vers `detail.php?id=<?= (int) $eq['id'] ?>` | J'avais écrit des `if / elseif` pour associer l'état à la classe Bootstrap : code lourd et répétitif | Échange IA n° 3 : utilisation de `match` (PHP 8) avec `default`, testé dans le navigateur |
|14:34 | 2 | Partie 2 terminée : la liste s'affiche depuis la base SQLite | Casse et accents de l'état (« Prêté » / « prêté ») qui donnaient le badge gris par défaut | `mb_strtolower(trim(...))` avant le `match` |
|14:55 | 3 | `formulaire.php` : liste déroulante des équipements « Disponible » via requête préparée (`WHERE etat = :etat`) | Ne savais pas ajouter une condition à la requête PDO de façon sûre | Échange IA n° 6 : `prepare()` + marqueur nommé + `execute()` |
|15:25 | 3 | Fusion du traitement dans `formulaire.php` (GET = affichage, POST = traitement), suppression de `enregistrer_pret-traitement.php`, présélection de l'équipement avec `?equipement=3` | Ne voyais pas comment réafficher le formulaire avec les erreurs ; `selected` ne fonctionnait pas | Échanges IA n° 8 et 9 : test de `REQUEST_METHOD`, valeur de l'option remplacée par l'`id` |
|15:50 | 3 | Validation des champs avec liste d'erreurs dans une alerte, conservation des valeurs saisies, échappement via `e()` (`htmlspecialchars`) | Erreurs non affichées, formulaire vidé, guillemets cassant `value="..."` | Échanges IA n° 10 et 11 : tableau `$erreurs`, `ENT_QUOTES` |
|16:23 | 3 | Partie 3 terminée : transaction (`INSERT` du prêt + `UPDATE` de l'état), redirection vers `liste.php`, tests du formulaire | Que faire si l'`UPDATE` échoue après l'`INSERT` | Échange IA n° 7 : `beginTransaction()` / `commit()` / `rollBack()` dans un `try/catch` |
|16:40 | 4 | `detail.php` : lecture de `$_GET['id']`, requête préparée `SELECT * FROM equipements WHERE id = :id`, affichage de la référence, de la désignation et de l'état | Page vide, puis boucle sur l'historique des prêts qui ne fonctionnait pas (`endforeach`) | Échange IA n° 12 : syntaxe alternative `foreach (...) : ... endforeach;` (deux-points obligatoires) |
|17:05 | 4 | Historique des prêts (`SELECT * FROM prets WHERE equipement_id = :id`) affiché avec `foreach`, ajout de 6 équipements « Disponible » dans la base pour tester | Ne savais pas comment ajouter des équipements sans relancer `init.php` (qui supprime les tables et les prêts) | `INSERT` direct dans le fichier `.sqlite`, sans toucher à `schema.sql` |
|17:30 | 4 | Bouton « Emprunter » affiché seulement si `etat === 'Disponible'`, lien `formulaire.php?equipement=<?= (int) $equipement['id'] ?>` pour la présélection | Le bouton menait encore à `formulaire.html` : aucune présélection | Lien remplacé par `formulaire.php?equipement=<id>` (déjà géré par `$_GET['equipement']`), liens `liste.html` passés en `liste.php` |
|17:50 | 4 | Identifiant invalide ou inexistant : validation avec `filter_var(..., FILTER_VALIDATE_INT)`, message d'erreur et `http_response_code(404)` puis `exit` | Warning `Undefined array key "id"` sans paramètre ; erreur mise dans `$erreurs[]` mais jamais affichée | Test de `$_GET['id'] ?? null`, page d'erreur dédiée avec code 404, testée avec `?id=999`, `?id=abc` et sans `id` |
|18:10 | 4 | Partie 4 terminée : échappement avec `e()` de toutes les valeurs issues de la base dans `detail.php` et `liste.php` | Valeurs affichées sans `e()` dans `detail.php` et pour la référence et la désignation dans `liste.php` | Ajout de `e()` partout où une valeur de la base est affichée |
|18:45 | 5 | Création de `inc/header.php` et `inc/footer.php` : `<head>`, navigation, pied de page et scripts sortis des pages ; `liste.php`, `formulaire.php` et `detail.php` les chargent par `require` | Les trois pages dupliquaient le même bloc HTML (navigation, pied de page) | Copie du bloc commun dans les deux fichiers, remplacé dans chaque page par un `require` |
|19:05 | 5 | Titre de page variable (`$titre`) et lien actif de la navigation selon `$page`, via une petite fonction `lienNav()` dans `header.php` | Le lien « Équipements » restait toujours actif (`active` écrit en dur), et `detail.php` avait un titre figé « VP-001 » | Variables `$titre` et `$page` définies avant le `require`, valeurs par défaut avec `??` ; testé sur les 3 pages |
|19:15 | 5 | Partie 5 terminée : toutes les pages utilisent ces deux fichiers, sans dupliquer de page | Liens `index.html` / `liste.html` encore présents dans l'ancienne navigation | Liens passés en `.php` dans le fichier commun, vérifié dans le navigateur |
| | 6 | | | |
| | 7 | | | |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `php init.php` lancé une première fois et une seconde fois ? Quel rôle joue `PDO::ERRMODE_EXCEPTION` ? Pourquoi le fichier `.sqlite` n'est-il pas versionné ?**

> Réponse : Je ne vois pas de différence lorsque je lance la commande une première et une deuxième fois, car dans `schema.sql`, le script de création de table, la table est supprimée (DROP) et recréée si elle existait déjà. Donc même si on relance `init.php`, le résultat sera toujours le même.


**Partie 2 : quelle différence entre `<?= ... ?>` et `<?php echo ... ?>` ? Pourquoi `(int)` devant `$eq['id']` ?**

> Réponse :`<?= ... ?>`  affiche juste la valeur mais one ne peut pas faire des operations ni des conditions dedans

int est devant `$eq['id']` pour pourvoir envoyer la valeur de l'id en type int

**Partie 3 : que se passe-t-il à l'actualisation (F5) après un enregistrement ? Le résultat serait-il le même sans redirection ?**

> Réponse : Avec la redirection, F5 recharge juste la page et n'enregistre rien de plus. Sans redirection, F5 renverrait le formulaire et l'insertion en base serait refaite à chaque actualisation. 

**Partie 5 : combien de lignes étaient identiques entre vos pages avant la factorisation ? Quelle différence entre `include` et `require` ? Qu'y a-t-il de fragile dans le partage de variables entre fichiers ?**

> Réponse : Environ 45 lignes étaient identiques dans les trois pages (`liste.php`, `formulaire.php`, `detail.php`) : une trentaine pour le `<head>` et la barre de navigation, une dizaine pour le pied de page et les scripts. Elles sont maintenant dans `inc/header.php` et `inc/footer.php`, donc écrites une seule fois.
>
> `include` et `require` chargent tous deux un fichier PHP, mais si le fichier est introuvable, `include` n'émet qu'un avertissement et la page continue, alors que `require` provoque une erreur fatale et arrête le script. On utilise `require` pour ce dont la page ne peut pas se passer (connexion à la base, en-tête).
>
> Le partage de variables est fragile parce que le fichier inclus lit les variables de la page appelante (`$titre`, `$page`) sans qu'elles soient déclarées nulle part : une faute de frappe ou un oubli donne un titre vide ou aucun lien actif, sans vraie erreur. L'ordre compte (il faut définir les variables avant le `require`), et le fichier inclus peut écraser sans le vouloir une variable de la page. Pour limiter cela, `header.php` donne une valeur par défaut avec `??`.

**Partie 6 : une requête préparée suffit-elle à elle seule à protéger l'application ? L'échappement HTML et la requête préparée sont-ils interchangeables ?**

> Réponse :

---

## 3. Tests du formulaire (partie 3)

| Test | Résultat observé | Conforme au cahier des charges ? |
|---|---|---|
| Formulaire vide | Page réaffichée (HTTP 200) avec 3 erreurs : nom obligatoire, e-mail invalide, dates obligatoires ; rien enregistré | Oui |
| E-mail invalide | Erreur « L'e-mail est invalide. » ; rien enregistré | Oui |
| Retour antérieur à la sortie | Erreur « La date de retour doit être postérieure à la date de sortie. » ; rien enregistré | Oui |
| Prêt valide : prêt enregistré, état de l'équipement modifié | Redirection 302 vers `detail.php?id=5` ; prêts 5 → 6, état « Disponible » → « Prêté » | Oui |
| Actualisation (F5) après enregistrement | On est sur `detail.php` (redirection) : rechargement sans renvoi du formulaire, toujours 1 prêt. Renvoyer le même POST donne « L'équipement choisi n'est pas disponible. » | Oui |
| Équipement déjà prêté, valeur du champ modifiée dans les outils de développement | POST avec `equipement=1` (prêté) : erreur « L'équipement choisi n'est pas disponible. » ; aucun prêt ajouté | Oui |

---

## 4. Expériences de sécurité (partie 6)

### Expérience A : injection SQL

- **Requête avec concaténation** : `$sql = "SELECT * FROM equipements WHERE designation LIKE '%" . $q . "%' ORDER BY reference";`
- **Recherche normale** : `q=Cam` → 1 ligne (`CA-007`).
- **Recherche `' OR '1'='1`** :
  - Requête obtenue : `... WHERE designation LIKE '%' OR '1'='1%' ORDER BY reference`
  - Résultat : les 10 équipements.
  - Explication : l'apostrophe ferme la chaîne SQL, la suite est exécutée comme du code. Ici c'est surtout `LIKE '%'` qui accepte tout. Avec `zzz' OR '1'='1' -- ` (0 ligne attendue), on obtient 10 lignes dans l'ordre des `id` : `--` a commenté le `ORDER BY`.
- **Correction appliquée** : `$stmt = $pdo->prepare('... WHERE designation LIKE :q ORDER BY reference'); $stmt->execute(['q' => '%' . $q . '%']);`
- **Résultat après correction** : `q=Cam` donne toujours `CA-007` ; les deux injections donnent 0 ligne (saisie traitée comme texte).

### Expérience B : faille XSS

- **Ligne de code sans échappement** (`detail.php`) : `<span> <?= $historique['emprunteur'] ?></span>`
- **Valeur enregistrée** : `<script>alert('XSS')</script>` comme nom d'emprunteur.
- **Comportement observé dans la page** : le HTML contient la balise brute `<script>alert('XSS')</script>` ; le navigateur l'exécute et ouvre une alerte « XSS » à chaque affichage de la page (vérifié dans le HTML servi, pas dans un navigateur).
- **Explication** : sans échappement, `<` et `>` restent des balises : la donnée devient du code (XSS stocké, touche tous les visiteurs).
- **Correction appliquée et résultat** : `e()` remise ; le HTML devient `&lt;script&gt;alert(&#039;XSS&#039;)&lt;/script&gt;` et le texte s'affiche sans s'exécuter.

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



### Échange n° 4

- **Partie / niveau** : 2
- **Essai seul avant le prompt** : 10 min, j'ai écrit ds conditions if
- **Prompt envoyé** : au lieu d'utiliser des conditions if pour une correspondance y a til un moyen avec bonne pratique comme alternative, donne un exemple de code
- **Réponse retenue** :
Oui : l'expression match (PHP 8.0+) et le tableau associatif (dictionnaire) sont les deux meilleures alternatives aux if / elseif pour faire une correspondance
$feu = 'rouge';

$action = match ($feu) {
    'vert'   => 'Avancer',
    'orange' => 'Ralentir',
    'rouge'  => 'S\'arrêter',
    default  => 'Inconnu',
};
- **Réponse rejetée ou modifiée** : L'enum est rejetté car notre projet n'est pas encore assez structuré
- **Vérification effectuée** : relecture de code et test navigateur
- **Apprentissage** : le match faclite la correspondance et la lisibilite 


### Échange n° 5

- **Partie / niveau** : 2
- **Essai seul avant le prompt** : 15 min, j'ai vérifié que la requête SQL et la boucle `foreach` fonctionnaient bien (l'état s'affichait), puis j'ai changé l'ordre des cas dans le `match` sans résultat
- **Prompt envoyé** : Dans ma liste, l'état de chaque équipement s'affiche correctement (« Prêté », « Disponible »...), mais la couleur du badge est toujours celle du `default` (gris). J'utilise un `match` sur la valeur de `etat`. Pourquoi le `match` ne trouve-t-il aucune correspondance alors que le texte affiché est le bon ? Explique la cause sans réécrire tout le code
- **Réponse retenue** :
`match` utilise une comparaison stricte (`===`) : `'Prêté'` est différent de `'prêté'` (majuscule), et un espace en trop dans la valeur stockée suffit aussi à tomber dans `default`. Le texte s'affiche bien car l'affichage n'a pas besoin de correspondre à un cas précis, contrairement au `match`. Solution : normaliser la valeur avant la comparaison avec `mb_strtolower(trim($etat))` (`mb_` et non `strtolower`, sinon les caractères accentués comme « ê » ne sont pas gérés correctement en UTF-8), puis écrire les cas du `match` en minuscules : `'disponible'`, `'en panne'`, `'prêté'`.
- **Réponse rejetée ou modifiée** : `strtolower` rejeté au profit de `mb_strtolower` à cause de l'accent de « Prêté ». J'ai gardé `default` pour les états inconnus.
- **Vérification effectuée** : test dans le navigateur (Disponible en vert, En panne en jaune, Prêté en rouge) et relecture du code
- **Apprentissage** : `match` compare de façon stricte, donc l'affichage correct d'une valeur ne prouve pas qu'elle correspond au cas attendu ; il faut normaliser (casse, espaces) avec `mb_strtolower(trim(...))` avant de comparer


### Échange n° 6

- **Partie / niveau** : 3
- **Essai seul avant le prompt** : 10 min, je savais faire un `SELECT` simple avec `query()` mais pas comment y ajouter une condition (`WHERE etat = ...`) de façon sûre pour remplir la liste des équipements disponibles du formulaire
- **Prompt envoyé** : Comment effectuer une requête PDO avec une condition (WHERE) ? Je veux récupérer uniquement les équipements dont l'état est « Disponible ». Explique la syntaxe et donne un exemple court
- **Réponse retenue** :
Il faut utiliser une requête préparée avec un marqueur nommé (`:etat`) à la place de la valeur, puis fournir la valeur à `execute()` :
```php
$stmt = $pdo->prepare('SELECT * FROM equipements WHERE etat = :etat ORDER BY reference');
$stmt->execute(['etat' => 'Disponible']);
$equipement_dispo = $stmt->fetchAll();
```
`prepare()` envoie le modèle de la requête, `execute()` lui associe les valeurs, et `fetchAll()` retourne toutes les lignes. La valeur n'est jamais concaténée dans le SQL, ce qui protège contre l'injection SQL. Avec un `?` à la place de `:etat`, on passe un tableau simple (`execute(['Disponible'])`).
- **Réponse rejetée ou modifiée** : la concaténation (`"... WHERE etat = '$etat'"`) a été écartée car vulnérable à l'injection SQL ; j'ai gardé les marqueurs nommés, plus lisibles que `?`
- **Vérification effectuée** : relecture du code et test dans le navigateur (le select du formulaire n'affiche que les équipements « Disponible »)
- **Apprentissage** : une condition dans PDO se fait avec `prepare()` + marqueur (`:etat`) + `execute([...])`, jamais en collant la variable dans la chaîne SQL

### Échange n° 7

- **Partie / niveau** : 3
- **Essai seul avant le prompt** : 10 min, `INSERT` puis `UPDATE` écrits à la suite, sans savoir quoi faire si le second échoue
- **Prompt envoyé** : Comment se déroule une insertion avec transaction en PDO (`INSERT` du prêt puis `UPDATE` de l'équipement) ? Explique brièvement
- **Réponse retenue** : `beginTransaction()`, puis `INSERT` et `UPDATE`, puis `commit()` pour valider les deux ; en cas d'erreur, `rollBack()` annule tout (dans un `try/catch`)
- **Réponse rejetée ou modifiée** : `try/catch` + `rollBack()` ajoutés autour de la transaction
- **Vérification effectuée** : relecture du code et test d'un prêt dans le navigateur
- **Apprentissage** : une transaction enregistre le prêt et le changement d'état ensemble ou pas du tout

### Échange n° 8

- **Partie / niveau** : 3
- **Essai seul avant le prompt** : 15 min, mon formulaire pointe vers un fichier de traitement séparé, je ne voyais pas comment réafficher le formulaire avec les erreurs
- **Prompt envoyé** : Comment faire pour que la même page PHP affiche le formulaire (GET) et traite l'envoi (POST) ? Donne la structure en quelques lignes
- **Réponse retenue** : mettre le traitement en haut de `formulaire.php`, dans `if ($_SERVER['REQUEST_METHOD'] === 'POST') { ... }`, puis le HTML en dessous ; le `<form>` poste vers lui-même (`action=""`) ; en cas de succès `header('Location: liste.php'); exit;`
- **Réponse rejetée ou modifiée** : j'ai fusionné `enregistrer_pret-traitement.php` dans `formulaire.php` (fichier supprimé) au lieu de garder deux fichiers
- **Vérification effectuée** : ouverture de la page (formulaire affiché en GET) puis envoi (traitement en POST)
- **Apprentissage** : la méthode HTTP (`$_SERVER['REQUEST_METHOD']`) permet de distinguer l'affichage du traitement dans un même fichier

### Échange n° 9

- **Partie / niveau** : 3
- **Essai seul avant le prompt** : 10 min, je lisais `$_GET` mais je ne savais pas comment marquer l'option choisie dans le `<select>`
- **Prompt envoyé** : Avec `formulaire.php?equipement=3`, comment présélectionner l'équipement 3 dans la liste déroulante ?
- **Réponse retenue** : lire `$_GET['equipement']` (converti en entier) et, dans la boucle des `<option>`, ajouter l'attribut `selected` quand l'identifiant correspond : `<?= $eq['id'] === $presel ? 'selected' : '' ?>`
- **Réponse rejetée ou modifiée** : mon `<option>` utilisait la référence comme valeur ; je l'ai remplacée par l'`id` pour comparer avec `?equipement=3`
- **Vérification effectuée** : test avec `?equipement=3` puis sans paramètre
- **Apprentissage** : `selected` se génère en comparant la valeur de l'URL à chaque option

### Échange n° 10

- **Partie / niveau** : 3
- **Essai seul avant le prompt** : 15 min, j'ai validé les champs mais les erreurs ne s'affichaient pas et le formulaire se vidait
- **Prompt envoyé** : Comment afficher toutes les erreurs de validation dans une alerte et garder les valeurs saisies dans le formulaire ?
- **Réponse retenue** : remplir un tableau `$erreurs`, l'afficher dans un `<div class="alert alert-danger">` avec un `foreach` si non vide, et remettre chaque valeur dans `value="..."` (`$emprunteur`, `$email`, dates) ; pour le `<select>`, réutiliser `selected`
- **Réponse rejetée ou modifiée** : seulement la première erreur était proposée, j'ai gardé la liste complète ; l'insertion ne s'exécute que si `$erreurs` est vide
- **Vérification effectuée** : envoi d'un formulaire vide (toutes les erreurs listées) puis partiellement rempli (valeurs conservées)
- **Apprentissage** : l'insertion ne se fait que si `$erreurs` est vide, sinon on réaffiche le formulaire

### Échange n° 11

- **Partie / niveau** : 3
- **Essai seul avant le prompt** : 5 min, je savais qu'il fallait protéger l'affichage mais pas avec quelle fonction
- **Prompt envoyé** : Comment échapper correctement une valeur saisie avant de l'afficher dans le HTML en PHP ? Donne une fonction courte réutilisable
- **Réponse retenue** : `htmlspecialchars($valeur, ENT_QUOTES, 'UTF-8')`, encapsulée dans la fonction `e()` de `inc/db.php`, utilisée dans `value="<?= e($email) ?>"` et dans les messages d'erreur
- **Réponse rejetée ou modifiée** : sans `ENT_QUOTES`, un guillemet dans `value="..."` casserait l'attribut, donc je l'ai ajouté
- **Vérification effectuée** : saisie de `<script>alert(1)</script>` comme nom, affiché en texte sans s'exécuter
- **Apprentissage** : toute valeur venant de l'utilisateur est échappée à l'affichage (protection XSS)



### Échange n° 12

- **Partie / niveau** : 4
- **Essai seul avant le prompt** : 10 min, j'ai écrit la boucle `foreach` de l'historique des prêts avec `endforeach` mais PHP affichait une erreur de syntaxe
- **Prompt envoyé** : Pourquoi `endforeach` ne fonctionne pas dans ma boucle `<?php foreach($historique_prets as $historique) ?> ... <?php endforeach ?>` ?
- **Réponse retenue** : avec la syntaxe alternative, il faut mettre `:` après le `foreach (...)`, et terminer par `endforeach;` : `<?php foreach ($historique_prets as $historique) : ?> ... <?php endforeach; ?>`. L'autre syntaxe utilise les accolades `{ ... }`
- **Réponse rejetée ou modifiée** : j'ai gardé la syntaxe avec `:` et `endforeach;` car elle est plus lisible quand on mélange PHP et HTML
- **Vérification effectuée** : rechargement de `detail.php?id=1` dans le navigateur, l'historique s'affiche
- **Apprentissage** : `foreach (...) :` se ferme avec `endforeach;` et `foreach (...) {` avec `}` ; on ne peut pas mélanger les deux

### Échange n° 13

- **Partie / niveau** : 6
- **Essai seul avant le prompt** : *(à compléter)*
- **Prompt envoyé** : Ajoute une recherche GET `?q=` sur la désignation dans `liste.php`, d'abord par concaténation, teste `' OR '1'='1`, puis corrige avec une requête préparée.
- **Réponse retenue** : `prepare('... LIKE :q ...')` avec `execute(['q' => '%' . $q . '%'])` ; les `%` sont dans la valeur liée
- **Réponse rejetée ou modifiée** : `' OR '1'='1` affiche tout surtout à cause de `LIKE '%'` ; j'ai ajouté le test `zzz' OR '1'='1' -- ` qui prouve mieux l'injection
- **Vérification effectuée** : `curl` sur `q=Cam`, `q=' OR '1'='1`, `q=zzz`, avant et après correction
- **Apprentissage** : une requête préparée sépare le SQL de la donnée

### Échange n° 14

- **Partie / niveau** : 6
- **Essai seul avant le prompt** : *(à compléter)*
- **Prompt envoyé** : Retire l'échappement du nom de l'emprunteur dans `detail.php`, enregistre un prêt `<script>alert('XSS')</script>`, explique le résultat, puis remets l'échappement.
- **Réponse retenue** : retrait de `e()` sur une seule ligne, puis comparaison du HTML servi avant et après
- **Réponse rejetée ou modifiée** : base sauvegardée avant le test et restaurée après, pour garder les données de départ
- **Vérification effectuée** : HTML lu avec `curl` ; la boîte `alert` est à constater dans un navigateur
- **Apprentissage** : même avec une insertion sécurisée, l'affichage doit être échappé

### Échange n° 15

- **Partie / niveau** : 3
- **Essai seul avant le prompt** : *(à compléter)*
- **Prompt envoyé** : Exécute les tests du formulaire (vide, e-mail invalide, dates inversées, prêt valide, F5, équipement déjà prêté) et note les résultats.
- **Réponse retenue** : tests par `curl` sur `formulaire.php`, en comptant les prêts et l'état de l'équipement en base
- **Réponse rejetée ou modifiée** : aucune
- **Vérification effectuée** : base restaurée après les tests
- **Apprentissage** : le serveur doit revalider l'état de l'équipement, car le champ du formulaire est modifiable

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur PHP ou SQL copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| `PHP Parse error: syntax error, unexpected token "endforeach"` (`seance-02/detail.php`, ligne de l'`endforeach` de l'historique) | `foreach` écrit sans `:` (`<?php foreach(...) ?>`) alors que je fermais avec `endforeach` (syntaxe alternative) | `<?php foreach ($historique_prets as $historique) : ?>` et `<?php endforeach; ?>` | Choisir une syntaxe et la garder : `:` avec `endforeach;`, ou `{ }` |
| `Warning: Undefined array key "id"` (`seance-02/detail.php`, ligne 5 : `$id = $_GET['id'];`) | Ouverture de `detail.php` sans `?id=` dans l'URL | `$_GET['id'] ?? null` avec `filter_var(..., FILTER_VALIDATE_INT)` | Ne jamais lire `$_GET` ou `$_POST` sans vérifier que la clé existe |
| Pas de message PHP : l'équipement inexistant donnait une page vide (`?id=999`), code HTTP 200 | Le cas `!$equipement` remplissait `$erreurs[]`, qui n'était jamais affichée, et le reste de la page s'exécutait | `http_response_code(404)`, message d'erreur affiché, puis `exit` | Arrêter le script (`exit`) dès qu'une erreur empêche d'afficher la page |
| Pas de message d'erreur : le formulaire s'ouvrait sans équipement présélectionné | Le bouton « Emprunter » pointait vers `formulaire.html` sans paramètre `equipement` | `href="formulaire.php?equipement=<?= (int) $equipement['id'] ?>"` | Vérifier l'URL effective du lien dans le navigateur après chaque modification |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) :
- **Démarche suivie** :
- **Résultat** (captures dans `journal/seance-02/captures/`) :
- **Limites constatées** :

---

## 8. Auto-évaluation finale (Sans IA, de mémoire)

**1. Différence entre GET et POST, avec un usage de chacun dans l'application**

> GET affiche les valeurs dans l'URL, donc il n'est pas sécurisé pour envoyer des données. Exemple : la recherche `liste.php?q=...`. POST n'affiche pas les valeurs dans l'URL. Exemple : le formulaire de prêt.

**2. Pourquoi une requête préparée plutôt qu'une concaténation ?**

> Une requête préparée n'interprète pas la valeur comme du code. Cela évite l'injection SQL.

**3. Rôle de `htmlspecialchars`, et faille évitée**

> Elle échappe les caractères spéciaux (`<`, `>`, guillemets) pour qu'ils ne soient pas confondus avec du code. Elle évite la faille XSS.

**4. Pourquoi rediriger après un POST réussi ?**

> Pour que la valeur ne soit pas réinsérée quand on recharge la page (F5).

**5. Différence entre `include` et `require`**

> `include` intègre le code dans la page. Si le fichier manque, il affiche un avertissement et continue. `require` importe le fichier nécessaire. Si le fichier manque, il s'arrête avec une erreur.

**6. Deux défauts de l'organisation actuelle du code (une page, un fichier)**

> 1. Le code est peu lisible : PHP, HTML et SQL sont mélangés.
> 2. Du code est répété d'une page à l'autre.

---

## 9. Bilan

- **Une notion maintenant claire** : difference entre include et require
- **Une notion encore floue** : faille xss
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : 
- **Part du travail assistée par l'IA** (estimation en %) : 60
- **Trois répétitions ou défauts repérés dans mon code actuel** (pour la séance 3) :
  1. Le traitement est refait dans chaque page : connexion à la base, requêtes SQL et validation sont écrites au début de `liste.php`, `detail.php` et `formulaire.php`, mélangées avec le HTML.
  2. Le badge d'état est géré deux fois : `badgeEtatClass()` dans `liste.php`, mais `text-bg-success` écrit en dur dans `detail.php` (un équipement prêté s'affiche en vert).
  3. La page d'erreur 404 est un HTML complet recopié dans `detail.php`, au lieu de réutiliser `header.php` et `footer.php`.
- **Question à poser en début de séance 3** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | x | ☐ |
| Connexion et requêtes avec PDO | ☐ | ☐ | x | ☐ |
| Requêtes préparées | ☐ | ☐ | x | ☐ |
| Traitement d'un formulaire POST | ☐ | ☐ | x | ☐ |
| Échappement et failles XSS | ☐ | x | ☐ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [x] `php init.php` recrée la base sans erreur
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-02/` du dépôt public
- [x] Captures dans `journal/seance-02/captures/`
- [x] Sources placées dans `seance-02/`, fichier `.sqlite` non versionné, commits poussés
- [x] Tag `seance-02` créé et poussé
