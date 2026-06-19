CREATE TABLE IF NOT EXISTS `ory_users` (
  `id` INT PRIMARY KEY AUTO_INCREMENT,
  `name` VARCHAR(255) NOT NULL,
  `email` VARCHAR(255) UNIQUE NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `phone` VARCHAR(20),
  `address` TEXT,
  `avatar` VARCHAR(255),
  `role` ENUM('user', 'admin') DEFAULT 'user',
  `status` ENUM('active', 'inactive', 'banned') DEFAULT 'active',
  `email_verified` BOOLEAN DEFAULT FALSE,
  `last_login` TIMESTAMP NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX `email` (`email`),
  INDEX `role` (`role`),
  INDEX `created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `ory_domains` (
  `id` INT PRIMARY KEY AUTO_INCREMENT,
  `domain_name` VARCHAR(255) UNIQUE NOT NULL,
  `extension` VARCHAR(10) NOT NULL,
  `price` DECIMAL(10, 2) NOT NULL DEFAULT 0,
  `asking_price` DECIMAL(10, 2),
  `offer_price` DECIMAL(10, 2),
  `rating` INT DEFAULT 0,
  `quality` ENUM('poor', 'fair', 'good', 'excellent') DEFAULT 'fair',
  `description` TEXT,
  `featured` BOOLEAN DEFAULT FALSE,
  `featured_until` TIMESTAMP NULL,
  `status` ENUM('available', 'sold', 'under_offer', 'unavailable') DEFAULT 'available',
  `seller_id` INT,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (`seller_id`) REFERENCES `ory_users`(`id`) ON DELETE SET NULL,
  INDEX `domain_name` (`domain_name`),
  INDEX `price` (`price`),
  INDEX `status` (`status`),
  INDEX `featured` (`featured`),
  FULLTEXT INDEX `domain_search` (`domain_name`, `description`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `ory_domain_offers` (
  `id` INT PRIMARY KEY AUTO_INCREMENT,
  `domain_id` INT NOT NULL,
  `user_id` INT NOT NULL,
  `user_email` VARCHAR(255) NOT NULL,
  `offer_price` DECIMAL(10, 2) NOT NULL,
  `message` TEXT,
  `status` ENUM('pending', 'accepted', 'rejected', 'withdrawn') DEFAULT 'pending',
  `admin_note` TEXT,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (`domain_id`) REFERENCES `ory_domains`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`user_id`) REFERENCES `ory_users`(`id`) ON DELETE CASCADE,
  INDEX `domain_id` (`domain_id`),
  INDEX `user_id` (`user_id`),
  INDEX `status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `ory_categories` (
  `id` INT PRIMARY KEY AUTO_INCREMENT,
  `name` VARCHAR(255) NOT NULL,
  `slug` VARCHAR(255) UNIQUE NOT NULL,
  `description` TEXT,
  `icon` VARCHAR(50),
  `color` VARCHAR(7),
  `display_order` INT DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX `slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `ory_blog_posts` (
  `id` INT PRIMARY KEY AUTO_INCREMENT,
  `title` VARCHAR(255) NOT NULL,
  `slug` VARCHAR(255) UNIQUE NOT NULL,
  `category_id` INT,
  `author_id` INT NOT NULL,
  `content` LONGTEXT NOT NULL,
  `featured_image` VARCHAR(255),
  `excerpt` TEXT,
  `status` ENUM('draft', 'scheduled', 'published', 'archived') DEFAULT 'draft',
  `views` INT DEFAULT 0,
  `likes` INT DEFAULT 0,
  `loves` INT DEFAULT 0,
  `meta_title` VARCHAR(255),
  `meta_description` TEXT,
  `meta_keywords` TEXT,
  `language` ENUM('en', 'bn') DEFAULT 'en',
  `published_at` TIMESTAMP NULL,
  `scheduled_at` TIMESTAMP NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (`category_id`) REFERENCES `ory_categories`(`id`) ON DELETE SET NULL,
  FOREIGN KEY (`author_id`) REFERENCES `ory_users`(`id`) ON DELETE CASCADE,
  INDEX `slug` (`slug`),
  INDEX `status` (`status`),
  INDEX `category_id` (`category_id`),
  FULLTEXT INDEX `blog_search` (`title`, `content`, `excerpt`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `ory_blog_reactions` (
  `id` INT PRIMARY KEY AUTO_INCREMENT,
  `post_id` INT NOT NULL,
  `user_id` INT,
  `user_ip` VARCHAR(45),
  `reaction_type` ENUM('like', 'love') DEFAULT 'like',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`post_id`) REFERENCES `ory_blog_posts`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`user_id`) REFERENCES `ory_users`(`id`) ON DELETE CASCADE,
  UNIQUE KEY `unique_reaction` (`post_id`, `user_id`, `user_ip`, `reaction_type`),
  INDEX `post_id` (`post_id`),
  INDEX `user_id` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `ory_payments` (
  `id` INT PRIMARY KEY AUTO_INCREMENT,
  `user_id` INT NOT NULL,
  `domain_id` INT,
  `order_id` VARCHAR(255) UNIQUE,
  `amount` DECIMAL(10, 2) NOT NULL,
  `currency` VARCHAR(10) DEFAULT 'USD',
  `payment_method` ENUM('usdt_bep20', 'trx', 'trc20') NOT NULL,
  `wallet_address` VARCHAR(255),
  `transaction_hash` VARCHAR(255),
  `proof_image` VARCHAR(255),
  `status` ENUM('pending', 'approved', 'rejected', 'cancelled') DEFAULT 'pending',
  `notes` TEXT,
  `admin_note` TEXT,
  `approved_by` INT,
  `approved_at` TIMESTAMP NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `ory_users`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`domain_id`) REFERENCES `ory_domains`(`id`) ON DELETE SET NULL,
  FOREIGN KEY (`approved_by`) REFERENCES `ory_users`(`id`) ON DELETE SET NULL,
  INDEX `user_id` (`user_id`),
  INDEX `status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `ory_notifications` (
  `id` INT PRIMARY KEY AUTO_INCREMENT,
  `user_id` INT,
  `type` ENUM('post', 'domain', 'offer', 'payment', 'system', 'admin') DEFAULT 'system',
  `title` VARCHAR(255) NOT NULL,
  `message` TEXT NOT NULL,
  `related_id` INT,
  `related_type` VARCHAR(50),
  `is_read` BOOLEAN DEFAULT FALSE,
  `action_url` VARCHAR(255),
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `ory_users`(`id`) ON DELETE CASCADE,
  INDEX `user_id` (`user_id`),
  INDEX `is_read` (`is_read`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `ory_contact_messages` (
  `id` INT PRIMARY KEY AUTO_INCREMENT,
  `name` VARCHAR(255) NOT NULL,
  `email` VARCHAR(255) NOT NULL,
  `phone` VARCHAR(20),
  `subject` VARCHAR(255),
  `message` TEXT NOT NULL,
  `is_read` BOOLEAN DEFAULT FALSE,
  `replied` BOOLEAN DEFAULT FALSE,
  `reply_message` TEXT,
  `replied_at` TIMESTAMP NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX `email` (`email`),
  INDEX `is_read` (`is_read`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `ory_password_resets` (
  `id` INT PRIMARY KEY AUTO_INCREMENT,
  `user_id` INT NOT NULL,
  `email` VARCHAR(255) NOT NULL,
  `token` VARCHAR(255) UNIQUE NOT NULL,
  `status` ENUM('pending', 'used', 'expired') DEFAULT 'pending',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `expires_at` TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `ory_users`(`id`) ON DELETE CASCADE,
  INDEX `token` (`token`),
  INDEX `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `ory_partners` (
  `id` INT PRIMARY KEY AUTO_INCREMENT,
  `name` VARCHAR(255) NOT NULL,
  `logo` VARCHAR(255) NOT NULL,
  `url` VARCHAR(255),
  `description` TEXT,
  `display_order` INT DEFAULT 0,
  `active` BOOLEAN DEFAULT TRUE,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX `active` (`active`),
  INDEX `display_order` (`display_order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `ory_settings` (
  `id` INT PRIMARY KEY AUTO_INCREMENT,
  `setting_key` VARCHAR(255) UNIQUE NOT NULL,
  `setting_value` LONGTEXT,
  `type` ENUM('string', 'boolean', 'integer', 'json') DEFAULT 'string',
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX `setting_key` (`setting_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `ory_activity_logs` (
  `id` INT PRIMARY KEY AUTO_INCREMENT,
  `user_id` INT,
  `action` VARCHAR(255) NOT NULL,
  `module` VARCHAR(100),
  `description` TEXT,
  `ip_address` VARCHAR(45),
  `user_agent` TEXT,
  `status` ENUM('success', 'failed') DEFAULT 'success',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `ory_users`(`id`) ON DELETE SET NULL,
  INDEX `user_id` (`user_id`),
  INDEX `action` (`action`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `ory_security_logs` (
  `id` INT PRIMARY KEY AUTO_INCREMENT,
  `event_type` VARCHAR(100) NOT NULL,
  `user_id` INT,
  `ip_address` VARCHAR(45),
  `description` TEXT,
  `severity` ENUM('low', 'medium', 'high', 'critical') DEFAULT 'medium',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `ory_users`(`id`) ON DELETE SET NULL,
  INDEX `event_type` (`event_type`),
  INDEX `severity` (`severity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO `ory_categories` (`id`, `name`, `slug`, `description`, `icon`, `color`) VALUES
(1, 'Technology', 'technology', 'Latest tech news and updates', 'fa-microchip', '#667eea'),
(2, 'Business', 'business', 'Business insights and tips', 'fa-briefcase', '#764ba2'),
(3, 'Domains', 'domains', 'Domain tips and guides', 'fa-globe', '#f093fb'),
(4, 'Marketing', 'marketing', 'Digital marketing strategies', 'fa-chart-line', '#4facfe'),
(5, 'Tutorials', 'tutorials', 'How-to guides and tutorials', 'fa-book', '#43e97b');

INSERT IGNORE INTO `ory_settings` (`setting_key`, `setting_value`, `type`) VALUES
('site_name', 'Oryzenx', 'string'),
('site_email', 'contact@oryzenx.com', 'string'),
('site_url', 'https://oryzenx.com', 'string'),
('min_offer_price', '150', 'integer'),
('wallet_usdt_bep20', '0x79395cbf73a98c48bfa53480d16cd5b428b5aff9', 'string'),
('wallet_trx', 'TLKZgeHU45vMuZcHeEHQ95GZQ2UhB3cfxV', 'string'),
('wallet_trc20', 'TLKZgeHU45vMuZcHeEHQ95GZQ2UhB3cfxV', 'string'),
('items_per_page', '15', 'integer'),
('maintenance_mode', 'false', 'boolean'),
('allow_registrations', 'true', 'boolean');