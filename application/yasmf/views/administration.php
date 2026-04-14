<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Administration - <?= htmlspecialchars($infoAssociation['nom'] ?? 'Association') ?></title>
<link href="/<?= $prefixToRelativePath ?>/bootstrap-5.3.8/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="/<?= $prefixToRelativePath ?>/css/config.css" rel="stylesheet">
    <link href="/<?= $prefixToRelativePath ?>/css/charteGraphique.css" rel="stylesheet">
    <link href="/<?= $prefixToRelativePath ?>/css/administration.css" rel="stylesheet">
    <link href="/<?= $prefixToRelativePath ?>/css/styleDynamique.php" rel="stylesheet">

    <script src="/<?= $prefixToRelativePath ?>/bootstrap-5.3.8/js/bootstrap.bundle.min.js" defer></script>
    <script src="/<?= $prefixToRelativePath ?>/modele/js/administration.js" defer></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="d-flex flex-column min-vh-100">

<div class="grid-background"></div>

<nav class="navbar fixed-top navbar-expand-md navbar-light">
    <div class="container-fluid">
        <a class="navbar-brand" href="../index.php?controller=Accueil&action=index">
            <img src="/<?= $prefixToRelativePath ?>/pages/<?= $infoAssociation['logo'] ?>" alt="logo">
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarText">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarText">
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-center">
                <li class="nav-item"><a class="nav-link active" href="?controller=Accueil&action=index">Accueil</a></li>
                <?php
                if (isset($_SESSION['isConnect']) && $_SESSION['isConnect']) {
                    echo '<li class="nav-item"><a class="nav-link" href="/'.$prefixToRelativePath.'/pages/profil.php">Profil</a></li>';
                    echo '<li class="nav-item"><a class="nav-link" href="/'.$prefixToRelativePath.'/pages/formulaire.php">Inscription</a></li>';

                    if ($role !== '' && $role <= 2) {
                        echo '<li class="nav-item"><a class="nav-link" href="?controller=Administration&action=index">Administration</a></li>';
                    }

                    if ($role == 1) {
                        echo '<li class="nav-item"><a class="nav-link" href="/'.$prefixToRelativePath.'/pages/personalisationSite.php">Association</a></li>';
                        echo '<li class="nav-item"><a class="nav-link" href="/'.$prefixToRelativePath.'/pages/persoFormulaire.php">Formulaire</a></li>';
                    }
                }
                ?>
                <li class="nav-item ps-md-4 mt-3 mt-md-0">
                    <?php
                    if (isset($_SESSION['isConnect']) && $_SESSION['isConnect']) {
                        echo '<a class="nav-link btnDeco" href="/'.$prefixToRelativePath.'/index.php"><i class="fas fa-sign-out-alt"></i> D&eacute;connexion</a>';
                    } else {
                        echo '<a class="btn-main" href="/'.$prefixToRelativePath.'/index.php">Connexion</a>';
                    }
                    ?>
                </li>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="admin-hero-wrapper">
    <div class="container">
        <div class="page-header d-flex justify-content-between align-items-end">
            <div>
                <h1 class="page-title">Membres</h1>
                <p class="page-subtitle">Gérez les accès et suivez les dossiers d'inscription.</p>
            </div>
            <button type="button" class="btn-main" data-bs-toggle="modal" data-bs-target="#modalAjout">
                <i class="bi bi-plus-lg me-2"></i> Nouveau membre
            </button>
        </div>
    </div>
</div>

