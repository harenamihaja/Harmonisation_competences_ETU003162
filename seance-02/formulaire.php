<!DOCTYPE html>
<html lang="fr" data-bs-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <title>Équipements | Prêt de matériel</title>
</head>

<body class="d-flex flex-column min-vh-100">
    <header>

        <!-- <nav>
            <a href="index.html">Accueil</a>
            <a href="liste.html">Équipements</a>
            <a href="formulaire.html">Nouveau prêt</a>
        </nav> -->
        <nav class="navbar navbar-expand-lg bg-body-tertiary">
            <div class="container-fluid">
                <a class="navbar-brand" href="#">
                    <h1>Prêt de matériel</h1>
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarNavAltMarkup" aria-controls="navbarNavAltMarkup" aria-expanded="false"
                    aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
                    <div class="navbar-nav">
                        <a class="nav-link" href="index.html">Accueil</a>
                        <a class="nav-link" href="liste.html">Équipements</a>
                        <a class="nav-link active" aria-current="page" href="formulaire.html">Nouveau prêt</a>
                        <button id="theme-toggle" class="btn btn-outline-secondary">changer theme </button>
                    </div>
                </div>
            </div>
        </nav>



    </header>

    <main class="container-lg my-4">
        <form class="d-flex flex-column gap-3 mx-auto" style="max-width: 600px;" action="#" method="post">

            <h2>Nouveau prêt</h2>

            <div class="col-auto">
                <label class="visually-hidden" for="emprunteur">Nom de l'emprunteur</label>
                <input type="text" class="form-control" id="emprunteur" placeholder="emprunteur" name="emprunteur">
            </div>
            <div class="col-auto">
                <label class="visually-hidden" for="email">E-mail</label>
                <div class="input-group">
                    <div class="input-group-text">@</div>
                    <input type="email" class="form-control" id="email" placeholder="email" name="email">
                </div>
            </div>

            <div class="col-auto">
                <div class="input-group">
                    <label class="input-group-text" for="equipement">Equipement</label>
                    <select class="form-select" id="equipement" name="equipement">
                        <option value="VP-001">Vidéoprojecteur</option>
                        <option value="VP-002">ordinateur</option>
                        <option value="VP-003">souris</option>
                        <option value="VP-004">cable</option>
                    </select>
                </div>
            </div>
            <div class="row g-3">
                <div class="col">
                    <label class="visually-hidden" for="date_sortie">date de sortie</label>
                    <div class="input-group">
                        <div class="input-group-text">Date de sortie</div>
                        <input type="date" class="form-control" id="date_sortie" placeholder="date de sortie"
                            name="date_sortie">
                    </div>
                </div>
                <div class="col">
                    <label class="visually-hidden" for="date_retour">date de retour</label>
                    <div class="input-group">
                        <div class="input-group-text">Date de retour</div>
                        <input type="date" class="form-control" id="date_retour" placeholder="date de retour"
                            name="date_retour">
                    </div>
                </div>
            </div>

            <div class="col-auto">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="souvenir" name="souvenir">
                    <label class="form-check-label" for="souvenir">
                        se souvenir de moi
                    </label>
                </div>
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-primary">Enregistrer le prêt</button>
            </div>
        </form>
    </main>


    <footer class="bg-body-tertiary text-center text-body-secondary py-3 mt-auto">
        <p class="mb-0">
            © 2026 ITUniversity
        </p>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/theme.js"></script>
</body>
</html>