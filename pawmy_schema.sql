SET FOREIGN_KEY_CHECKS = 0;
SET NAMES utf8mb4;

DROP TABLE IF EXISTS notifications;
DROP TABLE IF EXISTS pet_sitter_profiles;
DROP TABLE IF EXISTS reviews;
DROP TABLE IF EXISTS care_requests;
DROP TABLE IF EXISTS access_shares;
DROP TABLE IF EXISTS pending_invitations;
DROP TABLE IF EXISTS documents;
DROP TABLE IF EXISTS reminders;
DROP TABLE IF EXISTS events;
DROP TABLE IF EXISTS animal_infos;
DROP TABLE IF EXISTS animal_photos;
DROP TABLE IF EXISTS animals;
DROP TABLE IF EXISTS user_photos;
DROP TABLE IF EXISTS user_roles;
DROP TABLE IF EXISTS users;
DROP TABLE IF EXISTS breeds;
DROP TABLE IF EXISTS species;
DROP TABLE IF EXISTS roles;

CREATE TABLE roles (
    id TINYINT UNSIGNED NOT NULL AUTO_INCREMENT,
    libelle ENUM('visiteur','proprietaire','proche','pet_sitter','moderateur','admin') NOT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_roles_libelle (libelle)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE species (
    id SMALLINT UNSIGNED NOT NULL AUTO_INCREMENT,
    libelle VARCHAR(50) NOT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_species_libelle (libelle)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE breeds (
    id SMALLINT UNSIGNED NOT NULL AUTO_INCREMENT,
    species_id SMALLINT UNSIGNED NOT NULL,
    libelle VARCHAR(100) NOT NULL,
    PRIMARY KEY (id),
    KEY idx_breeds_species (species_id),
    CONSTRAINT fk_breeds_species FOREIGN KEY (species_id)
        REFERENCES species (id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE users (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    nom VARCHAR(102) NOT NULL,
    prenom VARCHAR(50) NOT NULL,
    email VARCHAR(320) NOT NULL,
    password VARCHAR(255) NOT NULL,
    telephone VARCHAR(20) DEFAULT NULL,
    pays CHAR(2) NOT NULL DEFAULT 'FR',
    two_fa_enabled TINYINT(1) NOT NULL DEFAULT 0,
    email_verified_at DATETIME DEFAULT NULL,
    newsletter_optin TINYINT(1) NOT NULL DEFAULT 0,
    statut ENUM('actif','suspendu','supprime') NOT NULL DEFAULT 'actif',
    deleted_at DATETIME DEFAULT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_users_email (email),
    KEY idx_users_statut (statut)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE user_roles (
    user_id BIGINT UNSIGNED NOT NULL,
    role_id TINYINT UNSIGNED NOT NULL,
    assigned_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (user_id, role_id),
    CONSTRAINT fk_user_roles_user FOREIGN KEY (user_id)
        REFERENCES users (id) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_user_roles_role FOREIGN KEY (role_id)
        REFERENCES roles (id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE user_photos (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    user_id BIGINT UNSIGNED NOT NULL,
    url VARCHAR(500) NOT NULL,
    type_mime VARCHAR(100) NOT NULL,
    taille_octets INT UNSIGNED NOT NULL,
    is_profile TINYINT(1) NOT NULL DEFAULT 0,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_user_photos_user (user_id),
    CONSTRAINT fk_user_photos_user FOREIGN KEY (user_id)
        REFERENCES users (id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE animals (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    owner_id BIGINT UNSIGNED NOT NULL,
    species_id SMALLINT UNSIGNED NOT NULL,
    breed_id SMALLINT UNSIGNED DEFAULT NULL,
    nom VARCHAR(50) NOT NULL,
    date_naissance DATE DEFAULT NULL,
    sexe ENUM('male','femelle','inconnu') NOT NULL DEFAULT 'inconnu',
    poids DECIMAL(5,2) DEFAULT NULL,
    description TEXT DEFAULT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    deleted_at DATETIME DEFAULT NULL,
    PRIMARY KEY (id),
    KEY idx_animals_owner (owner_id),
    KEY idx_animals_species (species_id),
    KEY idx_animals_breed (breed_id),
    CONSTRAINT fk_animals_owner FOREIGN KEY (owner_id)
        REFERENCES users (id) ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT fk_animals_species FOREIGN KEY (species_id)
        REFERENCES species (id) ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT fk_animals_breed FOREIGN KEY (breed_id)
        REFERENCES breeds (id) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE animal_photos (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    animal_id BIGINT UNSIGNED NOT NULL,
    uploaded_by BIGINT UNSIGNED NOT NULL,
    url VARCHAR(500) NOT NULL,
    type_mime VARCHAR(100) NOT NULL,
    taille_octets INT UNSIGNED NOT NULL,
    is_profile TINYINT(1) NOT NULL DEFAULT 0,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_animal_photos_animal (animal_id),
    KEY idx_animal_photos_uploader (uploaded_by),
    CONSTRAINT fk_animal_photos_animal FOREIGN KEY (animal_id)
        REFERENCES animals (id) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_animal_photos_uploader FOREIGN KEY (uploaded_by)
        REFERENCES users (id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE animal_infos (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    animal_id BIGINT UNSIGNED NOT NULL,
    type ENUM('vaccin','traitement','allergie','alimentation','autre') NOT NULL,
    titre VARCHAR(100) NOT NULL,
    description TEXT DEFAULT NULL,
    date_info DATE DEFAULT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_animal_infos_animal (animal_id),
    CONSTRAINT fk_animal_infos_animal FOREIGN KEY (animal_id)
        REFERENCES animals (id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE events (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    animal_id BIGINT UNSIGNED NOT NULL,
    created_by BIGINT UNSIGNED NOT NULL,
    type ENUM('vaccin','traitement','rendez_vous','soin','autre') NOT NULL,
    titre VARCHAR(100) NOT NULL,
    description TEXT DEFAULT NULL,
    date_evenement DATE NOT NULL,
    statut ENUM('a_venir','termine') NOT NULL DEFAULT 'a_venir',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_events_animal (animal_id),
    KEY idx_events_creator (created_by),
    KEY idx_events_date (date_evenement),
    CONSTRAINT fk_events_animal FOREIGN KEY (animal_id)
        REFERENCES animals (id) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_events_creator FOREIGN KEY (created_by)
        REFERENCES users (id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE reminders (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    animal_id BIGINT UNSIGNED NOT NULL,
    user_id BIGINT UNSIGNED NOT NULL,
    event_id BIGINT UNSIGNED DEFAULT NULL,
    titre VARCHAR(150) NOT NULL,
    description TEXT DEFAULT NULL,
    date_rappel DATETIME NOT NULL,
    type ENUM('vaccin','traitement','rendez_vous','soin','autre') NOT NULL DEFAULT 'autre',
    statut ENUM('pending','done','cancelled') NOT NULL DEFAULT 'pending',
    recurrence ENUM('aucune','quotidienne','mensuelle','annuelle') NOT NULL DEFAULT 'aucune',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_reminders_animal (animal_id),
    KEY idx_reminders_user (user_id),
    KEY idx_reminders_event (event_id),
    KEY idx_reminders_date (date_rappel),
    CONSTRAINT fk_reminders_animal FOREIGN KEY (animal_id)
        REFERENCES animals (id) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_reminders_user FOREIGN KEY (user_id)
        REFERENCES users (id) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_reminders_event FOREIGN KEY (event_id)
        REFERENCES events (id) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE documents (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    animal_id BIGINT UNSIGNED NOT NULL,
    uploaded_by BIGINT UNSIGNED NOT NULL,
    titre VARCHAR(150) NOT NULL,
    type ENUM('carnet_sante','ordonnance','analyse','assurance','autre') NOT NULL DEFAULT 'autre',
    url VARCHAR(500) NOT NULL,
    type_mime VARCHAR(100) NOT NULL,
    taille_octets INT UNSIGNED NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_documents_animal (animal_id),
    KEY idx_documents_uploader (uploaded_by),
    CONSTRAINT fk_documents_animal FOREIGN KEY (animal_id)
        REFERENCES animals (id) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_documents_uploader FOREIGN KEY (uploaded_by)
        REFERENCES users (id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE pending_invitations (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    email VARCHAR(320) NOT NULL,
    token VARCHAR(64) NOT NULL,
    animal_id BIGINT UNSIGNED NOT NULL,
    invited_by BIGINT UNSIGNED NOT NULL,
    permissions JSON NOT NULL,
    expires_at DATETIME NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_pending_token (token),
    KEY idx_pending_email (email),
    KEY idx_pending_animal (animal_id),
    CONSTRAINT fk_pending_animal FOREIGN KEY (animal_id)
        REFERENCES animals (id) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_pending_inviter FOREIGN KEY (invited_by)
        REFERENCES users (id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE access_shares (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    animal_id BIGINT UNSIGNED NOT NULL,
    owner_id BIGINT UNSIGNED NOT NULL,
    guest_id BIGINT UNSIGNED DEFAULT NULL,
    invitation_id BIGINT UNSIGNED DEFAULT NULL,
    perm_lecture TINYINT(1) NOT NULL DEFAULT 1,
    perm_notes TINYINT(1) NOT NULL DEFAULT 0,
    perm_documents TINYINT(1) NOT NULL DEFAULT 0,
    perm_rappels TINYINT(1) NOT NULL DEFAULT 0,
    perm_modification TINYINT(1) NOT NULL DEFAULT 0,
    duree_type ENUM('permanent','temporaire') NOT NULL DEFAULT 'permanent',
    date_expiration DATETIME DEFAULT NULL,
    statut ENUM('en_attente','actif','expire','revoque') NOT NULL DEFAULT 'en_attente',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_access_animal (animal_id),
    KEY idx_access_owner (owner_id),
    KEY idx_access_guest (guest_id),
    KEY idx_access_invitation (invitation_id),
    CONSTRAINT fk_access_animal FOREIGN KEY (animal_id)
        REFERENCES animals (id) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_access_owner FOREIGN KEY (owner_id)
        REFERENCES users (id) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_access_guest FOREIGN KEY (guest_id)
        REFERENCES users (id) ON DELETE SET NULL ON UPDATE CASCADE,
    CONSTRAINT fk_access_invitation FOREIGN KEY (invitation_id)
        REFERENCES pending_invitations (id) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE care_requests (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    animal_id BIGINT UNSIGNED NOT NULL,
    owner_id BIGINT UNSIGNED NOT NULL,
    recipient_id BIGINT UNSIGNED NOT NULL,
    date_debut DATE NOT NULL,
    date_fin DATE NOT NULL,
    lieu_garde ENUM('domicile_proprietaire','domicile_gardien') DEFAULT NULL,
    consignes TEXT DEFAULT NULL,
    statut ENUM('en_attente','acceptee','refusee','annulee') NOT NULL DEFAULT 'en_attente',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_care_animal (animal_id),
    KEY idx_care_owner (owner_id),
    KEY idx_care_recipient (recipient_id),
    CONSTRAINT chk_care_dates CHECK (date_fin >= date_debut),
    CONSTRAINT fk_care_animal FOREIGN KEY (animal_id)
        REFERENCES animals (id) ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT fk_care_owner FOREIGN KEY (owner_id)
        REFERENCES users (id) ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT fk_care_recipient FOREIGN KEY (recipient_id)
        REFERENCES users (id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE reviews (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    care_request_id BIGINT UNSIGNED NOT NULL,
    author_id BIGINT UNSIGNED NOT NULL,
    note TINYINT UNSIGNED NOT NULL,
    commentaire TEXT DEFAULT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_review_care (care_request_id),
    KEY idx_review_author (author_id),
    CONSTRAINT chk_review_note CHECK (note BETWEEN 1 AND 5),
    CONSTRAINT fk_review_care FOREIGN KEY (care_request_id)
        REFERENCES care_requests (id) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_review_author FOREIGN KEY (author_id)
        REFERENCES users (id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE pet_sitter_profiles (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    user_id BIGINT UNSIGNED NOT NULL,
    description TEXT DEFAULT NULL,
    experience TEXT DEFAULT NULL,
    service_home_boarding TINYINT(1) NOT NULL DEFAULT 0,
    service_promenade TINYINT(1) NOT NULL DEFAULT 0,
    service_visite TINYINT(1) NOT NULL DEFAULT 0,
    disponibilites TEXT DEFAULT NULL,
    zone_geographique VARCHAR(255) DEFAULT NULL,
    animaux_acceptes TEXT DEFAULT NULL,
    validation_status ENUM('pending','approved','rejected') NOT NULL DEFAULT 'pending',
    validated_by BIGINT UNSIGNED DEFAULT NULL,
    validated_at DATETIME DEFAULT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_pet_sitter_user (user_id),
    KEY idx_pet_sitter_status (validation_status),
    KEY idx_pet_sitter_validator (validated_by),
    CONSTRAINT fk_pet_sitter_user FOREIGN KEY (user_id)
        REFERENCES users (id) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_pet_sitter_validator FOREIGN KEY (validated_by)
        REFERENCES users (id) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE notifications (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    user_id BIGINT UNSIGNED NOT NULL,
    type ENUM('rappel','demande_garde','acces_partage','invitation','system') NOT NULL,
    titre VARCHAR(150) NOT NULL,
    corps TEXT DEFAULT NULL,
    entity_type VARCHAR(50) DEFAULT NULL,
    entity_id BIGINT UNSIGNED DEFAULT NULL,
    lu TINYINT(1) NOT NULL DEFAULT 0,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_notif_user (user_id),
    KEY idx_notif_lu (user_id, lu),
    CONSTRAINT fk_notif_user FOREIGN KEY (user_id)
        REFERENCES users (id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO roles (libelle) VALUES
('visiteur'), ('proprietaire'), ('proche'), ('pet_sitter'), ('moderateur'), ('admin');

INSERT INTO species (libelle) VALUES
('Chien'), ('Chat'), ('Lapin'), ('Oiseau'), ('Rongeur'), ('Reptile'), ('Poisson'), ('Autre');

SET FOREIGN_KEY_CHECKS = 1;
