<?php
$host = "172.22.128.1";
$user = "store_manager07042026";
$pass = "potato";
$db   = "store_2026_07_04";

$conn = new mysqli($host, $user, $pass);
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

$conn->query("CREATE DATABASE IF NOT EXISTS `$db` DEFAULT CHARACTER SET utf8");
$conn->select_db($db);

$conn->query("CREATE TABLE IF NOT EXISTS `customers` (
    `customer_id` INT NOT NULL AUTO_INCREMENT,
    `name`        VARCHAR(45)  NULL,
    `surname`     VARCHAR(45)  NULL,
    `email`       VARCHAR(45)  NULL,
    `birth_date`  DATETIME     NULL,
    `points`      INT          NULL DEFAULT 0,
    PRIMARY KEY (`customer_id`)
) ENGINE=InnoDB");

$conn->query("CREATE TABLE IF NOT EXISTS `orders` (
    `order_id`      INT          NOT NULL AUTO_INCREMENT,
    `customer_id`   INT          NOT NULL,
    `date`          DATE         NULL,
    `status`        VARCHAR(45)  NULL,
    `comment`       VARCHAR(100) NULL,
    `delivery_date` DATETIME     NULL,
    PRIMARY KEY (`order_id`),
    FOREIGN KEY (`customer_id`) REFERENCES `customers`(`customer_id`)
) ENGINE=InnoDB");

$result = $conn->query("SELECT COUNT(*) AS cnt FROM `customers`");
if ($result->fetch_assoc()['cnt'] == 0) {
    $conn->query("INSERT INTO `customers` (`name`, `surname`, `email`, `birth_date`, `points`) VALUES
        ('Jānis',   'Bērziņš',  'janis.berzins@example.com',   '1990-03-15', 150),
        ('Anna',    'Kalniņa',  'anna.kalnina@example.com',    '1985-07-22', 320),
        ('Pēteris', 'Ozoliņš',  'peteris.ozolins@example.com', '2000-11-05',  50)");

    $conn->query("INSERT INTO `orders` (`customer_id`, `date`, `status`, `comment`, `delivery_date`) VALUES
        (1, '2026-01-10', 'delivered', 'Pirmais pasūtījums',      '2026-01-15 12:00:00'),
        (2, '2026-01-12', 'delivered', 'Ātra piegāde lūdzu',      '2026-01-17 10:00:00'),
        (2, '2026-02-05', 'delivered', 'Atstāt pie durvīm',        '2026-02-10 14:00:00'),
        (2, '2026-03-20', 'pending',   'Zvanīt pirms piegādes',    NULL),
        (3, '2026-02-14', 'delivered', 'Valentīndienas dāvana',   '2026-02-18 09:00:00'),
        (3, '2026-03-01', 'shipped',   'Uzmanīgi - trausls!',     '2026-03-05 11:00:00'),
        (3, '2026-04-01', 'pending',   'Lieldienu pasūtījums',     NULL)");

    echo "Database setup complete.";
} else {
    echo "Database already exists, skipping setup.";
}

$conn->close();
?>