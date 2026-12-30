-- Kniha patrí do jednej miestnosti (1:N). Pri zmazaní miestnosti ostane kniha bez miestnosti.
CREATE TABLE `books`
(
    `id`          INT AUTO_INCREMENT PRIMARY KEY,
    `title`       VARCHAR(150) NOT NULL,
    `author`      VARCHAR(100) NOT NULL,
    `publishYear` INT          NULL,
    `shelf`       VARCHAR(30)  NULL,
    `isAvailable` TINYINT(1)   NOT NULL DEFAULT 1,
    `roomId`      INT          NULL,
    CONSTRAINT `fk_books_room` FOREIGN KEY (`roomId`) REFERENCES `rooms` (`id`)
        ON DELETE SET NULL ON UPDATE CASCADE
) DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

INSERT INTO `books` (`title`, `author`, `publishYear`, `shelf`, `isAvailable`, `roomId`)
SELECT 'Malý princ', 'Antoine de Saint-Exupéry', 1943, 'Polica A1', 1, `id` FROM `rooms` WHERE `name` = 'Obývačka';
INSERT INTO `books` (`title`, `author`, `publishYear`, `shelf`, `isAvailable`, `roomId`)
SELECT 'Harry Potter a Kameň mudrcov', 'J. K. Rowlingová', 1997, 'Polica B2', 0, `id` FROM `rooms` WHERE `name` = 'Detská izba';
INSERT INTO `books` (`title`, `author`, `publishYear`, `shelf`, `isAvailable`, `roomId`)
SELECT 'Hobit', 'J. R. R. Tolkien', 1937, 'Polica A2', 1, `id` FROM `rooms` WHERE `name` = 'Obývačka';
INSERT INTO `books` (`title`, `author`, `publishYear`, `shelf`, `isAvailable`, `roomId`)
SELECT 'Alchymista', 'Paulo Coelho', 1988, 'Polica C2', 1, `id` FROM `rooms` WHERE `name` = 'Pracovňa';


INSERT INTO `books` (`title`, `author`, `publishYear`, `shelf`, `isAvailable`, `roomId`)
SELECT
    b.title,
    b.author,
    b.publishYear,
    b.shelf,
    b.isAvailable,
    r.id
