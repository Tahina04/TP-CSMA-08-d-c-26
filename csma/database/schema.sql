PRAGMA foreign_keys = ON;

CREATE TABLE users (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  nom TEXT NOT NULL,
  email TEXT NOT NULL UNIQUE,
  mot_de_passe TEXT NOT NULL,
  role TEXT NOT NULL DEFAULT 'utilisateur'
       CHECK (role IN ('utilisateur','gestionnaire','administrateur'))
);

CREATE TABLE patients (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  nom TEXT NOT NULL,
  prenom TEXT NOT NULL,
  date_naissance TEXT NOT NULL,
  telephone TEXT,
  adresse TEXT,
  actif INTEGER NOT NULL DEFAULT 1,
  cree_le TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE medicaments (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  nom TEXT NOT NULL,
  forme TEXT NOT NULL,
  dosage TEXT,
  stock INTEGER NOT NULL DEFAULT 0 CHECK (stock >= 0),
  seuil_alerte INTEGER NOT NULL DEFAULT 10,
  date_expiration TEXT
);

CREATE TABLE dispensations (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  patient_id INTEGER NOT NULL REFERENCES patients(id),
  medicament_id INTEGER NOT NULL REFERENCES medicaments(id),
  user_id INTEGER NOT NULL REFERENCES users(id),
  quantite INTEGER NOT NULL CHECK (quantite > 0),
  date_dispensation TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE approvisionnements (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  medicament_id INTEGER NOT NULL REFERENCES medicaments(id),
  user_id INTEGER NOT NULL REFERENCES users(id),
  quantite INTEGER NOT NULL CHECK (quantite > 0),
  date_approvisionnement TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);
