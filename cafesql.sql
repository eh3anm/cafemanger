-- Cafe Manager (cafesql) Complete Database Schema, Stored Procedures & Sample Data
-- Compatible with MySQL 8.0+ and MariaDB 10.6+

CREATE DATABASE IF NOT EXISTS `cafesql`
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `cafesql`;

SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS `order_detail`;
DROP TABLE IF EXISTS `orderr`;
DROP TABLE IF EXISTS `product`;
DROP TABLE IF EXISTS `customer`;
DROP TABLE IF EXISTS `employe`;
DROP TABLE IF EXISTS `person`;

SET FOREIGN_KEY_CHECKS = 1;

-- ---------------------------------------------------------------------------
-- Tables
-- ---------------------------------------------------------------------------

CREATE TABLE `person` (
  `personID` VARCHAR(10) NOT NULL,
  `name`     VARCHAR(45) NOT NULL,
  `lastname` VARCHAR(45) NOT NULL,
  `number`   VARCHAR(45) NOT NULL,
  `addres`   VARCHAR(120) NOT NULL,
  `datereg`  DATE NOT NULL,
  PRIMARY KEY (`personID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `employe` (
  `empID`     VARCHAR(10) NOT NULL,
  `position`  VARCHAR(45) NOT NULL,
  `salary`    DECIMAL(12, 0) NOT NULL DEFAULT 0,
  `datehir`   DATE NOT NULL,
  `accnumber` BIGINT NOT NULL,
  PRIMARY KEY (`empID`),
  CONSTRAINT `fk_employe_person`
    FOREIGN KEY (`empID`) REFERENCES `person` (`personID`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `customer` (
  `cusID`    VARCHAR(10) NOT NULL,
  `credit`   DECIMAL(12, 0) NOT NULL DEFAULT 0,
  `datepur`  DATE NOT NULL,
  `purcount` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`cusID`),
  CONSTRAINT `fk_customer_person`
    FOREIGN KEY (`cusID`) REFERENCES `person` (`personID`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `product` (
  `productID` INT NOT NULL AUTO_INCREMENT,
  `name`      VARCHAR(45) NOT NULL,
  `category`  VARCHAR(45) NOT NULL,
  `price`     DECIMAL(12, 0) NOT NULL DEFAULT 0,
  `descrip`   VARCHAR(120) NOT NULL,
  PRIMARY KEY (`productID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `orderr` (
  `orderID`   INT NOT NULL AUTO_INCREMENT,
  `datetime`  DATE NOT NULL,
  `status`    VARCHAR(45) NOT NULL,
  `peymethod` VARCHAR(45) NOT NULL,
  `cusid`     VARCHAR(10) NOT NULL,
  `empid`     VARCHAR(10) NOT NULL,
  PRIMARY KEY (`orderID`),
  KEY `idx_orderr_cusid` (`cusid`),
  KEY `idx_orderr_empid` (`empid`),
  CONSTRAINT `fk_orderr_customer`
    FOREIGN KEY (`cusid`) REFERENCES `customer` (`cusID`)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_orderr_employe`
    FOREIGN KEY (`empid`) REFERENCES `employe` (`empID`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `order_detail` (
  `orderrID` INT NOT NULL,
  `proID`    INT NOT NULL,
  PRIMARY KEY (`orderrID`, `proID`),
  KEY `idx_order_detail_pro` (`proID`),
  CONSTRAINT `fk_order_detail_order`
    FOREIGN KEY (`orderrID`) REFERENCES `orderr` (`orderID`)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_order_detail_product`
    FOREIGN KEY (`proID`) REFERENCES `product` (`productID`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------------
-- Stored Procedures
-- ---------------------------------------------------------------------------

DELIMITER $$

-- Person procedures
DROP PROCEDURE IF EXISTS `add_person`$$
CREATE PROCEDURE `add_person`(
  IN p_id VARCHAR(10),
  IN p_name VARCHAR(45),
  IN p_lastname VARCHAR(45),
  IN p_number VARCHAR(45),
  IN p_addres VARCHAR(120),
  IN p_datereg DATE
)
BEGIN
  INSERT INTO `person` (`personID`, `name`, `lastname`, `number`, `addres`, `datereg`)
  VALUES (p_id, p_name, p_lastname, p_number, p_addres, p_datereg);
END$$

DROP PROCEDURE IF EXISTS `edit_person`$$
CREATE PROCEDURE `edit_person`(
  IN p_id VARCHAR(10),
  IN p_name VARCHAR(45),
  IN p_lastname VARCHAR(45),
  IN p_number VARCHAR(45),
  IN p_addres VARCHAR(120),
  IN p_datereg DATE
)
BEGIN
  UPDATE `person`
  SET `name` = p_name,
      `lastname` = p_lastname,
      `number` = p_number,
      `addres` = p_addres,
      `datereg` = p_datereg
  WHERE `personID` = p_id;
END$$

DROP PROCEDURE IF EXISTS `delete_person`$$
CREATE PROCEDURE `delete_person`(IN p_id VARCHAR(10))
BEGIN
  DELETE FROM `person` WHERE `personID` = p_id;
END$$

DROP PROCEDURE IF EXISTS `get_person`$$
CREATE PROCEDURE `get_person`()
BEGIN
  SELECT `personID`, `name`, `lastname`, `number`, `addres`, `datereg`
  FROM `person`
  ORDER BY `datereg` DESC, `personID` ASC;
END$$

-- Employee procedures
DROP PROCEDURE IF EXISTS `add_employe`$$
CREATE PROCEDURE `add_employe`(
  IN emp_id VARCHAR(10),
  IN emp_pos VARCHAR(45),
  IN emp_salary DECIMAL(12, 0),
  IN emp_date DATE,
  IN emp_accnumber BIGINT
)
BEGIN
  INSERT INTO `employe` (`empID`, `position`, `salary`, `datehir`, `accnumber`)
  VALUES (emp_id, emp_pos, emp_salary, emp_date, emp_accnumber);
END$$

DROP PROCEDURE IF EXISTS `edit_employe`$$
CREATE PROCEDURE `edit_employe`(
  IN emp_id VARCHAR(10),
  IN emp_pos VARCHAR(45),
  IN emp_salary DECIMAL(12, 0),
  IN emp_date DATE,
  IN emp_accnumber BIGINT
)
BEGIN
  UPDATE `employe`
  SET `position` = emp_pos,
      `salary` = emp_salary,
      `datehir` = emp_date,
      `accnumber` = emp_accnumber
  WHERE `empID` = emp_id;
END$$

DROP PROCEDURE IF EXISTS `delete_employe`$$
CREATE PROCEDURE `delete_employe`(IN emp_id VARCHAR(10))
BEGIN
  DELETE FROM `employe` WHERE `empID` = emp_id;
END$$

DROP PROCEDURE IF EXISTS `get_employe`$$
CREATE PROCEDURE `get_employe`()
BEGIN
  SELECT e.`empID`, p.`name`, p.`lastname`, e.`position`, e.`salary`, e.`datehir`, e.`accnumber`
  FROM `employe` e
  INNER JOIN `person` p ON p.`personID` = e.`empID`
  ORDER BY e.`datehir` DESC;
END$$

DROP PROCEDURE IF EXISTS `get_person_emp`$$
CREATE PROCEDURE `get_person_emp`()
BEGIN
  SELECT p.`personID`, p.`name`, p.`lastname`, p.`number`, p.`addres`, p.`datereg`
  FROM `person` p
  LEFT JOIN `employe` e ON e.`empID` = p.`personID`
  WHERE e.`empID` IS NULL
  ORDER BY p.`name` ASC;
END$$

-- Customer procedures
DROP PROCEDURE IF EXISTS `add_customer`$$
CREATE PROCEDURE `add_customer`(
  IN c_id VARCHAR(10),
  IN c_credit DECIMAL(12, 0),
  IN c_datepur DATE,
  IN c_purcount INT
)
BEGIN
  INSERT INTO `customer` (`cusID`, `credit`, `datepur`, `purcount`)
  VALUES (c_id, c_credit, c_datepur, c_purcount);
END$$

DROP PROCEDURE IF EXISTS `edit_customer`$$
CREATE PROCEDURE `edit_customer`(
  IN c_id VARCHAR(10),
  IN c_credit DECIMAL(12, 0),
  IN c_datepur DATE,
  IN c_purcount INT
)
BEGIN
  UPDATE `customer`
  SET `credit` = c_credit,
      `datepur` = c_datepur,
      `purcount` = c_purcount
  WHERE `cusID` = c_id;
END$$

DROP PROCEDURE IF EXISTS `delete_customer`$$
CREATE PROCEDURE `delete_customer`(IN c_id VARCHAR(10))
BEGIN
  DELETE FROM `customer` WHERE `cusID` = c_id;
END$$

DROP PROCEDURE IF EXISTS `get_customer`$$
CREATE PROCEDURE `get_customer`()
BEGIN
  SELECT c.`cusID`, p.`name`, p.`lastname`, c.`credit`, c.`datepur`, c.`purcount`
  FROM `customer` c
  INNER JOIN `person` p ON p.`personID` = c.`cusID`
  ORDER BY c.`datepur` DESC;
END$$

DROP PROCEDURE IF EXISTS `get_person_customer`$$
CREATE PROCEDURE `get_person_customer`()
BEGIN
  SELECT p.`personID`, p.`name`, p.`lastname`, p.`number`, p.`addres`, p.`datereg`
  FROM `person` p
  LEFT JOIN `customer` c ON c.`cusID` = p.`personID`
  WHERE c.`cusID` IS NULL
  ORDER BY p.`name` ASC;
END$$

-- Product procedures
DROP PROCEDURE IF EXISTS `add_product`$$
CREATE PROCEDURE `add_product`(
  IN p_name VARCHAR(45),
  IN p_category VARCHAR(45),
  IN p_price DECIMAL(12, 0),
  IN p_descrip VARCHAR(120)
)
BEGIN
  INSERT INTO `product` (`name`, `category`, `price`, `descrip`)
  VALUES (p_name, p_category, p_price, p_descrip);
END$$

DROP PROCEDURE IF EXISTS `edit_product`$$
CREATE PROCEDURE `edit_product`(
  IN p_id INT,
  IN p_name VARCHAR(45),
  IN p_category VARCHAR(45),
  IN p_price DECIMAL(12, 0),
  IN p_descrip VARCHAR(120)
)
BEGIN
  UPDATE `product`
  SET `name` = p_name,
      `category` = p_category,
      `price` = p_price,
      `descrip` = p_descrip
  WHERE `productID` = p_id;
END$$

DROP PROCEDURE IF EXISTS `delete_product`$$
CREATE PROCEDURE `delete_product`(IN p_id INT)
BEGIN
  DELETE FROM `product` WHERE `productID` = p_id;
END$$

DROP PROCEDURE IF EXISTS `get_product`$$
CREATE PROCEDURE `get_product`()
BEGIN
  SELECT `productID`, `name`, `category`, `price`, `descrip`
  FROM `product`
  ORDER BY `productID` DESC;
END$$

-- Order procedures
DROP PROCEDURE IF EXISTS `get_customer_order`$$
CREATE PROCEDURE `get_customer_order`()
BEGIN
  SELECT c.`cusID`, p.`name`, p.`lastname`
  FROM `customer` c
  INNER JOIN `person` p ON p.`personID` = c.`cusID`
  ORDER BY p.`name` ASC;
END$$

DROP PROCEDURE IF EXISTS `get_employe_order`$$
CREATE PROCEDURE `get_employe_order`()
BEGIN
  SELECT e.`empID`, p.`name`, p.`lastname`, e.`position`
  FROM `employe` e
  INNER JOIN `person` p ON p.`personID` = e.`empID`
  ORDER BY p.`name` ASC;
END$$

DROP PROCEDURE IF EXISTS `get_product_order`$$
CREATE PROCEDURE `get_product_order`()
BEGIN
  SELECT `productID`, `name`, `category`, `price`
  FROM `product`
  ORDER BY `name` ASC;
END$$

DROP PROCEDURE IF EXISTS `add_product_to_order`$$
CREATE PROCEDURE `add_product_to_order`(IN o_id INT, IN p_id INT)
BEGIN
  INSERT IGNORE INTO `order_detail` (`orderrID`, `proID`) VALUES (o_id, p_id);
END$$

DROP PROCEDURE IF EXISTS `add_product_to_order_detail`$$
CREATE PROCEDURE `add_product_to_order_detail`(IN o_id INT, IN p_id INT)
BEGIN
  INSERT IGNORE INTO `order_detail` (`orderrID`, `proID`) VALUES (o_id, p_id);
END$$

DROP PROCEDURE IF EXISTS `edit_order`$$
CREATE PROCEDURE `edit_order`(
  IN o_id INT,
  IN o_datetime DATE,
  IN o_status VARCHAR(45),
  IN o_peymethod VARCHAR(45),
  IN o_cusid VARCHAR(10),
  IN o_empid VARCHAR(10)
)
BEGIN
  UPDATE `orderr`
  SET `datetime` = o_datetime,
      `status` = o_status,
      `peymethod` = o_peymethod,
      `cusid` = o_cusid,
      `empid` = o_empid
  WHERE `orderID` = o_id;
END$$

DROP PROCEDURE IF EXISTS `delete_orderdetail_withorderid`$$
CREATE PROCEDURE `delete_orderdetail_withorderid`(IN o_id INT)
BEGIN
  DELETE FROM `order_detail` WHERE `orderrID` = o_id;
END$$

DROP PROCEDURE IF EXISTS `delete_order_byid`$$
CREATE PROCEDURE `delete_order_byid`(IN o_id INT)
BEGIN
  DELETE FROM `orderr` WHERE `orderID` = o_id;
END$$

DROP PROCEDURE IF EXISTS `get_order_withdetail`$$
CREATE PROCEDURE `get_order_withdetail`()
BEGIN
  SELECT
    o.`orderID`,
    o.`datetime`,
    o.`status`,
    o.`peymethod`,
    o.`cusid`,
    CONCAT(cp.`name`, ' ', cp.`lastname`) AS `customer_name`,
    o.`empid`,
    CONCAT(ep.`name`, ' ', ep.`lastname`) AS `employee_name`,
    COALESCE(GROUP_CONCAT(pr.`name` ORDER BY pr.`productID` SEPARATOR ', '), '') AS `product_names`,
    COALESCE(GROUP_CONCAT(pr.`productID` ORDER BY pr.`productID` SEPARATOR ','), '') AS `product_ids`,
    COALESCE(SUM(pr.`price`), 0) AS `product_prices`
  FROM `orderr` o
  INNER JOIN `person` cp ON cp.`personID` = o.`cusid`
  INNER JOIN `person` ep ON ep.`personID` = o.`empid`
  LEFT JOIN `order_detail` od ON od.`orderrID` = o.`orderID`
  LEFT JOIN `product` pr ON pr.`productID` = od.`proID`
  GROUP BY o.`orderID`, o.`datetime`, o.`status`, o.`peymethod`, o.`cusid`, cp.`name`, cp.`lastname`, o.`empid`, ep.`name`, ep.`lastname`
  ORDER BY o.`orderID` DESC;
END$$

DELIMITER ;

-- ---------------------------------------------------------------------------
-- Sample Seed Data
-- ---------------------------------------------------------------------------

INSERT INTO `person` (`personID`, `name`, `lastname`, `number`, `addres`, `datereg`) VALUES
  ('0012345678', 'احسان', 'خدادوست', '09123456789', 'تهران، خیابان ولیعصر', '2026-01-10'),
  ('0023456789', 'سارا', 'محمدی', '09129876543', 'تهران، سعادت‌آباد', '2026-01-14'),
  ('0034567890', 'علی', 'رضایی', '09351122334', 'تهران، نیاوران', '2026-02-02'),
  ('0045678901', 'نگار', 'حسینی', '09194455667', 'تهران، جردن', '2026-02-18'),
  ('0056789012', 'مهدی', 'کریمی', '09127788990', 'تهران، یوسف‌آباد', '2026-03-01');

INSERT INTO `employe` (`empID`, `position`, `salary`, `datehir`, `accnumber`) VALUES
  ('0012345678', 'مدیر کافه', 28000000, '2026-01-12', 60379911),
  ('0034567890', 'باریستا ارشد', 19500000, '2026-02-05', 62198610);

INSERT INTO `customer` (`cusID`, `credit`, `datepur`, `purcount`) VALUES
  ('0023456789', 450000, '2026-03-10', 6),
  ('0045678901', 220000, '2026-03-12', 3),
  ('0056789012', 800000, '2026-03-15', 11);

INSERT INTO `product` (`name`, `category`, `price`, `descrip`) VALUES
  ('اسپرسو دبل', 'قهوه گرم', 65000, 'عصاره خالص قهوه عربیکا ۱۰۰٪'),
  ('لته کارامل', 'قهوه گرم', 115000, 'اسپرسو همراه با شیر بخاردهی شده و سس کارامل'),
  ('آیس آمریکانو', 'نوشیدنی سرد', 85000, 'اسپرسو تازه با یخ و آب سرد'),
  ('چیزکیک سن‌سباستین', 'کیک و دسر', 145000, 'چیزکیک تنوری دست‌ساز با سس شکلات'),
  ('موکا سرد', 'نوشیدنی سرد', 125000, 'ترکیب اسپرسو، شکلات تلخ و شیر خنک');

INSERT INTO `orderr` (`datetime`, `status`, `peymethod`, `cusid`, `empid`) VALUES
  ('2026-03-15', 'تحویل شده', 'کارتخوان', '0023456789', '0034567890'),
  ('2026-03-16', 'در حال آماده‌سازی', 'آنلاین', '0045678901', '0034567890'),
  ('2026-03-17', 'پرداخت شده', 'نقدی', '0056789012', '0012345678');

INSERT INTO `order_detail` (`orderrID`, `proID`) VALUES
  (1, 2),
  (1, 4),
  (2, 3),
  (2, 5),
  (3, 1),
  (3, 4);