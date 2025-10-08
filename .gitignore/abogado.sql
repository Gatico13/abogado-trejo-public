/*
SQLyog Ultimate v11.11 (64 bit)
MySQL - 5.5.5-10.4.32-MariaDB : Database - abogado penal
*********************************************************************
*/

/*!40101 SET NAMES utf8 */;

/*!40101 SET SQL_MODE=''*/;

/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
CREATE DATABASE /*!32312 IF NOT EXISTS*/`abogado penal` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci */;

USE `abogado penal`;

/*Table structure for table `caso_archivos` */

DROP TABLE IF EXISTS `caso_archivos`;

CREATE TABLE `caso_archivos` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `caso_id` int(11) NOT NULL,
  `archivo` varchar(255) NOT NULL,
  `fecha_subida` timestamp NOT NULL DEFAULT current_timestamp(),
  `subido_por` enum('cliente','abogado') DEFAULT 'cliente',
  PRIMARY KEY (`id`),
  KEY `caso_id` (`caso_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `caso_archivos` */

LOCK TABLES `caso_archivos` WRITE;

UNLOCK TABLES;

/*Table structure for table `casos` */

DROP TABLE IF EXISTS `casos`;

CREATE TABLE `casos` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `cliente_id` int(11) NOT NULL,
  `fecha` timestamp NOT NULL DEFAULT current_timestamp(),
  `descripcion` text NOT NULL,
  `archivo` varchar(255) DEFAULT NULL,
  `estado` enum('pendiente','en proceso','cerrado') DEFAULT 'pendiente',
  `solucion` text DEFAULT NULL,
  `costo` decimal(10,2) DEFAULT 0.00,
  PRIMARY KEY (`id`),
  KEY `cliente_id` (`cliente_id`),
  CONSTRAINT `casos_ibfk_1` FOREIGN KEY (`cliente_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `casos` */

LOCK TABLES `casos` WRITE;

insert  into `casos`(`id`,`cliente_id`,`fecha`,`descripcion`,`archivo`,`estado`,`solucion`,`costo`) values (1,1,'2025-08-24 23:23:58','test1','uploads/1756099438_default.jpg','en proceso',NULL,0.00),(2,1,'2025-08-28 20:55:57','test2','uploads/1756436157_default.jpg','pendiente',NULL,0.00),(3,1,'2025-08-28 21:00:59','1','','pendiente',NULL,0.00),(4,1,'2025-08-29 15:55:58','test4','uploads/1756504558_default.jpg','pendiente',NULL,0.00),(5,1,'2025-08-29 15:58:03','tesy','','pendiente',NULL,0.00);

UNLOCK TABLES;

/*Table structure for table `citas` */

DROP TABLE IF EXISTS `citas`;

CREATE TABLE `citas` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `cliente_id` int(11) NOT NULL,
  `fecha` date NOT NULL,
  `hora` time NOT NULL,
  `estado` enum('pendiente','aprobada','rechazada') DEFAULT 'pendiente',
  `comentario` text DEFAULT NULL,
  `fecha_creacion` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `cliente_id` (`cliente_id`),
  CONSTRAINT `citas_ibfk_1` FOREIGN KEY (`cliente_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `citas` */

LOCK TABLES `citas` WRITE;

insert  into `citas`(`id`,`cliente_id`,`fecha`,`hora`,`estado`,`comentario`,`fecha_creacion`) values (1,1,'2025-08-24','16:19:00','aprobada',NULL,'2025-08-24 23:19:14'),(2,1,'2025-08-27','13:39:00','pendiente',NULL,'2025-08-27 20:39:15'),(3,1,'2025-08-29','17:53:00','pendiente',NULL,'2025-08-29 15:54:03'),(4,1,'2025-08-29','15:57:00','pendiente',NULL,'2025-08-29 15:56:39'),(5,1,'2025-08-30','16:40:00','pendiente',NULL,'2025-08-29 16:37:35'),(6,1,'2025-09-02','20:39:00','pendiente',NULL,'2025-08-29 16:39:29'),(7,1,'2025-08-29','21:40:00','pendiente',NULL,'2025-08-29 16:40:05'),(8,1,'2025-08-15','17:12:00','pendiente',NULL,'2025-08-29 17:10:46'),(9,1,'2025-08-30','23:15:00','pendiente',NULL,'2025-08-29 17:15:29'),(10,1,'2025-09-27','15:08:00','pendiente',NULL,'2025-09-01 13:09:05');

UNLOCK TABLES;

/*Table structure for table `password_reset_tokens` */

DROP TABLE IF EXISTS `password_reset_tokens`;

CREATE TABLE `password_reset_tokens` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` datetime NOT NULL,
  `expires_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `password_reset_tokens_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `usuarios` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `password_reset_tokens` */

LOCK TABLES `password_reset_tokens` WRITE;

UNLOCK TABLES;

/*Table structure for table `usuarios` */

DROP TABLE IF EXISTS `usuarios`;

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `perfil` varchar(255) DEFAULT 'imagenes/default.png',
  `rol` enum('cliente','admin') NOT NULL DEFAULT 'cliente',
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp(),
  `permisos` text DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `usuarios` */

LOCK TABLES `usuarios` WRITE;

insert  into `usuarios`(`id`,`nombre`,`email`,`password`,`perfil`,`rol`,`fecha_registro`,`permisos`) values (1,'test','test1@gmail.com','$2y$10$XmTFSnmW4Wjor/2K5ShxoO.YAtTF2BGNzFmrdjFsZEBAU77nXG0Pq','imagenes/default.png','cliente','2025-08-24 23:18:44',NULL),(2,'gato','gatoaaron09@gmail.com','$2y$10$yZjYLdFI7rR0eJ7s2ZV3zusIpv9CZL9CKztKQByiK3ppuwPuo6M0y','imagenes/default.png','admin','2025-08-24 23:26:15',NULL);

UNLOCK TABLES;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;
