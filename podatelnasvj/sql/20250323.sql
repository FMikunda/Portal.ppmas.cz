
ALTER TABLE `user_role` ADD `isModule` TINYINT(1) NOT NULL DEFAULT '0' AFTER `isGlobal`, ADD INDEX (`isModule`); 