CREATE TABLE `contacts` (
    `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id` INT(11) UNSIGNED NOT NULL,
    `kin_fname` VARCHAR(100) NOT NULL,
    `kin_sname` VARCHAR(100) NOT NULL,
    `kin_email` VARCHAR(100) NOT NULL,
    `kin_phone` VARCHAR(20) NOT NULL,
    `kin_address` TEXT,
    `kin_relationship` VARCHAR(50) NOT NULL,
    `created_at` DATETIME DEFAULT NULL,
    `updated_at` DATETIME DEFAULT NULL,
    `deleted_at` DATETIME DEFAULT NULL,
    PRIMARY KEY (`id`),
    FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci; 