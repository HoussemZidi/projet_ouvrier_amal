CREATE DATABASE IF NOT EXISTS tt_smart_choice CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE tt_smart_choice;

CREATE TABLE IF NOT EXISTS offres (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nom_offre VARCHAR(120) NOT NULL,
    technologie ENUM('ADSL', 'VDSL', 'Fibre') NOT NULL,
    debit INT UNSIGNED NOT NULL,
    prix DECIMAL(7,2) NOT NULL,
    engagement VARCHAR(50) NOT NULL,
    installation VARCHAR(100) NOT NULL,
    ideal_pour VARCHAR(180) NOT NULL,
    description TEXT NOT NULL,
    avantages JSON NOT NULL,
    active BOOLEAN NOT NULL DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS contacts (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(120) NOT NULL,
    email VARCHAR(190) NOT NULL,
    telephone VARCHAR(30) NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO offres (nom_offre, technologie, debit, prix, engagement, installation, ideal_pour, description, avantages) VALUES
('Fixe Jdid 20 Méga', 'ADSL', 20, 29.90, '12 mois', 'Standard', 'Navigation et réseaux sociaux', 'Une connexion essentielle à prix maîtrisé.', '["Budget léger", "Internet illimité", "Assistance technique"]'),
('Rapido 50 Méga', 'VDSL', 50, 44.90, '12 mois', 'Standard', 'Familles et streaming HD', 'Le bon équilibre entre vitesse et budget.', '["Streaming HD", "Multi-appareils", "Internet illimité"]'),
('Fibre 100 Méga', 'Fibre', 100, 59.90, '12 mois', 'Fibre incluse', 'Télétravail et divertissement', 'Une fibre fluide pour tous les usages du foyer.', '["Très haut débit", "Visioconférence stable", "Streaming 4K"]'),
('Fibre 300 Méga', 'Fibre', 300, 79.90, '12 mois', 'Fibre incluse', 'Familles nombreuses et gaming', 'La performance pour les foyers très connectés.', '["Gaming faible latence", "Nombreux appareils", "Téléchargements rapides"]'),
('Fibre Premium 500 Méga', 'Fibre', 500, 99.90, '12 mois', 'Prioritaire', 'Usages intensifs et professionnels', 'La puissance maximale sans compromis.', '["Débit premium", "Foyer ultra-connecté", "Support prioritaire"]');

