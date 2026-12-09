<?php

$server = "localhost\SQLEXPRESS02";
$database = "SkillBridgeAI_DB";

try {
    $conn = new PDO(
        "sqlsrv:Server=$server;Database=$database;TrustServerCertificate=1",
        "sa", 
        "YourStrongPassword123!"
    );

    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}