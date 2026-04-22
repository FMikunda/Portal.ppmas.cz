
UPDATE `podatelna_svj_email_attachment_state` SET `name` = 'Čeká na odeslání k analýze' WHERE `podatelna_svj_email_attachment_state`.`id` = 20; 
INSERT INTO `podatelna_svj_email_attachment_state` (`id`, `name`, `icon`, `color`, `waitingSend`, `waitingResponse`, `allowManual`) VALUES ('25', 'Čeká na odeslání k vytěžení', 'mail', 'cyan', '1', '0', '1'); 
ALTER TABLE `podatelna_svj_invoice_extract_data` ADD `confidentScore` DOUBLE(6,3) NULL AFTER `filename`; 
ALTER TABLE `podatelna_svj_invoice_extract_request` ADD `requestType` CHAR(10) NULL AFTER `id`; 
ALTER TABLE `podatelna_svj_invoice_extract_request` CHANGE `requestType` `requestType` CHAR(10) CHARACTER SET ascii COLLATE ascii_bin NULL DEFAULT NULL; 
ALTER TABLE `podatelna_svj_invoice_extract_request` DROP `confidentScore`;
CREATE TABLE `supplier_extractmodel` (
  `model` char(20) COLLATE utf8mb4_czech_ci NOT NULL,
  `modelName` varchar(100) COLLATE utf8mb4_czech_ci NOT NULL,
  `zalohyModel` char(10) CHARACTER SET ascii COLLATE ascii_bin DEFAULT NULL,
  `zalohyText` text CHARACTER SET utf8mb4 COLLATE utf8mb4_czech_ci
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_czech_ci;

INSERT INTO `supplier_extractmodel` (`model`, `modelName`, `zalohyModel`, `zalohyText`) VALUES
('helios', 'Helios', '0', NULL),
('pohoda', 'Pohoda', '0', NULL),
('pre', 'Pražská energetika', '0', NULL),
('pvk', 'Pražské vodovody a kanalizace', 'pvk-z', 'Přehled plánovaných zálohových plateb'),
('vario', 'Vario', '0', NULL);
ALTER TABLE `supplier_extractmodel` ADD PRIMARY KEY (`model`);

CREATE TABLE `supplier_bankaccount` (
  `id` int NOT NULL,
  `ic` char(8) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
  `prefix` char(6) CHARACTER SET ascii COLLATE ascii_bin DEFAULT NULL,
  `account` char(10) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
  `bankCode` char(4) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
  `created` datetime DEFAULT CURRENT_TIMESTAMP,
  `createdBy` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_czech_ci;
ALTER TABLE `supplier_bankaccount` ADD PRIMARY KEY (`id`), ADD UNIQUE KEY `account` (`account`,`bankCode`);