FROM (
    SELECT 'Na západe nič nové' AS title,
           'Erich Maria Remarque' AS author,
           1929 AS publishYear,
           'Polica A3' AS shelf,
           1 AS isAvailable,
           'Obývačka' AS roomName

    UNION ALL SELECT 'Traja kamaráti', 'Erich Maria Remarque',
           1936, 'Polica A3', 1, 'Obývačka'
    UNION ALL SELECT 'Víťazný oblúk', 'Erich Maria Remarque',
           1945, 'Polica A3', 1, 'Obývačka'
    UNION ALL SELECT 'Čierny obelisk', 'Erich Maria Remarque',
           1956, 'Polica A4', 1, 'Obývačka'
    UNION ALL SELECT '1984', 'George Orwell',
           1949, 'Polica A4', 1, 'Obývačka'
    UNION ALL SELECT 'Pýcha a predsudok', 'Jane Austenová',
           1813, 'Polica A5', 1, 'Obývačka'
    UNION ALL SELECT 'Vražda v Orient exprese', 'Agatha Christie',
           1934, 'Polica A5', 1, 'Obývačka'
    UNION ALL SELECT 'Zločin a trest', 'Fiodor Michajlovič Dostojevskij',
           1866, 'Polica A6', 1, 'Obývačka'

    UNION ALL SELECT 'Za siedmimi divmi sveta', 'Vojtech Zamarovský',
           1960, 'Polica H1', 1, 'Chodba'
    UNION ALL SELECT 'Bohovia a hrdinovia antických bájí', 'Vojtech Zamarovský',
           1969, 'Polica H1', 1, 'Chodba'
    UNION ALL SELECT 'Grécky zázrak', 'Vojtech Zamarovský',
           1971, 'Polica H1', 1, 'Chodba'
    UNION ALL SELECT 'Dejiny písané Rímom', 'Vojtech Zamarovský',
           1971, 'Polica H2', 1, 'Chodba'
    UNION ALL SELECT 'Objavenie Tróje', 'Vojtech Zamarovský',
           1964, 'Polica H2', 1, 'Chodba'
    UNION ALL SELECT 'Sapiens: Stručná história ľudstva', 'Yuval Noah Harari',
           2011, 'Polica H3', 1, 'Chodba'
    UNION ALL SELECT 'Zbrane, mikróby a oceľ', 'Jared Diamond',
           1997, 'Polica H3', 1, 'Chodba'
    UNION ALL SELECT 'Denník Anny Frankovej', 'Anne Franková',
           1947, 'Polica H4', 1, 'Chodba'

    UNION ALL SELECT 'Labyrint: Útek', 'James Dashner',
           2009, 'Polica B3', 1, 'Detská izba'
    UNION ALL SELECT 'Labyrint: Skúška ohňom', 'James Dashner',
           2010, 'Polica B3', 1, 'Detská izba'
    UNION ALL SELECT 'Labyrint: Smrteľná liečba', 'James Dashner',
           2011, 'Polica B3', 1, 'Detská izba'
    UNION ALL SELECT 'Hry o život', 'Suzanne Collinsová',
           2008, 'Polica B4', 1, 'Detská izba'
    UNION ALL SELECT 'Skúška ohňom', 'Suzanne Collinsová',
           2009, 'Polica B4', 1, 'Detská izba'
    UNION ALL SELECT 'Drozdajka', 'Suzanne Collinsová',
           2010, 'Polica B4', 1, 'Detská izba'
    UNION ALL SELECT 'Lev, šatník a čarodejnica', 'C. S. Lewis',
           1950, 'Polica B5', 1, 'Detská izba'
    UNION ALL SELECT 'Harry Potter a Tajomná komnata', 'J. K. Rowlingová',
           1998, 'Polica B5', 1, 'Detská izba'

    UNION ALL SELECT 'Stručná história času', 'Stephen Hawking',
           1988, 'Polica C3', 1, 'Pracovňa'
    UNION ALL SELECT 'Vesmír', 'Carl Sagan',
           1980, 'Polica C3', 1, 'Pracovňa'
    UNION ALL SELECT 'Sebecký gén', 'Richard Dawkins',
           1976, 'Polica C4', 1, 'Pracovňa'
    UNION ALL SELECT 'Sociologická imaginácia', 'C. Wright Mills',
           1959, 'Polica C4', 1, 'Pracovňa'
    UNION ALL SELECT 'Mužovo hľadanie zmyslu', 'Viktor E. Frankl',
           1946, 'Polica C5', 1, 'Pracovňa'
    UNION ALL SELECT 'Myslenie, rýchle a pomalé', 'Daniel Kahneman',
           2011, 'Polica C5', 1, 'Pracovňa'
    UNION ALL SELECT 'Mlčiaca jar', 'Rachel Carsonová',
           1962, 'Polica C6', 1, 'Pracovňa'
    UNION ALL SELECT 'O pôvode druhov', 'Charles Darwin',
           1859, 'Polica C6', 1, 'Pracovňa'
    UNION ALL SELECT '21 lekcií pre 21. storočie', 'Yuval Noah Harari',
           2018, 'Polica C7', 1, 'Pracovňa'
    UNION ALL SELECT 'Nadácia', 'Isaac Asimov',
           1951, 'Polica C7', 1, 'Pracovňa'

    UNION ALL SELECT 'Jana Eyrová', 'Charlotte Brontëová',
           1847, 'Polica D2', 1, 'Spálňa'
    UNION ALL SELECT 'Búrlivé výšiny', 'Emily Brontëová',
           1847, 'Polica D2', 1, 'Spálňa'
    UNION ALL SELECT 'Malé ženy', 'Louisa May Alcottová',
           1868, 'Polica D3', 1, 'Spálňa'
    UNION ALL SELECT 'Nórsky les', 'Haruki Murakami',
           1987, 'Polica D3', 1, 'Spálňa'
    UNION ALL SELECT 'Zápisník jednej lásky', 'Nicholas Sparks',
           1996, 'Polica D4', 1, 'Spálňa'
    UNION ALL SELECT 'Starec a more', 'Ernest Hemingway',
           1952, 'Polica D4', 1, 'Spálňa'
) AS b
INNER JOIN `rooms` AS r
    ON r.name = b.roomName;