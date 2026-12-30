CREATE TABLE `rooms`
(
    `id`          INT AUTO_INCREMENT PRIMARY KEY,
    `name`        VARCHAR(100) NOT NULL,
    `description` VARCHAR(255) NULL
) DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

INSERT INTO `rooms` (`name`, `description`)
VALUES ('Obývačka', 'Hlavná knižnica s románmi a detektívkami'),
       ('Chodba', 'Staršie neroztriedené knihy'),
       ('Detská izba', 'Rozprávky a knihy pre deti'),
       ('Pracovňa', 'Odborná literatúra a sci-fi'),
       ('Spálňa', 'Knihy na čítanie pred spaním');
