/*M!999999\- enable the sandbox mode */ 
-- MariaDB dump 10.20-13.1.2-MariaDB, for Linux (x86_64)
--
-- Host: localhost    Database: BiblioUniv
-- ------------------------------------------------------
-- Server version	13.1.2-MariaDB

SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT;
SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS;
SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION;
SET NAMES utf8mb4;
SET @OLD_TIME_ZONE=@@TIME_ZONE;
SET TIME_ZONE='+00:00';
SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0;
SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0;
SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO';
/*M!100616 SET @OLD_NOTE_VERBOSITY=@@NOTE_VERBOSITY, NOTE_VERBOSITY=0 */;

--
-- Table structure for table `Books`
--

DROP TABLE IF EXISTS `Books`;
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8mb4;
CREATE TABLE `Books` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(150) NOT NULL,
  `author` varchar(100) NOT NULL,
  `editor` varchar(45) DEFAULT NULL,
  `release_year` smallint(6) NOT NULL,
  `isbn` varchar(45) NOT NULL,
  `summary` varchar(500) NOT NULL,
  `cover` varchar(45) DEFAULT NULL,
  `total_count` int(11) NOT NULL,
  `available_count` int(11) NOT NULL,
  `date_added` date NOT NULL,
  `category_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `id_UNIQUE` (`id`),
  UNIQUE KEY `isbn_UNIQUE` (`isbn`),
  KEY `category_id_idx` (`category_id`),
  CONSTRAINT `category_id` FOREIGN KEY (`category_id`) REFERENCES `Catigories` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION
) ENGINE=InnoDB AUTO_INCREMENT=22 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
SET character_set_client = @saved_cs_client;

--
-- Dumping data for table `Books`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `Books` WRITE;
ALTER TABLE `Books` DISABLE KEYS;
INSERT INTO `Books` VALUES
(1,'Clean Code','Robert C. Martin','Prentice Hall',2008,'9780132350884','How to write readable and maintainable code.','9780132350884.jpg',5,4,'2026-09-01',1),
(2,'Introduction to Algorithms','Thomas H. Cormen','MIT Press',2009,'9780262033848','A broad reference on algorithms and data structures.','9780262033848.jpg',4,4,'2026-09-01',1),
(3,'Design Patterns','Erich Gamma','Addison-Wesley',1994,'9780201633610','Reusable solutions in object-oriented design.','9780201633610.jpg',3,3,'2026-09-01',1),
(4,'The Pragmatic Programmer','David Thomas','Addison-Wesley',2019,'9780135957059','Practical advice for software developers.','9780135957059.jpg',3,3,'2026-09-01',1),
(5,'Calculus','James Stewart','Cengage Learning',2015,'9781285740621','Single and multivariable calculus.','9781285740621.jpg',6,6,'2026-09-01',2),
(6,'Linear Algebra Done Right','Sheldon Axler','Springer',2015,'9783319110790','A proof-based approach to linear algebra.','9783319110790.jpg',4,4,'2026-09-01',2),
(7,'How to Solve It','George Polya','Princeton University Press',2004,'9780691119663','Methods for approaching mathematical problems.','9780691119663.jpg',2,2,'2026-09-01',2),
(8,'Discrete Mathematics and Its Applications','Kenneth H. Rosen','McGraw-Hill',2011,'9780073383095','Logic, sets, graphs and combinatorics.','9780073383095.jpg',5,5,'2026-09-01',2),
(9,'A Brief History of Time','Stephen Hawking','Bantam',1998,'9780553380163','Cosmology explained for general readers.','9780553380163.jpg',4,4,'2026-09-01',3),
(10,'Six Easy Pieces','Richard Feynman','Basic Books',2011,'9780465025275','Six accessible lectures on basic physics.','9780465025275.jpg',3,3,'2026-09-01',3),
(11,'Cosmos','Carl Sagan','Ballantine Books',2013,'9780345539434','A journey through the universe and science.','9780345539434.jpg',3,3,'2026-09-01',3),
(12,'Introduction to Electrodynamics','David J. Griffiths','Pearson',2012,'9780321856562','Undergraduate text on electromagnetism.','9780321856562.jpg',4,4,'2026-09-01',3),
(13,'Palace Walk','Naguib Mahfouz','Anchor Books',2011,'9780307947109','A Cairo family saga, first of a trilogy.','9780307947109.jpg',3,2,'2026-09-01',4),
(14,'Season of Migration to the North','Tayeb Salih','NYRB Classics',2009,'9781590173022','A Sudanese novel about return and identity.','9781590173022.jpg',2,2,'2026-09-01',4),
(15,'The Prophet','Kahlil Gibran','Alfred A. Knopf',1923,'9780394404288','Poetic essays on life and human relations.','9780394404288.jpg',3,3,'2026-09-01',4),
(16,'Frankenstein in Baghdad','Ahmed Saadawi','Penguin Books',2018,'9780143128793','A dark satire set in occupied Baghdad.','9780143128793.jpg',2,2,'2026-09-01',4),
(17,'The Muqaddimah','Ibn Khaldun','Princeton University Press',2015,'9780691166285','A classic study of history and society.','9780691166285.jpg',2,2,'2026-09-01',5),
(18,'A History of the Arab Peoples','Albert Hourani','Harvard University Press',2010,'9780674058194','Arab history from the rise of Islam.','9780674058194.jpg',3,3,'2026-09-01',5),
(19,'Orientalism','Edward W. Said','Vintage Books',1979,'9780394740676','A critique of Western views of the East.','9780394740676.jpg',2,2,'2026-09-01',5),
(20,'The House of Wisdom','Jim Al-Khalili','Penguin Books',2012,'9780143120568','The golden age of Arabic science.','9780143120568.jpg',3,3,'2026-09-01',5);
ALTER TABLE `Books` ENABLE KEYS;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `Catigories`
--

DROP TABLE IF EXISTS `Catigories`;
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8mb4;
CREATE TABLE `Catigories` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(45) NOT NULL,
  `description` varchar(500) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `id_UNIQUE` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
SET character_set_client = @saved_cs_client;

--
-- Dumping data for table `Catigories`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `Catigories` WRITE;
ALTER TABLE `Catigories` DISABLE KEYS;
INSERT INTO `Catigories` VALUES
(1,'Computer Science','Programming, algorithms and software design'),
(2,'Mathematics','Calculus, algebra and discrete mathematics'),
(3,'Physics','Classical physics, electromagnetism and cosmology'),
(4,'Literature','Novels and poetry from Arab authors'),
(5,'History and Thought','History, philosophy and cultural studies');
ALTER TABLE `Catigories` ENABLE KEYS;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `Loans`
--

DROP TABLE IF EXISTS `Loans`;
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8mb4;
CREATE TABLE `Loans` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `book_id` int(11) NOT NULL,
  `loan_date` date NOT NULL,
  `due_date` date NOT NULL,
  `return_date` date DEFAULT NULL,
  `status` enum('Ongoing','Overdue','Returned') NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `id_UNIQUE` (`id`),
  KEY `user_id_idx` (`user_id`),
  KEY `book_id_idx` (`book_id`),
  CONSTRAINT `fk_loans_book` FOREIGN KEY (`book_id`) REFERENCES `Books` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  CONSTRAINT `fk_loans_user` FOREIGN KEY (`user_id`) REFERENCES `Users` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
SET character_set_client = @saved_cs_client;

--
-- Dumping data for table `Loans`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `Loans` WRITE;
ALTER TABLE `Loans` DISABLE KEYS;
INSERT INTO `Loans` VALUES
(7,2,9,'2026-11-21','2026-12-05','2026-12-01','Returned'),
(8,5,17,'2026-12-06','2026-12-20','2026-12-18','Returned'),
(9,3,5,'2026-12-11','2026-12-25','2026-12-31','Returned'),
(10,2,1,'2026-12-26','2027-01-09',NULL,'Ongoing'),
(11,4,13,'2026-12-29','2027-01-12',NULL,'Ongoing');
ALTER TABLE `Loans` ENABLE KEYS;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `Messages`
--

DROP TABLE IF EXISTS `Messages`;
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8mb4;
CREATE TABLE `Messages` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(45) NOT NULL,
  `email` varchar(45) NOT NULL,
  `subject` varchar(45) NOT NULL,
  `message` varchar(500) NOT NULL,
  `date_sent` date NOT NULL,
  `read` tinyint(4) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `id_UNIQUE` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
SET character_set_client = @saved_cs_client;

--
-- Dumping data for table `Messages`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `Messages` WRITE;
ALTER TABLE `Messages` DISABLE KEYS;
INSERT INTO `Messages` VALUES
(7,'Amina Bouzid','amina.bouzid@example.com','Study room booking','Hello, can a group of four students book a study room for Sunday afternoon?','2026-12-22',1),
(8,'Yacine Haddad','yacine.haddad@example.com','Late return','I will bring back the Calculus book this week. Sorry for the delay.','2026-12-27',1),
(9,'Nadia Ferhat','nadia.ferhat@example.com','Visitor access','I am not a student here. May I read books inside the library?','2026-12-28',1),
(10,'Lina Belkacem','lina.belkacem@example.com','Book suggestion','Could the library add more books about databases and web development?','2026-12-30',1),
(11,'Sara Mansouri','sara.mansouri@example.com','Exam period hours','Will the library stay open later during the January exams?','2026-12-31',1),
(12,'Adam Boutine','muhammadcoshi.dz@gmail.com','Book Request','I would like to request More books about graphics programing.','2026-12-31',1);
ALTER TABLE `Messages` ENABLE KEYS;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `Reservations`
--

DROP TABLE IF EXISTS `Reservations`;
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8mb4;
CREATE TABLE `Reservations` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `book_id` int(11) NOT NULL,
  `reservation_date` date NOT NULL,
  `status` enum('Waiting','Valid','Refused','Canceled') NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `id_UNIQUE` (`id`),
  KEY `user_id_idx` (`user_id`),
  KEY `book_id_idx` (`book_id`),
  CONSTRAINT `fk_res_book` FOREIGN KEY (`book_id`) REFERENCES `Books` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  CONSTRAINT `fk_res_user` FOREIGN KEY (`user_id`) REFERENCES `Users` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
SET character_set_client = @saved_cs_client;

--
-- Dumping data for table `Reservations`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `Reservations` WRITE;
ALTER TABLE `Reservations` DISABLE KEYS;
INSERT INTO `Reservations` VALUES
(9,5,2,'2026-12-21','Refused'),
(10,6,19,'2026-12-24','Canceled'),
(11,4,13,'2026-12-28','Valid'),
(12,2,3,'2026-12-30','Refused'),
(13,6,11,'2026-12-31','Waiting'),
(14,3,18,'2026-12-31','Waiting');
ALTER TABLE `Reservations` ENABLE KEYS;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `Reviews`
--

DROP TABLE IF EXISTS `Reviews`;
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8mb4;
CREATE TABLE `Reviews` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `book_id` int(11) NOT NULL,
  `rating` tinyint(4) NOT NULL,
  `comment` varchar(500) NOT NULL,
  `date_posted` date NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `one_per_student` (`user_id`,`book_id`),
  KEY `fk_reviews_book` (`book_id`),
  CONSTRAINT `fk_reviews_book` FOREIGN KEY (`book_id`) REFERENCES `Books` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_reviews_user` FOREIGN KEY (`user_id`) REFERENCES `Users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
SET character_set_client = @saved_cs_client;

--
-- Dumping data for table `Reviews`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `Reviews` WRITE;
ALTER TABLE `Reviews` DISABLE KEYS;
INSERT INTO `Reviews` VALUES
(7,2,9,5,'Clear and fascinating, even without a physics background.','2026-12-02'),
(8,5,17,4,'Dense in places, but its ideas about society still feel fresh.','2026-12-19'),
(9,3,5,3,'Good exercises. Some explanations are too long.','2026-12-23'),
(10,2,1,4,'Very useful advice for our programming projects.','2026-12-29'),
(11,4,1,5,'It changed the way I name things in my code.','2026-12-30'),
(12,3,18,5,'One of the best accounts there is.','2026-12-31');
ALTER TABLE `Reviews` ENABLE KEYS;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `Users`
--

DROP TABLE IF EXISTS `Users`;
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8mb4;
CREATE TABLE `Users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `first_name` varchar(45) NOT NULL,
  `last_name` varchar(45) NOT NULL,
  `group` varchar(45) DEFAULT NULL,
  `ins_id` varchar(45) NOT NULL,
  `email` varchar(45) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('Student','Admin') NOT NULL,
  `active` tinyint(4) NOT NULL,
  `ins_date` date NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `id_UNIQUE` (`id`),
  UNIQUE KEY `uni_id_UNIQUE` (`ins_id`),
  UNIQUE KEY `email_UNIQUE` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
