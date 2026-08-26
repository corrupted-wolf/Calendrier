-- MySQL Workbench Forward Engineering

SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0;
SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0;
SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION';

-- -----------------------------------------------------
-- Schema calendrier
-- -----------------------------------------------------

-- -----------------------------------------------------
-- Schema calendrier
-- -----------------------------------------------------
CREATE SCHEMA IF NOT EXISTS `calendrier` DEFAULT CHARACTER SET utf8 ;
USE `calendrier` ;

-- -----------------------------------------------------
-- Table `calendrier`.`Participants`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `calendrier`.`Participants` (
  `idParticipants` INT NOT NULL,
  PRIMARY KEY (`idParticipants`))
ENGINE = InnoDB;


-- -----------------------------------------------------
-- Table `calendrier`.`temps`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `calendrier`.`temps` (
  `idtemps` INT NOT NULL,
  PRIMARY KEY (`idtemps`))
ENGINE = InnoDB;


-- -----------------------------------------------------
-- Table `calendrier`.`evenement`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `calendrier`.`evenement` (
  `idevenement` INT NOT NULL,
  `nom` VARCHAR(45) NULL,
  `texte` VARCHAR(45) NULL,
  `temps` INT NOT NULL,
  `participants` INT NOT NULL,
  PRIMARY KEY (`idevenement`),
  INDEX `fk_evenement_Participants1_idx` (`participants` ASC) VISIBLE,
  INDEX `fk_temps_idx` (`temps` ASC) VISIBLE,
  CONSTRAINT `fk_evenement_Participants1`
    FOREIGN KEY (`participants`)
    REFERENCES `calendrier`.`Participants` (`idParticipants`)
    ON DELETE NO ACTION
    ON UPDATE NO ACTION,
  CONSTRAINT `fk_temps`
    FOREIGN KEY (`temps`)
    REFERENCES `calendrier`.`temps` (`idtemps`)
    ON DELETE NO ACTION
    ON UPDATE NO ACTION)
ENGINE = InnoDB;


-- -----------------------------------------------------
-- Table `calendrier`.`Date`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `calendrier`.`Date` (
  `idDate` INT NOT NULL,
  PRIMARY KEY (`idDate`))
ENGINE = InnoDB;


-- -----------------------------------------------------
-- Table `calendrier`.`Calendrier`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `calendrier`.`Calendrier` (
  `idCalendrier` INT NOT NULL,
  `dateid` INT NOT NULL,
  `evenementid` INT NOT NULL,
  `texte` VARCHAR(45) NULL,
  PRIMARY KEY (`idCalendrier`),
  INDEX `fk_Calendrier_evenement_idx` (`evenementid` ASC) VISIBLE,
  INDEX `fk_Calendrier_Date1_idx` (`dateid` ASC) VISIBLE,
  CONSTRAINT `fk_Calendrier_evenement`
    FOREIGN KEY (`evenementid`)
    REFERENCES `calendrier`.`evenement` (`idevenement`)
    ON DELETE NO ACTION
    ON UPDATE NO ACTION,
  CONSTRAINT `fk_Calendrier_Date1`
    FOREIGN KEY (`dateid`)
    REFERENCES `calendrier`.`Date` (`idDate`)
    ON DELETE NO ACTION
    ON UPDATE NO ACTION)
ENGINE = InnoDB;


SET SQL_MODE=@OLD_SQL_MODE;
SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS;
SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS;
