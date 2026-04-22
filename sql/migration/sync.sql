/* SYNC nastaveni objektu - ID spravce + 10.000 - zamezi konfliktu s ppmas2.users.id*/
INSERT INTO ppmas2.subject (internal_id,external_id,name,invoice_approver) Select oid,domsys_subject_id,name,10000+spravce from ppmas.objekt WHERE oid NOT IN (Select internal_id from ppmas2.subject where internal_id IS NOT NULL) and active=1; 
/* Update objektu  - prava */
UPDATE ppmas2.subject s, ppmas.objekt o SET s.acldoc=o.acldoc,s.aclsml=o.aclsml,s.aclsmldoc=o.aclsmldoc,s.aclrev=o.aclrev,s.aclser=o.aclser,s.aclzapis=o.aclzapis, s.aclcfp=o.aclcfp,s.aclcfo=o.aclcfo,s.aclczal=o.aclczal,s.aclfpl=o.aclfpl,s.aclppl=o.aclppl,s.aclvyu=o.aclvyu,s.aclrpt_svj=o.aclrpt_svj,s.aclrpt_vyb=o.aclrpt_vyb,s.acleda=o.acleda,s.aclinv=o.faktura_allow,s.invoice_approve_limit=o.faktura_approve_fixlimit,s.dluznici=o.dluznici,s.dluzniciCastka=o.dluzniciCastka, s.newpodsvj=o.newpodsvj,o.custom_contact=s.custom_contact, s.external_id=o.domsys_subject_id, s.active=o.active, s.import_spravce=o.spravce, s.import_platby=o.platby, s.import_udrzba=o.udrzbar, s.import_ucetni=o.ucetni WHERE s.internal_id=o.oid; 
/* Update objektu - jmeno */
UPDATE ppmas2.subject s, ppmas.domsys_subject d SET s.name=d.name, s.id_num=d.id_num, s.web=d.web, s.address_street=d.address_street, s.address_city=d.address_city, s.address_zip=d.address_zip, s.bank_account=d.bank_account, s.bank_code=d.bank_code WHERE s.external_id=d.subject_id;


/* USERS  */
/*Insert into ppmas2.users (upn,role_id,email,displayName,uid) Select LOWER(email),type,email,CONCAT_WS(' ',firstname, lastname),uid FROM ppmas.logins WHERE `type` LIKE 'spravce' AND `enabled` = 1 and email!="" ON DUPLICATE KEY UPDATE upn=upn;*/
/*Insert into ppmas2.users (upn,role_id,email,displayName,uid) Select LOWER(email),type,email,CONCAT_WS(' ',firstname, lastname),uid FROM ppmas.logins WHERE `type` LIKE 'ucetni' AND `enabled` = 1 and email!="" ON DUPLICATE KEY UPDATE upn=upn;*/
/*Insert into ppmas2.users (upn,role_id,email,displayName,uid) Select LOWER(email),type,email,CONCAT_WS(' ',firstname, lastname),uid FROM ppmas.logins WHERE `type` LIKE 'udrzbar' AND `enabled` = 1 and email!="" ON DUPLICATE KEY UPDATE upn=upn;*/
/*Insert into ppmas2.users (upn,role_id,email,displayName,uid) Select LOWER(email),type,email,CONCAT_WS(' ',firstname, lastname),uid FROM ppmas.logins WHERE `type` LIKE 'platby' AND `enabled` = 1 and email!="" ON DUPLICATE KEY UPDATE upn=upn;*/

/* NASTAV PRAVA (per objekt) */
/*INSERT into ppmas2.user_role_relationship select s.subject_id, 'platby',u.id FROM ppmas.objekt o JOIN ppmas.logins l ON l.uid=o.platby JOIN ppmas2.subject s ON s.internal_id=o.oid JOIN ppmas2.users u ON LOWER(u.upn)=LOWER(l.email)   ON DUPLICATE KEY UPDATE ppmas2.user_role_relationship.subject_id=ppmas2.user_role_relationship.subject_id;*/
/*INSERT into ppmas2.user_role_relationship select s.subject_id, 'spravce',u.id FROM ppmas.objekt o JOIN ppmas.logins l ON l.uid=o.spravce JOIN ppmas2.subject s ON s.internal_id=o.oid JOIN ppmas2.users u ON LOWER(u.upn)=LOWER(l.email)   ON DUPLICATE KEY UPDATE ppmas2.user_role_relationship.subject_id=ppmas2.user_role_relationship.subject_id;*/
/*INSERT into ppmas2.user_role_relationship select s.subject_id, 'ucetni',u.id FROM ppmas.objekt o JOIN ppmas.logins l ON l.uid=o.ucetni JOIN ppmas2.subject s ON s.internal_id=o.oid JOIN ppmas2.users u ON LOWER(u.upn)=LOWER(l.email)   ON DUPLICATE KEY UPDATE ppmas2.user_role_relationship.subject_id=ppmas2.user_role_relationship.subject_id;*/
/*INSERT into ppmas2.user_role_relationship select s.subject_id, 'udrzba',u.id FROM ppmas.objekt o JOIN ppmas.logins l ON l.uid=o.udrzbar JOIN ppmas2.subject s ON s.internal_id=o.oid JOIN ppmas2.users u ON LOWER(u.upn)=LOWER(l.email)   ON DUPLICATE KEY UPDATE ppmas2.user_role_relationship.subject_id=ppmas2.user_role_relationship.subject_id;*/

