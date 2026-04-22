ALTER TABLE `podatelna_svj_invoice_extract_data` ADD `note` TEXT NULL AFTER `zalohyItemsCount`; 
ALTER TABLE `podatelna_svj_invoice_extract_data` CHANGE `model` `model` CHAR(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_czech_ci NULL DEFAULT NULL; 

ALTER TABLE `podatelna_svj_email_attachment` ADD `processedDateTime` DATETIME NULL AFTER `contentType`, ADD `processedBy` VARCHAR(100) NULL AFTER `processedDateTime`; 
ALTER TABLE `podatelna_svj_invoice_attachment` ADD `email_id` INT NOT NULL AFTER `attachment_id`; 
INSERT INTO `podatelna_svj_email_state` (`id`, `name`, `icon`, `color`, `unprocessed`, `waitingResponse`) VALUES ('96', 'Chybná faktura - Vyřešeno', 'uninstall', 'red', '0', '0'); 
UPDATE `podatelna_svj_email_state` SET `color` = 'lightIndigo' WHERE `podatelna_svj_email_state`.`id` = 20; 
ALTER TABLE `podatelna_svj_invoice_stav` ADD `isDraft` TINYINT NOT NULL DEFAULT '0' AFTER `stavColor`; 
INSERT INTO `podatelna_svj_email_attachment_state` (`id`, `name`, `icon`, `color`, `waitingSend`, `waitingResponse`, `allowManual`) VALUES ('50', 'Neschváleno správcem', 'warning', 'red', '0', '0', '1'); 
