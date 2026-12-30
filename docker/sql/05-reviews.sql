-- Súkromné hodnotenia kníh: jeden používateľ má ku knihe najviac jedno
CREATE TABLE `reviews`
(
    `id`        INT AUTO_INCREMENT PRIMARY KEY,
    `userId`    INT           NOT NULL,
    `bookId`    INT           NOT NULL,
    `rating`    TINYINT       NOT NULL CHECK (`rating` BETWEEN 1 AND 5),
    `comment`   VARCHAR(1000) NULL,
    `createdAt` DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY `uq_reviews_user_book` (`userId`, `bookId`),
    CONSTRAINT `fk_reviews_user` FOREIGN KEY (`userId`) REFERENCES `users` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_reviews_book` FOREIGN KEY (`bookId`) REFERENCES `books` (`id`) ON DELETE CASCADE
) DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

INSERT INTO `reviews` (`userId`, `bookId`, `rating`, `comment`, `createdAt`)
SELECT u.`id`, b.`id`, r.`rating`, r.`comment`, r.`createdAt`
FROM (SELECT 'nikola' AS `username`, 'Malý princ' AS `title`, 5 AS `rating`,
             'Krátka kniha, ku ktorej sa rada vraciam.' AS `comment`, '2026-12-28' AS `createdAt`
      UNION ALL SELECT 'nikola', 'Hobit', 5, 'Dobrodružstvo s výbornou atmosférou.', '2026-12-14'
      UNION ALL SELECT 'nikola', '1984', 4, 'Silný príbeh o moci a slobode.', '2026-12-03'
      UNION ALL SELECT 'jana', 'Alchymista', 3, 'Príjemné čítanie.', '2026-12-10') r
JOIN `users` u ON u.`username` = r.`username`
JOIN `books` b ON b.`title` = r.`title`;
