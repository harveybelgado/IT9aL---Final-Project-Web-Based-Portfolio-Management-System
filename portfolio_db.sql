CREATE DATABASE IF NOT EXISTS `portfolio_db`;
USE `portfolio_db`;

CREATE TABLE IF NOT EXISTS `users` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `username` VARCHAR(50) NOT NULL UNIQUE,
    `password` VARCHAR(255) NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS `projects` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `title` VARCHAR(255) NOT NULL,
    `description` TEXT NOT NULL,
    `image_url` VARCHAR(255) DEFAULT NULL,
    `link` VARCHAR(255) DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS `skills` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `skill_name` VARCHAR(100) NOT NULL,
    `proficiency_level` INT DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS `experiences` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `job_title` VARCHAR(255) NOT NULL,
    `company` VARCHAR(255) NOT NULL,
    `description` TEXT NOT NULL,
    `start_date` DATE NOT NULL,
    `end_date` DATE DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS `messages` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(255) NOT NULL,
    `email` VARCHAR(255) NOT NULL,
    `subject` VARCHAR(255) DEFAULT NULL,
    `message` TEXT NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert default admin user (username: admin, password: password)
INSERT IGNORE INTO `users` (`id`, `username`, `password`) VALUES (1, 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- Insert sample skills
INSERT IGNORE INTO `skills` (`skill_name`, `proficiency_level`) VALUES
('UI/UX Design', 85),
('HTML/CSS', 90),
('JavaScript', 75),
('PHP', 80),
('MySQL', 85),
('Photoshop', 70),
('Figma', 80),
('Digital Art', 75);

-- Insert sample projects
INSERT IGNORE INTO `projects` (`title`, `description`, `image_url`, `link`) VALUES
('Portfolio Website', 'A dynamic portfolio website built with PHP and MySQL, featuring admin panel for content management.', 'https://via.placeholder.com/400x250/3b82f6/ffffff?text=Portfolio+Website', '#'),
('UI/UX Mobile App Design', 'Mobile app design concept for a travel planning application with intuitive user interface.', 'https://via.placeholder.com/400x250/667eea/ffffff?text=Mobile+App+Design', '#'),
('Digital Art Collection', 'A collection of digital artworks created using various digital tools and techniques.', 'https://via.placeholder.com/400x250/764ba2/ffffff?text=Digital+Art', '#'),
('Photography Portfolio', 'Personal photography collection showcasing travel experiences and cultural moments.', 'https://via.placeholder.com/400x250/1f2937/ffffff?text=Photography', '#');

-- Insert sample experiences
INSERT IGNORE INTO `experiences` (`job_title`, `company`, `description`, `start_date`, `end_date`) VALUES
('UI/UX Design Intern', 'Tech Startup', 'Worked on user interface design for web applications, conducted user research, and created wireframes and prototypes.', '2023-06-01', '2023-12-01'),
('Web Development Student', 'University of Mindanao', 'Learning full-stack web development, focusing on PHP, MySQL, JavaScript, and modern web technologies.', '2022-08-01', NULL),
('Freelance Digital Artist', 'Self-Employed', 'Creating digital artwork for clients, designing graphics, and exploring various digital art techniques.', '2021-01-01', NULL);
