-- Loghat Kami: nine-table schema for MySQL 8 / MariaDB 10.4+.
-- Import into a NEW, empty database. No DROP statements or sample credentials.
-- STRING in the ERD maps to VARCHAR; IDs are unsigned INT.
SET NAMES utf8mb4;

CREATE TABLE `USER_ACCOUNT` (
  `user_id` INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `speaker_id` VARCHAR(255) NOT NULL,
  `full_name` VARCHAR(255) NOT NULL,
  `email` VARCHAR(255) NOT NULL,
  `password_hash` VARCHAR(255) NOT NULL,
  `role` VARCHAR(30) NOT NULL DEFAULT 'contributor',
  `date` DATE NOT NULL,
  UNIQUE KEY `user_account_email_unique` (`email`),
  UNIQUE KEY `user_account_speaker_id_unique` (`speaker_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `LANGUAGE_EXPERT` (
  `expert_id` INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT UNSIGNED NOT NULL,
  `age` INT NOT NULL,
  `spoken_dialect_since_childhood` BOOLEAN NOT NULL,
  `eligibility_verified` BOOLEAN NOT NULL DEFAULT '0',
  UNIQUE KEY `language_expert_user_id_unique` (`user_id`),
  CONSTRAINT `fk_language_expert_user_id` FOREIGN KEY (`user_id`) REFERENCES `USER_ACCOUNT` (`user_id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `DIALECT_AREA` (
  `area_id` INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `area_name` VARCHAR(255) NOT NULL,
  UNIQUE KEY `dialect_area_area_name_unique` (`area_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `DISTRICT` (
  `district_id` INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `area_id` INT UNSIGNED NOT NULL,
  `district_name` VARCHAR(255) NOT NULL,
  UNIQUE KEY `district_district_name_unique` (`district_name`),
  CONSTRAINT `fk_district_area_id` FOREIGN KEY (`area_id`) REFERENCES `DIALECT_AREA` (`area_id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `VERIFIED_CORPUS` (
  `corpus_id` INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `last_updated` DATETIME NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `DIALECT_ENTRY` (
  `entry_id` INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT UNSIGNED NOT NULL,
  `district_id` INT UNSIGNED NOT NULL,
  `corpus_id` INT UNSIGNED NULL,
  `word` VARCHAR(80) NOT NULL,
  `contextual_meaning` TEXT NOT NULL,
  `example_sentence` TEXT NOT NULL,
  `word_category` VARCHAR(255) NULL,
  `verification_status` VARCHAR(30) NOT NULL DEFAULT 'pending',
  `submitted_at` DATETIME NOT NULL,
  KEY `dialect_entry_verification_status_index` (`verification_status`),
  CONSTRAINT `fk_dialect_entry_corpus_id` FOREIGN KEY (`corpus_id`) REFERENCES `VERIFIED_CORPUS` (`corpus_id`) ON DELETE RESTRICT,
  CONSTRAINT `fk_dialect_entry_district_id` FOREIGN KEY (`district_id`) REFERENCES `DISTRICT` (`district_id`) ON DELETE RESTRICT,
  CONSTRAINT `fk_dialect_entry_user_id` FOREIGN KEY (`user_id`) REFERENCES `USER_ACCOUNT` (`user_id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `AUDIO_RECORDING` (
  `audio_id` INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `entry_id` INT UNSIGNED NOT NULL,
  `audio_type` VARCHAR(30) NOT NULL,
  `file_path` VARCHAR(255) NOT NULL,
  `duration` FLOAT NULL,
  `uploaded_at` DATETIME NOT NULL,
  UNIQUE KEY `audio_recording_entry_id_audio_type_unique` (`entry_id`, `audio_type`),
  CONSTRAINT `fk_audio_recording_entry_id` FOREIGN KEY (`entry_id`) REFERENCES `DIALECT_ENTRY` (`entry_id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `AI_SCREENING_RESULT` (
  `screening_id` INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `entry_id` INT UNSIGNED NOT NULL,
  `screened_at` DATETIME NOT NULL,
  `spelling_flags` TEXT NULL,
  `completeness_flags` TEXT NULL,
  `language_use_flags` TEXT NULL,
  `meaning_suggestion` TEXT NULL,
  `example_sentence_suggestion` TEXT NULL,
  UNIQUE KEY `ai_screening_result_entry_id_unique` (`entry_id`),
  CONSTRAINT `fk_ai_screening_result_entry_id` FOREIGN KEY (`entry_id`) REFERENCES `DIALECT_ENTRY` (`entry_id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `VERIFICATION_RECORD` (
  `verification_id` INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `expert_id` INT UNSIGNED NOT NULL,
  `entry_id` INT UNSIGNED NOT NULL,
  `reviewed_at` DATETIME NOT NULL,
  `decision` VARCHAR(30) NOT NULL,
  `expert_label` VARCHAR(255) NULL,
  `correction_notes` TEXT NOT NULL,
  CONSTRAINT `fk_verification_record_entry_id` FOREIGN KEY (`entry_id`) REFERENCES `DIALECT_ENTRY` (`entry_id`) ON DELETE RESTRICT,
  CONSTRAINT `fk_verification_record_expert_id` FOREIGN KEY (`expert_id`) REFERENCES `LANGUAGE_EXPERT` (`expert_id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Reference data only; no dialect claims and no user accounts.
INSERT INTO `DIALECT_AREA` (`area_id`,`area_name`) VALUES (1,'Loghat Hulu'),(2,'Loghat Hilir');
INSERT INTO `VERIFIED_CORPUS` (`corpus_id`,`last_updated`) VALUES (1,CURRENT_TIMESTAMP);
INSERT INTO `DISTRICT` (`area_id`,`district_name`) VALUES (1,'Baling');
INSERT INTO `DISTRICT` (`area_id`,`district_name`) VALUES (1,'Sik');
INSERT INTO `DISTRICT` (`area_id`,`district_name`) VALUES (1,'Padang Terap');
INSERT INTO `DISTRICT` (`area_id`,`district_name`) VALUES (2,'Kota Setar');
INSERT INTO `DISTRICT` (`area_id`,`district_name`) VALUES (2,'Pendang');
INSERT INTO `DISTRICT` (`area_id`,`district_name`) VALUES (2,'Yan');
INSERT INTO `DISTRICT` (`area_id`,`district_name`) VALUES (2,'Kuala Muda');

-- Laravel migration ledger: importing this file and then running artisan migrate will not recreate tables.
CREATE TABLE `migrations` (`id` INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY, `migration` VARCHAR(255) NOT NULL, `batch` INT NOT NULL) ENGINE=InnoDB;
INSERT INTO `migrations` (`migration`,`batch`) VALUES ('2026_12_02_000000_create_loghat_kami_schema',1);
