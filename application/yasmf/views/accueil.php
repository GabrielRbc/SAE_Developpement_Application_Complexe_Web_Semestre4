<?php

$asso = $asso ?? [];

$nom = $asso['nom'] ?? '';
$logo = $asso['logo'] ?? '';
$a_propos = $asso['a_propos'] ?? '';
$ville = $asso['ville'] ?? '';
$code_postal = $asso['code_postal'] ?? '';
$num_tel = $asso['num_tel'] ?? '';
$email = $asso['email'] ?? '';

$role = $asso['role'] ?? '';

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Accueil - <?= htmlspecialchars($nom) ?></title>

    <link href="/<?= $prefixToRelativePath ?>/bootstrap-5.3.8/css/bootstrap.min.css" rel="stylesheet">
    <link href="/<?= $prefixToRelativePath ?>/css/config.css" rel="stylesheet">
    <link href="/<?= $prefixToRelativePath ?>/css/charteGraphique.css" rel="stylesheet">
    <link href="/<?= $prefixToRelativePath ?>/css/accueil.css" rel="stylesheet">
    <link href="/<?= $prefixToRelativePath ?>/css/styleDynamique.php" rel="stylesheet">

    <script src="/<?= $prefixToRelativePath ?>/bootstrap-5.3.8/js/bootstrap.bundle.min.js" defer></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

<nav class="navbar fixed-top navbar-expand-md navbar-light">
    <div class="container-fluid">
        <a class="navbar-brand" href="#">
            <img src="<?= htmlspecialchars($logo) ?>" alt="logo">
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
                        echo '<li class="nav-item"><a class="nav-link" href="?controller=Administration$action=index">Administration</a></li>';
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
            </ul>
        </div>
    </div>
</nav>

<header class="hero-section">
    <div class="container">
        <div class="row align-items-center">

            <div class="col-lg-6 hero-content">
                <h1><?= htmlspecialchars($nom) ?></h1>
                <p class="hero-subtitle">Bienvenue sur votre espace. G&eacute;rez, participez et vivez votre passion avec nous !</p>

                <div class="d-flex flex-wrap gap-3 mt-4">
                    <?php if (!isset($_SESSION['isConnect'])): ?>
                        <a href="/<?= $prefixToRelativePath ?>/index.php" class="btn btn-outline-dark px-4 py-3 rounded-2 fw-bold border-2">
                            Connexion
                        </a>
                    <?php endif; ?>
                </div>
            </div>

            <div class="col-lg-6 mt-5 mt-lg-0">
                <div class="hero-visual">
                    <div class="visual-circle"></div>

                    <div class="floating-logo-container">
                        <img src="<?= htmlspecialchars($logo) ?>" alt="logo">
                    </div>

                    <div class="floating-card card-1">
                        <i class="fas fa-users"></i> Communaut&eacute;
                    </div>
                    <div class="floating-card card-2">
                        <i class="fas fa-calendar-alt"></i> &Eacute;v&eacute;nements
                    </div>
                    <div class="floating-card card-3">
                        <i class="fas fa-star"></i>
                    </div>
                </div>
            </div>

        </div>

        <a href="#apropos" class="scroll-indicator d-none d-md-block">
            <span>D&eacute;couvrir</span><br>
            <i class="fas fa-chevron-down animate-bounce mt-2"></i>
        </a>
    </div>
</header>

<section class="section-apropos" id="apropos">
    <div class="container">
        <div class="row gx-lg-5">
            <div class="col-lg-4 mb-5 mb-lg-0">
                <div class="sticky-wrapper">
                    <h2 class="section-heading">Qui<br>Sommes<br><span class="texte-distingue">Nous ?</span></h2>
                    <div class="section-line"></div>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="content-wrapper">
                    <div class="content-text">
                        <p><?= htmlspecialchars($a_propos) ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<footer class="footer-section mt-auto">
    <div class="container">

        <div class="footer-content pt-5 pb-4 text-center text-lg-start">
            <div class="row">

                <div class="col-lg-4 col-md-12 mb-4">
                    <div class="footer-widget">
                        <div class="footer-logo mb-3">
                            <a href="/<?= $prefixToRelativePath ?>/index.php" class="logo-text">WeMember</a>
                        </div>
                        <div class="footer-text">
                            <span>La solution de gestion pour le <strong><?= htmlspecialchars($nom) ?></strong>. Simplifiez l'administration et vivez votre passion.</span>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-12 mb-4">
                    <div class="footer-widget">
                        <div class="footer-widget-heading mb-3">
                            <h3>Navigation</h3>
                        </div>
                        <ul class="list-unstyled footer-links">
                            <li><a class="text-white" href="?controller=Accueil&action=index">Accueil</a></li>
                            <li><a class="text-white" href="/<?= $prefixToRelativePath ?>/pages/profil.php">Mon Profil</a></li>
                            <li><a class="text-white" href="?controller=Administration$action=index">Espace Membre</a></li>
                            <li><a class="text-white" href="/<?= $prefixToRelativePath ?>/pages/mentionsLegales.php">Mentions L&eacute;gales</a></li>
                        </ul>
                    </div>
                </div>

                <div class="col-lg-4 col-md-12 mb-4">
                    <div class="footer-widget">
                        <div class="footer-widget-heading mb-3">
                            <h3>Nous contacter</h3>
                        </div>
                        <ul class="list-unstyled footer-contact">
                            <li class="mb-3 d-flex align-items-center justify-content-center justify-content-lg-start text-white">
                                <span><?= htmlspecialchars($ville) ?>, <?= htmlspecialchars($code_postal) ?></span>
                            </li>
                            <li class="mb-3 d-flex align-items-center justify-content-center justify-content-lg-start text-white">
                                <span><?= htmlspecialchars($num_tel) ?></span>
                            </li>
                            <li class="mb-3 d-flex align-items-center justify-content-center justify-content-lg-start text-white">
                                <span><?= htmlspecialchars($email) ?></span>
                            </li>
                        </ul>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <div class="copyright-area py-3">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6 text-center text-md-start mb-2 mb-md-0">
                    <div class="copyright-text">
                        <span class="mb-0">&copy; 2025 <strong><?= htmlspecialchars($nom) ?></strong>. Tous droits r&eacute;serv&eacute;s.</span>
                    </div>
                </div>
                <div class="col-md-6 text-center text-md-end">
                    <div class="footer-menu">
                        <span class="text-muted small">Site cr&eacute;&eacute; avec WeMember</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>

</body>
</html>