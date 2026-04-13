<?php

class DB
{
    public static $pdo = null;

    public static function connect()
    {
        if (self::$pdo !== null) {
            return self::$pdo;
        }

        $host = "172.22.128.1";
        $db   = "store_dev";
        $user = "store_manager07042026";
        $pass = "potato";
        $charset = "utf8mb4";

        $dsn = "mysql:host=$host;dbname=$db;charset=$charset";

        try {
            self::$pdo = new PDO($dsn, $user, $pass);
            self::$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            die("DB connection failed: " . $e->getMessage());
        }

        return self::$pdo;
    }

    public static function query($sqlQuery)
    {
        if (self::$pdo === null) {
            self::connect();
        }

        return self::$pdo->query($sqlQuery);
    }
}