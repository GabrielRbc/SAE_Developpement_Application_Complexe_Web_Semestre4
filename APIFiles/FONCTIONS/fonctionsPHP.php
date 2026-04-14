<?php

/**
 * Récupère un membre à partir de sa clé API brute.
 * Hache la clé fournie en SHA-256 pour la comparer avec la base de données.
 *
 * @param PDO $pdo Instance de connexion à la base de données.
 * @param string|null $rawApikey La clé API en clair envoyée par le client.
 * @return array|null Les informations du membre (id, nom, prenom, tel, mail, role) ou null si non trouvé.
 */
function getMembreByApiKey(PDO $pdo, ?string $rawApikey): ?array {
    if (empty($rawApikey)) return null;

    // Hachage de la clé reçue pour comparaison avec le hash stocké
    $hashedKey = hash('sha256', $rawApikey);

    $sql = "SELECT m.id_membre, m.nom, m.prenom, m.num_tel, m.mail, r.role 
            FROM membre_asso m
            JOIN role r ON r.id_role = m.id_role
            WHERE m.apikey = ?";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$hashedKey]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    return $user ?: null;
}

/**
 * Authentifie un utilisateur et renvoie une nouvelle clé API (Rotation).
 * La clé est hachée avant stockage, mais renvoyée en clair pour Android.
 * * @param PDO $pdo Instance de connexion.
 * @param array|null $data Données contenant 'identifiant' et 'password'.
 * @return void Réponse JSON : 200 (Succès + apikey), 400/401 (Erreur client), 500 (Erreur serveur).
 */
function login(PDO $pdo, ?array $data): void {
    try {
        if ($data === null || empty($data['identifiant']) || empty($data['password'])) {
            sendJson(["status" => "KO", "message" => "Identifiants manquants"], 400);
            return;
        }

        $sql = "SELECT id_membre, mdp FROM membre_asso WHERE identifiant = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$data['identifiant']]);
        $user = $stmt->fetch();

        if (!$user || !password_verify($data['password'], $user['mdp'])) {
            sendJson(["status" => "KO", "message" => "Identifiants incorrects"], 401);
            return;
        }

        // --- MÉCANISME DE ROTATION DE CLÉ ---
        // Génération d'une nouvelle clé aléatoire de 64 caractères hexa
        $rawApikey = bin2hex(random_bytes(32));
        $hashedApikey = hash('sha256', $rawApikey);

        $update = $pdo->prepare("UPDATE membre_asso SET apikey = ? WHERE id_membre = ?");
        $update->execute([$hashedApikey, $user['id_membre']]);

        sendJson([
            "status" => "OK",
            "apikey" => $rawApikey
        ], 200);

    } catch (PDOException $e) {
        sendJson([
            "status" => "KO",
            "message" => "Erreur de base de données"
        ], 500);
    } catch (Exception $e) {
        sendJson(["status" => "KO", "message" => "Erreur interne"], 500);
    }
}

/**
 * Récupère les informations d'identité simplifiées d'un utilisateur.
 * * @param PDO $pdo Instance de connexion.
 * @param string $apikey Clé API de l'utilisateur.
 */
function getInformation(PDO $pdo, string $apikey): void {
    try {
        $user = getMembreByApiKey($pdo, $apikey);

        if (!$user) {
            sendJson(["status" => "KO", "message" => "Authentification échouée"], 401);
            return;
        }

        sendJson([
            "status" => "OK",
            "nom" => $user['nom'],
            "prenom" => $user['prenom'],
            "role" => $user['role']
        ], 200);

    } catch (PDOException $e) {
        sendJson([
            "status" => "KO",
            "message" => "Erreur de base de données"
        ], 500);
    } catch (Exception $e) {
        sendJson(["status" => "KO", "message" => "Erreur interne"], 500);
    }
}

/**
 * Récupère la liste des types de demandes disponibles.
 * @param PDO $pdo Instance de connexion.
 * @param string $apikey Clé API de l'utilisateur.
 */
function getTypeDemandes(PDO $pdo, string $apikey): void {
    try {
        $user = getMembreByApiKey($pdo, $apikey);

        if (!$user) {
            sendJson(["status" => "KO", "message" => "Authentification échouée (Clé API invalide)"], 401);
            return;
        }

        $sql = "SELECT id_type, nom_type, contenu_Obligatoire, complement FROM type_demande";
        $stmt = $pdo->prepare($sql);
        $stmt->execute();

        $types = $stmt->fetchAll(PDO::FETCH_ASSOC);

        sendJson([
            "status" => "OK",
            "types" => $types
        ], 200);

    } catch (PDOException $e) {
        sendJson([
            "status" => "KO",
            "message" => "Erreur de base de données"
        ], 500);
    } catch (Exception $e) {
        sendJson(["status" => "KO", "message" => "Erreur interne"], 500);
    }
}

