-- MySQL Workbench Forward Engineering

SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0;
SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0;
SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION';

-- -----------------------------------------------------
-- Schema calendrier
-- -----------------------------------------------------

CREATE SCHEMA IF NOT EXISTS `calendrier` DEFAULT CHARACTER SET utf8 ;
USE `calendrier` ;

-- -----------------------------------------------------
-- Table `calendrier`.`Utilisateurs`
-- -----------------------------------------------------

CREATE TABLE IF NOT EXISTS `Utilisateurs` (
  `idUtilisateur` INT NOT NULL AUTO_INCREMENT,
  `nomUtilisateur` VARCHAR(50) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `prenom` VARCHAR(50) NULL,
  `nom` VARCHAR(50) NULL,
  `email` VARCHAR(100) NULL,
  `telephone` VARCHAR(20) NULL,
  `role` ENUM('client','employe','administrateur') NOT NULL DEFAULT 'client',
  `dateCree` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `dateModifie` DATETIME NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`idUtilisateur`)
) ENGINE=InnoDB;

-- -----------------------------------------------------
-- Table `calendrier`.`Participants`
-- -----------------------------------------------------

CREATE TABLE IF NOT EXISTS `Participants` (
  `idParticipant` INT NOT NULL AUTO_INCREMENT,
  `idUtilisateur` INT NULL,
  `username` VARCHAR(100) NOT NULL,
  `email` VARCHAR(100) NULL,
  `telephone` VARCHAR(20) NULL,
  PRIMARY KEY (`idParticipant`),
  CONSTRAINT `fk_participant_utilisateur` FOREIGN KEY (`idUtilisateur`) REFERENCES `Utilisateurs`(`idUtilisateur`) ON DELETE SET NULL
) ENGINE=InnoDB;

-- -----------------------------------------------------
-- Table `calendrier`.`Evenements`
-- -----------------------------------------------------

CREATE TABLE IF NOT EXISTS `Evenements` (
  `idEvenement` INT NOT NULL AUTO_INCREMENT,
  `titre` VARCHAR(100) NOT NULL,
  `description` TEXT NULL,
  `lieu` VARCHAR(100) NULL,
  `dateDebut` DATETIME NOT NULL,
  `dateFin` DATETIME NULL,
  `statut` ENUM('planifie','en_cours','termine','annule') NOT NULL DEFAULT 'planifie',
  `creePar` INT NOT NULL,
  `dateCree` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `modifieDate` DATETIME NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`idEvenement`),
  CONSTRAINT `fk_evenement_createur` FOREIGN KEY (`creePar`) REFERENCES `Utilisateurs`(`idUtilisateur`) ON DELETE RESTRICT
) ENGINE=InnoDB;

-- -----------------------------------------------------
-- Table `calendrier`.`ParticipantsEvenements`
-- -----------------------------------------------------

CREATE TABLE IF NOT EXISTS `ParticipantsEvenements` (
  `idEvenement` INT NOT NULL,
  `idParticipant` INT NOT NULL,
  `dateAjout` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`idEvenement`, `idParticipant`),
  CONSTRAINT `fk_pe_evenement` FOREIGN KEY (`idEvenement`) REFERENCES `Evenements`(`idEvenement`) ON DELETE CASCADE,
  CONSTRAINT `fk_pe_participant` FOREIGN KEY (`idParticipant`) REFERENCES `Participants`(`idParticipant`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- -----------------------------------------------------
-- Table `calendrier`.`Dates`
-- -----------------------------------------------------

CREATE TABLE IF NOT EXISTS `Dates` (
  `idDate` INT NOT NULL AUTO_INCREMENT,
  `date` DATE NOT NULL UNIQUE,
  `jours` VARCHAR(10) NULL,
  PRIMARY KEY (`idDate`)
) ENGINE=InnoDB;

SET SQL_MODE=@OLD_SQL_MODE;
SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS;
SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS;

