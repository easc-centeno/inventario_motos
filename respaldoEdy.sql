/*M!999999\- enable the sandbox mode */ 
-- MariaDB dump 10.19-11.4.3-MariaDB, for debian-linux-gnu (x86_64)
--
-- Host: localhost    Database: megapartes
-- ------------------------------------------------------
-- Server version	11.4.3-MariaDB-1

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*M!100616 SET @OLD_NOTE_VERBOSITY=@@NOTE_VERBOSITY, NOTE_VERBOSITY=0 */;

--
-- Table structure for table `compras`
--

DROP TABLE IF EXISTS `compras`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `compras` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `fecha_compra` timestamp NULL DEFAULT current_timestamp(),
  `nombre_pieza` varchar(255) NOT NULL,
  `codigo_pieza` varchar(50) NOT NULL,
  `cantidad` int(11) NOT NULL,
  `precio_compra` decimal(10,2) NOT NULL,
  `precio_venta` decimal(10,2) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=31 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `compras`
--

LOCK TABLES `compras` WRITE;
/*!40000 ALTER TABLE `compras` DISABLE KEYS */;
INSERT INTO `compras` VALUES
(24,'2025-03-31 00:17:41','Manecilla','a001',1,250.00,600.00),
(25,'2025-04-02 23:42:11','Manecilla','a001',20,250.00,600.00),
(26,'2025-04-02 23:42:11','balinera','6301',20,500.00,800.00),
(27,'2025-04-05 05:24:41','Manecilla','a001',50,250.00,600.00),
(28,'2025-04-05 05:24:41','balinera','6301',50,500.00,800.00),
(29,'2025-04-05 21:37:53','bateria','a0015',25,50.00,100.00),
(30,'2025-04-12 22:15:44','balinera','6301',3,500.00,800.00);
/*!40000 ALTER TABLE `compras` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `motos`
--

DROP TABLE IF EXISTS `motos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `motos` (
  `id_moto` int(11) NOT NULL AUTO_INCREMENT,
  `marca` varchar(50) NOT NULL,
  `modelo` varchar(50) DEFAULT NULL,
  `ano` int(11) DEFAULT NULL,
  PRIMARY KEY (`id_moto`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `motos`
--

LOCK TABLES `motos` WRITE;
/*!40000 ALTER TABLE `motos` DISABLE KEYS */;
INSERT INTO `motos` VALUES
(1,'Yamaha','xz',2004),
(2,'Honda','rz',2000),
(3,'kawasaki','bxt',2025),
(4,'Genesis','rk',2021);
/*!40000 ALTER TABLE `motos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `piezas`
--

DROP TABLE IF EXISTS `piezas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `piezas` (
  `id_pieza` int(11) NOT NULL AUTO_INCREMENT,
  `nombre_pieza` varchar(50) NOT NULL,
  `cod_pieza` varchar(50) NOT NULL,
  `descripcion` text NOT NULL,
  `tamano` varchar(50) DEFAULT NULL,
  `material` varchar(50) DEFAULT NULL,
  `color` varchar(20) DEFAULT NULL,
  `precio_venta` decimal(10,2) DEFAULT NULL,
  `precio_compra` decimal(10,2) DEFAULT NULL,
  `existencia` int(11) DEFAULT NULL,
  `ubicacion_inventario` varchar(50) DEFAULT NULL,
  `tamano_dentro` varchar(50) DEFAULT NULL,
  `tamano_fuera` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`id_pieza`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `piezas`
--

LOCK TABLES `piezas` WRITE;
/*!40000 ALTER TABLE `piezas` DISABLE KEYS */;
INSERT INTO `piezas` VALUES
(1,'Manecilla','a001','Regular calidad','prueba','acero','azul',600.00,250.00,4,'estante','',''),
(2,'manecilla ','a002','de alta calidad','mediana','acero','roja',800.00,500.00,0,'estante 1','',''),
(3,'llanta','0005','kenda, alta calidad','18','hule','negra',1500.00,1200.00,2,'en la sala','',''),
(8,'Balinera','a003','balinera de calidad','ichib','acero','rojo',100.00,50.00,4,'estante 1','10x14','10x20'),
(9,'balinera','a003','balinera de calidad','cobe','acero','rojo',100.00,50.00,4,'estante 1','10x14','10x20'),
(10,'balinera','6000','sin sello','','ichib','negro',100.00,50.00,1,'estante 1','10mm','26mm'),
(11,'balinera','6001','sin sello','ichib','acero','negro',100.00,30.00,0,'estante 1','12mm','28mm'),
(12,'balinera','6301','con sello','ibchen','hierro','plateado',800.00,500.00,25,'estante 1','12mm','37mm'),
(13,'balinera','6202','viene con sello','ichen','acero','negro',150.00,140.00,1,'estante 1','15mm','35mm'),
(14,'bateria','a0015','12v','kobe','gel','blanca',100.00,50.00,19,'estante 1','',''),
(15,'klkjasd','asdfa','asdf','','','',0.00,0.00,5,'','','');
/*!40000 ALTER TABLE `piezas` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `piezas_motos`
--

DROP TABLE IF EXISTS `piezas_motos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `piezas_motos` (
  `id_relacion` int(11) NOT NULL AUTO_INCREMENT,
  `id_pieza` int(11) NOT NULL,
  `id_moto` int(11) NOT NULL,
  `ubicacion` varchar(50) NOT NULL,
  PRIMARY KEY (`id_relacion`),
  KEY `id_pieza` (`id_pieza`),
  KEY `id_moto` (`id_moto`),
  CONSTRAINT `piezas_motos_ibfk_1` FOREIGN KEY (`id_pieza`) REFERENCES `piezas` (`id_pieza`) ON DELETE CASCADE,
  CONSTRAINT `piezas_motos_ibfk_2` FOREIGN KEY (`id_moto`) REFERENCES `motos` (`id_moto`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=32 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `piezas_motos`
--

LOCK TABLES `piezas_motos` WRITE;
/*!40000 ALTER TABLE `piezas_motos` DISABLE KEYS */;
INSERT INTO `piezas_motos` VALUES
(4,2,2,'adelante'),
(5,3,2,'atras'),
(11,8,1,'adelante '),
(12,9,3,'atras '),
(14,10,1,'eje delantero'),
(15,10,1,'eje tracero dos '),
(16,10,2,'eje delantero 2'),
(17,11,4,'eje delantero 2'),
(18,12,2,'eje delantero 2'),
(21,1,1,'izquierdo'),
(22,1,1,'derecho'),
(23,2,2,'izqui'),
(24,2,1,'izq'),
(25,10,4,'eje'),
(26,10,3,'Eje'),
(30,1,4,'centro'),
(31,1,1,'atras');
/*!40000 ALTER TABLE `piezas_motos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `ventas`
--

DROP TABLE IF EXISTS `ventas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `ventas` (
  `id_venta` int(11) NOT NULL AUTO_INCREMENT,
  `numero_factura` varchar(20) DEFAULT NULL,
  `fecha` datetime NOT NULL,
  `nombre_pieza` varchar(50) NOT NULL,
  `cod_pieza` varchar(50) NOT NULL,
  `marca` varchar(50) NOT NULL,
  `cantidad` int(11) NOT NULL,
  `descuento` decimal(10,2) DEFAULT 0.00,
  `precio_venta` decimal(10,2) NOT NULL,
  `precio_compra` decimal(10,2) NOT NULL,
  `cliente` varchar(100) NOT NULL,
  PRIMARY KEY (`id_venta`)
) ENGINE=InnoDB AUTO_INCREMENT=177 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ventas`
--

LOCK TABLES `ventas` WRITE;
/*!40000 ALTER TABLE `ventas` DISABLE KEYS */;
INSERT INTO `ventas` VALUES
(67,'','2025-04-02 22:51:51','Manecilla','a001','prueba',3,0.00,600.00,250.00,''),
(68,'','2025-04-02 22:53:28','Manecilla','a001','prueba',1,0.00,600.00,250.00,''),
(69,'','2025-04-02 22:53:28','balinera','6301','ibchen',2,0.00,800.00,500.00,''),
(70,'','2025-04-02 22:53:28','balinera','6001','ichib',1,0.00,100.00,30.00,''),
(71,'','2025-04-02 22:58:39','Manecilla','a001','prueba',1,0.00,600.00,250.00,''),
(72,'','2025-04-02 22:58:39','balinera','6301','ibchen',2,0.00,800.00,500.00,''),
(73,'','2025-04-02 23:05:49','Manecilla','a001','prueba',1,0.00,600.00,250.00,''),
(74,'','2025-04-02 23:05:49','balinera','6301','ibchen',1,0.00,800.00,500.00,''),
(75,'','2025-04-02 23:37:28','Manecilla','a001','prueba',1,0.00,600.00,250.00,''),
(76,'','2025-04-03 22:27:12','balinera','6301','ibchen',1,0.00,800.00,500.00,''),
(80,'','2025-04-04 21:56:55','balinera','6301','ibchen',1,0.00,800.00,500.00,''),
(83,'','2025-04-04 22:37:47','balinera','6301','ibchen',1,0.00,800.00,500.00,''),
(84,'','2025-04-04 22:46:52','Manecilla','a001','prueba',2,0.00,600.00,250.00,''),
(85,'','2025-04-04 22:46:52','balinera','6301','ibchen',1,0.00,800.00,500.00,''),
(86,'','2025-04-04 22:46:52','balinera','6001','ichib',1,0.00,100.00,30.00,''),
(87,'','2025-04-04 22:51:04','Manecilla','a001','prueba',1,0.00,600.00,250.00,''),
(88,'','2025-04-04 22:54:29','balinera','6301','ibchen',1,0.00,800.00,500.00,''),
(89,'','2025-04-04 23:02:32','Manecilla','a001','prueba',2,0.00,600.00,250.00,''),
(90,'','2025-04-04 23:08:21','Manecilla','a001','prueba',1,0.00,600.00,250.00,''),
(91,'','2025-04-04 23:15:21','Manecilla','a001','prueba',1,0.00,600.00,250.00,''),
(92,'','2025-04-04 23:15:21','balinera','6301','ibchen',1,0.00,800.00,500.00,''),
(93,'','2025-04-04 23:25:04','Manecilla','a001','prueba',1,0.00,600.00,250.00,''),
(94,'','2025-04-04 23:26:47','balinera','6301','ibchen',1,0.00,800.00,500.00,''),
(95,'','2025-04-04 23:27:59','Manecilla','a001','prueba',1,0.00,600.00,250.00,''),
(96,'','2025-04-04 23:28:32','balinera','6301','ibchen',1,0.00,800.00,500.00,''),
(97,'','2025-04-04 23:29:29','Manecilla','a001','prueba',1,0.00,600.00,250.00,''),
(98,'','2025-04-04 23:29:29','balinera','6301','ibchen',1,0.00,800.00,500.00,''),
(99,'','2025-04-04 23:37:04','Manecilla','a001','prueba',1,0.00,600.00,250.00,''),
(100,'','2025-04-04 23:37:04','balinera','6301','ibchen',3,0.00,800.00,500.00,''),
(101,'','2025-04-04 23:55:56','Manecilla','a001','prueba',1,0.00,600.00,250.00,''),
(102,'','2025-04-04 23:55:56','balinera','6301','ibchen',1,0.00,800.00,500.00,''),
(103,'','2025-04-05 14:35:52','balinera','6301','ibchen',1,0.00,800.00,500.00,''),
(105,'','2025-04-05 14:38:05','Manecilla','a001','prueba',1,0.00,600.00,250.00,''),
(106,'','2025-04-05 14:40:23','balinera','6301','ibchen',1,0.00,800.00,500.00,''),
(107,'','2025-04-05 14:48:47','balinera','6301','ibchen',2,0.00,800.00,500.00,''),
(108,'','2025-04-05 14:48:47','Manecilla','a001','prueba',1,0.00,600.00,250.00,''),
(109,'','2025-04-05 14:56:44','Manecilla','a001','prueba',1,0.00,600.00,250.00,''),
(110,'','2025-04-05 14:59:34','balinera','6301','ibchen',1,0.00,800.00,500.00,''),
(114,'','2025-04-05 15:20:23','Manecilla','a001','prueba',1,0.00,600.00,250.00,''),
(115,'','2025-04-05 15:22:56','balinera','6301','ibchen',1,0.00,800.00,500.00,''),
(116,'','2025-04-05 15:24:52','balinera','6301','ibchen',1,0.00,800.00,500.00,''),
(117,'','2025-04-05 15:30:55','Manecilla','a001','prueba',1,0.00,600.00,250.00,''),
(118,'','2025-04-05 15:32:55','balinera','6301','ibchen',1,0.00,800.00,500.00,''),
(119,'','2025-04-05 15:35:48','balinera','6301','ibchen',1,0.00,800.00,500.00,''),
(120,'','2025-04-05 15:38:56','balinera','6301','ibchen',1,0.00,800.00,500.00,''),
(121,'','2025-04-05 15:38:56','Manecilla','a001','prueba',1,0.00,600.00,250.00,''),
(122,'','2025-04-05 15:38:56','bateria','a0015','kobe',3,0.00,100.00,50.00,''),
(123,'','2025-04-05 17:09:46','Manecilla','a001','prueba',1,0.00,600.00,250.00,'Emilio Salinas'),
(124,'','2025-04-05 17:13:09','Manecilla','a001','prueba',2,0.00,600.00,250.00,'Carolina Perez'),
(125,'','2025-04-05 17:13:09','balinera','6301','ibchen',1,0.00,800.00,500.00,'Carolina Perez'),
(126,'','2025-04-05 17:18:01','Manecilla','a001','prueba',1,0.00,600.00,250.00,'Maria '),
(127,'','2025-04-05 17:20:17','Manecilla','a001','prueba',1,0.00,600.00,250.00,'juana'),
(129,'','2025-04-05 17:25:17','Manecilla','a001','prueba',1,0.00,600.00,250.00,'jose'),
(130,'','2025-04-05 17:40:08','Manecilla','a001','prueba',1,0.00,600.00,250.00,'Eliette Salinas'),
(131,'','2025-04-05 17:40:08','balinera','6301','ibchen',2,0.00,800.00,500.00,'Eliette Salinas'),
(132,'','2025-04-05 17:42:19','Manecilla','a001','prueba',1,0.00,600.00,250.00,'Cesar Salinas Centeno'),
(133,'','2025-04-05 17:42:19','balinera','6301','ibchen',3,0.00,800.00,500.00,'Cesar Salinas Centeno'),
(134,'','2025-04-05 17:48:07','Manecilla','a001','prueba',1,0.00,600.00,250.00,'jose'),
(135,'','2025-04-05 17:49:15','Manecilla','a001','prueba',1,0.00,600.00,250.00,'Emilio A. SAlinas Centeno'),
(136,'','2025-04-05 17:49:15','bateria','a0015','kobe',3,0.00,100.00,50.00,'Emilio A. SAlinas Centeno'),
(137,'FA000137','2025-04-12 14:25:51','Manecilla','a001','prueba',1,0.00,600.00,250.00,'Emilio'),
(138,'FA000138','2025-04-12 14:38:03','Manecilla','a001','prueba',1,0.00,600.00,250.00,'Eliette'),
(139,'FA000139','2025-04-12 14:38:03','balinera','6301','ibchen',1,0.00,800.00,500.00,'Eliette'),
(140,NULL,'2025-04-12 14:54:59','Manecilla','a001','prueba',1,0.00,600.00,250.00,'Cesar'),
(141,NULL,'2025-04-12 14:54:59','balinera','6301','ibchen',1,0.00,800.00,500.00,'Cesar'),
(142,'FA000142','2025-04-12 15:03:20','Manecilla','a001','prueba',1,0.00,600.00,250.00,'Ana'),
(143,'FA000142','2025-04-12 15:03:20','balinera','6301','ibchen',2,0.00,800.00,500.00,'Ana'),
(144,'FA000144','2025-04-12 15:07:36','Manecilla','a001','prueba',1,0.00,600.00,250.00,'Tania'),
(145,'FA000144','2025-04-12 15:07:36','balinera','6301','ibchen',1,0.00,800.00,500.00,'Tania'),
(146,'FA000146','2025-04-12 15:09:46','balinera','6001','ichib',1,0.00,100.00,30.00,'Mario'),
(147,'FA000147','2025-04-12 15:15:37','Manecilla','a001','prueba',1,0.00,600.00,250.00,'Emilio'),
(148,'FA000147','2025-04-12 15:15:37','balinera','6301','ibchen',1,0.00,800.00,500.00,'Emilio'),
(149,'FA000149','2025-04-12 15:17:04','balinera','6301','ibchen',1,0.00,800.00,500.00,'Albert'),
(150,'FA000149','2025-04-12 15:17:04','Manecilla','a001','prueba',1,0.00,600.00,250.00,'Albert'),
(151,'FA00150','2025-04-12 15:38:53','Manecilla','a001','prueba',1,0.00,600.00,250.00,'paty'),
(152,'FA00150','2025-04-12 15:38:53','balinera','6301','ibchen',1,0.00,800.00,500.00,'paty'),
(153,'FA00151','2025-04-12 15:57:55','Manecilla','a001','prueba',1,0.00,600.00,250.00,'Eddy'),
(154,'FA00151','2025-04-12 15:57:55','balinera','6301','ibchen',2,0.00,800.00,500.00,'Eddy'),
(159,'FA00152','2025-04-12 16:25:58','Manecilla','a001','prueba',1,0.00,600.00,250.00,'mercedes'),
(160,'FA00153','2025-04-12 16:26:59','Manecilla','a001','prueba',2,0.00,600.00,250.00,'juana'),
(161,'FA00153','2025-04-12 16:26:59','balinera','6301','ibchen',1,0.00,800.00,500.00,'juana'),
(162,'FA00154','2025-04-12 16:52:12','Manecilla','a001','prueba',1,0.00,600.00,250.00,'mercedes'),
(163,'FA00155','2025-04-12 16:53:00','Manecilla','a001','prueba',1,0.00,600.00,250.00,'maria'),
(165,'FA00157','2025-04-12 17:40:57','balinera','6301','ibchen',1,0.00,800.00,500.00,'mari'),
(166,'FA00158','2025-04-12 17:42:48','Manecilla','a001','prueba',1,0.00,600.00,250.00,'ester'),
(168,'FA00159','2025-04-12 18:04:36','Manecilla','a001','prueba',2,0.00,600.00,250.00,'Katerin'),
(169,'FA00160','2025-04-12 12:12:11','balinera','6301','ibchen',1,0.00,800.00,500.00,'Ericka'),
(170,'FA00161','2025-04-12 16:17:43','balinera','6301','ibchen',2,0.00,800.00,500.00,'Jose'),
(171,'FA00162','2025-04-14 11:32:13','Manecilla','a001','prueba',1,0.00,600.00,250.00,'jose'),
(172,'FA00162','2025-04-14 11:32:13','balinera','6301','ibchen',1,0.00,800.00,500.00,'jose'),
(173,'FA00163','2025-04-14 11:34:09','Manecilla','a001','prueba',1,0.00,600.00,250.00,'laura'),
(174,'FA00163','2025-04-14 11:34:09','balinera','6301','ibchen',1,0.00,800.00,500.00,'laura'),
(175,'FA00164','2025-04-14 15:48:05','Manecilla','a001','prueba',1,0.00,600.00,250.00,'maria'),
(176,'FA00165','2025-04-14 15:51:00','Manecilla','a001','prueba',2,0.00,600.00,250.00,'pepe');
/*!40000 ALTER TABLE `ventas` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*M!100616 SET NOTE_VERBOSITY=@OLD_NOTE_VERBOSITY */;

-- Dump completed on 2025-04-14 17:23:22
