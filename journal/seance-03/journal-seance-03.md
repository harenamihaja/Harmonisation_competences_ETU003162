# Journal de la séance 3 : point d'entrée unique et routage

| | |
|---|---|
| **Numéro ETU** | ETU003162 |
| **Nom et prénom** |RALIJAONA Harena Mihajasoa Tiana  |
| **Date** |30/12/2026  |
| **Durée réelle** | |
| **Dépôt public** |  |
| **Chemin de ce journal** | `journal/seance-03/journal-seance-03.md` |
| **Dernier commit** | |
| **Système et version de PHP** |  |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lire une requête HTTP (méthode, chemin) | ☐ | ☐ | x | ☐ |
| Écrire une expression régulière simple | ☐ | ☐ | x| ☐ |
| Organiser du code en plusieurs fichiers | ☐ | ☐ | x | ☐ |
| Utiliser les fonctions de mise en tampon (`ob_start`) | x | ☐ | ☐ | ☐ |
| Notions de sécurité d'un serveur web | x | ☐ | ☐ | ☐ |

Notez aussi, en trois lignes, les trois défauts de la séance 2 que vous avez repérés à la fin du TP précédent.
1. Le traitement est refait dans chaque page : connexion à la base, requêtes SQL et validation sont écrites au début de `liste.php`, `detail.php` et `formulaire.php`, mélangées avec le HTML.
  2. Le badge d'état est géré deux fois : `badgeEtatClass()` dans `liste.php`, mais `text-bg-success` écrit en dur dans `detail.php` (un équipement prêté s'affiche en vert).
  3. La page d'erreur 404 est un HTML complet recopié dans `detail.php`, au lieu de réutiliser `header.php` et `footer.php`.

**Comparaison avec l'état actuel du code :**

1. Traitement refait dans chaque page : la structure du projet a été refaite (`public/`, `src/`, `templates/`) pour pouvoir réutiliser le code.
2. Badge d'état géré deux fois : toujours présent (`badgeEtatClass()` dans `liste.php`, `text-bg-success` en dur dans `detail.php`). Après la restructuration, une fonction par fonctionnalité pourra être réutilisée partout.
3. Page 404 recopiée : toujours présente dans `detail.php`. `templates/erreur.php`  servira de page d'erreur unique.

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
|11:00 | 1 | `public/index.php` d'observation de la requête (`php -S localhost:8000 -t public`) ; `chemin_courant()` dans `src/helpers.php` (`parse_url` + `rtrim`) ; constantes `RACINE`, `DB_FILE`, `NOM_APPLICATION` dans `src/config.php` ; connexion PDO déplacée dans `src/db.php`, ouverte une seule fois ; `e()` déplacée dans `helpers.php` | Les constantes et `e()` étaient mélangées avec la connexion dans `db.php` ; `connecter()` ouvrait une nouvelle connexion à chaque appel | Constantes dans `config.php` ; variable `static $pdo` dans `connecter()` ; test : deux appels renvoient le même objet (`===` vrai) |
| 15:00| 2 | `repartir()` dans `src/router.php` : parcours de la table de routes de `src/routes.php`, `preg_match` sur chaque motif, comparaison de la méthode, appel de l'action avec `$action(...)` ; captures converties en entiers avec `intval` ; 404 si aucun chemin ne correspond, 405 si le chemin existe mais pas pour cette méthode | Motifs `(d+)` sans antislash dans `routes.php` : `/equipements/5` aurait toujours donné 404. La fonction `erreur()` n'existe pas encore | Motifs corrigés en `(\d+)` ; drapeau `$chemin_connu` pour distinguer 405 de 404 ; `erreur(int $code, string $message)` à définir |
| | 3 | | | |
| | 4 | | | |
| | 5 | | | |
| | 6 | | | |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `/equipements` et `/equipements/` avant et après `rtrim` ? Pourquoi `public/` est-il passé en racine du serveur plutôt que `seance-03/` ?**

> Réponse : avant `rtrim`, `/equipements/` est un autre chemin que `/equipements`, donc il ne correspond à aucune route (404). Après `rtrim`, le `/` final est enlevé et les deux adresses mènent à la même page (sauf `/`, qui reste `/`). `public/` est la racine pour que seul `index.php` soit accessible depuis le navigateur : `src/`, `templates/` et `data/` (la base) restent hors de portée.



