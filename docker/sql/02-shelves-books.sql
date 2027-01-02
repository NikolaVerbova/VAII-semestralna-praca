-- Polica patrí miestnosti (1:N). Po zmazaní miestnosti sa zmažú aj jej police.
CREATE TABLE `shelves`
(
    `id`     INT AUTO_INCREMENT PRIMARY KEY,
    `roomId` INT         NOT NULL,
    `name`   VARCHAR(30) NOT NULL,
    UNIQUE KEY `uq_shelves_room_name` (`roomId`, `name`),
    CONSTRAINT `fk_shelves_room` FOREIGN KEY (`roomId`) REFERENCES `rooms` (`id`)
        ON DELETE CASCADE ON UPDATE CASCADE
) DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- Kniha je na polici (1:N). Bez police je nezaradená, miestnosť sa zisťuje cez policu.
CREATE TABLE `books`
(
    `id`          INT AUTO_INCREMENT PRIMARY KEY,
    `title`       VARCHAR(150) NOT NULL,
    `author`      VARCHAR(100) NOT NULL,
    `publishYear` INT          NULL,
    `shelfId`     INT          NULL,
    CONSTRAINT `fk_books_shelf` FOREIGN KEY (`shelfId`) REFERENCES `shelves` (`id`)
        ON DELETE SET NULL ON UPDATE CASCADE
) DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

INSERT INTO `shelves` (`roomId`, `name`)
SELECT `id`, 'Polica H1' FROM `rooms` WHERE `name` = 'Chodba';
INSERT INTO `shelves` (`roomId`, `name`)
SELECT `id`, 'Polica H2' FROM `rooms` WHERE `name` = 'Chodba';
INSERT INTO `shelves` (`roomId`, `name`)
SELECT `id`, 'Polica H3' FROM `rooms` WHERE `name` = 'Chodba';
INSERT INTO `shelves` (`roomId`, `name`)
SELECT `id`, 'Polica H4' FROM `rooms` WHERE `name` = 'Chodba';
INSERT INTO `shelves` (`roomId`, `name`)
SELECT `id`, 'Polica B2' FROM `rooms` WHERE `name` = 'Detská izba';
INSERT INTO `shelves` (`roomId`, `name`)
SELECT `id`, 'Polica B3' FROM `rooms` WHERE `name` = 'Detská izba';
INSERT INTO `shelves` (`roomId`, `name`)
SELECT `id`, 'Polica B4' FROM `rooms` WHERE `name` = 'Detská izba';
INSERT INTO `shelves` (`roomId`, `name`)
SELECT `id`, 'Polica B5' FROM `rooms` WHERE `name` = 'Detská izba';
INSERT INTO `shelves` (`roomId`, `name`)
SELECT `id`, 'Polica A1' FROM `rooms` WHERE `name` = 'Obývačka';
INSERT INTO `shelves` (`roomId`, `name`)
SELECT `id`, 'Polica A2' FROM `rooms` WHERE `name` = 'Obývačka';
INSERT INTO `shelves` (`roomId`, `name`)
SELECT `id`, 'Polica A3' FROM `rooms` WHERE `name` = 'Obývačka';
INSERT INTO `shelves` (`roomId`, `name`)
SELECT `id`, 'Polica A4' FROM `rooms` WHERE `name` = 'Obývačka';
INSERT INTO `shelves` (`roomId`, `name`)
SELECT `id`, 'Polica A5' FROM `rooms` WHERE `name` = 'Obývačka';
INSERT INTO `shelves` (`roomId`, `name`)
SELECT `id`, 'Polica A6' FROM `rooms` WHERE `name` = 'Obývačka';
INSERT INTO `shelves` (`roomId`, `name`)
SELECT `id`, 'Polica C2' FROM `rooms` WHERE `name` = 'Pracovňa';
INSERT INTO `shelves` (`roomId`, `name`)
SELECT `id`, 'Polica C3' FROM `rooms` WHERE `name` = 'Pracovňa';
INSERT INTO `shelves` (`roomId`, `name`)
SELECT `id`, 'Polica C4' FROM `rooms` WHERE `name` = 'Pracovňa';
INSERT INTO `shelves` (`roomId`, `name`)
SELECT `id`, 'Polica C5' FROM `rooms` WHERE `name` = 'Pracovňa';
INSERT INTO `shelves` (`roomId`, `name`)
SELECT `id`, 'Polica C6' FROM `rooms` WHERE `name` = 'Pracovňa';
INSERT INTO `shelves` (`roomId`, `name`)
SELECT `id`, 'Polica C7' FROM `rooms` WHERE `name` = 'Pracovňa';
INSERT INTO `shelves` (`roomId`, `name`)
SELECT `id`, 'Polica D2' FROM `rooms` WHERE `name` = 'Spálňa';
INSERT INTO `shelves` (`roomId`, `name`)
SELECT `id`, 'Polica D3' FROM `rooms` WHERE `name` = 'Spálňa';
INSERT INTO `shelves` (`roomId`, `name`)
SELECT `id`, 'Polica D4' FROM `rooms` WHERE `name` = 'Spálňa';

