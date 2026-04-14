--
-- Base de données :  `gestion_associations.sql`
--

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

-- --------------------------------------------------------

--
-- Structure de la table `association`
--

CREATE TABLE association (
    id_association INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(30) NOT NULL,
    a_propos TEXT,
    mentions_legales TEXT,
    num_tel CHAR(10),
    email VARCHAR(255),
    ville VARCHAR(55),
    code_postal VARCHAR(5),
    couleur_principale1 VARCHAR(10),
    couleur_principale2 VARCHAR(10),
    couleur_principale3 VARCHAR(10),
    couleur_secondaire1 VARCHAR(10),
    couleur_secondaire2 VARCHAR(10),
    couleur_secondaire3 VARCHAR(10),
    logo VARCHAR(255),
    est_personnalise BOOLEAN DEFAULT FALSE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Contenu de la table `association`
--

INSERT INTO association VALUES (1, 'Rodez Rugby Club', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Vestibulum mollis ex id enim fringilla semper nec non orci. Proin diam ligula, aliquet in dolor eget, tempus accumsan lectus. Nullam tempus lorem nisl, id accumsan mauris bibendum eget. Nulla tristique dapibus rhoncus. In ut lorem sed est aliquam varius in vitae orci. Ut quis finibus ante. Cras velit ex, mollis nec eros vitae, commodo ultrices mi. Donec egestas nisi eu leo tempus, vitae venenatis neque cursus. Curabitur semper auctor ipsum lobortis congue. Morbi venenatis, quam nec aliquam sollicitudin, nulla sem tempus purus, nec hendrerit velit leo et quam. Vestibulum purus lorem, aliquam nec nibh non, mattis auctor ante. Donec laoreet nulla sed dolor lacinia cursus.', '<p><h3>Politique de protection des données (RGPD)</h3><p data-path-to-node="4">L''association <b data-path-to-node="4" data-index-in-node="14">[Nom de l''Association]</b> s''engage à ce que la collecte et le traitement de vos données soient conformes au Règlement Général sur la Protection des Données (RGPD) et à la loi Informatique et Libertés.</p><h3>1. Responsable du traitement</h3><p data-path-to-node="6">Le responsable du traitement des données est l''association <b data-path-to-node="6" data-index-in-node="59">[Nom de l''Association]</b>, située au <b data-path-to-node="6" data-index-in-node="93">[Adresse du siège social]</b>, représentée par son/sa président(e).</p><h3>2. Données collectées</h3><p data-path-to-node="8">Nous collectons uniquement les informations nécessaires à la gestion de votre adhésion :</p><ul><li><span style="color: rgb(71, 85, 105); font-size: 1rem;">Identité :</span><span style="color: rgb(71, 85, 105); font-size: 1rem;"> Nom, prénom, date de naissance.</span></li><li><span style="color: rgb(71, 85, 105); font-size: 1rem;">Coordonnées :</span><span style="color: rgb(71, 85, 105); font-size: 1rem;"> Adresse postale, adresse e-mail, numéro de téléphone.</span></li><li><span style="color: rgb(71, 85, 105); font-size: 1rem;">Vie associative :</span><span style="color: rgb(71, 85, 105); font-size: 1rem;"> Date d''adhésion, montant de la cotisation, participation aux événements.</span></li></ul><h3>3. Pourquoi collectons-nous vos données ?</h3><p data-path-to-node="11">Vos données sont utilisées exclusivement pour :</p><ul><li><span style="color: rgb(71, 85, 105); font-size: 1rem;">La gestion administrative de vos adhésions et de vos cotisations.</span></li><li><span style="color: rgb(71, 85, 105); font-size: 1rem;">L''envoi d''informations liées à la vie de l''association (newsletters, convocations aux assemblées générales).</span></li><li><span style="color: rgb(71, 85, 105); font-size: 1rem;">L''organisation des activités et événements de l''association.</span></li></ul><blockquote data-path-to-node="13"><p data-path-to-node="13,0"><b data-path-to-node="13,0" data-index-in-node="0">Note :</b> Vos données ne sont jamais transmises, louées ou vendues à des tiers à des fins commerciales.</p></blockquote><h3>4. Durée de conservation</h3><p data-path-to-node="15">Vos données personnelles sont conservées pendant toute la durée de votre adhésion. En cas de démission ou de non-renouvellement, elles sont archivées pendant <b data-path-to-node="15" data-index-in-node="158">[Exemple : 3 ans]</b> avant d''être définitivement supprimées, sauf obligation légale de conservation (comptabilité).</p><h3>5. Vos droits</h3><p data-path-to-node="17">Conformément à la réglementation, vous disposez d''un droit d''<b data-path-to-node="17" data-index-in-node="61">accès</b>, de <b data-path-to-node="17" data-index-in-node="71">rectification</b>, d''<b data-path-to-node="17" data-index-in-node="88">opposition</b> et de <b data-path-to-node="17" data-index-in-node="105">suppression</b> de vos données.</p><p data-path-to-node="18">Pour exercer ces droits, il vous suffit de nous contacter :</p><b data-path-to-node="19,0,0" data-index-in-node="0" style="color: rgb(71, 85, 105); font-size: 1rem;"><ul><li><b data-path-to-node="19,0,0" data-index-in-node="0" style="color: rgb(71, 85, 105); font-size: 1rem;">Par e-mail :</b><span style="color: rgb(71, 85, 105); font-size: 1rem;"> [votre-email@exemple.com]</span></li><li><b data-path-to-node="19,1,0" data-index-in-node="0" style="color: rgb(71, 85, 105); font-size: 1rem;">Par courrier :</b><span style="color: rgb(71, 85, 105); font-size: 1rem;"> [Adresse de l''association]</span></li></ul></b><h3>6. Sécurité</h3><p data-path-to-node="21">Nous mettons en œuvre des mesures de sécurité techniques (mot de passe, site sécurisé en HTTPS) pour protéger vos données contre tout accès non autorisé.</p></p>', '0606060606', 'email@asso.fr', 'Rodez', '12000', '#0055FF', '#0044CC', '#e6ecfb', '#0F172A', '#475569', '#FFFFFF', '../uploads/logo/logo_6964ceb90ede5.jpg', TRUE);

--
-- Structure de la table `role`
--

CREATE TABLE role (
    id_role INT AUTO_INCREMENT PRIMARY KEY,
    role VARCHAR(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Contenu de la table `role`
--

INSERT INTO role VALUES (1, 'Admin'), (2, 'Membre du bureau'), (3, 'Membre');

--
-- Structure de la table `membre_asso`
--

CREATE TABLE membre_asso (
    id_membre INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(30) NOT NULL,
    prenom VARCHAR(20) NOT NULL,
    identifiant VARCHAR(20) NOT NULL UNIQUE,
    mdp VARCHAR(255) NOT NULL,
    num_tel CHAR(10),
    mail VARCHAR(50),
    id_role INT,
    id_association INT,
    apikey VARCHAR(64),

    CONSTRAINT fk_membre_role
     FOREIGN KEY (id_role) REFERENCES role(id_role)
         ON DELETE RESTRICT,

    CONSTRAINT fk_membre_asso
     FOREIGN KEY (id_association) REFERENCES association(id_association)
         ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
--
-- Données initiales membres
--

INSERT INTO membre_asso (nom, prenom, identifiant, mdp, num_tel, mail, id_role, id_association) VALUES
    ('Hery','Toan','thery','$2a$12$I5zoOLyTomA6r.8rT0kPLO0zNXfAVFoqmGXKyn4Ijpc8bltfRh8qe','0625851532','toan.hery@iut-rodez.fr',1,1),
    ('Robache','Gabriel','grobache','$2a$12$I5zoOLyTomA6r.8rT0kPLO0zNXfAVFoqmGXKyn4Ijpc8bltfRh8qe','0676768721','gabriel.robache@iut-rodez.fr',2,1),
    ('Delpérié','Lola','ldelperie','$2a$12$I5zoOLyTomA6r.8rT0kPLO0zNXfAVFoqmGXKyn4Ijpc8bltfRh8qe','0611223344','lola.delperie@iut-rodez.fr',3,1),
    ('Dumas','Enzo','edumas','$2a$12$I5zoOLyTomA6r.8rT0kPLO0zNXfAVFoqmGXKyn4Ijpc8bltfRh8qe','0678521498','enzo.dumas@iut-rodez.fr',3,1);

--
-- Structure de la table `formulaire`
--

CREATE TABLE formulaire (
    id_formulaire INT AUTO_INCREMENT PRIMARY KEY,
    id_association INT NOT NULL,
    nom VARCHAR(30) NOT NULL,

    CONSTRAINT fk_formulaire_asso
        FOREIGN KEY (id_association) REFERENCES association(id_association)
            ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Données initiales formulaires
--

INSERT INTO formulaire VALUES (1,1,'Formulaire Saison 2024-2025');

--
-- Structure de la table `rubrique`
--

CREATE TABLE rubrique (
    id_rubrique INT AUTO_INCREMENT PRIMARY KEY,
    id_formulaire INT NOT NULL,
    nom_rubrique VARCHAR(255) NOT NULL,
    description TEXT,
    position INT NOT NULL,

    CONSTRAINT fk_rubrique_formulaire
      FOREIGN KEY (id_formulaire) REFERENCES formulaire(id_formulaire)
          ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Données initiales rubrique
--

INSERT INTO rubrique VALUES (1,1,'Identité & Civil','Informations personnelles',1);
INSERT INTO rubrique VALUES (2,1,'Infos Sportives','Détails sur la licence',2);
INSERT INTO rubrique VALUES (3,1,'Documents','Pièces jointes obligatoires',3);

--
-- Structure de la table `champ`
--

CREATE TABLE champ (
    id_champ INT AUTO_INCREMENT PRIMARY KEY,
    id_rubrique INT NOT NULL,
    libelle VARCHAR(255) NOT NULL,
    type VARCHAR(50) NOT NULL,
    obligatoire BOOLEAN DEFAULT FALSE,
    position INT NOT NULL,
    options TEXT,
    texte_aide TEXT,
    nb_max_fichier INT DEFAULT 0,

    CONSTRAINT fk_champ_rubrique
       FOREIGN KEY (id_rubrique) REFERENCES rubrique(id_rubrique)
           ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Données initiales champ
--

INSERT INTO champ (id_champ,id_rubrique,libelle,type,obligatoire,position) VALUES
    (1,1,'Date de naissance','date',TRUE,1),
    (2,1,'Adresse complète','text',TRUE,2),
    (3,1,'Ville','text',TRUE,3);

INSERT INTO champ (id_champ,id_rubrique,libelle,type,obligatoire,position,options) VALUES
    (4,2,'Catégorie','select',TRUE,1,'Sénior,Junior,Cadet,École de Rugby'),
    (5,2,'Poste préféré','text',FALSE,2,NULL),
    (6,2,'Taille de maillot','select',TRUE,3,'S,M,L,XL,XXL');

INSERT INTO champ (id_champ,id_rubrique,libelle,type,obligatoire,position) VALUES
    (7,3,'Certificat médical','file',TRUE,1),
    (8,3,'Photo d''identité','file',FALSE,2);

--
-- Structure de la table `formulaire_remplis`
--

CREATE TABLE formulaire_remplis (
    id_formulaire_remplis INT AUTO_INCREMENT PRIMARY KEY,
    id_membre INT NOT NULL,
    est_complet BOOLEAN DEFAULT FALSE,
    date_creation DATETIME,
    date_maj DATETIME,

    CONSTRAINT fk_form_remplis_utilisateur
        FOREIGN KEY (id_membre) REFERENCES membre_asso(id_membre)
            ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Structure de la table `valeur_champ`
--

CREATE TABLE valeur_champ (
    id_valeur INT AUTO_INCREMENT PRIMARY KEY,
    id_formulaire_remplis INT NOT NULL,
    id_champ INT NOT NULL,
    valeur TEXT,

    CONSTRAINT fk_valeur_formulaire_remplis
      FOREIGN KEY (id_formulaire_remplis) REFERENCES formulaire_remplis(id_formulaire_remplis)
          ON DELETE CASCADE,

    CONSTRAINT fk_valeur_champ
      FOREIGN KEY (id_champ) REFERENCES champ(id_champ)
          ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

ALTER TABLE valeur_champ
    ADD UNIQUE KEY unique_champ_par_formulaire (id_formulaire_remplis, id_champ);

--
-- Structure de la table `fichier_importer`
--

CREATE TABLE fichier_importer (
    id_fichier INT AUTO_INCREMENT PRIMARY KEY,
    id_formulaire_remplis INT NOT NULL,
    id_champ INT NOT NULL,
    chemin_fichier VARCHAR(255) NOT NULL,
    nom_fichier VARCHAR(255) NOT NULL,
    statut_validation ENUM('EN ATTENTE','VALIDE','REFUSE','NON FOURNI') DEFAULT 'NON FOURNI',
    motif_refus VARCHAR(255) NULL,

    CONSTRAINT fk_fichier_formulaire_remplis
      FOREIGN KEY (id_formulaire_remplis) REFERENCES formulaire_remplis(id_formulaire_remplis)
          ON DELETE CASCADE,

    CONSTRAINT fk_fichier_champ
      FOREIGN KEY (id_champ) REFERENCES champ(id_champ)
          ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Structure de la table `type_demande`
--

CREATE TABLE type_demande (
      id_type INT AUTO_INCREMENT PRIMARY KEY,
      nom_type VARCHAR(255) NOT NULL,
      contenu_Obligatoire BOOLEAN DEFAULT FALSE,
      complement ENUM ('informations_standards','aucun') DEFAULT 'aucun'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO type_demande (nom_type, contenu_Obligatoire, complement) VALUES
    ("Correction d'erreur standard", TRUE, 'informations_standards'),
    ("Renseigner information standard", TRUE, 'informations_standards'),
    ("Modification information standard", TRUE, 'informations_standards'),
    ("Recevoir une attestation", FALSE, 'aucun'),
    ("Signaler un dysfonctionnement sur le site", TRUE, 'aucun'),
    ("Suggérer une amélioration sur le site", TRUE, 'aucun');

--
-- Structure de la table `demandes`
--

CREATE TABLE demandes (
      id_demande INT AUTO_INCREMENT PRIMARY KEY,
      id_type INT,
      id_membre INT NOT NULL,
      contenu VARCHAR(255),
      champ ENUM('Prénom','Nom','Mail','Téléphone','aucun') DEFAULT 'aucun',
      status ENUM('EN ATTENTE','VALIDE','REFUSE') DEFAULT 'EN ATTENTE',
      date_ajout TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

      CONSTRAINT fk_demandes_type FOREIGN KEY (id_type)
          REFERENCES type_demande(id_type) ON DELETE CASCADE,

      CONSTRAINT fk_demandes_membre FOREIGN KEY (id_membre)
          REFERENCES membre_asso(id_membre) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO demandes (id_type, id_membre, contenu, champ, status) VALUES

(3, 1, 'J''ai changé de nom de famille suite à un mariage (anciennement Martin). Aujourd''hui c''est Hery', 'nom', 'VALIDE'),
(3, 2, 'Mon numéro de téléphone a changé, merci de mettre à jour. 0785126598', 'num_tel', 'REFUSE'),

(1, 3, 'Il y a une faute de frappe dans mon prénom : Loal au lieu de Lola.', 'prenom', 'VALIDE'),

(4, 2, 'Attestation pour mon employeur.', 'aucun', 'VALIDE'),
(4, 3, NULL, 'aucun', 'EN ATTENTE'),

(5, 1, 'Le bouton de déconnexion ne réagit pas sur l''application mobile Android.', 'aucun', 'EN ATTENTE'),

(6, 2, 'Serait-il possible d''ajouter une section "Boutique" ?', 'aucun', 'EN ATTENTE'),

(2, 1, 'Je n''avais pas fourni mon mail pro lors de l''inscription : toan.hery@iut-rodez.fr', 'mail', 'VALIDE');

-- --------------------------------------------------------

--
-- Fonction pour générer un mot de passe ou identifiant sécurisé
--

DROP FUNCTION IF EXISTS generer_mdp_fort;
DELIMITER //

CREATE FUNCTION generer_mdp_fort(longueur INT)
    RETURNS VARCHAR(255)
    NO SQL
BEGIN

    DECLARE v_lower   VARCHAR(26) DEFAULT 'abcdefghijklmnopqrstuvwxyz';
    DECLARE v_upper   VARCHAR(26) DEFAULT 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
    DECLARE v_digit   VARCHAR(10) DEFAULT '0123456789';
    DECLARE v_special VARCHAR(20) DEFAULT '!#$%&*+/.-_()';
    DECLARE v_all     VARCHAR(100);

    DECLARE v_temp    VARCHAR(255) DEFAULT '';
    DECLARE v_result  VARCHAR(255) DEFAULT '';
    DECLARE v_pos     INT;

    IF longueur < 4 THEN
        SET longueur = 4;
END IF;

    SET v_temp = CONCAT(v_temp, SUBSTRING(v_lower, FLOOR(1 + RAND() * 26), 1));
    SET v_temp = CONCAT(v_temp, SUBSTRING(v_upper, FLOOR(1 + RAND() * 26), 1));
    SET v_temp = CONCAT(v_temp, SUBSTRING(v_digit, FLOOR(1 + RAND() * 10), 1));
    SET v_temp = CONCAT(v_temp, SUBSTRING(v_special, FLOOR(1 + RAND() * CHAR_LENGTH(v_special)), 1));

    SET v_all = CONCAT(v_lower, v_upper, v_digit, v_special);

    WHILE CHAR_LENGTH(v_temp) < longueur DO
        SET v_temp = CONCAT(v_temp, SUBSTRING(v_all, FLOOR(1 + RAND() * CHAR_LENGTH(v_all)), 1));
END WHILE;

    WHILE CHAR_LENGTH(v_temp) > 0 DO
        SET v_pos = FLOOR(1 + RAND() * CHAR_LENGTH(v_temp));
        SET v_result = CONCAT(v_result, SUBSTRING(v_temp, v_pos, 1));
        SET v_temp = CONCAT(SUBSTRING(v_temp,1,v_pos-1),SUBSTRING(v_temp,v_pos+1));
END WHILE;

RETURN v_result;

END//
DELIMITER ;

-- --------------------------------------------------------

--
-- Trigger : création automatique identifiant + mot de passe
--

DROP TRIGGER IF EXISTS trg_creation_membre_auto;
DELIMITER //

CREATE TRIGGER trg_creation_membre_auto
    BEFORE INSERT ON membre_asso
    FOR EACH ROW
BEGIN

    IF NEW.identifiant IS NULL OR NEW.identifiant = '' THEN
        SET NEW.identifiant = CONCAT('user_', generer_mdp_fort(5));
END IF;

IF NEW.mdp IS NULL OR NEW.mdp = '' THEN
        SET NEW.mdp = generer_mdp_fort(8);
END IF;

END//

DELIMITER ;

--
-- Trigger gestion dates création formulaire
--

DROP TRIGGER IF EXISTS date_creation_form_remplis;
DELIMITER //

CREATE TRIGGER date_creation_form_remplis
    BEFORE INSERT ON formulaire_remplis
    FOR EACH ROW
BEGIN

    IF NEW.date_creation IS NULL THEN
        SET NEW.date_creation = NOW();
END IF;

IF NEW.date_maj IS NULL THEN
        SET NEW.date_maj = NOW();
END IF;

END//

DELIMITER ;

--
-- Trigger mise à jour date modification formulaire
--

DROP TRIGGER IF EXISTS maj_date_form_remplis;
DELIMITER //

CREATE TRIGGER maj_date_form_remplis
    BEFORE UPDATE ON formulaire_remplis
    FOR EACH ROW
BEGIN

    SET NEW.date_maj = NOW();
    SET NEW.date_creation = OLD.date_creation;

END//

DELIMITER ;

-- --------------------------------------------------------
-- Trigger : Limiter le nombre de demandes à 30 par membre
-- --------------------------------------------------------

DROP TRIGGER IF EXISTS trg_limite_demandes_membre;
DELIMITER //

CREATE TRIGGER trg_limite_demandes_membre
    BEFORE INSERT ON demandes
    FOR EACH ROW
BEGIN
    DECLARE total_demandes INT;

    -- On compte combien de demandes ce membre a déjà déposées
    SELECT COUNT(*) INTO total_demandes
    FROM demandes
    WHERE id_membre = NEW.id_membre;

    -- Si le quota est atteint, on lève une erreur SQL
    IF total_demandes >= 30 THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Limite de 30 demandes par utilisateur atteinte.';
END IF;
END//

DELIMITER ;