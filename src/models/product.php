<?php

class Product {
    public function getProducts(): array {
        $host = 'localhost';  // Via SSH Tunnel
        $port = 3307;         // Porta local do tunnel
        $dbname = 'phpmvc';
        $user = 'phpmvc';
        $password = 'ykdWk]61G3_ux(]d';

        $dsn = "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4";

        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_TIMEOUT => 30,
        ];

        $pdo = new PDO($dsn, $user, $password, $options);

        $stmt = $pdo->query('SELECT * FROM product');
        $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return $products;
    }
}