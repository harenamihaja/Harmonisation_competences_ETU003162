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
| | 3 | Migration des pages de la séance 2 : `src/helpers.php` (`e()`, `classe_etat()`, `url()`, `vue()`, `rediriger()`, `erreur()`, `chemin_courant()`) ; `src/actions.php` (six actions, requêtes préparées et validations conservées) ; `templates/layout.php` (en-tête, navigation avec lien actif selon le chemin, pied de page, `$contenu`) ; gabarits `accueil`, `liste`, `detail`, `formulaire`, `erreur` ; formulaire en GET puis POST sur `/prets/nouveau` avec redirection vers `/equipements/{id}` ; retour d'un prêt par un bouton POST `/prets/{id}/retour` ; suppression de `inc/` et des anciens gabarits ; `css/` et `js/` déplacés dans `public/` ; `init.php` basé sur `src/config.php` et `src/db.php` | Les anciens gabarits contenaient encore la connexion, `$_GET`, `$_POST` et le HTML complet de la page 404 ; le PHP de Windows n'a pas le pilote SQLite | Logique déplacée dans les actions, données passées aux gabarits par `vue()` (`extract`, `ob_start`, `ob_get_clean`) ; tests avec `curl` sur le PHP de WSL : 200, 404 (fiche inconnue, `/equipements/abc`), 405 (`POST /equipements`), 303 après enregistrement et après retour |
| | 4 | | | |
| | 5 | | | |
| | 6 | | | |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `/equipements` et `/equipements/` avant et après `rtrim` ? Pourquoi `public/` est-il passé en racine du serveur plutôt que `seance-03/` ?**

> Réponse : avant `rtrim`, `/equipements/` est un autre chemin que `/equipements`, donc il ne correspond à aucune route (404). Après `rtrim`, le `/` final est enlevé et les deux adresses mènent à la même page (sauf `/`, qui reste `/`). `public/` est la racine pour que seul `index.php` soit accessible depuis le navigateur : `src/`, `templates/` et `data/` (la base) restent hors de portée.



**Partie 2 : que signifie l'opérateur `...` dans `$action(...)` ? Pourquoi distinguer 404 et 405 ? Quel est l'intérêt de convertir les paramètres en entiers à cet endroit ?**

> Réponse : `...` transforme un tableau en arguments séparés (`$action(...[3])` = `$action(3)`). 404 = l'adresse n'existe pas ; 405 = elle existe, mais pas avec cette méthode. Convertir en entier dans le routeur évite de le refaire dans chaque action : les captures sont des chaînes, et l'action reçoit un `int` fiable.

**Partie 3 : combien de fichiers PHP sont accessibles directement depuis le navigateur ? Que contenait chaque ancienne page que vous avez désormais écrit une seule fois ?**

> Réponse : un seul fichier PHP est accessible directement : `public/index.php`. Les fichiers de `public/` (`css/style.css`, `js/theme.js`) sont servis tels quels mais ne sont pas du PHP. Ce que contenait chaque ancienne page et qui est maintenant écrit une seule fois :
> - la connexion à la base (`require inc/db.php` + `connecter()`) : désormais dans `src/db.php`, appelée par les actions ;
> - le `<head>`, la navigation et le pied de page : `templates/layout.php` (avant : `inc/header.php` et `inc/footer.php`, plus un HTML complet recopié pour la 404) ;
> - la page d'erreur 404 : `templates/erreur.php`, via `erreur()` ;
> - le badge d'état : `classe_etat()` (avant : `badgeEtatClass()` dans `liste.php` et une classe en dur dans `detail.php`) ;
> - l'échappement `htmlspecialchars` : `e()` dans `helpers.php` ;
> - le choix de la page : la table de routes remplace un fichier par page.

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


### Échange n° 7