INSERT INTO `books` (`title`, `author`, `publishYear`, `shelfId`)
SELECT b.`title`, b.`author`, b.`publishYear`, s.`id`
FROM (SELECT 'Za siedmimi divmi sveta' AS `title`, 'Vojtech Zamarovský' AS `author`, 1960 AS `publishYear`
      UNION ALL SELECT 'Bohovia a hrdinovia antických bájí' AS `title`, 'Vojtech Zamarovský' AS `author`, 1969 AS `publishYear`
      UNION ALL SELECT 'Grécky zázrak' AS `title`, 'Vojtech Zamarovský' AS `author`, 1971 AS `publishYear`) b
JOIN `shelves` s ON s.`name` = 'Polica H1'
JOIN `rooms` r ON r.`id` = s.`roomId` AND r.`name` = 'Chodba';

INSERT INTO `books` (`title`, `author`, `publishYear`, `shelfId`)
SELECT b.`title`, b.`author`, b.`publishYear`, s.`id`
FROM (SELECT 'Dejiny písané Rímom' AS `title`, 'Vojtech Zamarovský' AS `author`, 1971 AS `publishYear`
      UNION ALL SELECT 'Objavenie Tróje' AS `title`, 'Vojtech Zamarovský' AS `author`, 1964 AS `publishYear`) b
JOIN `shelves` s ON s.`name` = 'Polica H2'
JOIN `rooms` r ON r.`id` = s.`roomId` AND r.`name` = 'Chodba';

INSERT INTO `books` (`title`, `author`, `publishYear`, `shelfId`)
SELECT b.`title`, b.`author`, b.`publishYear`, s.`id`
FROM (SELECT 'Sapiens: Stručná história ľudstva' AS `title`, 'Yuval Noah Harari' AS `author`, 2011 AS `publishYear`
      UNION ALL SELECT 'Zbrane, mikróby a oceľ' AS `title`, 'Jared Diamond' AS `author`, 1997 AS `publishYear`) b
JOIN `shelves` s ON s.`name` = 'Polica H3'
JOIN `rooms` r ON r.`id` = s.`roomId` AND r.`name` = 'Chodba';

INSERT INTO `books` (`title`, `author`, `publishYear`, `shelfId`)
SELECT b.`title`, b.`author`, b.`publishYear`, s.`id`
FROM (SELECT 'Denník Anny Frankovej' AS `title`, 'Anne Franková' AS `author`, 1947 AS `publishYear`) b
JOIN `shelves` s ON s.`name` = 'Polica H4'
JOIN `rooms` r ON r.`id` = s.`roomId` AND r.`name` = 'Chodba';

