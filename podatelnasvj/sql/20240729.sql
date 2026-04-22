ALTER TABLE `podatelna_svj_email_attachment` ADD `pages` CHAR(5) NULL DEFAULT NULL AFTER `invoiceId`; 
ALTER TABLE `podatelna_svj_email_attachment` CHANGE `file` `file` CHAR(70) CHARACTER SET ascii COLLATE ascii_bin NOT NULL; 
UPDATE `podatelna_svj_email_attachment_type` SET `id` = '90' WHERE `podatelna_svj_email_attachment_type`.`id` = 40; 
UPDATE `podatelna_svj_email_attachment` SET `type` = 90 WHERE `podatelna_svj_email_attachment`.`type` = 40; 
INSERT INTO `podatelna_svj_email_attachment_state` (`id`, `name`, `icon`, `color`, `waitingSend`, `waitingResponse`, `allowManual`) VALUES ('40', 'Čeká na rozdělení dokumentu', 'cut', 'amber', '1', '0', '0'); 
INSERT INTO `podatelna_svj_email_attachment_type` (`id`, `name`, `icon`, `color`, `colortext`, `processAtt`, `autoProcess`, `manualProcess`) VALUES ('40', 'Rozdělit, pak vytěžit', 'cut', 'success', 'amber', '1', '0', '0'); 
INSERT INTO `podatelna_svj_email_attachment_type` (`id`, `name`, `icon`, `color`, `colortext`, `processAtt`, `autoProcess`, `manualProcess`) VALUES ('50', 'Rozdělit, pak spracovat', 'cut', 'success', 'orange', '1', '0', '0'); 
ALTER TABLE `test` ADD `request_id` INT NULL AFTER `id`; 