**Partie 2 : que signifie l'opérateur `...` dans `$action(...)` ? Pourquoi distinguer 404 et 405 ? Quel est l'intérêt de convertir les paramètres en entiers à cet endroit ?**

> Réponse : `...` transforme un tableau en arguments séparés (`$action(...[3])` = `$action(3)`). 404 = l'adresse n'existe pas ; 405 = elle existe, mais pas avec cette méthode. Convertir en entier dans le routeur évite de le refaire dans chaque action : les captures sont des chaînes, et l'action reçoit un `int` fiable.

**Partie 3 : combien de fichiers PHP sont accessibles directement depuis le navigateur ? Que contenait chaque ancienne page que vous avez désormais écrit une seule fois ?**

> Réponse :

**Partie 5 : quelle règle d'architecture déduisez-vous pour les fichiers de configuration, les mots de passe et les bases de données ?**

> Réponse :

---

## 3. Tests du routeur (partie 4)

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| `GET /` | | |
| `GET /equipements/` | | |
| `GET /equipements/3?q=x` | | |
| `GET /equipements/999` | | |
| `GET /equipements/abc` | | |
| `POST /equipements` | | |
| `GET /prets/3/retour` | | |
| `POST /prets/3/retour` (prêt déjà rendu) | | |
| `GET /index.php` | | |

---

## 4. Expérience de la partie 5 : exposer la base

