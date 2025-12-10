<?php
// API to fetch products from the database and return as JSON response
include 'db.php';
/* @var $pdo PDO */

header('Content-Type: application/json');

try {
    //TODO: Complete the code to fetch products from the database and return as JSON response.
    // Example of the response: {status: 'success', data: [{id: 1, name: 'Product 1', price: 10.00}, ...]}

    // 1. Prepare and execute the SQL statement to fetch all products
    $stmt = $pdo->prepare("SELECT id, name, price FROM products ORDER BY id ASC");
    $stmt->execute();

    // 2. Fetch all results as an associative array
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // 3. Return the structured JSON response
    echo json_encode([
        'status' => 'success',
        'data' => $products
    ]);


} catch (PDOException $e) {
    echo json_encode([
        'status' => 'error',
        'message' => $e->getMessage()
    ]);
}
?>