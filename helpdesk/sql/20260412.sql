ALTER TABLE `user_role` ADD `isHelpdesk` TINYINT NOT NULL DEFAULT '0' AFTER `isModule`;

UPDATE `user_role` SET `isHelpdesk` = '1' WHERE `user_role`.`role_id` = 'helpdesk';
UPDATE `user_role` SET `isHelpdesk` = '1' WHERE `user_role`.`role_id` = 'spravce';
UPDATE `user_role` SET `isHelpdesk` = '1' WHERE `user_role`.`role_id` = 'platby';
ALTER TABLE `users` ADD `phone` CHAR(20) CHARACTER SET ascii COLLATE ascii_bin NULL AFTER `email`;
