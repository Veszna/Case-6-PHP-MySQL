<?php
declare(strict_types=1);
require_once 'includes/config.php';
require_once 'includes/database.php';
require_once 'includes/functions.php';

$pdo = connect_db();

print_r($pdo);

// Tabellen users

// sql fråga för att skapa tabellen users
$sql = "CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL, -- Lagrar hashat lösenord
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);";

$stmt = $pdo->query($sql);

if (!$stmt) {
    echo "Tabellen users kunde inte skapas";
}

// Tabellen posts

// sql fråga för att skapa tabellen posts
$sql = "CREATE TABLE IF NOT EXISTS posts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,             -- Vem som skrev inlägget
    book VARCHAR(255) NOT NULL,      -- Inläggets titel
    review TEXT NOT NULL,               -- Innehållet i inlägget
    image_path VARCHAR(255) NULL,     -- Sökväg till uppladdad bild (valfritt)
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP, -- När inlägget senast ändrades
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE -- Koppling till users. Om användaren raderas, raderas även hens inlägg.
);";

$stmt = $pdo->query($sql);

if (!$stmt) {
    echo "Tabellen posts kunde inte skapas";
}

// instruktion för att visa tabeller i databasen

$sql = "SHOW TABLES;";
$stmt = $pdo->query($sql);

// visa resultat
$result = $stmt->fetchAll();

// istället för att skriva ut resultatet på sidan så är det bättre 
// att dirigera vidare till startsidan, kanske ge ett kvitto 
// på att nu kan applikationen användas
// använder "php header"-instruktion

// komtrollera $result som är resultatet av att en eller flera 
// tabeller skapats. Om antalet tabeller är 1 eller fler 
// så kan man skicka ett kommando i stil med header ('Location: /?setup=ok');

if (count($result) > 0) {
    header('Location: /?setup=true'); // skapar en query string (endast / pekar om till localhost:8050/ som är vår BASE_URL)
    exit;
} else {
    print_r($result);
} 
