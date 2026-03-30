<?php
function createDatabaseTables($$conn) {
    $$conn->query("CREATE TABLE IF NOT EXISTS customers (id INT AUTO_INCREMENT PRIMARY KEY, first_name VARCHAR(100), last_name VARCHAR(100), contact_number VARCHAR(20), id_card VARCHAR(100) UNIQUE, email VARCHAR(100), photo LONGBLOB)");
    $$conn->query("CREATE TABLE IF NOT EXISTS floors (id INT AUTO_INCREMENT PRIMARY KEY, floor_number INT UNIQUE, total_rooms INT)");
    $$conn->query("CREATE TABLE IF NOT EXISTS rooms (id INT AUTO_INCREMENT PRIMARY KEY, floor_id INT, room_number VARCHAR(50) UNIQUE, capacity INT, status ENUM('Available', 'Occupied') DEFAULT 'Available')");
    $conn->query("CREATE TABLE IF NOT EXISTS bookings (id INT AUTO_INCREMENT PRIMARY KEY, customer_id INT, room_id INT, check_in_date DATE, check_out_date DATE, total_price DECIMAL(10,2))");
}
?>
