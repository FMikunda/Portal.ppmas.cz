ALTER TABLE `podatelna_svj_invoice_extract_data` ADD `invoiceText` TEXT NULL AFTER `totalAmountScore`; 
ALTER TABLE `podatelna_svj_invoice_extract_data` ADD `invoiceTextScore` FLOAT(4,3) NULL AFTER `invoiceText`; 

ALTER TABLE `podatelna_svj_invoice_attachment` ADD `isPrimary` TINYINT(1) NOT NULL DEFAULT '0' AFTER `invoice_id`, ADD INDEX (`isPrimary`); 
ALTER TABLE `podatelna_svj_invoice_attachment` ADD `poznamka` TEXT NULL AFTER `contentType`; 
ALTER TABLE `podatelna_svj_email_inbox` ADD `porcessedDateTime` DATETIME NULL DEFAULT NULL AFTER `receivedDateTime`; 

CREATE TABLE `podatelna_svj_invoice_stav` (
  `id` int NOT NULL,
  `stavName` varchar(100) COLLATE utf8mb4_czech_ci NOT NULL,
  `stavIcon` varchar(20) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
  `stavColor` char(15) CHARACTER SET ascii COLLATE ascii_bin NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_czech_ci;

INSERT INTO `podatelna_svj_invoice_stav` (`id`, `stavName`, `stavIcon`, `stavColor`) VALUES
(10, 'Faktura ve stavu návrhu', 'cogs', 'cobalt'),
(20, 'Čeká na odeslání ke schválení výborem', 'mail', 'orange'),
(30, 'Čeká na schválení výborem', 'organization', 'amber'),
(35, 'Neschváleno výborem - vráceno správci', 'previous', 'red'),
(40, 'Schváleno - Čeká na odeslání do účetnictví', 'paper-plane', 'green'),
(90, 'Schváleno - Zaúčtováno', 'mif-book-reference ', 'emerald'),
(99, 'SOTRNO faktury', 'cancel', 'crimson');