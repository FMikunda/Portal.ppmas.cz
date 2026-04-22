ALTER TABLE `ownership_unit` CHANGE `usage_type` `usage_type` CHAR(20) CHARACTER SET ascii COLLATE ascii_bin NULL DEFAULT NULL; 

CREATE TABLE `ownership_unit_type` (
  `unit_type_id` char(20) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
  `type_name` varchar(40) COLLATE utf8mb4_czech_ci NOT NULL,
  `order_priority` tinyint NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_czech_ci;

ALTER TABLE `ownership_unit_type`
  ADD PRIMARY KEY (`unit_type_id`);
COMMIT;