INSERT INTO `books` (`title`, `author`, `publishYear`, `shelfId`)
SELECT b.`title`, b.`author`, b.`publishYear`, s.`id`
FROM (SELECT 'Harry Potter a Kameň mudrcov' AS `title`, 'J. K. Rowlingová' AS `author`, 1997 AS `publishYear`) b
JOIN `shelves` s ON s.`name` = 'Polica B2'
JOIN `rooms` r ON r.`id` = s.`roomId` AND r.`name` = 'Detská izba';

INSERT INTO `books` (`title`, `author`, `publishYear`, `shelfId`)
SELECT b.`title`, b.`author`, b.`publishYear`, s.`id`
FROM (SELECT 'Labyrint: Útek' AS `title`, 'James Dashner' AS `author`, 2009 AS `publishYear`
      UNION ALL SELECT 'Labyrint: Skúška ohňom' AS `title`, 'James Dashner' AS `author`, 2010 AS `publishYear`
      UNION ALL SELECT 'Labyrint: Smrteľná liečba' AS `title`, 'James Dashner' AS `author`, 2011 AS `publishYear`) b
JOIN `shelves` s ON s.`name` = 'Polica B3'
JOIN `rooms` r ON r.`id` = s.`roomId` AND r.`name` = 'Detská izba';

INSERT INTO `books` (`title`, `author`, `publishYear`, `shelfId`)
SELECT b.`title`, b.`author`, b.`publishYear`, s.`id`
FROM (SELECT 'Hry o život' AS `title`, 'Suzanne Collinsová' AS `author`, 2008 AS `publishYear`
      UNION ALL SELECT 'Skúška ohňom' AS `title`, 'Suzanne Collinsová' AS `author`, 2009 AS `publishYear`
      UNION ALL SELECT 'Drozdajka' AS `title`, 'Suzanne Collinsová' AS `author`, 2010 AS `publishYear`) b
JOIN `shelves` s ON s.`name` = 'Polica B4'
JOIN `rooms` r ON r.`id` = s.`roomId` AND r.`name` = 'Detská izba';

INSERT INTO `books` (`title`, `author`, `publishYear`, `shelfId`)
SELECT b.`title`, b.`author`, b.`publishYear`, s.`id`
FROM (SELECT 'Lev, šatník a čarodejnica' AS `title`, 'C. S. Lewis' AS `author`, 1950 AS `publishYear`
      UNION ALL SELECT 'Harry Potter a Tajomná komnata' AS `title`, 'J. K. Rowlingová' AS `author`, 1998 AS `publishYear`) b
JOIN `shelves` s ON s.`name` = 'Polica B5'
JOIN `rooms` r ON r.`id` = s.`roomId` AND r.`name` = 'Detská izba';

INSERT INTO `books` (`title`, `author`, `publishYear`, `shelfId`)
SELECT b.`title`, b.`author`, b.`publishYear`, s.`id`
FROM (SELECT 'Malý princ' AS `title`, 'Antoine de Saint-Exupéry' AS `author`, 1943 AS `publishYear`) b
JOIN `shelves` s ON s.`name` = 'Polica A1'
JOIN `rooms` r ON r.`id` = s.`roomId` AND r.`name` = 'Obývačka';

INSERT INTO `books` (`title`, `author`, `publishYear`, `shelfId`)
SELECT b.`title`, b.`author`, b.`publishYear`, s.`id`
FROM (SELECT 'Hobit' AS `title`, 'J. R. R. Tolkien' AS `author`, 1937 AS `publishYear`) b
JOIN `shelves` s ON s.`name` = 'Polica A2'
JOIN `rooms` r ON r.`id` = s.`roomId` AND r.`name` = 'Obývačka';

INSERT INTO `books` (`title`, `author`, `publishYear`, `shelfId`)
SELECT b.`title`, b.`author`, b.`publishYear`, s.`id`
FROM (SELECT 'Na západe nič nové' AS `title`, 'Erich Maria Remarque' AS `author`, 1929 AS `publishYear`
      UNION ALL SELECT 'Traja kamaráti' AS `title`, 'Erich Maria Remarque' AS `author`, 1936 AS `publishYear`
      UNION ALL SELECT 'Víťazný oblúk' AS `title`, 'Erich Maria Remarque' AS `author`, 1945 AS `publishYear`) b
