<?php

namespace app\components;

use PDO;
use PDOException;

class Database

{
    public static function connect(): PDO
    {
       $host = 'localhost';
       $port = '3307';
       $db = 'shop';
       $user = 'root';
       $pass = '';
       $charset = 'utf8';

       $dsn = "mysql:host=$host;port=$port;dbname=$db;charset=$charset";
       
       $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_WARNING,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false
        ];

        try {
            $pdo = new PDO($dsn, $user, $pass, $options);
            return $pdo;
        } catch (PDOException $e) {
            throw new PDOException($e->getMessage(), (int)$e->getCode());
        }
    }
}