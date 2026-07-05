-- Run once on existing `project` DB (phpMyAdmin or mysql CLI).
-- Safe to re-run MODIFY lines; ADD COLUMN may error if `code` already exists — ignore that line.

ALTER TABLE users
  MODIFY first_name varchar(64) NOT NULL,
  MODIFY last_name varchar(64) NOT NULL,
  MODIFY mobile varchar(20) NOT NULL,
  MODIFY email varchar(255) NOT NULL,
  MODIFY password varchar(255) NOT NULL;

ALTER TABLE users ADD COLUMN code int NOT NULL DEFAULT 0;