SET character_set_client = @saved_cs_client;

--
-- Dumping data for table `Users`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `Users` WRITE;
ALTER TABLE `Users` DISABLE KEYS;
INSERT INTO `Users` VALUES
(1,'Karim','Benali',NULL,'ADM0001','karim.benali@example.com','$2y$10$BAn7AQA0mxrrEHhTxV.l6eXi224XO54nEODMcpHgA.Mh1Q9mvsVem','Admin',1,'2026-09-15'),
(2,'Amina','Bouzid','G1','STU0001','amina.bouzid@example.com','$2y$10$COSMV7qbwA0T4Uf.aBbaMO3nR8NzkQSnEhZhjkCn1nLsUk5xkjNo6','Student',0,'2026-09-15'),
(3,'Yacine','Haddad','G1','STU0002','yacine.haddad@example.com','$2y$10$M9OOMh/SjFmeMMegP0aboei40rG1X1a2aagblq9gq4s6BA1mqG2J2','Student',1,'2026-09-15'),
(4,'Sara','Mansouri','G2','STU0003','sara.mansouri@example.com','$2y$10$GgD6LNvlKkyB/GwG1CSRTeDzOc31RtXUzyQr4a9fPMYuMRwflAGNe','Student',1,'2026-09-15'),
(5,'Mohamed','Cherif','G2','STU0004','mohamed.cherif@example.com','$2y$10$i.0xhbxAo1ZDTwWQ9mE5DOpPmbT330p7aTZwjFFJnus4QOIhv5sWa','Student',1,'2026-09-15'),
(6,'Lina','Belkacem','G3','STU0005','lina.belkacem@example.com','$2y$10$6KN8hFb7ILmibU5G83TY8eMzv3RKUU0cAhbhGS2l.U8k/XYD6rQPW','Student',1,'2026-09-15'),
(7,'Rayan','Saidi','G3','STU0006','rayan.saidi@example.com','$2y$10$MWVnsRjjRz1ACRsJv.gAluvm5Txwt0ABFESiDPz55EYZXggwG9XVe','Student',1,'2026-09-15');
ALTER TABLE `Users` ENABLE KEYS;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;
SET TIME_ZONE=@OLD_TIME_ZONE;

SET SQL_MODE=@OLD_SQL_MODE;
SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS;
SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS;
SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT;
SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS;
SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION;
/*M!100616 SET NOTE_VERBOSITY=@OLD_NOTE_VERBOSITY */;

-- Dump completed on 2026-12-31 12:17:02
