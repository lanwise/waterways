CREATE TABLE IF NOT EXISTS `#__marcahorario_agendamentos` (
`id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,

`user_id` INT(11)  NOT NULL ,
`apartamento` VARCHAR(30)  NOT NULL ,
`bloco` VARCHAR(30)  NOT NULL ,
`data_agendamento` DATETIME NOT NULL DEFAULT '0000-00-00 00:00:00',
`id_espaco` INT NOT NULL ,
PRIMARY KEY (`id`)
) DEFAULT COLLATE=utf8_general_ci;



CREATE TABLE IF NOT EXISTS `#__marcahorario_espacos` (
`id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,

`id_tipo_agendamento` INT(11)  NOT NULL ,
`nome_espaco` VARCHAR(100)  NOT NULL ,
`created_by` INT(11)  NOT NULL ,
PRIMARY KEY (`id`)
) DEFAULT COLLATE=utf8_general_ci;

CREATE TABLE IF NOT EXISTS `#__marcahorario_feriados` (
`id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,

`nome_feriado` VARCHAR(100)  NOT NULL ,
`dia_feriado` INT(2)  NOT NULL ,
`mes_feriado` INT(2)  NOT NULL ,
`created_by` INT(11)  NOT NULL ,
PRIMARY KEY (`id`)
) DEFAULT COLLATE=utf8_general_ci;

CREATE TABLE IF NOT EXISTS `#__marcahorario_tipos_agendamentos` (
`id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,

`id_tipo_agendamento` INT(11)  NOT NULL ,
`nome_tipo_agendamento` VARCHAR(100)  NOT NULL ,
`created_by` INT(11)  NOT NULL ,
PRIMARY KEY (`id`)
) DEFAULT COLLATE=utf8_general_ci;

