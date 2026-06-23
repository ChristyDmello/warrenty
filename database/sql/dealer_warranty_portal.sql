ALTER TABLE `users`
    ADD COLUMN `business_name` VARCHAR(150) NULL AFTER `device_token`,
    ADD COLUMN `business_code` VARCHAR(80) NULL AFTER `business_name`,
    ADD COLUMN `business_email` VARCHAR(120) NULL AFTER `business_code`,
    ADD COLUMN `business_mobile` VARCHAR(45) NULL AFTER `business_email`,
    ADD COLUMN `business_address` TEXT NULL AFTER `business_mobile`,
    ADD COLUMN `city` VARCHAR(80) NULL AFTER `business_address`,
    ADD COLUMN `state` VARCHAR(80) NULL AFTER `city`,
    ADD COLUMN `postal_code` VARCHAR(20) NULL AFTER `state`,
    ADD COLUMN `gst_number` VARCHAR(50) NULL AFTER `postal_code`;

CREATE TABLE `warranty_registrations` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `dealer_id` BIGINT UNSIGNED NOT NULL,
    `warranty_id` VARCHAR(40) NOT NULL,
    `product_serial_number` VARCHAR(120) NOT NULL,
    `product_name` VARCHAR(150) NOT NULL,
    `model_number` VARCHAR(120) NULL,
    `customer_name` VARCHAR(150) NOT NULL,
    `customer_mobile_number` VARCHAR(45) NOT NULL,
    `customer_email` VARCHAR(120) NULL,
    `purchase_date` DATE NOT NULL,
    `warranty_start_date` DATE NOT NULL,
    `warranty_end_date` DATE NOT NULL,
    `invoice_path` TEXT NULL,
    `invoice_name` VARCHAR(255) NULL,
    `notes` TEXT NULL,
    `status` VARCHAR(20) NOT NULL DEFAULT 'active',
    `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `warranty_registrations_warranty_id_unique` (`warranty_id`),
    KEY `warranty_registrations_dealer_id_status_index` (`dealer_id`, `status`),
    KEY `warranty_registrations_product_customer_index` (`product_name`, `customer_name`),
    CONSTRAINT `warranty_registrations_dealer_id_foreign`
        FOREIGN KEY (`dealer_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
