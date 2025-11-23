<?php



/** @var \Laravel\Lumen\Routing\Router $router */

$router->get('/', function () use ($router) {
    return 'Action Home';
});

// Northwind tables (minimal 10) — setiap route hanya menampilkan "Action <TableName>"
$router->get('/customers', function () {
    return 'Action Customers';
});

$router->get('/orders', function () {
    return 'Action Orders';
});

$router->get('/order_details', function () {
    return 'Action OrderDetails';
});

$router->get('/products', function () {
    return 'Action Products';
});

$router->get('/categories', function () {
    return 'Action Categories';
});

$router->get('/suppliers', function () {
    return 'Action Suppliers';
});

$router->get('/employees', function () {
    return 'Action Employees';
});

$router->get('/shippers', function () {
    return 'Action Shippers';
});

$router->get('/territories', function () {
    return 'Action Territories';
});

$router->get('/regions', function () {
    return 'Action Regions';
});

// tambahan: relasi/lookup table
$router->get('/employee_territories', function () {
    return 'Action EmployeeTerritories';
});

$router->get('/customer_demographics', function () {
    return 'Action CustomerDemographics';
});


$router->get('/str_random_replaced', function () {
    // pengganti str_random()
    echo "hello world"; // sesuai instruksi

    // tetap mengembalikan action agar client menerima response body yang jelas
    return 'Action str_random_replaced';
});

// contoh route untuk setiap tabel dengan method lain (opsional)
$router->post('/products', function () {
    return 'Action Products (POST)';
});

$router->put('/products/{id:[0-9]+}', function ($id) {
    return "Action Products (PUT) - ID: $id";
});

$router->delete('/products/{id:[0-9]+}', function ($id) {
    return "Action Products (DELETE) - ID: $id";
});

// end of file