- **Adresse testée et code obtenu pour `/pret.sqlite` avec la base dans `public/`** :
- **Codes obtenus pour `/src/db.php`, `/templates/layout.php`, `/data/pret.sqlite` avec la base remise dans `data/`** :
- **Explication du risque** :
- **Règle d'architecture retenue** :

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : 1 / 1
- **Essai seul avant le prompt (durée, résultat)** :
- **Prompt envoyé** :$chemin = ___($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
    return $chemin === '/' ? '/' : ___($chemin, '/');

Aide moi à comprendre cela
- **Réponse retenue (résumé)** :
Il sert à normaliser les URL dans un système de routage PHP. Ainsi,  comparer le chemin retourné avec les routes sans se soucier des paramètres GET ni du slash final.
parse_url() : récupérer le chemin de l'URL
rtrim() supprime les caractères indiqués à la fin d'une chaîne de caractères.
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** : relecture du code
- **Apprentissage (une phrase, avec vos mots)** :
parse_url() et rtrim() permet donc de normaliser les url pour la redirection et routage

### Échange n° 2

- **Partie / niveau** : 1 / 1
- **Essai seul avant le prompt (durée, résultat)** :
- **Prompt envoyé** : comment faire en sorte pour que la fonction de connexion ouvre la connexion une seule fois par requete, quel que soit le nombre d'appels à `connecter()` avec sqlite
- **Réponse retenue (résumé)** :
Tu peux utiliser une variable statique dans ta fonction connecter().
L'idée est de conserver la connexion SQLite après le premier appel, puis de retourner cette même connexion lors des appels suivants.
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** : relecture de code 
- **Apprentissage (une phrase, avec vos mots)** :
la connexion ne s'ouvre pas à chaque nouvel appel
*(Dupliquez le bloc autant de fois que nécessaire.)*

### Échange n° 3

- **Partie / niveau** : 2 / 1
- **Essai seul avant le prompt (durée, résultat)** :
- **Prompt envoyé** : Aucun chemin ne correspond : 404. 405 si le chemin existe mais pas pour cette méthode. (complétion des blancs de `repartir()` dans `router.php`)
- **Réponse retenue (résumé)** : `preg_match` pour tester chaque motif, `intval` pour convertir les captures, un drapeau `$chemin_connu` pour renvoyer 405 plutôt que 404, et ajout de commentaires expliquant chaque étape.
- **Réponse rejetée ou modifiée, avec la raison** : Aucune. L'IA a aussi corrigé `(d+)` en `(\d+)` dans `routes.php`.
- **Vérification effectuée (documentation, test, relecture du code)** : relecture du code
- **Apprentissage (une phrase, avec vos mots)** : Un 405 veut dire que l'adresse existe mais pas avec cette méthode ; un 404 veut dire que l'adresse n'existe pas du tout.

### Échange n° 4

- **Partie / niveau** : 1
- **Essai seul avant le prompt (durée, résultat)** :
- **Prompt envoyé** : Comment compléter l'expression régulière d'une route PHP pour capturer uniquement un identifiant numérique dans l'URL `/equipements/3`, sans accepter `/equipements/abc` ?
- **Réponse retenue (résumé)** : Utiliser `(\d+)` pour capturer un ou plusieurs chiffres, avec `^` et `$` pour délimiter le chemin.
- **Réponse rejetée ou modifiée, avec la raison** : Aucune.
- **Vérification effectuée (documentation, test, relecture du code)** : Relecture du code.
- **Apprentissage (une phrase, avec vos mots)** : J'ai appris à utiliser une expression régulière pour capturer uniquement un identifiant numérique dans une URL et rejeter les chemins invalides.
---

### Échange n° 5

- **Partie / niveau** : 2 / 1
- **Essai seul avant le prompt (durée, résultat)** :
- **Prompt envoyé** : (suite de l'échange n° 4) l'IA a relevé en lisant `routes.php` que les motifs `(d+)` n'avaient pas d'antislash.
- **Réponse retenue (résumé)** : Sans antislash, `d+` cherche la lettre « d » répétée, pas des chiffres. Il faut écrire `(\d+)` dans `/equipements/(\d+)` et `/prets/(\d+)/retour`.
- **Réponse rejetée ou modifiée, avec la raison** : Aucune.
- **Vérification effectuée (documentation, test, relecture du code)** : relecture du code ; test à faire avec `GET /equipements/3` et `GET /equipements/abc` (partie 4).
- **Apprentissage (une phrase, avec vos mots)** : Un oubli d'antislash dans un motif donne un 404 sans message d'erreur PHP, il faut donc tester une route avec un identifiant.

### Échange n° 6

- **Partie / niveau** : 2 / 1
- **Essai seul avant le prompt (durée, résultat)** :
- **Prompt envoyé** : peux-tu ajouter des échanges logiques et ajoute aussi le journal des étapes
- **Réponse retenue (résumé)** : Commentaires numérotés dans `repartir()` qui suivent l'ordre logique : test du motif, chemin connu, comparaison de la méthode, appel de l'action, puis 405 ou 404. Ligne de la partie 2 remplie dans le journal des étapes.
- **Réponse rejetée ou modifiée, avec la raison** : 
- **Vérification effectuée (documentation, test, relecture du code)** : relecture du code
- **Apprentissage (une phrase, avec vos mots)** : Dans `repartir()`, `continue` sert à passer à la route suivante, et `return` à arrêter dès qu'une action a été appelée.


### Échange n° 3



## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| | | | |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) :
- **Démarche suivie** :
- **Résultat** (captures dans `journal/seance-03/captures/`) :
- **Limites constatées** :

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Définissez le point d'entrée unique et indiquez le problème de la séance 2 qu'il résout**

> 

**2. Pourquoi `public/` est-il le seul dossier exposé par le serveur ?**

> 

**3. Que contient `$_SERVER['REQUEST_URI']` et comment isole-t-on le chemin ?**

> 

**4. Quelle différence entre une erreur 404 et une erreur 405 ?**

> 

**5. Quel est le rôle de `ob_start()` et `ob_get_clean()` dans la fonction `vue()` ?**

> 

**6. Deux défauts de l'organisation actuelle (fonctions globales, SQL dans les actions...)**

> 

---

## 9. Bilan

- **Une notion maintenant claire** :
- **Une notion encore floue** :
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) :
- **Trois limites de mon code actuel (pour la séance 4)** :
  1.
  2.
  3.
- **Question à poser en début de séance 4** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lire une requête HTTP (méthode, chemin) | ☐ | ☐ | ☐ | ☐ |
| Écrire une expression régulière simple | ☐ | ☐ | ☐ | ☐ |
| Organiser du code en plusieurs fichiers | ☐ | ☐ | ☐ | ☐ |
| Utiliser les fonctions de mise en tampon (`ob_start`) | ☐ | ☐ | ☐ | ☐ |
| Notions de sécurité d'un serveur web | ☐ | ☐ | ☐ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [ ] `php init.php` recrée la base et `php -S localhost:8000 -t public` démarre l'application
- [ ] Aucun fichier PHP hors de `public/index.php` n'est accessible directement
- [ ] Numéro ETU renseigné en tête de journal
- [ ] Journal placé dans `journal/seance-03/` du dépôt public
- [ ] Captures dans `journal/seance-03/captures/`
- [ ] Sources placées dans `seance-03/`, commits poussés
- [ ] Tag `seance-03` créé et poussé
