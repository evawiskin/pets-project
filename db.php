<?php
function connect() {
    $servername = "localhost";
    $username = "root";
    $password = "";
    $database = "pets";

    try {
        $conn = new mysqli($servername, $username, $password, $database);
        $conn->set_charset("utf8mb4");
        return $conn;
    } catch (mysqli_sql_exception $e) {
        die("Database connection failed: " . htmlspecialchars($e->getMessage()));
    }
}

function find_pet($search, $conn) {
    $query = "SELECT * FROM `new` WHERE name LIKE ?";
    $stmt = $conn->prepare($query);
    $search = "%" . $search . "%";
    $stmt->bind_param("s", $search);
    $stmt->execute();
    return $stmt->get_result();
}