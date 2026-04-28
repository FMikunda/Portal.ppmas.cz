ALTER TABLE `factory_sendmail` CHANGE `status` `status` ENUM('QUEUED','SENT','ERROR','COPY') CHARACTER SET utf8mb3 COLLATE utf8mb3_czech_ci NOT NULL DEFAULT 'QUEUED';
ALTER TABLE `factory_sendmail` ADD `parent_id` INT NULL COMMENT 'Pokud se jedna o kopii emailu, zde je odkaz na parent' AFTER `item_id`;


