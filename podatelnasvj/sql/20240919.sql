INSERT INTO `podatelna_svj_email_state` (`id`, `name`, `icon`, `color`, `unprocessed`, `waitingResponse`) VALUES ('23', 'Potvrzeno - Čeká na zpracování', 'verified', 'cyan', '1', '0'); 
INSERT INTO `podatelna_svj_email_state` (`id`, `name`, `icon`, `color`, `unprocessed`, `waitingResponse`) VALUES ('33', 'Opraveno - Čeká na zpracování', 'install', 'cyan', '1', '0'); 
INSERT INTO `podatelna_svj_email_attachment_state` (`id`, `name`, `icon`, `color`, `waitingSend`, `waitingResponse`, `allowManual`) VALUES ('26', 'Excel do PDF - Čeká na odeslání', 'file-excel', 'violet', '1', '1', '0'); 
INSERT INTO `podatelna_svj_email_attachment_type` (`id`, `name`, `icon`, `color`, `colortext`, `processAtt`, `autoProcess`, `manualProcess`) VALUES ('60', 'Konverze do PDF', 'file-excel', 'orange', 'orange', '1', '0', '0'); 

