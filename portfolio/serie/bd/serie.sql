--creation bd

-- exercice 1

CREATE TABLE Genre(
   Id_Genre INT,
   libelle VARCHAR(50),
   PRIMARY KEY(Id_Genre)
);

CREATE TABLE Personne(
   id_pers VARCHAR(50),
   nom VARCHAR(50),
   prenom VARCHAR(50),
   PRIMARY KEY(id_pers)
);

CREATE TABLE doubleur(
   Id_doubleur INT,
   id_pers VARCHAR(50) NOT NULL,
   PRIMARY KEY(Id_doubleur),
   UNIQUE(id_pers),
   FOREIGN KEY(id_pers) REFERENCES Personne(id_pers)
);

CREATE TABLE realisateur(
   Id_realisateur INT,
   id_pers VARCHAR(50) NOT NULL,
   PRIMARY KEY(Id_realisateur),
   UNIQUE(id_pers),
   FOREIGN KEY(id_pers) REFERENCES Personne(id_pers)
);

CREATE TABLE createur(
   Id_createur INT,
   id_pers VARCHAR(50) NOT NULL,
   PRIMARY KEY(Id_createur),
   UNIQUE(id_pers),
   FOREIGN KEY(id_pers) REFERENCES Personne(id_pers)
);

CREATE TABLE scenariste(
   Id_scenariste INT,
   id_pers VARCHAR(50) NOT NULL,
   PRIMARY KEY(Id_scenariste),
   UNIQUE(id_pers),
   FOREIGN KEY(id_pers) REFERENCES Personne(id_pers)
);

CREATE TABLE acteur(
   Id_acteur INT,
   id_pers VARCHAR(50) NOT NULL,
   PRIMARY KEY(Id_acteur),
   UNIQUE(id_pers),
   FOREIGN KEY(id_pers) REFERENCES Personne(id_pers)
);

CREATE TABLE producteur(
   Id_producteur INT,
   id_pers VARCHAR(50) NOT NULL,
   PRIMARY KEY(Id_producteur),
   UNIQUE(id_pers),
   FOREIGN KEY(id_pers) REFERENCES Personne(id_pers)
);

CREATE TABLE Pays(
   num_pays VARCHAR(50),
   nom_pays VARCHAR(50),
   PRIMARY KEY(num_pays)
);

CREATE TABLE position_(
   Id_position INT,
   lib_pos VARCHAR(50),
   PRIMARY KEY(Id_position)
);

CREATE TABLE Serie(
   id_serie VARCHAR(50),
   titre_fr VARCHAR(100),
   titre_vo VARCHAR(100),
   annee_creation INT NOT NULL,
   nb_saisons INT NOT NULL,
   nb_episodes INT NOT NULL,
   duree_episode INT NOT NULL,
   date_debut_tournage DATE NOT NULL,
   date_fin_tournage DATE NOT NULL,
   image VARCHAR(255),
   resume TEXT,
   Id_createur INT NOT NULL,
   Id_Genre INT NOT NULL,
   num_pays VARCHAR(50) NOT NULL,
   PRIMARY KEY(id_serie),
   FOREIGN KEY(Id_createur) REFERENCES createur(Id_createur),
   FOREIGN KEY(Id_Genre) REFERENCES Genre(Id_Genre),
   FOREIGN KEY(num_pays) REFERENCES Pays(num_pays),
   CHECK (annee_creation > 0 AND annee_creation < EXTRACT(YEAR FROM CURRENT_DATE)),
   CHECK (nb_saisons > 0),
   CHECK (nb_episodes > 0),
   CHECK (date_debut_tournage < date_fin_tournage)
);

CREATE TABLE saison(
   id_serie VARCHAR(50),
   num_saison INT,
   nb_episodes INT NOT NULL,
   date_debut_tournage DATE,
   date_fin_tournage DATE,
   PRIMARY KEY(id_serie, num_saison),
   FOREIGN KEY(id_serie) REFERENCES Serie(id_serie),
   CHECK (num_saison > 0),
   CHECK (nb_episodes > 0)
);

