-- Vlastník miestnosti (1:N). Po zmazaní používateľa ostane miestnosť bez vlastníka.
ALTER TABLE `rooms`
    ADD COLUMN `userId` INT NULL,
    ADD CONSTRAINT `fk_rooms_user` FOREIGN KEY (`userId`) REFERENCES `users` (`id`)
        ON DELETE SET NULL ON UPDATE CASCADE;

UPDATE `rooms` SET `userId` = (SELECT `id` FROM `users` WHERE `username` = 'nikola')
WHERE `name` IN ('Obývačka', 'Pracovňa', 'Chodba');
UPDATE `rooms` SET `userId` = (SELECT `id` FROM `users` WHERE `username` = 'jana')
WHERE `name` IN ('Detská izba', 'Spálňa');
