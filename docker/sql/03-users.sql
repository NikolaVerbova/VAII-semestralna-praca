-- Používateľské účty (heslá sú uložené ako bcrypt hash)
CREATE TABLE `users`
(
    `id`           INT AUTO_INCREMENT PRIMARY KEY,
    `username`     VARCHAR(50)  NOT NULL UNIQUE,
    `passwordHash` VARCHAR(255) NOT NULL,
    `role`         ENUM ('admin', 'user') NOT NULL DEFAULT 'user'
) DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

INSERT INTO `users` (`username`, `passwordHash`, `role`)
VALUES ('admin', '$2y$10$jhKIGX1s6qiAv6iGixv8nuKas8SVVqQx20V2ozy4DapYyhKxNLDcC', 'admin'),
       ('nikola', '$2y$10$EN/CLdT4nYIKRr/1ksCq1OIuhC1ldmt8peaYoh.daMp7o7bibfjxO', 'user'),
       ('jana', '$2y$10$k2utMww/4dad0N1KsFOZxuf0B4a539MN8Z4nHoyw2civLE36Coy0S', 'user');
