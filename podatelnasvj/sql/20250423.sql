CREATE TABLE `ppmas2`.`revize` (`id` INT NOT NULL AUTO_INCREMENT , `subject_id` INT NOT NULL , `template_id` INT NOT NULL , `supplier_id` INT NOT NULL , `supplier_contact_id` INT NOT NULL , `validFrom` DATE NOT NULL , `validTill` DATE NOT NULL , `renew_interval` INT NOT NULL , `renew_unit` CHAR(1) NOT NULL , `active` TINYINT(1) NULL DEFAULT '1' , `state` TINYINT NOT NULL DEFAULT '0' , PRIMARY KEY (`id`), INDEX (`validFrom`), INDEX (`validTill`), INDEX (`supplier_contact_id`), INDEX (`supplier_id`), INDEX (`template_id`), INDEX (`subject_id`), INDEX (`active`)) ENGINE = InnoDB;
CREATE TABLE `ppmas2`.`revize_template` (`id` INT NOT NULL , `nazev` VARCHAR(250) NOT NULL , `renew_interval` INT NOT NULL , `renew_unit` CHAR(1) NOT NULL , `renew_alarm_days` INT NOT NULL , `active` TINYINT NOT NULL DEFAULT '1' , `created` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP , `createdBy` INT NOT NULL ) ENGINE = InnoDB; 
ALTER TABLE `revize` ADD `created` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP AFTER `state`, ADD `createdBy` INT NOT NULL AFTER `created`; 
ALTER TABLE `revize_template` CHANGE `created` `created` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP; 
CREATE TABLE `ppmas2`.`supplier_contact` (`id` INT NOT NULL AUTO_INCREMENT , `supplier_id` INT NOT NULL , `name` INT NOT NULL , `phone` INT NOT NULL , `email` INT NOT NULL , `created` INT NOT NULL , `createdBy` INT NOT NULL , PRIMARY KEY (`id`)) ENGINE = InnoDB; 



/* REVIZE MIGRACE */

/* SABLONY */
Insert into ppmas2.revize_template Select 0,nazev, loop_value,loop_interval,0,1,NOW(),1 from ppmas.revize_ciselnik where enabled=1; 