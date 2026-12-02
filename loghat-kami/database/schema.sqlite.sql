CREATE TABLE `USER_ACCOUNT` (
  `user_id` INTEGER PRIMARY KEY,
  `speaker_id` VARCHAR(255) NOT NULL,
  `full_name` VARCHAR(255) NOT NULL,
  `username` VARCHAR(30) NULL,
  `avatar_file` VARCHAR(80) NULL,
  `auth_version` INTEGER NOT NULL DEFAULT 1,
  `email` VARCHAR(255) COLLATE NOCASE NOT NULL,
  `password_hash` VARCHAR(255) NOT NULL,
  `role` VARCHAR(30) NOT NULL DEFAULT 'contributor',
  `date` DATE NOT NULL,
  UNIQUE (`email`),
  UNIQUE (`speaker_id`)
);

CREATE TABLE `LANGUAGE_EXPERT` (
  `expert_id` INTEGER PRIMARY KEY,
  `user_id` INTEGER NOT NULL,
  `age` INT NOT NULL,
  `spoken_dialect_since_childhood` BOOLEAN NOT NULL,
  `eligibility_verified` BOOLEAN NOT NULL DEFAULT '0',
  UNIQUE (`user_id`),
  CONSTRAINT `fk_language_expert_user_id` FOREIGN KEY (`user_id`) REFERENCES `USER_ACCOUNT` (`user_id`) ON DELETE RESTRICT
);

CREATE TABLE `DIALECT_AREA` (
  `area_id` INTEGER PRIMARY KEY,
  `area_name` VARCHAR(255) NOT NULL,
  UNIQUE (`area_name`)
);

CREATE TABLE `DISTRICT` (
  `district_id` INTEGER PRIMARY KEY,
  `area_id` INTEGER NOT NULL,
  `district_name` VARCHAR(255) NOT NULL,
  UNIQUE (`district_name`),
  CONSTRAINT `fk_district_area_id` FOREIGN KEY (`area_id`) REFERENCES `DIALECT_AREA` (`area_id`) ON DELETE RESTRICT
);

CREATE TABLE `VERIFIED_CORPUS` (
  `corpus_id` INTEGER PRIMARY KEY,
  `last_updated` DATETIME NOT NULL
);

CREATE TABLE `DIALECT_ENTRY` (
  `entry_id` INTEGER PRIMARY KEY,
  `user_id` INTEGER NOT NULL,
  `district_id` INTEGER NOT NULL,
  `corpus_id` INTEGER NULL,
  `word` VARCHAR(80) NOT NULL,
  `contextual_meaning` TEXT NOT NULL,
  `example_sentence` TEXT NOT NULL,
  `word_category` VARCHAR(255) NULL,
  `verification_status` VARCHAR(30) NOT NULL DEFAULT 'pending',
  `submitted_at` DATETIME NOT NULL,
  CONSTRAINT `fk_dialect_entry_corpus_id` FOREIGN KEY (`corpus_id`) REFERENCES `VERIFIED_CORPUS` (`corpus_id`) ON DELETE RESTRICT,
  CONSTRAINT `fk_dialect_entry_district_id` FOREIGN KEY (`district_id`) REFERENCES `DISTRICT` (`district_id`) ON DELETE RESTRICT,
  CONSTRAINT `fk_dialect_entry_user_id` FOREIGN KEY (`user_id`) REFERENCES `USER_ACCOUNT` (`user_id`) ON DELETE RESTRICT
);

CREATE TABLE `AUDIO_RECORDING` (
  `audio_id` INTEGER PRIMARY KEY,
  `entry_id` INTEGER NOT NULL,
  `audio_type` VARCHAR(30) NOT NULL,
  `file_path` VARCHAR(255) NOT NULL,
  `duration` FLOAT NULL,
  `uploaded_at` DATETIME NOT NULL,
  UNIQUE (`entry_id`, `audio_type`),
  CONSTRAINT `fk_audio_recording_entry_id` FOREIGN KEY (`entry_id`) REFERENCES `DIALECT_ENTRY` (`entry_id`) ON DELETE RESTRICT
);

CREATE TABLE `AI_SCREENING_RESULT` (
  `screening_id` INTEGER PRIMARY KEY,
  `entry_id` INTEGER NOT NULL,
  `screened_at` DATETIME NOT NULL,
  `spelling_flags` TEXT NULL,
  `completeness_flags` TEXT NULL,
  `language_use_flags` TEXT NULL,
  `meaning_suggestion` TEXT NULL,
  `example_sentence_suggestion` TEXT NULL,
  UNIQUE (`entry_id`),
  CONSTRAINT `fk_ai_screening_result_entry_id` FOREIGN KEY (`entry_id`) REFERENCES `DIALECT_ENTRY` (`entry_id`) ON DELETE RESTRICT
);

CREATE TABLE `VERIFICATION_RECORD` (
  `verification_id` INTEGER PRIMARY KEY,
  `expert_id` INTEGER NOT NULL,
  `entry_id` INTEGER NOT NULL,
  `reviewed_at` DATETIME NOT NULL,
  `decision` VARCHAR(30) NOT NULL,
  `expert_label` VARCHAR(255) NULL,
  `correction_notes` TEXT NOT NULL,
  CONSTRAINT `fk_verification_record_entry_id` FOREIGN KEY (`entry_id`) REFERENCES `DIALECT_ENTRY` (`entry_id`) ON DELETE RESTRICT,
  CONSTRAINT `fk_verification_record_expert_id` FOREIGN KEY (`expert_id`) REFERENCES `LANGUAGE_EXPERT` (`expert_id`) ON DELETE RESTRICT
);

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


CREATE UNIQUE INDEX user_account_username_unique ON USER_ACCOUNT(username);

CREATE TABLE USER_PROFILE_PHOTO (user_id INTEGER NOT NULL PRIMARY KEY,mime VARCHAR(40) NOT NULL,image_data BLOB NOT NULL,version VARCHAR(32) NOT NULL,updated_at DATETIME NOT NULL,FOREIGN KEY (user_id) REFERENCES USER_ACCOUNT(user_id));