<div class="container container-gestion">

    <?php if (isset($msgValide)): ?>
        <div class="alert alert-success alert-dismissible fade show shadow-sm border-0 mb-4" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> <?= $msgValide ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    <?php if (isset($msgErreur)): ?>
        <div class="alert alert-danger alert-dismissible fade show shadow-sm border-0 mb-4" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i> <?= $msgErreur ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="search-container download-container">
        <form action="?controller=Administration&action=traiterAction" method="post"> <!-- kamoulox -->
            <input type="hidden" name="action_type" value="exportUtilisateursPersonnalise">
                <div class="d-flex gap-2 flex-wrap mb-3">
                <label><input type="checkbox" name="nom"> Nom</label>
                <label><input type="checkbox" name="prenom"> Prénom</label>
                <label><input type="checkbox" name="email"> Email</label>
                <label><input type="checkbox" name="numTel"> Téléphone</label>
                <label><input type="checkbox" name="login"> Identifiant</label>
                <label><input type="checkbox" name="role"> Rôle</label>
                <label><input type="checkbox" name="asso"> Association</label>
            </div>
            <button type="submit" class="btn-main text-center">
                <i class="fa-solid fa-download"></i> Télécharger au format CSV
            </button>
        </form>
    </div>

    <div class="search-container download-container data-tools">
        <div class="export-section">
            <h6 class="section-title"><i class="fa-solid fa-file-export"></i> Exportation</h6>
            <p class="text-muted small mb-3">Télécharger la liste complète.</p>
            <form action="?controller=Administration&action=traiterAction" method="post"> <!-- kamoulox -->
                <input type="hidden" name="action_type" value="exportTableMembre">
                <button type="submit" class="btn-outline-custom">
                    <i class="fa-solid fa-download"></i> Exporter les membres
                </button>
            </form>
        </div>

        <div class="vertical-divider d-none d-md-block"></div>

        <div class="import-section">
            <h6 class="section-title"><i class="fa-solid fa-file-import"></i> Importation</h6>
            <form action="?controller=Administration&action=traiterAction" method="post" enctype="multipart/form-data"> <!-- kamoulox -->
                <input type="hidden" name="action_type" value="importMembres">
                <div class="import-box">
                    <div class="input-group">
                        <input type="file" id="csvMembreAsso" name="csvMembreAsso" class="form-control">
                        <button type="submit" class="btn-main m-0">Valider</button>
                    </div>
                    <div class="mt-2 text-end">
                        <span class="badge bg-light text-secondary border">CSV uniquement (Max 1Mo)</span>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <form method="GET" action="index.php" id="search-container">
        <input type="hidden" name="controller" value="Administration">
        <input type="hidden" name="action" value="index">

        <div class="search-container">
            <div class="search-input-group">
                <i class="bi bi-search"></i>
                <input type="text" name="recherche" id="searchInput" placeholder="Rechercher un membre..." value="<?= htmlspecialchars($rechercheActuelle ?? '') ?>">
            </div>

            <div class="d-flex gap-2 flex-wrap">
                <select id="filterRole" name="filtre_role" class="filter-select" onchange="this.form.submit()">
                    <option value="">Tous les Rôles</option>
                    <?php foreach ($listeRoles as $roleItem): ?>
                        <option value="<?= htmlspecialchars($roleItem['role']) ?>" <?= ($filtreRoleActuel === $roleItem['role']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($roleItem['role']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <button type="submit" name="tri" value="nom_croissant" class="sort-button <?= ($triActuel === 'nom_croissant') ? 'active' : '' ?>">
                    <i class="bi bi-sort-alpha-down"></i> Nom
                </button>
                <button type="submit" name="tri" value="date_creation" class="sort-button <?= ($triActuel === 'date_creation') ? 'active' : '' ?>">
                    <i class="bi bi-calendar-plus"></i> Date
                </button>

                <input type="checkbox" class="btn-check" id="btn-check-statut" name="filtre_statut" value="true" onchange="this.form.submit()" <?= !empty($filtreStatut) ? 'checked' : '' ?>>
                <label class="sort-button" for="btn-check-statut">
                    <i class="bi bi-exclamation-circle text-warning"></i> À valider
                </label>
            </div>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table-floating" id="membresTable">
            <thead>
            <tr>
                <th>Membre</th>
                <th>Contact</th>
                <th>Rôle</th>
                <th>Statut Dossier</th>
                <th class="text-end pe-4">Actions</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($listeMembres as $membre):
                $nom_complet = htmlspecialchars(($membre['nom'] ?? '') . ' ' . ($membre['prenom'] ?? ''));
                ?>
                <tr>
                    <td>
                        <a href="/<?= $prefixToRelativePath ?>/pages/detailsMembre.php?id=<?= $membre['id_membre'] ?>" class="text-decoration-none">
                            <span class="info-main"><?= $nom_complet ?></span>
                            <span class="info-sub text-muted small">Inscrit le <?= htmlspecialchars($membre['date_creation'] ?? '-') ?></span>
                        </a>
                    </td>
                    <td>
                        <span class="info-sub text-dark mb-1"><?= htmlspecialchars($membre['email'] ?? 'Non renseigné') ?></span>
                        <span class="badge bg-light text-dark border font-monospace">
                            ID: <?= htmlspecialchars($membre['identifiant'] ?? '-') ?>
                        </span>
                    </td>
                    <td><span class="role-badge"><?= htmlspecialchars($membre['role'] ?? '') ?></span></td>
                    <td>
                        <?php if (isset($membre['formulaire_ok']) && $membre['formulaire_ok'] == 1): ?>
                            <div class="status-indicator status-ok"><div class="dot"></div><span>Complet</span></div>
                        <?php else: ?>
                            <div class="status-indicator status-ko"><div class="dot"></div><span>En attente</span></div>
                        <?php endif; ?>
                    </td>
                    <td class="text-end pe-4">
                        <div class="actions-group d-flex justify-content-end gap-2">
                            <?php if (!isset($membre['formulaire_ok']) || $membre['formulaire_ok'] != 1): ?>
                                <button type="button" class="btn-icon text-success"
                                        onclick="document.getElementById('idMembreValInput').value='<?= $membre['id_membre'] ?>';
                                                document.getElementById('nomMembreAValider').innerText='<?= addslashes($nom_complet) ?>';"
                                        data-bs-toggle="modal" data-bs-target="#modalValidation">
                                    <i class="bi bi-check-circle"></i>
                                </button>
                            <?php endif; ?>

                            <?php if ($membre['id_membre'] != 1 && $membre['id_membre'] != $_SESSION['idUtilisateur']): ?>
                                <button type="button" class="btn-icon delete"
                                        onclick="preparerSuppression(<?= $membre['id_membre'] ?>, '<?= addslashes($nom_complet) ?>')"
                                        data-bs-toggle="modal" data-bs-target="#modalSuppression">
                                    <i class="bi bi-trash"></i>
                                </button>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>

        <?php if (empty($listeMembres)): ?>
            <div class="text-center py-5 text-muted">
                <i class="bi bi-search display-1 opacity-25 mb-3"></i><br>
                Aucun membre ne correspond à votre recherche.
            </div>
        <?php endif; ?>
    </div>
</div>

<div class="modal fade" id="modalAjout" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-light border-bottom-0">
                <h5 class="modal-title fw-bold">Nouveau Membre</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="?controller=Administration&action=traiterAction" method="post"> <!-- kamoulox -->
                <input type="hidden" name="action_type" value="ajouter">
                <div class="modal-body p-4">
                    <input type="hidden" name="action" value="ajouter"> <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">Nom</label>
                            <input type="text" class="form-control" name="nom" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">Prénom</label>
                            <input type="text" class="form-control" name="prenom" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold text-muted">Email</label>
                            <input type="email" class="form-control" name="email" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold text-muted">Rôle</label>
                            <select name="role" class="form-select" required>
                                <option value="" disabled selected>Choisir un rôle</option>
                                <?php foreach ($listeRoles as $r): ?>
                                    <?php
                                    // Si c'est le rôle admin (1) et qu'il y a déjà 2 admins ou plus
                                    if ($r['id_role'] == 1 && isset($nbAdmins) && $nbAdmins >= 2):
                                        ?>
                                        <option value="<?= $r['id_role'] ?>" disabled>
                                            <?= htmlspecialchars($r['role']) ?> (Limite atteinte)
                                        </option>
                                    <?php else: ?>
                                        <option value="<?= $r['id_role'] ?>">
                                            <?= htmlspecialchars($r['role']) ?>
                                        </option>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top-0 pt-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn-main px-4">Créer</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="modalValidation" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content border-0 shadow">
            <div class="modal-body text-center p-4">
                <div class="mb-3 text-success bg-success bg-opacity-10 d-inline-block p-3 rounded-circle">
                    <i class="bi bi-check-lg fs-3"></i>
                </div>
                <h5 class="fw-bold mb-2">Valider le dossier ?</h5>
                <p class="text-muted small mb-4">Confirmer que le dossier de <strong id="nomMembreAValider" class="text-dark"></strong> est complet.</p>
                <form method="POST" action="?controller=Administration&action=valider">
                    <input type="hidden" name="controller" value="Administration">
                    <input type="hidden" name="action" value="traiterAction">
                    <input type="hidden" name="id_membre" id="idMembreValInput">
                    <div class="d-grid gap-2">
                        <button type="submit" name="action" value="valider" class="btn btn-success">Oui, valider</button>
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Annuler</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalSuppression" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content border-0 shadow">
            <div class="modal-body text-center p-4">
                <div class="mb-3 text-danger bg-danger bg-opacity-10 d-inline-block p-3 rounded-circle">
                    <i class="bi bi-trash-fill fs-3"></i>
                </div>
                <h5 class="fw-bold mb-2">Êtes-vous sûr ?</h5>
                <p class="text-muted small mb-4">La suppression de <strong id="nomMembreASupprimer" class="text-dark"></strong> est irréversible.</p>
                <form action="?controller=Administration&action=traiterAction" method="post"> <!-- kamoulox -->
                    <input type="hidden" name="action_type" value="supprimer">
                    <input type="hidden" name="id_membre" id="idMembreInput">
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-danger">Oui, supprimer</button>
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Annuler</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<footer class="footer-section mt-auto">
    <div class="container py-4">
        <div class="row align-items-center">
            <div class="col-md-6 text-center text-md-start">
                &copy; 2025 <strong><?= htmlspecialchars($infoAssociation['nom']) ?></strong>. Tous droits réservés.
            </div>
            <div class="col-md-6 text-center text-md-end text-muted small">
                Site créé avec WeMember
            </div>
        </div>
    </div>
</footer>

</body>
</html>