CREATE TABLE episode(
   id_serie VARCHAR(50),
   num_saison INT,
   num_episode INT,
   titre VARCHAR(50),
   titre_fr VARCHAR(50),
   date_diff DATE,
   date_diff_fr DATE,
   resume TEXT,
   image VARCHAR(255),
   url_video VARCHAR(255),
   PRIMARY KEY(id_serie, num_saison, num_episode),
   FOREIGN KEY(id_serie, num_saison) REFERENCES saison(id_serie, num_saison),
   CHECK (num_episode > 0)
);

CREATE TABLE chaine(
   Id_chaine INT,
   nom VARCHAR(50),
   num_chaine INT,
   num_pays VARCHAR(50) NOT NULL,
   PRIMARY KEY(Id_chaine),
   FOREIGN KEY(num_pays) REFERENCES Pays(num_pays)
);

CREATE TABLE personnage(
   Id_personnage INT,
   nom VARCHAR(100),
   desc_ VARCHAR(500),
   id_pers VARCHAR(50) NOT NULL,
   PRIMARY KEY(Id_personnage),
   UNIQUE(id_pers),
   FOREIGN KEY(id_pers) REFERENCES Personne(id_pers)
);

CREATE TABLE interprete(
   Id_personnage INT,
   id_serie VARCHAR(50),
   num_saison INT,
   num_episode INT,
   guest_star VARCHAR(50),
   Id_acteur INT NOT NULL,
   Id_doubleur INT,
   PRIMARY KEY(Id_personnage, id_serie, num_saison, num_episode),
   FOREIGN KEY(Id_personnage) REFERENCES personnage(Id_personnage),
   FOREIGN KEY(id_serie, num_saison, num_episode) REFERENCES episode(id_serie, num_saison, num_episode),
   FOREIGN KEY(Id_acteur) REFERENCES acteur(Id_acteur),
   FOREIGN KEY(Id_doubleur) REFERENCES doubleur(Id_doubleur)
);

CREATE TABLE diffuser(
   id_serie VARCHAR(50),
   Id_chaine INT,
   PRIMARY KEY(id_serie, Id_chaine),
   FOREIGN KEY(id_serie) REFERENCES Serie(id_serie),
   FOREIGN KEY(Id_chaine) REFERENCES chaine(Id_chaine)
);

CREATE TABLE attacher(
   Id_personnage INT,
   Id_position INT,
   PRIMARY KEY(Id_personnage, Id_position),
   FOREIGN KEY(Id_personnage) REFERENCES personnage(Id_personnage),
   FOREIGN KEY(Id_position) REFERENCES position_(Id_position)
);

CREATE TABLE produire(
   id_serie VARCHAR(50),
   num_saison INT,
   Id_producteur INT,
   PRIMARY KEY(id_serie, num_saison, Id_producteur),
   FOREIGN KEY(id_serie, num_saison) REFERENCES saison(id_serie, num_saison),
   FOREIGN KEY(Id_producteur) REFERENCES producteur(Id_producteur)
);

CREATE TABLE scenariser(
   id_serie VARCHAR(50),
   num_saison INT,
   num_episode INT,
   Id_scenariste INT,
   PRIMARY KEY(id_serie, num_saison, num_episode, Id_scenariste),
   FOREIGN KEY(id_serie, num_saison, num_episode) REFERENCES episode(id_serie, num_saison, num_episode),
   FOREIGN KEY(Id_scenariste) REFERENCES scenariste(Id_scenariste)
);

CREATE TABLE realiser(
   id_serie VARCHAR(50),
   num_saison INT,
   num_episode INT,
   Id_realisateur INT,
   PRIMARY KEY(id_serie, num_saison, num_episode, Id_realisateur),
   FOREIGN KEY(id_serie, num_saison, num_episode) REFERENCES episode(id_serie, num_saison, num_episode),
   FOREIGN KEY(Id_realisateur) REFERENCES realisateur(Id_realisateur)
);

-- exercice 2

INSERT INTO Genre VALUES (1,'Drame');

INSERT INTO Pays VALUES ('US','Etats-Unis');
INSERT INTO Pays VALUES ('FR','France');

