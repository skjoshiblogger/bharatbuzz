-- Database schema for Mehandi Design Generator

-- Table: festivals
CREATE TABLE `festivals` (
  `id` INT PRIMARY KEY AUTO_INCREMENT,
  `name` VARCHAR(255) NOT NULL,
  `description` TEXT,
  `color_theme` VARCHAR(7),
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table: body_parts
CREATE TABLE `body_parts` (
  `id` INT PRIMARY KEY AUTO_INCREMENT,
  `name` VARCHAR(255) NOT NULL,
  `display_name` VARCHAR(255),
  `image_path` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table: pattern_categories
CREATE TABLE `pattern_categories` (
  `id` INT PRIMARY KEY AUTO_INCREMENT,
  `name` VARCHAR(255) NOT NULL,
  `description` TEXT,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table: patterns
CREATE TABLE `patterns` (
  `id` INT PRIMARY KEY AUTO_INCREMENT,
  `name` VARCHAR(255) NOT NULL,
  `file_path` VARCHAR(255) NOT NULL,
  `category_id` INT,
  `downloads` INT DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`category_id`) REFERENCES `pattern_categories`(`id`) ON DELETE SET NULL ON UPDATE CASCADE
);

-- Table: generated_designs
CREATE TABLE `generated_designs` (
  `id` INT PRIMARY KEY AUTO_INCREMENT,
  `festival_id` INT,
  `body_part_id` INT,
  `pattern_id` INT,
  `generated_image_path` VARCHAR(255) NOT NULL,
  `user_ip` VARCHAR(45),
  `downloads` INT DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`festival_id`) REFERENCES `festivals`(`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  FOREIGN KEY (`body_part_id`) REFERENCES `body_parts`(`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  FOREIGN KEY (`pattern_id`) REFERENCES `patterns`(`id`) ON DELETE SET NULL ON UPDATE CASCADE
);

-- Table: blog_categories
CREATE TABLE `blog_categories` (
  `id` INT PRIMARY KEY AUTO_INCREMENT,
  `name` VARCHAR(255) NOT NULL,
  `slug` VARCHAR(255) NOT NULL UNIQUE,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table: blog_posts
CREATE TABLE `blog_posts` (
  `id` INT PRIMARY KEY AUTO_INCREMENT,
  `title` VARCHAR(255) NOT NULL,
  `slug` VARCHAR(255) NOT NULL UNIQUE,
  `content` LONGTEXT,
  `featured_image` VARCHAR(255),
  `category_id` INT,
  `status` VARCHAR(50) DEFAULT 'draft',
  `views` INT DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`category_id`) REFERENCES `blog_categories`(`id`) ON DELETE SET NULL ON UPDATE CASCADE
);

-- Table: gallery_images
CREATE TABLE `gallery_images` (
  `id` INT PRIMARY KEY AUTO_INCREMENT,
  `title` VARCHAR(255),
  `image_path` VARCHAR(255) NOT NULL,
  `festival_id` INT,
  `body_part_id` INT,
  `is_featured` BOOLEAN DEFAULT 0,
  `views` INT DEFAULT 0,
  `downloads` INT DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`festival_id`) REFERENCES `festivals`(`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  FOREIGN KEY (`body_part_id`) REFERENCES `body_parts`(`id`) ON DELETE SET NULL ON UPDATE CASCADE
);

-- Table: admin_users
CREATE TABLE `admin_users` (
  `id` INT PRIMARY KEY AUTO_INCREMENT,
  `username` VARCHAR(100) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `email` VARCHAR(255) NOT NULL UNIQUE,
  `last_login` TIMESTAMP NULL DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
