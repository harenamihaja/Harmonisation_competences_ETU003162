# Journal de la séance 1 : HTML, CSS et Bootstrap

| | |
|---|---|
| **Numéro ETU** | ETU003162 |
| **Nom et prénom** | RALIJAONA Harena Mihajasoa Tiana |
| **Date** |22/12/2026 |
| **Durée réelle** | 5h|
| **Dépôt public** |https://github.com/harenamihaja/Harmonisation_competences_ETU003162.git |
| **Chemin de ce journal** | `journal/seance-01/journal-seance-01.md` |
| **Dernier commit** | |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | ☐ | ☐ | ☐ |
| Formulaire HTML | ☐ | ☐ | ☐ | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☐ | ☐ | ☐ |
| Grille Bootstrap | ☐ | ☐ | ☐ | ☐ |
| Tests responsive | ☐ | ☐ | ☐ | ☐ |

---

## 2. Journal des étapes

Une ligne par étape, remplie pendant le travail.

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| | 1 | | | |
| | 2 | | | |
| | 3 | | | |
| | 4 | | | |
| | 5 | | | |
| | 6 | | | |

### Questions posées par le TP

**Partie 1 : à quoi sert `meta viewport` ? Pourquoi séparer `thead` et `tbody` ?**

> Réponse :

**Partie 2 : quelle différence entre `id` et `name` ? Laquelle servira à PHP ?**

> Réponse :

**Partie 4 : à quelle largeur la navigation se replie-t-elle ? Quelle classe commande ce seuil ?**

> Réponse :

---

## 3. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** :
- **Essai seul avant le prompt** (durée, résultat) : 5 minutes
- **Prompt envoyé** :quelle est la balise sémantique en html qui correspond au contenu de la page entre le header et le footer
- **Réponse retenue** (résumé) :La balise sémantique HTML qui correspond au contenu principal de la page, situé entre le <header> et le <footer>, est <main>.
- **Réponse rejetée ou modifiée**, avec la raison :
- **Vérification effectuée** (documentation, test dans le navigateur, validateur) :
- **Apprentissage** (une phrase, avec vos mots) :
- le <header> constitue l'en-tête, le <main> : contenu principal unique de la page, le<footer> : pied de page.

### Échange n° 2

- **Partie / niveau** :
- **Essai seul avant le prompt** :10 minutes, le nav bar n'était pas responsive
<nav class="navbar sm:navbar-expand bg-1 fg-2">
            <nav class="navbar navbar-expand-lg bg-body-tertiary">
                <div class="container-fluid">
                    <a class="navbar-brand" href="#"> <h1>Prêt de matériel</h1></a>
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                        data-bs-target="#navbarNavAltMarkup" aria-controls="navbarNavAltMarkup" aria-expanded="false"
                        aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
                        <div class="navbar-nav">
                            <a class="nav-link active" aria-current="page" href="index.html">Accueil</a>
                            <a class="nav-link" href="liste.html">Équipements</a>
                            <a class="nav-link" href="formulaire.html">Nouveau prêt</a>
                            <a class="nav-link disabled" aria-disabled="true">Disabled</a>
                        </div>
                    </div>
                </div>
            </nav>
        </nav>
- **Prompt envoyé** :
dans bootstrap pour la balise nav quelle est la class qui permet de rendre le nav responsive? qu'est ce qui peut empecher cette responsivite?
donne un exemple de code.
- **Réponse retenue** : Dans Bootstrap (notamment Bootstrap 5), la classe principale qui rend une barre de navigation (<nav>) responsive est navbar-expand-* (par exemple navbar-expand-lg, navbar-expand-md, navbar-expand-sm, navbar-expand-xl, navbar-expand-xxl), associée à navbar.
Un doublon de <nav> (ou un id de menu dupliqué) casse généralement l'affichage ou le bouton burger parce que le JavaScript de Bootstrap cible le premier élément correspondant à l'id, ou parce que deux barres s'empilent.
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** :
- **Apprentissage** : la classe qui permet de rendre le navbar responsive est navbar-expand-lg, une duplication des balises nav écrasent les propriétés de chacun

### Échange n° 3

- **Partie / niveau** :
- **Essai seul avant le prompt** :10 minutes, le contenair 
- **Prompt envoyé** :quelle balise permet de  centrer le contenu dans un conteneur, avec des marges verticales cohérentes
danq quelle partie de la documentation puis je trouver cela? dans quelle rubrique du doc dois je chercher?
- **Réponse retenue** : Où trouver cela dans la documentation ?
1. Layout → Containers
Documentation ContainersPour comprendre comment centrer et limiter la largeur d'un contenu.
- **Réponse rejetée ou modifiée** :L'IA me proposait tout de suite le code, sans meme me donner la source provenant du doc
- **Vérification effectuée** :
- **Apprentissage** :
---

