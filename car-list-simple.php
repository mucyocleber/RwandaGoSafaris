<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
include('includes/config.php');

// Test database connection
echo "Testing database connection...<br>";
try {
    $test = $dbh->query("SELECT 1");
    echo "Database connected successfully<br>";
} catch (Exception $e) {
    die("Database error: " . $e->getMessage());
}

// Check if table exists
try {
    $check = $dbh->query("SHOW TABLES LIKE 'tblcarrental'");
    if ($check->rowCount() == 0) {
        die("Table 'tblcarrental' does not exist");
    }
    echo "Table exists<br>";
} catch (Exception $e) {
    die("Table check error: " . $e->getMessage());
}

// Count cars
try {
    $count = $dbh->query("SELECT COUNT(*) FROM tblcarrental")->fetchColumn();
    echo "Cars in database: $count<br>";
} catch (Exception $e) {
    die("Count error: " . $e->getMessage());
}

// Get cars
try {
    $sql = "SELECT * FROM tblcarrental LIMIT 5";
    $query = $dbh->prepare($sql);
    $query->execute();
    $results = $query->fetchAll(PDO::FETCH_OBJ);
    
    echo "<h2>Cars found:</h2>";
    foreach($results as $car) {
        $price = isset($car->CarPricePerDay) ? $car->CarPricePerDay : (isset($car->daily_rate) ? $car->daily_rate : 'N/A');
        echo "<p>ID: {$car->id}, Name: {$car->CarName}, Type: {$car->CarType}, Price: $price</p>";
    }
} catch (Exception $e) {
    die("Query error: " . $e->getMessage());
}
?>