INSERT INTO Personne VALUES ('P1','Shore','David');
INSERT INTO Personne VALUES ('P2','Laurie','Hugh');
INSERT INTO Personne VALUES ('P3','Atkine','Feodor');
INSERT INTO Personne VALUES ('P4','Richard','Pierre');
INSERT INTO Personne VALUES ('P5','Edelstein','Lisa');
INSERT INTO Personne VALUES ('P6','Singer','Bryan');
INSERT INTO Personne VALUES ('P7','Tirmont','Frederique');
INSERT INTO Personne VALUES ('P8','Cotillard','Marion');
INSERT INTO Personne VALUES ('P9','Attanasio','Paul');
INSERT INTO Personne VALUES ('P10','Jacobs','Katie');

INSERT INTO createur VALUES (1,'P1');

INSERT INTO acteur VALUES (1,'P2');
INSERT INTO acteur VALUES (2,'P5');
INSERT INTO acteur VALUES (3,'P8');

INSERT INTO doubleur VALUES (1,'P3');
INSERT INTO doubleur VALUES (2,'P4');
INSERT INTO doubleur VALUES (3,'P7');

INSERT INTO realisateur VALUES (1,'P6');

INSERT INTO scenariste VALUES (1,'P1');

INSERT INTO producteur VALUES (1,'P1');
INSERT INTO producteur VALUES (2,'P9');
INSERT INTO producteur VALUES (3,'P10');
INSERT INTO producteur VALUES (4,'P6');

INSERT INTO position_ VALUES (1,'Chef du service des diagnostics');
INSERT INTO position_ VALUES (2,'Directrice administrative de l''hopital Princeton-Plainsboro');
INSERT INTO position_ VALUES (3,'Doyenne de la faculte');
INSERT INTO position_ VALUES (4,'Membre du conseil de l''hopital Princeton-Plainsboro');
INSERT INTO position_ VALUES (5,'Membre du comite de greffe d''organe');

INSERT INTO Serie VALUES (
'DRHOUSE',
'Dr House',
'Dr House Medical Division',
2004,
8,
177,
43,
'2004-01-01',
'2012-05-01',
NULL,
NULL,
1,
1,
'US'
);

INSERT INTO saison VALUES ('DRHOUSE',1,22,NULL,NULL);

INSERT INTO episode VALUES
('DRHOUSE',1,1,'Pilot','Les symptomes de Rebecca Adler','2004-11-16','2008-03-12',
'Rebecca, une jeune institutrice d''ecole maternelle, est emmenee au CHU de Princeton apres s''etre evanouie pendant la classe. Le docteur House et son equipe pensent a une tumeur au cerveau.',
NULL, NULL);

INSERT INTO episode VALUES
('DRHOUSE',1,2,'Paternity','Paternite','2004-11-23','2005-03-08',
'Un adolescent de seize ans est sujet a des cauchemars et des hallucinations. Il se rend a la consultation apres avoir ete frappe.',
NULL, NULL);

INSERT INTO episode VALUES
('DRHOUSE',1,3,'Occam''s Razor','Chercher l''erreur','2004-11-30',NULL,NULL,NULL,NULL);

INSERT INTO chaine VALUES (1,'TF1',10,'FR');
INSERT INTO chaine VALUES (2,'France 2',10,'FR');
INSERT INTO chaine VALUES (3,'TF6',6,'FR');
INSERT INTO chaine VALUES (10,'Fox',30,'US');

INSERT INTO diffuser VALUES ('DRHOUSE',1);
INSERT INTO diffuser VALUES ('DRHOUSE',3);
INSERT INTO diffuser VALUES ('DRHOUSE',10);

INSERT INTO personnage VALUES
(1,'Gregory House','Dr Gregory House est un medecin pas comme les autres. Il est brillant mais il n''aime pas etre en contact avec ses patients. Son seul ami est le Dr Wilson. Il marche avec une canne et prend regulierement du Vicodin.','P2');

INSERT INTO personnage VALUES
(2,'Lisa Cuddy','Dr Lisa Cuddy est la directrice de l''hopital Princeton-Plainsboro. Elle est une alliee de House et le soutient regulierement dans ses decisions malgre leur relation un peu ambigue.','P5');

INSERT INTO attacher VALUES (1,1);
INSERT INTO attacher VALUES (2,2);
INSERT INTO attacher VALUES (2,3);
INSERT INTO attacher VALUES (2,4);
INSERT INTO attacher VALUES (2,5);

