
--
-- Structure de la table `service`
--

CREATE TABLE service (
  CodeServ int NOT NULL AUTO_INCREMENT,
  DesiServ varchar(30) NOT NULL,
  PRIMARY KEY  (CodeServ)
) ENGINE=InnoDB CHARACTER SET utf8 COLLATE utf8_general_ci;

--
-- Contenu de la table `service`
--

INSERT INTO service(Desiserv) VALUES ('Fabrication'),('Emballage'),('Commercial'),('Administration');

--
-- Structure de la table `employe`
--

CREATE TABLE employe (
  Matricule int NOT NULL AUTO_INCREMENT,
  NomEmpl varchar(35) NOT NULL ,
  PrenomEmpl varchar(20) NOT NULL,
  CodeCadre char(1) NOT NULL ,
  ServEmpl int NOT NULL,
  PRIMARY KEY  (Matricule),
  constraint fk_empl_serv foreign key(ServEmpl) references service(CodeServ)
) ENGINE=InnoDB CHARACTER SET utf8 COLLATE utf8_general_ci;

--
-- Contenu de la table `employe`
--

INSERT INTO employe(NomEmpl,PrenomEmpl,CodeCadre,ServEmpl) VALUES 
('DUBOIS', 'Roland', 'o', '1'),
('GERNAU', 'Patricia', 'o', '1'),
('LOUVEL', 'Marc', 'n', '1'),
('MAUREL', 'Jeanne', 'n', '1'),
('DUBOSC', 'Alain', 'n', '2'),
('PARENT', 'Stéphanie', 'n', '2'),
('POTIER', 'Jean', 'o', '2'),
('FAUVEL', 'Anne', 'o', '3'),
('NOUVION', 'Patrick', 'n', '3'),
('ARSANE', 'Marie', 'n', '4'),
('LENOIR', 'Carine', 'o', '1');
