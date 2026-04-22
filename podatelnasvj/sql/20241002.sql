ALTER TABLE `podatelna_svj_invoice` ADD `vyborApprovedDateTime` DATETIME NULL AFTER `draftProcessedBy`; 
ALTER TABLE `podatelna_svj_invoice` ADD `accountingProcessedDateTime` DATETIME NULL AFTER `vyborApprovedDateTime`; 

ALTER TABLE `vybor` ADD `visible` TINYINT NOT NULL DEFAULT '1' AFTER `phone`, ADD `invoiceApprover` TINYINT NOT NULL DEFAULT '0' AFTER `visible`, ADD INDEX (`visible`), ADD INDEX (`invoiceApprover`); 
ALTER TABLE `subject` CHANGE `invoice_approve_limit` `invoice_approve_limit` SMALLINT NULL DEFAULT '0' COMMENT ' Fixny pocet suhlasnych hlasov pre schvalenie FA '; 
update subject set invoice_approve_limit=0 where invoice_approve_limit IS NULL;
DROP TABLE `ppmas2`.`podatelna_svj_invoice_vybor_approvers`;
ALTER TABLE `podatelna_svj_invoice_approval` CHANGE `user_id` `person_id` INT NULL DEFAULT NULL AFTER `approve_id`; 
ALTER TABLE `podatelna_svj_invoice_approval` DROP `typ`;
ALTER TABLE `podatelna_svj_invoice_approval` ADD `subject_id` INT NOT NULL AFTER `person_id`, ADD INDEX (`subject_id`); 
ALTER TABLE `podatelna_svj_invoice_approval` CHANGE `name` `name` VARCHAR(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_czech_ci NOT NULL AFTER `subject_id`; 
ALTER TABLE `podatelna_svj_invoice` ADD `lastUpdate` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP AFTER `accountingProcessedDateTime`; 
ALTER TABLE `supplier_extractmodel` CHANGE `zalohyModel` `zalohyModel` CHAR(20) NULL DEFAULT NULL; 
INSERT INTO `podatelna_svj_invoice_stav` (`id`, `stavName`, `stavIcon`, `stavColor`, `isDraft`) VALUES ('15', 'Čeká na schválení správcem', 'user', 'orange', '0'); 
UPDATE `podatelna_svj_invoice_stav` SET `stavName` = 'Vráceno, čeká na správce' WHERE `podatelna_svj_invoice_stav`.`id` = 15; 
ALTER TABLE `podatelna_svj_invoice_stav` ADD `allowApprovalReset` INT NULL DEFAULT '0' AFTER `isDraft`; 
UPDATE `podatelna_svj_invoice_stav` SET `allowApprovalReset` = '1' WHERE `podatelna_svj_invoice_stav`.`id` = 20;
UPDATE `podatelna_svj_invoice_stav` SET `allowApprovalReset` = '1' WHERE `podatelna_svj_invoice_stav`.`id` = 30; 
