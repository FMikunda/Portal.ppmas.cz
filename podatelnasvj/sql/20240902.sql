ALTER TABLE `podatelna_svj_invoice_lastindex` ADD `id` INT NOT NULL AUTO_INCREMENT FIRST, ADD PRIMARY KEY (`id`); 


ALTER TABLE `podatelna_svj_email_reply` ADD `type` CHAR(20) CHARACTER SET ascii COLLATE ascii_bin NOT NULL AFTER `messageId`, ADD INDEX (`type`); 
UPDATE `podatelna_svj_email_state` SET `name` = 'Chybí potvrzení - Čkeá na odeslání' WHERE `podatelna_svj_email_state`.`id` = 20; 
UPDATE `podatelna_svj_email_state` SET `icon` = 'cloud-upload' WHERE `podatelna_svj_email_state`.`id` = 20; 
UPDATE `podatelna_svj_email_state` SET `icon` = 'cloud-upload' WHERE `podatelna_svj_email_state`.`id` = 30; 
INSERT INTO `podatelna_svj_email_state` (`id`, `name`, `icon`, `color`, `unprocessed`, `waitingResponse`) VALUES ('22', 'Chybí potvrzení - Čkeá na odpověď', 'alarm', 'lightIndigo', '1', '1'); 