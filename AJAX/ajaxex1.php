<?php
$products = array(
    array('name' => 'Product A', 'price' => 19.99),
    array('name' => 'Product B', 'price' => 29.99),
    array('name' => 'Product C', 'price' => 14.99)
);

header('Content-Type: application/json'); // This PHP statement sets the Content-Type header of the HTTP response to application/json. This indicates to the client (usually a web browser) that the content being sent is in JSON format.
echo json_encode($products);
