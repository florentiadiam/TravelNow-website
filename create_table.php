<?php
require_once "config.php";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "
CREATE TABLE IF NOT EXISTS bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    first_name        VARCHAR(50)  NOT NULL,
    last_name         VARCHAR(50)  NOT NULL,
    email             VARCHAR(100) NOT NULL,
    phone             VARCHAR(30)  NOT NULL,
    destination       VARCHAR(100) NOT NULL,
    travelers         INT          NOT NULL,
    departure_date    DATE         NOT NULL,
    return_date       DATE         NOT NULL,
    budget_total      DECIMAL(10,2) DEFAULT 0,
    budget_per_person DECIMAL(10,2) DEFAULT 0,
    special_requests  TEXT,
    created_at        TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
";

if ($conn->query($sql) === TRUE) {
    echo "Table 'bookings' created (or already exists).";
} else {
    echo "Error creating table: " . $conn->error;
}

$conn->close();
?>