INSERT INTO interprete VALUES (1,'DRHOUSE',1,1,'NON',1,1);
INSERT INTO interprete VALUES (1,'DRHOUSE',1,2,'NON',1,2);
INSERT INTO interprete VALUES (2,'DRHOUSE',1,1,'NON',2,3);
INSERT INTO interprete VALUES (2,'DRHOUSE',1,2,'NON',3,3);

INSERT INTO produire VALUES ('DRHOUSE',1,1);
INSERT INTO produire VALUES ('DRHOUSE',1,2);
INSERT INTO produire VALUES ('DRHOUSE',1,3);
INSERT INTO produire VALUES ('DRHOUSE',1,4);

INSERT INTO scenariser VALUES ('DRHOUSE',1,1,1);

INSERT INTO realiser VALUES ('DRHOUSE',1,1,1);

-- exercice 3

-- Annexe 1 : Fiche serie
CREATE VIEW annexe1Vue AS
SELECT s.titre_fr, s.titre_vo, s.annee_creation, s.nb_saisons, s.nb_episodes,
       s.duree_episode, p2.nom_pays AS pays_origine,
       p.prenom || ' ' || p.nom AS createur, g.libelle AS genre
FROM Serie s
JOIN Pays p2 ON s.num_pays = p2.num_pays
JOIN createur c ON s.Id_createur = c.Id_createur
JOIN Personne p ON c.id_pers = p.id_pers
JOIN Genre g ON s.Id_Genre = g.Id_Genre;

-- Annexe 2 : Liste episodes par saison
CREATE VIEW annexe2Vue AS
SELECT s.titre_fr AS serie, e.num_saison, e.num_episode, e.titre AS titre_vo, e.titre_fr
FROM Serie s
JOIN episode e ON s.id_serie = e.id_serie
ORDER BY e.num_saison, e.num_episode;

-- Annexe 3 : Chaines de diffusion
CREATE VIEW annexe3Vue AS
SELECT s.titre_fr AS serie, c.nom AS chaine, py.nom_pays AS pays
FROM Serie s
JOIN diffuser d ON s.id_serie = d.id_serie
JOIN chaine c ON d.Id_chaine = c.Id_chaine
JOIN Pays py ON c.num_pays = py.num_pays;

-- Annexe 4 : Fiche episode
CREATE VIEW annexe4Vue AS
SELECT s.titre_fr AS serie, e.num_saison, e.num_episode,
       e.titre AS titre_vo, e.titre_fr,
       e.date_diff AS date_diff_us, e.date_diff_fr,
       e.resume
FROM Serie s
JOIN episode e ON s.id_serie = e.id_serie;

-- Annexe 5 : Pays d'origine
CREATE VIEW annexe5Vue AS
SELECT s.titre_fr, p.nom_pays AS pays_origine
FROM Serie s
JOIN Pays p ON s.num_pays = p.num_pays;

-- exercice 4

CREATE TABLE utilisateur(
   identifiant VARCHAR(50) PRIMARY KEY,
   motdepasse VARCHAR(255) UNIQUE,
   prenom VARCHAR(50),
   nom VARCHAR(50)
);

-- exercice 5

CREATE OR REPLACE FUNCTION verifUtilisateur()
RETURNS TRIGGER AS $$
BEGIN
   IF EXISTS (
      SELECT 1 FROM utilisateur
      WHERE identifiant = NEW.identifiant
      AND motdepasse = NEW.motdepasse
   ) THEN
      RAISE EXCEPTION 'Utilisateur deja existant';
   END IF;
   RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER verifUtilisateur
BEFORE INSERT OR UPDATE
ON utilisateur
FOR EACH ROW
EXECUTE FUNCTION verifUtilisateur();

-- exercice 6

