INSERT INTO patients (nom, prenom, date_naissance, telephone, adresse) VALUES
('Rakoto','Jean','1985-03-12','034 11 222 33','Analakely'),
('Rasoa','Marie','1992-07-01','032 44 555 66','Ambohijatovo'),
('Andry','Tahiry','2001-11-23','033 77 888 99','Isotry');

INSERT INTO medicaments (nom, forme, dosage, stock, seuil_alerte, date_expiration) VALUES
('Paracétamol','Comprimé','500 mg',200,50,'2027-06-30'),
('Amoxicilline','Gélule','500 mg',80,30,'2027-01-15'),
('Sirop antitussif','Sirop','100 ml',15,20,'2026-12-31'),
('Vitamine C','Comprimé','1 g',40,10,'2026-06-30');

-- Comptes de démonstration (mots de passe hachés avec password_hash)
INSERT INTO users (nom, email, mot_de_passe, role) VALUES
('Admin','admin@csma.mg','$2y$10$OOX14oU7r/3usMLs/JnoEuQlKGKzOr5txzeQP92So/m1cVQIUmP6.','administrateur'),
('Gestionnaire','gest@csma.mg','$2y$10$VdCK3fdPsSsmiJOx9nivMeYZ1SBkCN/QrcP8Z2ekoWsJ18Ib4kAVm','gestionnaire'),
('Infirmier','user@csma.mg','$2y$10$MxqoQd1FZ67Msqa1vD0zVeJONWhu5o32fWxeGhHvePCyQQ1E7M.wW','utilisateur');
