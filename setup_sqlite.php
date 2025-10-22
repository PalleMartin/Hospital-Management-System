<?php
// Create SQLite database with the same structure as the MySQL database

try {
    // Create or connect to SQLite database
    $db = new PDO('sqlite:myhmsdb.sqlite');
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Create tables
    $db->exec("CREATE TABLE IF NOT EXISTS admintb (
        username VARCHAR(50) NOT NULL,
        password VARCHAR(30) NOT NULL
    )");
    
    $db->exec("CREATE TABLE IF NOT EXISTS doctb (
        username VARCHAR(50) NOT NULL,
        password VARCHAR(50) NOT NULL,
        email VARCHAR(50) NOT NULL,
        spec VARCHAR(50) NOT NULL,
        docFees INTEGER NOT NULL
    )");
    
    $db->exec("CREATE TABLE IF NOT EXISTS patreg (
        pid INTEGER PRIMARY KEY AUTOINCREMENT,
        fname VARCHAR(20) NOT NULL,
        lname VARCHAR(20) NOT NULL,
        gender VARCHAR(10) NOT NULL,
        email VARCHAR(30) NOT NULL,
        contact VARCHAR(10) NOT NULL,
        password VARCHAR(30) NOT NULL,
        cpassword VARCHAR(30) NOT NULL
    )");
    
    $db->exec("CREATE TABLE IF NOT EXISTS appointmenttb (
        pid INTEGER NOT NULL,
        ID INTEGER PRIMARY KEY AUTOINCREMENT,
        fname VARCHAR(20) NOT NULL,
        lname VARCHAR(20) NOT NULL,
        gender VARCHAR(10) NOT NULL,
        email VARCHAR(30) NOT NULL,
        contact VARCHAR(10) NOT NULL,
        doctor VARCHAR(30) NOT NULL,
        docFees INTEGER NOT NULL,
        appdate DATE NOT NULL,
        apptime TIME NOT NULL,
        userStatus INTEGER NOT NULL,
        doctorStatus INTEGER NOT NULL
    )");
    
    $db->exec("CREATE TABLE IF NOT EXISTS contact (
        name VARCHAR(30) NOT NULL,
        email TEXT NOT NULL,
        contact VARCHAR(10) NOT NULL,
        message VARCHAR(200) NOT NULL
    )");
    
    $db->exec("CREATE TABLE IF NOT EXISTS prestb (
        doctor VARCHAR(50) NOT NULL,
        pid INTEGER NOT NULL,
        ID INTEGER NOT NULL,
        fname VARCHAR(50) NOT NULL,
        lname VARCHAR(50) NOT NULL,
        appdate DATE NOT NULL,
        apptime TIME NOT NULL,
        disease VARCHAR(250) NOT NULL,
        allergy VARCHAR(250) NOT NULL,
        prescription VARCHAR(1000) NOT NULL
    )");
    
    // Insert default admin user
    $stmt = $db->prepare("INSERT OR IGNORE INTO admintb (username, password) VALUES (?, ?)");
    $stmt->execute(['admin', 'admin123']);
    
    // Insert sample doctors
    $stmt = $db->prepare("INSERT OR IGNORE INTO doctb (username, password, email, spec, docFees) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute(['Ganesh', 'ganesh123', 'ganesh@gmail.com', 'Pediatrician', 550]);
    $stmt->execute(['Dinesh', 'dinesh123', 'dinesh@gmail.com', 'General', 700]);
    $stmt->execute(['Amit', 'amit123', 'amit@gmail.com', 'Cardiologist', 1000]);
    
    echo "SQLite database setup completed successfully!";
    
} catch(PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>