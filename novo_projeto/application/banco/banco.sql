/*
SQLyog Community v13.3.0 (64 bit)
MySQL - 10.4.32-MariaDB : Database - mercado
*********************************************************************
*/

/*!40101 SET NAMES utf8 */;

/*!40101 SET SQL_MODE=''*/;

/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
CREATE DATABASE /*!32312 IF NOT EXISTS*/`mercado` /*!40100 DEFAULT CHARACTER SET utf8 COLLATE utf8_general_ci */;

USE `mercado`;

/*Table structure for table `produtos` */

DROP TABLE IF EXISTS `produtos`;

CREATE TABLE `produtos` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `categoria` varchar(100) NOT NULL,
  `nome` varchar(150) NOT NULL,
  `descricao` text DEFAULT NULL,
  `preco` decimal(10,2) NOT NULL,
  `estoque` int(11) NOT NULL DEFAULT 0,
  `status` enum('ativo','inativo') NOT NULL DEFAULT 'ativo',
  `data_cadastro` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

/*Data for the table `produtos` */

insert  into `produtos`(`id`,`categoria`,`nome`,`descricao`,`preco`,`estoque`,`status`,`data_cadastro`) values 
(4,'Eletrônicos','Smartphone Galaxy S23','Samsung 128GB câmera 50MP',3299.99,15,'ativo','2026-02-27 16:06:26'),
(5,'Eletrônicos','Notebook Dell Inspiron','Intel i5 8GB 512GB SSD',4299.90,8,'ativo','2026-02-27 16:06:26'),
(6,'Informática','Mouse Gamer Logitech','Sem fio RGB 16000 DPI',249.90,25,'ativo','2026-02-27 16:06:26'),
(7,'Informática','Teclado Mecânico Redragon','RGB Switch Blue',399.00,12,'ativo','2026-02-27 16:06:26'),
(8,'Eletrodomésticos','Geladeira Brastemp 420L','Frost Free Inox',2899.00,5,'ativo','2026-02-27 16:06:26'),
(9,'Eletrodomésticos','Micro-ondas Panasonic 20L','Painel Digital',599.90,20,'ativo','2026-02-27 16:06:26'),
(10,'Roupas','Camiseta Dry Fit Nike','Pima Algodão Masculina',129.90,50,'ativo','2026-02-27 16:06:26'),
(11,'Roupas','Tênis Adidas Ultraboost','Masculino 42 Corrida',899.90,18,'ativo','2026-02-27 16:06:26'),
(12,'Casa','Liquidificador Mondial 3,5L','5 velocidades Aço inox',199.90,30,'ativo','2026-02-27 16:06:26'),
(13,'Casa','Vassoura Scotch Brite','Pega poeira e pelos',19.90,100,'ativo','2026-02-27 16:06:26');

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;