/**
 * Récupère l'historique des demandes du membre connecté.
 * * @param PDO $pdo Instance de connexion.
 * @param string $apikey Clé API de l'utilisateur.
 */
function getMesDemandes(PDO $pdo, string $apikey): void {
    try {
        $user = getMembreByApiKey($pdo, $apikey);
        if (!$user) {
            sendJson(["status" => "KO", "message" => "Authentification échouée"], 401);
            return;
        }

        $sql = "SELECT d.id_demande, d.id_type, t.nom_type as nom, d.date_ajout, d.status
                FROM demandes d
                LEFT JOIN type_demande t ON d.id_type = t.id_type
                WHERE d.id_membre = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$user['id_membre']]);

        sendJson(["status" => "OK", "demandes" => $stmt->fetchAll(PDO::FETCH_ASSOC)], 200);
    } catch (PDOException $e) {
        sendJson([
            "status" => "KO",
            "message" => "Erreur de base de données"
        ], 500);
    } catch (Exception $e) {
        sendJson(["status" => "KO", "message" => "Erreur interne"], 500);
    }
}

/**
 * Enregistre une nouvelle demande pour le membre authentifié.
 * * @param PDO $pdo Instance de connexion.
 * @param array|null $body Données contenant 'apikey' et 'contenu'.
 */
function setDemande(PDO $pdo, ?array $body): void {
    try {
        if ($body === null) {
            sendJson(["status" => "KO", "message" => "Aucune données à ajouter"], 400);
            return;
        }

        $user = getMembreByApiKey($pdo, $body['apikey'] ?? '');
        if (!$user) {
            sendJson(["status" => "KO", "message" => "Authentification échouée"], 401);
            return;
        }

        $sql = "INSERT INTO demandes (id_type, id_membre, contenu, champ) VALUES(?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$body['id_type'] ?? null, $user['id_membre'], $body['contenu'] ?? null, $body['champ'] ?? 'aucun']);

        sendJson(["status" => "OK", "message" => "Demande enregistrée"], 200);
    } catch (PDOException $e) {
        if ($e->getCode() == '45000') {
            sendJson(["status" => "KO", "message" => $e->getMessage()], 400);
        } else {
            sendJson(["status" => "KO", "message" => "Erreur base de données"], 500);
        }
    }
}

/**
 * Récupère le profil complet de l'utilisateur connecté.
 * * @param PDO $pdo Instance de connexion.
 * @param string $apikey Clé API de l'utilisateur.
 */
function getFiche(PDO $pdo, string $apikey): void {
    try {
        $user = getMembreByApiKey($pdo, $apikey);

        if (!$user) {
            sendJson(["status" => "KO", "message" => "Utilisateur introuvable"], 401);
            return;
        }

        sendJson([
            "status" => "OK",
            "nom" => $user['nom'],
            "prenom" => $user['prenom'],
            "num_tel" => $user['num_tel'],
            "mail" => $user['mail'],
            "role" => $user['role']
        ], 200);

    } catch (PDOException $e) {
        sendJson([
            "status" => "KO",
            "message" => "Erreur de base de données"
        ], 500);
    } catch (Exception $e) {
        sendJson(["status" => "KO", "message" => "Erreur interne"], 500);
    }
}

/**
 * Récupère les détails d'une demande spécifique (vérifie l'appartenance).
 * * @param PDO $pdo Instance de connexion.
 * @param string $apikey Clé API de l'utilisateur.
 * @param int $id_demande Identifiant de la demande.
 */
function getMaDemande(PDO $pdo, string $apikey, int $id_demande): void {
    try {
        $user = getMembreByApiKey($pdo, $apikey);

        if (!$user) {
            sendJson(["status" => "KO", "message" => "Apikey invalide"], 401);
            return;
        }

        $sql = "SELECT t.nom_type as nom, d.contenu, d.status, d.date_ajout
                FROM demandes d
                LEFT JOIN type_demande t ON d.id_type = t.id_type
                WHERE d.id_membre = ? AND d.id_demande = ?";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([$user['id_membre'], $id_demande]);
        $demande = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$demande) {
            sendJson(["status" => "KO", "message" => "Demande introuvable"], 404);
            return;
        }

        sendJson(["status" => "OK", "demandes" => [$demande]], 200);

    } catch (PDOException $e) {
        sendJson([
            "status" => "KO",
            "message" => "Erreur de base de données"
        ], 500);
    } catch (Exception $e) {
        sendJson(["status" => "KO", "message" => "Erreur interne"], 500);
    }
}