DROP VIEW IF EXISTS annexe1Vue, annexe2Vue, annexe3Vue, annexe4Vue, annexe5Vue;
DROP TABLE IF EXISTS utilisateur CASCADE;
DROP TABLE IF EXISTS realiser CASCADE;
DROP TABLE IF EXISTS scenariser CASCADE;
DROP TABLE IF EXISTS produire CASCADE;
DROP TABLE IF EXISTS attacher CASCADE;
DROP TABLE IF EXISTS diffuser CASCADE;
DROP TABLE IF EXISTS interprete CASCADE;
DROP TABLE IF EXISTS personnage CASCADE;
DROP TABLE IF EXISTS chaine CASCADE;
DROP TABLE IF EXISTS episode CASCADE;
DROP TABLE IF EXISTS saison CASCADE;
DROP TABLE IF EXISTS Serie CASCADE;
DROP TABLE IF EXISTS position_ CASCADE;
DROP TABLE IF EXISTS Pays CASCADE;
DROP TABLE IF EXISTS producteur CASCADE;
DROP TABLE IF EXISTS acteur CASCADE;
DROP TABLE IF EXISTS scenariste CASCADE;
DROP TABLE IF EXISTS createur CASCADE;
DROP TABLE IF EXISTS realisateur CASCADE;
DROP TABLE IF EXISTS doubleur CASCADE;
DROP TABLE IF EXISTS Personne CASCADE;
DROP TABLE IF EXISTS Genre CASCADE;

CREATE TABLE Genre(
   Id_Genre INT,
   libelle VARCHAR(50),
   PRIMARY KEY(Id_Genre)
);

CREATE TABLE Personne(
   id_pers VARCHAR(50),
   nom VARCHAR(50),
   prenom VARCHAR(50),
   PRIMARY KEY(id_pers)
);

CREATE TABLE doubleur(
   Id_doubleur INT,
   id_pers VARCHAR(50) NOT NULL,
   PRIMARY KEY(Id_doubleur),
   UNIQUE(id_pers),
   FOREIGN KEY(id_pers) REFERENCES Personne(id_pers)
);

CREATE TABLE realisateur(
   Id_realisateur INT,
   id_pers VARCHAR(50) NOT NULL,
   PRIMARY KEY(Id_realisateur),
   UNIQUE(id_pers),
   FOREIGN KEY(id_pers) REFERENCES Personne(id_pers)
);

CREATE TABLE createur(
   Id_createur INT,
   id_pers VARCHAR(50) NOT NULL,
   PRIMARY KEY(Id_createur),
   UNIQUE(id_pers),
   FOREIGN KEY(id_pers) REFERENCES Personne(id_pers)
);

CREATE TABLE scenariste(
   Id_scenariste INT,
   id_pers VARCHAR(50) NOT NULL,
   PRIMARY KEY(Id_scenariste),
   UNIQUE(id_pers),
   FOREIGN KEY(id_pers) REFERENCES Personne(id_pers)
);

CREATE TABLE acteur(
   Id_acteur INT,
   id_pers VARCHAR(50) NOT NULL,
   PRIMARY KEY(Id_acteur),
   UNIQUE(id_pers),
   FOREIGN KEY(id_pers) REFERENCES Personne(id_pers)
);

CREATE TABLE producteur(
   Id_producteur INT,
   id_pers VARCHAR(50) NOT NULL,
   PRIMARY KEY(Id_producteur),
   UNIQUE(id_pers),
   FOREIGN KEY(id_pers) REFERENCES Personne(id_pers)
);

CREATE TABLE Pays(
   num_pays VARCHAR(50),
   nom_pays VARCHAR(50),
   PRIMARY KEY(num_pays)
);

CREATE TABLE position_(
   Id_position INT,
   lib_pos VARCHAR(50),
   PRIMARY KEY(Id_position)
);

CREATE TABLE Serie(
   id_serie VARCHAR(50),
   titre_fr VARCHAR(100),
   titre_vo VARCHAR(100),
   annee_creation INT NOT NULL,
   nb_saisons INT NOT NULL,
   nb_episodes INT NOT NULL,
   duree_episode INT NOT NULL,
   date_debut_tournage DATE NOT NULL,
   date_fin_tournage DATE NOT NULL,
   image VARCHAR(255),
   resume TEXT,
   Id_createur INT NOT NULL,
   Id_Genre INT NOT NULL,
   num_pays VARCHAR(50) NOT NULL,
   PRIMARY KEY(id_serie),
   FOREIGN KEY(Id_createur) REFERENCES createur(Id_createur),
   FOREIGN KEY(Id_Genre) REFERENCES Genre(Id_Genre),
   FOREIGN KEY(num_pays) REFERENCES Pays(num_pays),
   CHECK (annee_creation > 0 AND annee_creation < EXTRACT(YEAR FROM CURRENT_DATE)),
   CHECK (nb_saisons > 0),
   CHECK (nb_episodes > 0),
   CHECK (date_debut_tournage < date_fin_tournage)
);