- **Partie / niveau** : 3 / 2
- **Essai seul avant le prompt (durée, résultat)** : à renseigner
- **Prompt envoyé** : fonctions de `src/helpers.php` : `url()`, `classe_etat()`, `vue()`, `rediriger()`, `erreur()`.
- **Réponse retenue (résumé)** : `url()` construit l'adresse interne avec `http_build_query` pour les paramètres ; `classe_etat()` reprend le `match` de `badgeEtatClass()` ; `vue()` fait `extract($donnees)`, `ob_start()`, `require` du gabarit, `ob_get_clean()` dans `$contenu`, puis `require` de `layout.php` ; `rediriger()` envoie `Location` puis `exit` ; `erreur()` envoie le code HTTP et affiche `erreur.php` dans la mise en page.
- **Réponse rejetée ou modifiée, avec la raison** : aucune.
- **Vérification effectuée (documentation, test, relecture du code)** : `php -l`, relecture du code, test d'une page affichée dans la mise en page.
- **Apprentissage (une phrase, avec vos mots)** : `vue()` capture l'affichage du gabarit dans une variable avant de l'insérer dans `layout.php`, ce qui évite de répéter l'en-tête et le pied de page.

### Échange n° 8

- **Partie / niveau** : 3 / 2
- **Essai seul avant le prompt (durée, résultat)** : à renseigner
- **Prompt envoyé** : déplacer la logique des anciennes pages (`liste.php`, `detail.php`, `formulaire.php`) dans `src/actions.php`, et ajouter le retour d'un prêt en POST.
- **Réponse retenue (résumé)** : une action par route avec les requêtes préparées de la séance 2 ; `action_detail` renvoie `erreur(404, ...)` si la fiche n'existe pas ; `action_enregistrer` garde les validations et la transaction (`INSERT` du prêt + `UPDATE` de l'état), ré-affiche le formulaire avec les valeurs saisies en cas d'erreur, et redirige vers `/equipements/{id}` si tout va bien ; `action_retour` met à jour `date_retour_effective`, remet l'équipement à « Disponible » et redirige.
- **Réponse rejetée ou modifiée, avec la raison** : les codes 422 et 409, le message « Aucun prêt enregistré » et le tri de l'historique ont été retirés (absents du cahier des charges). La ligne « Salle B12 · acheté en 2023 » a été remise.
- **Vérification effectuée (documentation, test, relecture du code)** : tests `curl` : 404 sur `/equipements/999` et `/prets/999/retour`, 200 avec formulaire ré-affiché si invalide, 303 vers `/equipements/3` après enregistrement et après retour.
- **Apprentissage (une phrase, avec vos mots)** : une erreur de validation ré-affiche le formulaire ; seule la redirection après un POST réussi évite de renvoyer le formulaire à l'actualisation.

### Échange n° 9

- **Partie / niveau** : 3 / 2
- **Essai seul avant le prompt (durée, résultat)** : à renseigner
- **Prompt envoyé** : transformer les anciennes pages en gabarits et créer `layout.php`, sans accès à la base ni à `$_GET` ou `$_POST`.
- **Réponse retenue (résumé)** : `layout.php` affiche `$contenu`, calcule le lien actif avec `chemin_courant()` (`str_starts_with` pour `/equipements`) et charge `css/style.css` et `js/theme.js` via `url()` ; gabarits `liste`, `detail`, `formulaire`, `accueil`, `erreur` qui utilisent `e()`, `url()` et `classe_etat()` ; bouton POST « Marquer comme retourné » pour chaque prêt non retourné.
- **Réponse rejetée ou modifiée, avec la raison** : aucune.
- **Vérification effectuée (documentation, test, relecture du code)** : recherche de `.php` dans `templates/` (aucun lien), recherche de `connecter`, `$_GET`, `$_POST` dans `templates/` (aucun), pages vérifiées avec `curl`.
- **Apprentissage (une phrase, avec vos mots)** : un gabarit ne fait qu'afficher les données reçues ; c'est l'action qui lit la requête et interroge la base.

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
