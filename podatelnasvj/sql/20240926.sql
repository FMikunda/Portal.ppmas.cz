ALTER TABLE `podatelna_svj_invoice` ADD `approver` INT NOT NULL AFTER `typId`, ADD INDEX (`approver`); 
ALTER TABLE `podatelna_svj_invoice` ADD `approverName` VARCHAR(100) NOT NULL AFTER `approver`; 
ALTER TABLE `users` ADD `uid` INT NULL AFTER `token_expiry`; 
ALTER TABLE `podatelna_svj_invoice` ADD `draftProcessedDateTime` DATETIME NULL AFTER `invoiceText`; 
UPDATE `podatelna_svj_email_attachment_state` SET `icon` = 'mail' WHERE `podatelna_svj_email_attachment_state`.`id` = 23; 
INSERT INTO `podatelna_svj_email_attachment_state` (`id`, `name`, `icon`, `color`, `waitingSend`, `waitingResponse`, `allowManual`) VALUES ('24', 'Chyba během vyťežování', 'cogs', 'red', '0', '0', '1'); 