JOIN `shelves` s ON s.`name` = 'Polica A3'
JOIN `rooms` r ON r.`id` = s.`roomId` AND r.`name` = 'Obývačka';

INSERT INTO `books` (`title`, `author`, `publishYear`, `shelfId`)
SELECT b.`title`, b.`author`, b.`publishYear`, s.`id`
FROM (SELECT 'Čierny obelisk' AS `title`, 'Erich Maria Remarque' AS `author`, 1956 AS `publishYear`
      UNION ALL SELECT '1984' AS `title`, 'George Orwell' AS `author`, 1949 AS `publishYear`) b
JOIN `shelves` s ON s.`name` = 'Polica A4'
JOIN `rooms` r ON r.`id` = s.`roomId` AND r.`name` = 'Obývačka';

INSERT INTO `books` (`title`, `author`, `publishYear`, `shelfId`)
SELECT b.`title`, b.`author`, b.`publishYear`, s.`id`
FROM (SELECT 'Pýcha a predsudok' AS `title`, 'Jane Austenová' AS `author`, 1813 AS `publishYear`
      UNION ALL SELECT 'Vražda v Orient exprese' AS `title`, 'Agatha Christie' AS `author`, 1934 AS `publishYear`) b
JOIN `shelves` s ON s.`name` = 'Polica A5'
JOIN `rooms` r ON r.`id` = s.`roomId` AND r.`name` = 'Obývačka';

INSERT INTO `books` (`title`, `author`, `publishYear`, `shelfId`)
SELECT b.`title`, b.`author`, b.`publishYear`, s.`id`
FROM (SELECT 'Zločin a trest' AS `title`, 'Fiodor Michajlovič Dostojevskij' AS `author`, 1866 AS `publishYear`) b
JOIN `shelves` s ON s.`name` = 'Polica A6'
JOIN `rooms` r ON r.`id` = s.`roomId` AND r.`name` = 'Obývačka';

INSERT INTO `books` (`title`, `author`, `publishYear`, `shelfId`)
SELECT b.`title`, b.`author`, b.`publishYear`, s.`id`
FROM (SELECT 'Alchymista' AS `title`, 'Paulo Coelho' AS `author`, 1988 AS `publishYear`) b
JOIN `shelves` s ON s.`name` = 'Polica C2'
JOIN `rooms` r ON r.`id` = s.`roomId` AND r.`name` = 'Pracovňa';

INSERT INTO `books` (`title`, `author`, `publishYear`, `shelfId`)
SELECT b.`title`, b.`author`, b.`publishYear`, s.`id`
FROM (SELECT 'Stručná história času' AS `title`, 'Stephen Hawking' AS `author`, 1988 AS `publishYear`
      UNION ALL SELECT 'Vesmír' AS `title`, 'Carl Sagan' AS `author`, 1980 AS `publishYear`) b
JOIN `shelves` s ON s.`name` = 'Polica C3'
JOIN `rooms` r ON r.`id` = s.`roomId` AND r.`name` = 'Pracovňa';

INSERT INTO `books` (`title`, `author`, `publishYear`, `shelfId`)
SELECT b.`title`, b.`author`, b.`publishYear`, s.`id`
FROM (SELECT 'Sebecký gén' AS `title`, 'Richard Dawkins' AS `author`, 1976 AS `publishYear`
      UNION ALL SELECT 'Sociologická imaginácia' AS `title`, 'C. Wright Mills' AS `author`, 1959 AS `publishYear`) b
JOIN `shelves` s ON s.`name` = 'Polica C4'
JOIN `rooms` r ON r.`id` = s.`roomId` AND r.`name` = 'Pracovňa';

