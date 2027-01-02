-- Výpožičky: kto má knihu požičanú a odkedy
ALTER TABLE `books`
    ADD COLUMN `borrowedBy` INT      NULL,
    ADD COLUMN `borrowedAt` DATETIME NULL,
    ADD CONSTRAINT `fk_books_borrower` FOREIGN KEY (`borrowedBy`) REFERENCES `users` (`id`)
        ON DELETE SET NULL ON UPDATE CASCADE;

UPDATE `books`
SET `isAvailable` = 0,
    `borrowedBy`  = (SELECT `id` FROM `users` WHERE `username` = 'nikola'),
    `borrowedAt`  = '2026-12-20'
WHERE `title` = 'Harry Potter a Kameň mudrcov';

UPDATE `books`
SET `isAvailable` = 0,
    `borrowedBy`  = (SELECT `id` FROM `users` WHERE `username` = 'nikola'),
    `borrowedAt`  = '2026-12-28'
WHERE `title` = 'Pýcha a predsudok';

-- kniha bez vypožičiavateľa nemôže ostať vypožičaná, nemal by ju kto vrátiť
UPDATE `books` SET `isAvailable` = 1 WHERE `borrowedBy` IS NULL;