CREATE TABLE saison(
   id_serie VARCHAR(50),
   num_saison INT,
   nb_episodes INT NOT NULL,
   date_debut_tournage DATE,
   date_fin_tournage DATE,
   PRIMARY KEY(id_serie, num_saison),
   FOREIGN KEY(id_serie) REFERENCES Serie(id_serie),
   CHECK (num_saison > 0),
   CHECK (nb_episodes > 0)
);

CREATE TABLE episode(
   id_serie VARCHAR(50),
   num_saison INT,
   num_episode INT,
   titre VARCHAR(50),
   titre_fr VARCHAR(50),
   date_diff DATE,
   date_diff_fr DATE,
   resume TEXT,
   image VARCHAR(255),
   url_video VARCHAR(255),
   PRIMARY KEY(id_serie, num_saison, num_episode),
   FOREIGN KEY(id_serie, num_saison) REFERENCES saison(id_serie, num_saison),
   CHECK (num_episode > 0)
);

CREATE TABLE chaine(
   Id_chaine INT,
   nom VARCHAR(50),
   num_chaine INT,
   num_pays VARCHAR(50) NOT NULL,
   PRIMARY KEY(Id_chaine),
   FOREIGN KEY(num_pays) REFERENCES Pays(num_pays)
);

CREATE TABLE personnage(
   Id_personnage INT,
   nom VARCHAR(100),
   desc_ VARCHAR(500),
   id_pers VARCHAR(50) NOT NULL,
   PRIMARY KEY(Id_personnage),
   UNIQUE(id_pers),
   FOREIGN KEY(id_pers) REFERENCES Personne(id_pers)
);

CREATE TABLE interprete(
   Id_personnage INT,
   id_serie VARCHAR(50),
   num_saison INT,
   num_episode INT,
   guest_star VARCHAR(50),
   Id_acteur INT NOT NULL,
   Id_doubleur INT,
   PRIMARY KEY(Id_personnage, id_serie, num_saison, num_episode),
   FOREIGN KEY(Id_personnage) REFERENCES personnage(Id_personnage),
   FOREIGN KEY(id_serie, num_saison, num_episode) REFERENCES episode(id_serie, num_saison, num_episode),
   FOREIGN KEY(Id_acteur) REFERENCES acteur(Id_acteur),
   FOREIGN KEY(Id_doubleur) REFERENCES doubleur(Id_doubleur)
);

CREATE TABLE diffuser(
   id_serie VARCHAR(50),
   Id_chaine INT,
   PRIMARY KEY(id_serie, Id_chaine),
   FOREIGN KEY(id_serie) REFERENCES Serie(id_serie),
   FOREIGN KEY(Id_chaine) REFERENCES chaine(Id_chaine)
);

CREATE TABLE attacher(
   Id_personnage INT,
   Id_position INT,
   PRIMARY KEY(Id_personnage, Id_position),
   FOREIGN KEY(Id_personnage) REFERENCES personnage(Id_personnage),
   FOREIGN KEY(Id_position) REFERENCES position_(Id_position)
);

CREATE TABLE produire(
   id_serie VARCHAR(50),
   num_saison INT,
   Id_producteur INT,
   PRIMARY KEY(id_serie, num_saison, Id_producteur),
   FOREIGN KEY(id_serie, num_saison) REFERENCES saison(id_serie, num_saison),
   FOREIGN KEY(Id_producteur) REFERENCES producteur(Id_producteur)
);

CREATE TABLE scenariser(
   id_serie VARCHAR(50),
   num_saison INT,
   num_episode INT,
   Id_scenariste INT,
   PRIMARY KEY(id_serie, num_saison, num_episode, Id_scenariste),
   FOREIGN KEY(id_serie, num_saison, num_episode) REFERENCES episode(id_serie, num_saison, num_episode),
   FOREIGN KEY(Id_scenariste) REFERENCES scenariste(Id_scenariste)
);

CREATE TABLE realiser(
   id_serie VARCHAR(50),
   num_saison INT,
   num_episode INT,
   Id_realisateur INT,
   PRIMARY KEY(id_serie, num_saison, num_episode, Id_realisateur),
   FOREIGN KEY(id_serie, num_saison, num_episode) REFERENCES episode(id_serie, num_saison, num_episode),
   FOREIGN KEY(Id_realisateur) REFERENCES realisateur(Id_realisateur)
);

