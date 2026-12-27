INSERT INTO utilisateurs(username, Email, password)
VALUES ('admin', 'admin@gmail.com', '$2y$10$bxJtg3mj9I2Kctxjx29b4u/q9qJyD9B9QP3NRHRmydUHcGbEWPy/O');

INSERT INTO adherents (nom, prenom, email, telephone, date_inscription, statut)
VALUES
('Karimi', 'Youssef', 'youssef.test2@example.com', '0600000002', CURRENT_DATE, 'actif'),
('Bennani', 'Sara', 'sara.test3@example.com', '0600000003', CURRENT_DATE, 'actif'),
('mohamed', 'amine', 'mohamed.amine@gmail.com', '0600000004', CURRENT_DATE, 'Actif'),
('ahmed', 'Kamal', 'kamal.ahmed@gmail.fr', '0600000005', CURRENT_DATE, 'Inactif'),
('Amina', 'Idrissi', 'amine.idrissi@hotmail.com', '0600000006', CURRENT_DATE, 'Inactif'),
('Alami', 'Mohamed', 'mohamed.test1@example.com', '0600000001', CURRENT_DATE, 'Actif'),
('Idrissi', 'Fatima', 'adherent0042@example.invalid', '0600000007', CURRENT_DATE, 'Actif'),
('Ziani', 'Hamza', 'adherent0043@example.invalid', '0600000008', CURRENT_DATE, 'Actif'),
('Tazi', 'Salma', 'adherent0044@example.invalid', '0600000009', CURRENT_DATE, 'Actif'),
('Lamrani', 'Sofia', 'adherent0045@example.invalid', '0600000010', CURRENT_DATE, 'Actif'),
('Berrada', 'Samir', 'adherent0046@example.invalid', '0600000011', CURRENT_DATE, 'Actif'),
('Naciri', 'Omar', 'adherent0047@example.invalid', '0600000012', CURRENT_DATE, 'Actif'),
('Mansouri', 'Mehdi', 'adherent0048@example.invalid', '0600000013', CURRENT_DATE, 'Actif'),
('Karimi', 'Hiba', 'adherent0049@example.invalid', '0600000014', CURRENT_DATE, 'Actif'),
('Fadili', 'Brahim', 'adherent0050@example.invalid', '0600000015', CURRENT_DATE, 'Inactif'),
('Idrissi', 'Mohamed', 'adherent0051@example.invalid', '0600000016', CURRENT_DATE, 'Actif'),
('Ziani', 'Adam', 'adherent0052@example.invalid', '0600000017', CURRENT_DATE, 'Actif'),
('Tazi', 'Maryam', 'adherent0053@example.invalid', '0600000018', CURRENT_DATE, 'Actif'),
('Lamrani', 'Hassan', 'adherent0054@example.invalid', '0600000019', CURRENT_DATE, 'Actif'),
('Berrada', 'Meryem', 'adherent0055@example.invalid', '0600000020', CURRENT_DATE, 'Actif'),
('Naciri', 'Anas', 'adherent0056@example.invalid', '0600000021', CURRENT_DATE, 'Actif'),
('Mansouri', 'Imane', 'adherent0057@example.invalid', '0600000022', CURRENT_DATE, 'Actif'),
('Karimi', 'Rachid', 'adherent0058@example.invalid', '0600000023', CURRENT_DATE, 'Actif'),
('Fadili', 'Fatima', 'adherent0059@example.invalid', '0600000024', CURRENT_DATE, 'Actif'),
('Alaoui', 'Hamza', 'adherent0060@example.invalid', '0600000025', CURRENT_DATE, 'Inactif'),
('Tahiri', 'Salma', 'adherent0061@example.invalid', '0600000026', CURRENT_DATE, 'Actif'),
('Fassi', 'Sofia', 'adherent0062@example.invalid', '0600000027', CURRENT_DATE, 'Actif'),
('Belhaj', 'Samir', 'adherent0063@example.invalid', '0600000028', CURRENT_DATE, 'Actif'),
('Amrani', 'Omar', 'Omar@gmail.com', '0600000029', CURRENT_DATE, 'Actif'),
('Saidi', 'Sara', 'Sara@gmail.com', '0600000030', CURRENT_DATE, 'Actif'),
('Lahlou', 'Lina', 'Lina@gmail.com', '0600000031', CURRENT_DATE, 'Actif'),
('Alami', 'Karim', 'Karim@gmail.com', '0600000032', CURRENT_DATE, 'Actif');



INSERT INTO ouvrages(id, titre, auteur, isbn, annee_publication, nomber_exemplaires)
VALUES
(1, 'La Boîte à Merveilles', 'Ahmed Sefrioui', '9782020014564', 1954, 15),
(2, 'Le Passé simple', 'Driss Chraïbi', '9782070377176', 1954, 12),
(3, 'L''Enfant de sable', 'Tahar Ben Jelloun', '9782020092999', 1985, 14),
(4, 'La Nuit sacrée', 'Tahar Ben Jelloun', '9782020102834', 1987, 10),
(5, 'Le Pain nu', 'Mohamed Choukri', '9782020312141', 1973, 11),
(6, 'Le Petit Prince', 'Antoine de Saint-Exupéry', '9782070612758', 1943, 25),
(7, 'L''Étranger', 'Albert Camus', '9782070360024', 1942, 18),
(8, 'Les Misérables', 'Victor Hugo', '9782253096337', 1862, 10),
(9, '1984', 'George Orwell', '9782070368228', 1949, 16),
(10, 'L''Alchimiste', 'Paulo Coelho', '9782290004449', 1988, 20),
(11, 'Le Dernier Jour d''un condamné', 'Victor Hugo', '9782253006114', 1829, 22),
(12, 'Antigone', 'Jean Anouilh', '9782710330400', 1944, 30),
(13, 'Candide', 'Voltaire', '9782253006336', 1759, 14),
(14, 'Le Père Goriot', 'Honoré de Balzac', '9782253008811', 1835, 12),
(15, 'Madame Bovary', 'Gustave Flaubert', '9782070413119', 1857, 10),
(16, 'Une si longue lettre', 'Mariama Bâ', '9782842612894', 1979, 13),
(17, 'Crime et Châtiment', 'Fiodor Dostoïevski', '9782070419234', 1866, 11),
(18, 'Cent ans de solitude', 'Gabriel García Márquez', '9782020238113', 1967, 15),
(19, 'Le Nom de la rose', 'Umberto Eco', '9782253033134', 1980, 10),
(20, 'Clean Code', 'Robert C. Martin', '9780132350884', 2008, 17);

INSERT INTO prets (
    date_sortie,
    date_reteur_prevue,
    date_reteur_realle,
    id_adherents,
    id_ouvrages
)
VALUES
(
    CURRENT_DATE,
    CURRENT_DATE + 7,
    NULL,
    1,
    4
),
(
    CURRENT_DATE,
    CURRENT_DATE + 14,
    NULL,
    2,
    5
);
