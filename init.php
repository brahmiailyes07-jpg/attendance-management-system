<?php
// Project: Attendance Management System
// Created by: Brahmia Ilyes, Bouldjennet Zakaria, Bourezg Ibrahim, Student 4, Student 5

// Connect to MySQL server
$dbLocalhost = mysqli_connect("localhost", "root", "")
    or die("Could not connect: " . mysqli_error($dbLocalhost));

echo "Connected to MySQL successfully.<br>";

// Create attendance database
$query = "CREATE DATABASE IF NOT EXISTS attendance";

mysqli_query($dbLocalhost, $query)
    or die("Could not create database: " . mysqli_error($dbLocalhost));

echo "Database created successfully.<br>";

// Select attendance database
mysqli_select_db($dbLocalhost, "attendance")
    or die("Could not select database: " . mysqli_error($dbLocalhost));

// Create user_account table
$query = "CREATE TABLE IF NOT EXISTS user_account (
    user_id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    role ENUM('student', 'prof', 'admin') NOT NULL
)";

mysqli_query($dbLocalhost, $query)
    or die("Could not create table: " . mysqli_error($dbLocalhost));

echo "User account table created successfully.<br>";

mysqli_close($dbLocalhost);
?>