/* Aktualizuj invoice Approver -  subject.invoice_approver vetsi nez 10.000, nebyl nalezen = uzivatel odstranen */
/*UPDATE ppmas2.subject s , ppmas2.users u  SET s.invoice_approver=u.id WHERE s.invoice_approver>10000 and u.uid=s.invoice_approver-10000;*/


/* PERSONS */ 
/*TRUNCATE ppmas2.persons;*/
/*INSERT into ppmas2.persons Select `ownership_person_id`,`person_id`,`subject_id`,`ownership_id`,`type`,`description`,`ownership_group_id`,`ownership_group_name`,`mass_send`,`name`,`email`,`cell_phone`,`phone`,`address_street`,`address_city`,`address_zip`,`address_country`,`postal_address_street`,`postal_address_city`,`postal_address_zip`,`postal_address_country` from ppmas.domsys_persons;*/
/*UPDATE ppmas2.persons p, ppmas2.subject s SET p.subject_id=s.subject_id WHERE p.subject_id=s.external_id;*/
/*DELETE from ppmas2.persons WHERE subject_id NOT IN (Select subject_id from ppmas2.subject);*/

/* OWNERS */ 
TRUNCATE ppmas2.owners;
INSERT INTO ppmas2.owners Select * from ppmas.domsys_owners;
UPDATE ppmas2.owners p, ppmas2.subject s SET p.subject_id=s.subject_id WHERE p.subject_id=s.external_id;
DELETE from ppmas2.owners WHERE subject_id NOT IN (Select subject_id from ppmas2.subject);

/* VYBOR SVJ*/
TRUNCATE ppmas2.vybor;
INSERT INTO ppmas2.vybor (person_id, subject_id, job_name, datefrom, dateto,person_name,email,cell_phone) Select v.person_id, v.subject_id, v.job_name, v.datefrom, v.dateto,v.person_name,v.email,v.cell_phone from ppmas.domsys_vybor v WHERE v.person_id NOT IN (Select person_id from ppmas2.vybor);
UPDATE ppmas2.vybor p, ppmas2.subject s SET p.subject_id=s.subject_id WHERE p.subject_id=s.external_id;
DELETE from ppmas2.vybor WHERE subject_id NOT IN (Select subject_id from ppmas2.subject);

/* Vybor Exclude (not visible) */
UPDATE ppmas2.vybor SET visible=0 WHERE person_id IN (Select person_id from (Select  p.person_id, e.uid as 'excl' from ppmas2.vybor v JOIN ppmas.domsys_persons p ON p.person_id=v.person_id LEFT JOIN ppmas.domsys_vybor_exclude e ON e.uid=p.ownership_id LEFT JOIN ppmas.domsys_subject o ON o.subject_id=p.subject_id Having excl is not null order by o.qhouse_oid) as a);

/* Schvaluje faktury */
UPDATE ppmas2.vybor SET invoiceApprover=1 WHERE person_id IN (Select person_id from (Select p.person_id,s.uid as 'FA' from ppmas2.vybor v JOIN ppmas.domsys_persons p ON p.person_id=v.person_id LEFT JOIN ppmas.faktury_schvaluje s ON s.uid=p.ownership_id LEFT JOIN ppmas.domsys_subject o ON o.subject_id=p.subject_id HAVING FA IS NOT NULL order by o.qhouse_oid) as a);


/* POLOZKY ROZPOCTU */ 
TRUNCATE ppmas2.rozpocet_polozky;
INSERT INTO ppmas2.rozpocet_polozky SELECT * from ppmas.domsys_rozpocet;
UPDATE ppmas2.rozpocet_polozky p, ppmas2.subject s SET p.subject_id=s.subject_id WHERE p.subject_id=s.external_id;

/* Force nastaveni admin pro ELKAN */
UPDATE ppmas2.users SET role_id='admin' where upn='elkan@ppmas.cz';
