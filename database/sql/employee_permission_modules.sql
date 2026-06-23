CREATE TABLE `modules` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(100) NOT NULL,
    `slug` VARCHAR(100) NOT NULL,
    `icon` VARCHAR(100) NULL,
    `route_name` VARCHAR(150) NULL,
    `sort_order` INT NOT NULL DEFAULT 0,
    `is_active` TINYINT(1) NOT NULL DEFAULT 1,
    `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `modules_slug_unique` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `user_module_permissions` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id` BIGINT UNSIGNED NOT NULL,
    `module_id` BIGINT UNSIGNED NOT NULL,
    `can_view` TINYINT(1) NOT NULL DEFAULT 0,
    `can_create` TINYINT(1) NOT NULL DEFAULT 0,
    `can_update` TINYINT(1) NOT NULL DEFAULT 0,
    `can_delete` TINYINT(1) NOT NULL DEFAULT 0,
    `can_global` TINYINT(1) NOT NULL DEFAULT 0,
    `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `user_module_permissions_user_id_module_id_unique` (`user_id`, `module_id`),
    CONSTRAINT `user_module_permissions_user_id_foreign`
        FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
    CONSTRAINT `user_module_permissions_module_id_foreign`
        FOREIGN KEY (`module_id`) REFERENCES `modules` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `modules` (`name`, `slug`, `icon`, `route_name`, `sort_order`, `is_active`)
VALUES
    ('Dealers', 'dealers', 'fas fa-store', 'employee.dealers', 1, 1),
    ('Employees', 'employees', 'fas fa-users', 'employee.employees', 2, 1);

-- Example employee insert (group_id = 2)
-- Replace values before running in production.
INSERT INTO `users`
(`group_id`, `username`, `password`, `firstname`, `lastname`, `email`, `mobile`, `is_active`, `activation`, `created_at`, `updated_at`)
VALUES
(2, 'employee_demo', '$2y$12$replace_with_bcrypt_hash_here', 'Demo', 'Employee', 'employee@example.com', '9999999999', 1, 'approved', NOW(), NOW());

-- Example permission assignment:
-- Gives the latest employee full access to both modules.
INSERT INTO `user_module_permissions` (`user_id`, `module_id`, `can_view`, `can_create`, `can_update`, `can_delete`, `can_global`)
SELECT u.id, m.id, 1, 1, 1, 1, 1
FROM `users` u
CROSS JOIN `modules` m
WHERE u.username = 'employee_demo'
  AND m.slug IN ('dealers', 'employees');
