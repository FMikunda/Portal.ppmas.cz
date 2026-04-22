ALTER TABLE `podatelna_svj_invoice_extract_request` ADD `email_id` INT NULL AFTER `extractModel`; 
ALTER TABLE `podatelna_svj_invoice_extract_request` CHANGE `attachmentId` `attachmentId` INT NULL; 
UPDATE `podatelna_svj_email_attachment_state` SET `allowManual` = '1' WHERE `podatelna_svj_email_attachment_state`.`id` = 26; 