### Échange n° 4

- **Partie / niveau** :
- **Essai seul avant le prompt** :10 minutes, le conteneur était très pret du nav
- **Prompt envoyé** :Pourquoi <h2> est collé en haut pret du nav
- **Réponse retenue** : Bootstrap met à zéro la marge du haut de tous les titres (h1 à h6 ont margin-top: 0).
Résultat : le <h2> commence juste sous la barre de navigation.
<main class="container-lg mt-4">
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** :
- **Apprentissage** :sans fichier css, ou sans precision met à zéro la marge du haut de tous les titres (h1 à h6 ont margin-top: 0) 
---


### Échange n° 5

- **Partie / niveau** :
- **Essai seul avant le prompt** :10 minutes, 
- **Prompt envoyé** :Ou se trouve la partie qui gere le footer dans botstrap?
- **Réponse retenue** : 
Dans Bootstrap 5.3.3, il n'existe pas de composant spécifique <footer> comme pour Navbar.
Le footer est une balise HTML sémantique classique. Pour le mettre en forme, tu utilises plusieurs classes Bootstrap.
- Text alignment : pour centrer le texte.
- Colors : pour rendre le texte discret.
- Spacing : pour les espacements.
- Borders : pour séparer le footer du contenu.
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** :
- **Apprentissage** :Bootstrap permet de faire beaucoup de choses sans écrire de CSS supplémentaire: combiner plusieurs classes.
---


### Échange n° 6

- **Partie / niveau** :
- **Essai seul avant le prompt** :10 minutes, 
- **Prompt envoyé** :
pour ma page je veux pouvoir basculer en mode sombre
Activer `data-bs-theme="dark"` avec un bouton de bascule en JavaScript (une dizaine de lignes)  
explique moi le principe et comment effectuer cela, ne donne pas le code en entier
- **Réponse retenue** : 
Bootstrap 5.3 utilise un attribut HTML appelé data-bs-theme pour définir le thème d'une page.
Tu as deux valeurs possibles :
- data-bs-theme="light" : mode clair.
- data-bs-theme="dark" : mode sombre.
L'idée est de placer cet attribut sur la balise <html>.

Par exemple, actuellement, ta page peut être en mode clair. Lorsque tu changes la valeur de cet attribut en dark, Bootstrap adapte automatiquement les couleurs des composants qui prennent en charge les thèmes.
---
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** :
- **Apprentissage** :
---



## 4. Erreurs et corrections

| Symptôme ou message | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| | | | |

---

## 5. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) :
- **Démarche suivie** :
- **Résultat** (captures dans `journal/seance-01/captures/`) :
- **Limites constatées** :

Pour le défi C (Tailwind), complétez la comparaison :

| Critère | Bootstrap | Tailwind |
|---|---|---|
| Nombre de classes sur la page liste | | |
| Lisibilité du HTML | | |
| Rapidité pour obtenir un premier résultat | | |
| Liberté de personnalisation | | |

---

## 6. Auto-évaluation finale (sans IA, de mémoire)

**1. Quatre balises sémantiques de structure et leur rôle**

> 

**2. Pourquoi associer `label` et champ avec `for` et `id` ?**

> 

**3. Effet de `col-md-6` à 500 px, puis à 900 px**

> 

**4. Différence entre `container` et `container-fluid`**

> 

**5. Priorité entre `style.css` et Bootstrap pour une même propriété**

> 

**6. Intérêt et coût d'un framework CSS**

> 

---

## 7. Bilan

- **Une notion maintenant claire** :
- **Une notion encore floue** :
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) :
- **Question à poser en début de séance 2** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | ☐ | ☐ | ☐ |
| Formulaire HTML | ☐ | ☐ | ☐ | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☐ | ☐ | ☐ |
| Grille Bootstrap | ☐ | ☐ | ☐ | ☐ |
| Tests responsive | ☐ | ☐ | ☐ | ☐ |

---

## 8. Liste de contrôle avant rendu

- [ ] Pages validées sans erreur
- [ ] Numéro ETU renseigné en tête de journal
- [ ] Journal placé dans `journal/seance-01/` du dépôt public
- [ ] Captures à 360, 768 et 1280 px dans `journal/seance-01/captures/`
- [ ] Sources placées dans `seance-01/`, commits poussés
- [ ] Tag `seance-01` créé et poussé