CREATE TABLE utilisateur(
   identifiant VARCHAR(50) PRIMARY KEY,
   motdepasse VARCHAR(255) UNIQUE,
   prenom VARCHAR(50),
   nom VARCHAR(50)
);

CREATE OR REPLACE FUNCTION verifUtilisateur()
RETURNS TRIGGER AS $$
BEGIN
   IF EXISTS (
      SELECT 1 FROM utilisateur
      WHERE identifiant = NEW.identifiant
      AND motdepasse = NEW.motdepasse
   ) THEN
      RAISE EXCEPTION 'Utilisateur deja existant';
   END IF;
   RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER verifUtilisateur
BEFORE INSERT OR UPDATE
ON utilisateur
FOR EACH ROW
EXECUTE FUNCTION verifUtilisateur();

CREATE VIEW annexe1Vue AS
SELECT s.titre_fr, s.titre_vo, s.annee_creation, s.nb_saisons, s.nb_episodes,
       s.duree_episode, p2.nom_pays AS pays_origine,
       p.prenom || ' ' || p.nom AS createur, g.libelle AS genre
FROM Serie s
JOIN Pays p2 ON s.num_pays = p2.num_pays
JOIN createur c ON s.Id_createur = c.Id_createur
JOIN Personne p ON c.id_pers = p.id_pers
JOIN Genre g ON s.Id_Genre = g.Id_Genre;

CREATE VIEW annexe2Vue AS
SELECT s.titre_fr AS serie, e.num_saison, e.num_episode, e.titre AS titre_vo, e.titre_fr
FROM Serie s
JOIN episode e ON s.id_serie = e.id_serie
ORDER BY e.num_saison, e.num_episode;

CREATE VIEW annexe3Vue AS
SELECT s.titre_fr AS serie, c.nom AS chaine, py.nom_pays AS pays
FROM Serie s
JOIN diffuser d ON s.id_serie = d.id_serie
JOIN chaine c ON d.Id_chaine = c.Id_chaine
JOIN Pays py ON c.num_pays = py.num_pays;

CREATE VIEW annexe4Vue AS
SELECT s.titre_fr AS serie, e.num_saison, e.num_episode,
       e.titre AS titre_vo, e.titre_fr,
       e.date_diff AS date_diff_us, e.date_diff_fr,
       e.resume
FROM Serie s
JOIN episode e ON s.id_serie = e.id_serie;

CREATE VIEW annexe5Vue AS
SELECT s.titre_fr, p.nom_pays AS pays_origine
FROM Serie s
JOIN Pays p ON s.num_pays = p.num_pays;

-- ===== VUES POUR LE SYSTÈME DE NAVIGATION =====

-- Vue pour la liste des séries à l'accueil
CREATE VIEW vueSeriesResume AS
SELECT s.id_serie, s.titre_fr, s.titre_vo, s.annee_creation, s.nb_saisons, 
       s.nb_episodes, s.duree_episode, s.image, s.resume
FROM Serie s
ORDER BY s.titre_fr;

-- Vue pour les infos d'une saison
CREATE VIEW vueSaisonInfo AS
SELECT s.id_serie, sa.num_saison, sa.nb_episodes, 
       sa.date_debut_tournage, sa.date_fin_tournage,
       string_agg(p.prenom || ' ' || p.nom, ', ') AS producteurs
FROM saison sa
JOIN Serie s ON sa.id_serie = s.id_serie
LEFT JOIN produire pr ON sa.id_serie = pr.id_serie AND sa.num_saison = pr.num_saison
LEFT JOIN producteur product ON pr.Id_producteur = product.Id_producteur
LEFT JOIN Personne p ON product.id_pers = p.id_pers
GROUP BY s.id_serie, sa.num_saison, sa.nb_episodes, 
         sa.date_debut_tournage, sa.date_fin_tournage;

-- Vue pour les épisodes d'une saison
CREATE VIEW vueEpisodes AS
SELECT e.id_serie, e.num_saison, e.num_episode, e.titre, e.titre_fr,
       e.date_diff, e.date_diff_fr, e.resume, e.image, e.url_video
FROM episode e
ORDER BY e.num_saison, e.num_episode;
