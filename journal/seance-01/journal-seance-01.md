# Journal de la séance 1 : HTML, CSS et Bootstrap

| | |
|---|---|
| **Numéro ETU** | ETU003162 |
| **Nom et prénom** | RALIJAONA Harena Mihajasoa Tiana |
| **Date** |22/12/2026 |
| **Durée réelle** | 5h|
| **Dépôt public** |https://github.com/harenamihaja/Harmonisation_competences_ETU003162.git |
| **Chemin de ce journal** | `journal/seance-01/journal-seance-01.md` |
| **Dernier commit** | Fix : page détail responsive (flex-wrap) et captures|

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | ☐ | ☑ | ☐ |
| Formulaire HTML | ☐ | ☐ | ☑ | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☑ | ☐ | ☐ |
| Grille Bootstrap | ☐ | ☑ | ☐ | ☐ |
| Tests responsive | ☐ | ☑ | ☐ | ☐ |

---

## 2. Journal des étapes

Une ligne par étape, remplie pendant le travail.

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| Veille, 20h | 0 | Création du dépôt Git | | |
| Veille, 20h | 0 | Création des dossiers `seance-01/` et `journal/` et des fichiers vides | | |
| 8h00 | 1 | Complété les trous de `liste.html` (`lang`, `charset`, `header`, `nav`, `footer`) | Je ne me souvenais plus de la balise du contenu principal | J'ai demandé à l'IA (échange 1) : c'est `main` |
| 8h10 | 1 | Ajouté les 3 autres équipements, avec un état « Prêté » et un état « En panne » | | |
| 8h15 | 2 | Complété `formulaire.html` : champs nom et e-mail avec leurs `label` | | |
| 8h25 | 2 | Ajouté la liste des équipements, les deux dates et le bouton d'envoi | | |
| 8h30 | 3 | Lu la documentation Bootstrap pour me réhabituer (10 min) | Je ne savais plus où chercher | Rubriques Layout et Components |
| 8h40 | 3 | Ajouté les fichiers CSS et JS de Bootstrap (CDN) dans les pages | | |
| | 3 | Habillé le formulaire en premier : champs `form-control`, groupes de champs, bouton `btn btn-primary` | | |
| | 3 | Ajouté la barre de navigation | La barre ne se repliait pas sur mobile | Échange 2 : classe `navbar-expand-lg` et un seul `nav` (j'avais un doublon) |
| | 3 | Mis le contenu dans un conteneur | Je ne savais pas quelle classe centre le contenu | Échange 3 : `container-lg` (doc, rubrique Layout > Containers) |
| | 3 | Réglé les marges verticales | Le titre `h2` était collé à la barre de navigation | Échange 4 : ajout de `my-4` sur `main` |
| | 3 | Habillé la liste : tableau rayé et états en pastilles de couleur, bouton « Voir » | | |
| | 3 | Habillé le pied de page | Je ne trouvais pas le footer dans la doc | Échange 5 : pas de composant, on combine des classes (texte centré, discret, espacement) |
| 8h52 | 4 | Ouvert F12 et le mode appareil mobile, réglé la largeur à 360 px | Je ne savais pas comment afficher la page à 360 px | Échange 6 : F12 puis mode appareil mobile |
| | 4 | Pris les captures de la liste et du formulaire à 360, 768 et 1280 px | | |
| | 4 | Corrigé le tableau qui débordait sur mobile | Le tableau était plus large que l'écran | Un bloc `overflow-auto` autour du tableau |
| | 5 | Créé `detail.html` : retour à la liste, carte de l'équipement avec son état | | |
| | 5 | Ajouté le bouton « Emprunter » vers le formulaire et l'historique des prêts | | |
| | 5 | Relié les liens « Voir » de la liste à la page détail | | |
| | 5 | Corrigé la page détail pour le mobile et pris les captures | Le titre et l'état se serraient sur petit écran | `flex-wrap` sur les lignes concernées |
| 11h16 | 6 | Cherché le principe du mode sombre | Je ne savais pas comment basculer le thème | Échange 7 : attribut `data-bs-theme` sur la balise `html` |
| | 6 | Créé `js/theme.js` étape par étape : récupération du bouton, puis de la balise `html` | Je confondais les deux variables `themeToggle` et `html` | Échange 8 : l'une est le bouton, l'autre la balise `html` |
| | 6 | Ajouté l'écoute du clic, testée avec `console.log()` | | |
| | 6 | Ajouté le bouton de thème et le script dans les trois pages | | |

### Questions posées par le TP

**Partie 1 : à quoi sert `meta viewport` ? Pourquoi séparer `thead` et `tbody` ?**

> Réponse : `meta viewport` sert à adapter la page à la largeur de l'écran, surtout sur téléphone. On sépare `thead` et `tbody` pour distinguer les titres des colonnes des données.

**Partie 2 : quelle différence entre `id` et `name` ? Laquelle servira à PHP ?**

> Réponse : `id` sert au JavaScript et à relier le `label` au champ. `name` est le nom envoyé au serveur avec la valeur du champ : c'est lui que PHP utilisera.

**Partie 4 : à quelle largeur la navigation se replie-t-elle ? Quelle classe commande ce seuil ?**

> Réponse : en dessous de 992 px, la navigation se replie derrière le bouton burger. C'est la classe `navbar-expand-lg` qui commande ce seuil.

---

## 3. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : partie 1, niveau 1
- **Essai seul avant le prompt** (durée, résultat) : 5 minutes, je ne retrouvais pas la balise.
- **Prompt envoyé** : quelle est la balise sémantique en HTML qui correspond au contenu de la page entre le header et le footer ?
- **Réponse retenue** (résumé) : c'est la balise `<main>`, qui contient le contenu principal de la page.
- **Réponse rejetée ou modifiée**, avec la raison :
- **Vérification effectuée** (documentation, test dans le navigateur, validateur) :
- **Apprentissage** (une phrase, avec vos mots) : `<header>` est l'en-tête, `<main>` le contenu principal (un seul par page) et `<footer>` le pied de page.

### Échange n° 2

- **Partie / niveau** : partie 3, niveau 2
- **Essai seul avant le prompt** : 10 minutes, la barre de navigation ne se repliait pas sur mobile. J'avais mis `sm:navbar-expand` et un `nav` dans un autre `nav`.
- **Prompt envoyé** : dans Bootstrap, quelle classe rend la balise `nav` responsive ? Qu'est-ce qui peut empêcher cela ? Donne un exemple de code.
- **Réponse retenue** : la classe `navbar-expand-*` (par exemple `navbar-expand-lg`), avec `navbar`. Un `nav` en double ou un `id` dupliqué casse l'affichage et le bouton burger.
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** : test de la barre à plusieurs largeurs dans le navigateur.
- **Apprentissage** : `navbar-expand-lg` rend la barre responsive, et un `nav` en double la fait mal fonctionner.

### Échange n° 3

- **Partie / niveau** : partie 3, niveau 2
- **Essai seul avant le prompt** : 10 minutes, je ne savais pas quelle classe utiliser pour le conteneur.
- **Prompt envoyé** : quelle classe permet de centrer le contenu dans un conteneur, avec des marges verticales cohérentes ? Dans quelle partie de la documentation puis-je trouver cela ?
- **Réponse retenue** : la rubrique Layout, puis Containers, qui explique comment centrer et limiter la largeur du contenu.
- **Réponse rejetée ou modifiée** : l'IA donnait d'abord le code sans me dire où se trouvait l'information dans la documentation.
- **Vérification effectuée** : lecture de la page Containers de la documentation.
- **Apprentissage** : il vaut mieux chercher d'abord dans la documentation avant de demander du code.

### Échange n° 4

- **Partie / niveau** : partie 3, niveau 2
- **Essai seul avant le prompt** : 10 minutes, le contenu était collé à la barre de navigation.
- **Prompt envoyé** : pourquoi le `h2` est collé à la barre de navigation ?
- **Réponse retenue** : Bootstrap met la marge du haut de tous les titres (`h1` à `h6`) à 0, donc le `h2` commence juste sous la barre. Il faut ajouter une marge sur le conteneur, par exemple `mt-4`.
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** : test dans le navigateur après ajout de la marge.
- **Apprentissage** : Bootstrap enlève la marge du haut des titres, il faut donc en ajouter une soi-même.

### Échange n° 5

- **Partie / niveau** : partie 3, niveau 2
- **Essai seul avant le prompt** : 10 minutes, je ne trouvais pas le footer dans la documentation.
- **Prompt envoyé** : où se trouve la partie qui gère le footer dans Bootstrap ?
- **Réponse retenue** : il n'existe pas de composant footer comme pour la navbar. Le footer est une balise HTML normale qu'on met en forme avec des classes : alignement du texte, couleurs, espacements et bordures.
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** : test dans le navigateur.
- **Apprentissage** : on peut faire beaucoup de choses sans CSS supplémentaire, en combinant plusieurs classes Bootstrap.

### Échange n° 6

- **Partie / niveau** : partie 4, niveau 2
- **Essai seul avant le prompt** : 10 minutes
- **Prompt envoyé** : comment afficher ma page en largeur de 360 px avec F12 (mode responsive de Chrome) ?
- **Réponse retenue** : ouvrir F12, activer le mode appareil mobile et régler la largeur à 360 px.
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** : test aux largeurs 360, 768 et 1280 px.
- **Apprentissage** : on peut tester le responsive sans changer d'appareil, directement avec F12.

### Échange n° 7

- **Partie / niveau** : partie 6, défi A
- **Essai seul avant le prompt** : 10 minutes
- **Prompt envoyé** : je veux pouvoir basculer ma page en mode sombre avec `data-bs-theme="dark"` et un bouton en JavaScript. Explique-moi le principe et comment faire, sans me donner tout le code.
- **Réponse retenue** : Bootstrap 5.3 utilise l'attribut `data-bs-theme` sur la balise `<html>`. Il vaut `light` (mode clair) ou `dark` (mode sombre), et Bootstrap adapte les couleurs des composants.
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** : test du bouton dans le navigateur.
- **Apprentissage** : le thème se change avec l'attribut `data-bs-theme` de la balise `<html>`.

### Échange n° 8

- **Partie / niveau** : partie 6, défi A
- **Essai seul avant le prompt** :
- **Prompt envoyé** : je veux un fichier `js/theme.js` utilisable sur toutes les pages. Guide-moi étape par étape pour comprendre et écrire le code.
- **Réponse retenue** : le code en 3 étapes :
  1. récupérer le bouton avec `document.querySelector("#theme-toggle")` ;
  2. récupérer la balise `<html>` avec `document.documentElement` ;
  3. détecter le clic avec `addEventListener("click", ...)` et tester avec `console.log()`.
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** : `console.log()` dans la console, puis test du bouton sur les pages.
- **Apprentissage** : `themeToggle` est le bouton et `html` est la balise `<html>` dont on change l'attribut.

---

## 4. Erreurs et corrections

| Symptôme ou message | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| La barre de navigation ne se replie pas sur mobile (échange 2) | J'avais un `nav` dans un autre `nav`, et la classe `sm:navbar-expand` n'existe pas dans Bootstrap | Un seul `nav` avec `navbar navbar-expand-lg` | Copier la structure de la documentation et ne pas mélanger avec une autre syntaxe |
| Le titre `h2` est collé à la barre de navigation (échange 4) | Bootstrap met la marge du haut des titres à 0 | Ajouter une marge sur le conteneur avec `my-4` | Prévoir les espacements avec les classes de spacing dès le début |
| Je confondais les variables `themeToggle` et `html` dans `theme.js` (échange 8) | L'une est le bouton, l'autre la balise `<html>`, et je ne voyais pas la différence | Relire chaque étape et tester avec `console.log()` | Donner des noms clairs aux variables et tester chaque étape |

---

## 5. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : A, thème sombre
- **Démarche suivie** : j'ai ajouté `data-bs-theme="light"` sur la balise `<html>` et un bouton dans la barre de navigation. J'ai écrit `js/theme.js` étape par étape  : récupérer le bouton et la balise `<html>`, détecter le clic, lire le thème actuel, mettre l'autre thème puis changer le texte du bouton. Le même fichier est utilisé sur les trois pages.
- **Résultat** (captures dans `journal/seance-01/captures/`) : le bouton fait passer les pages du mode clair au mode sombre et inversement. Pas de capture du mode sombre pour l'instant.
- **Limites constatées** : le thème n'est pas mémorisé, donc la page revient en mode clair quand je change de page. 


## 6. Auto-évaluation finale (sans IA, de mémoire)

**1. Quatre balises sémantiques de structure et leur rôle**

> `header` : l'en-tête de la page. `nav` : le menu de navigation. `main` : le contenu principal. `footer` : le pied de page.

**2. Pourquoi associer `label` et champ avec `for` et `id` ?**

> Le `for` du `label` a la même valeur que l'`id` du champ, ce qui les relie. Un clic sur le texte active le champ, et les lecteurs d'écran savent à quoi il correspond.

**3. Effet de `col-md-6` à 500 px, puis à 900 px**

> 

**4. Différence entre `container` et `container-fluid`**

> container-fluid : il prend toujours 100 % de la largeur de l'écran.
container : il a une largeur maximale qui change selon l'écran,

**5. Priorité entre `style.css` et Bootstrap pour une même propriété**

> La règle chargée en dernier gagne, ou la plus précise. Comme `style.css` est chargé après Bootstrap, il l'emporte à force égale.

**6. Intérêt et coût d'un framework CSS**

> Il permet de faire le design d'une application rapidement, avec des composants déjà prêts. Le coût : il faut apprendre les classes, et on charge un CSS plus lourd.

---

## 7. Bilan

- **Une notion maintenant claire** : label avec for et id
- **Une notion encore floue** : md et priorite entre css et bootstrap
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) : 45
- **Question à poser en début de séance 2** : 

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | ☐ | ☐ | ☑ |
| Formulaire HTML | ☐ | ☐ | ☐ | ☑ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☑ | ☐ | ☐ |
| Grille Bootstrap | ☐ | ☑ | ☐ | ☐ |
| Tests responsive | ☐ | ☐ | ☑ | ☐ |

---

## 8. Liste de contrôle avant rendu

- [X] Pages validées sans erreur (le lien validator ne fonctionne pas)
- [X] Numéro ETU renseigné en tête de journal
- [X] Journal placé dans `journal/seance-01/` du dépôt public
- [X] Captures à 360, 768 et 1280 px dans `journal/seance-01/captures/`
- [X] Sources placées dans `seance-01/`, commits poussés
- [ ] Tag `seance-01` créé et poussé