INSERT INTO `books` (`title`, `author`, `publishYear`, `shelfId`)
SELECT b.`title`, b.`author`, b.`publishYear`, s.`id`
FROM (SELECT 'Mužovo hľadanie zmyslu' AS `title`, 'Viktor E. Frankl' AS `author`, 1946 AS `publishYear`
      UNION ALL SELECT 'Myslenie, rýchle a pomalé' AS `title`, 'Daniel Kahneman' AS `author`, 2011 AS `publishYear`) b
JOIN `shelves` s ON s.`name` = 'Polica C5'
JOIN `rooms` r ON r.`id` = s.`roomId` AND r.`name` = 'Pracovňa';

INSERT INTO `books` (`title`, `author`, `publishYear`, `shelfId`)
SELECT b.`title`, b.`author`, b.`publishYear`, s.`id`
FROM (SELECT 'Mlčiaca jar' AS `title`, 'Rachel Carsonová' AS `author`, 1962 AS `publishYear`
      UNION ALL SELECT 'O pôvode druhov' AS `title`, 'Charles Darwin' AS `author`, 1859 AS `publishYear`) b
JOIN `shelves` s ON s.`name` = 'Polica C6'
JOIN `rooms` r ON r.`id` = s.`roomId` AND r.`name` = 'Pracovňa';

INSERT INTO `books` (`title`, `author`, `publishYear`, `shelfId`)
SELECT b.`title`, b.`author`, b.`publishYear`, s.`id`
FROM (SELECT '21 lekcií pre 21. storočie' AS `title`, 'Yuval Noah Harari' AS `author`, 2018 AS `publishYear`
      UNION ALL SELECT 'Nadácia' AS `title`, 'Isaac Asimov' AS `author`, 1951 AS `publishYear`) b
JOIN `shelves` s ON s.`name` = 'Polica C7'
JOIN `rooms` r ON r.`id` = s.`roomId` AND r.`name` = 'Pracovňa';

INSERT INTO `books` (`title`, `author`, `publishYear`, `shelfId`)
SELECT b.`title`, b.`author`, b.`publishYear`, s.`id`
FROM (SELECT 'Jana Eyrová' AS `title`, 'Charlotte Brontëová' AS `author`, 1847 AS `publishYear`
      UNION ALL SELECT 'Búrlivé výšiny' AS `title`, 'Emily Brontëová' AS `author`, 1847 AS `publishYear`) b
JOIN `shelves` s ON s.`name` = 'Polica D2'
JOIN `rooms` r ON r.`id` = s.`roomId` AND r.`name` = 'Spálňa';

INSERT INTO `books` (`title`, `author`, `publishYear`, `shelfId`)
SELECT b.`title`, b.`author`, b.`publishYear`, s.`id`
FROM (SELECT 'Malé ženy' AS `title`, 'Louisa May Alcottová' AS `author`, 1868 AS `publishYear`
      UNION ALL SELECT 'Nórsky les' AS `title`, 'Haruki Murakami' AS `author`, 1987 AS `publishYear`) b
JOIN `shelves` s ON s.`name` = 'Polica D3'
JOIN `rooms` r ON r.`id` = s.`roomId` AND r.`name` = 'Spálňa';

INSERT INTO `books` (`title`, `author`, `publishYear`, `shelfId`)
SELECT b.`title`, b.`author`, b.`publishYear`, s.`id`
FROM (SELECT 'Zápisník jednej lásky' AS `title`, 'Nicholas Sparks' AS `author`, 1996 AS `publishYear`
      UNION ALL SELECT 'Starec a more' AS `title`, 'Ernest Hemingway' AS `author`, 1952 AS `publishYear`) b
JOIN `shelves` s ON s.`name` = 'Polica D4'
JOIN `rooms` r ON r.`id` = s.`roomId` AND r.`name` = 'Spálňa';

-- nezaradené knihy (bez police a miestnosti)
INSERT INTO `books` (`title`, `author`, `publishYear`)
VALUES ('Duna', 'Frank Herbert', 1965),
       ('Meno ruže', 'Umberto Eco', 1980),
       ('Sto rokov samoty', 'Gabriel García Márquez', 1967);
