<?php

session_start();

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../adm.php');
    exit;
}

if (!validateCsrfToken($_POST['csrf_token'] ?? '')) {
    http_response_code(403);
    exit('Token CSRF inválido.');
}

$name        = trim($_POST['name']     ?? '');
$brand       = trim($_POST['brand']    ?? '');
$model       = trim($_POST['model']    ?? '');
$price       = $_POST['price']         ?? '';
$description = trim($_POST['description'] ?? '');
$category    = trim($_POST['category'] ?? '');

if ($name === '' || $brand === '' || $model === '' || $price === '' || $category === '') {
    header('Location: ../adm.php?error=missing_fields');
    exit;
}

$stmt = $pdo->prepare('SELECT id FROM categories WHERE name = :name');
$stmt->execute([':name' => $category]);
$cat = $stmt->fetch();

if (!$cat) {
    header('Location: ../adm.php?error=invalid_category');
    exit;
}

$stmt = $pdo->prepare(
    'INSERT INTO components (category_id, name, brand, model, price, description)
     VALUES (:category_id, :name, :brand, :model, :price, :description)'
);
$stmt->execute([
    ':category_id' => $cat['id'],
    ':name'        => $name,
    ':brand'       => $brand,
    ':model'       => $model,
    ':price'       => (float) $price,
    ':description' => $description,
]);

$componentId = (int) $pdo->lastInsertId();

$specNames   = $_POST['spec_name']   ?? [];
$specValues  = $_POST['spec_value']  ?? [];

$stmtSpec = $pdo->prepare(
    'INSERT INTO specifications (component_id, spec_name, spec_value) VALUES (:cid, :sname, :sval)'
);
foreach ($specNames as $i => $specName) {
    $specName  = trim($specName);
    $specValue = trim($specValues[$i] ?? '');
    if ($specName === '') {
        continue;
    }
    $stmtSpec->execute([':cid' => $componentId, ':sname' => $specName, ':sval' => $specValue]);
}

$testNames   = $_POST['test_name']   ?? [];
$testResults = $_POST['test_result'] ?? [];

$stmtTest = $pdo->prepare(
    'INSERT INTO performance_tests (component_id, test_name, test_result) VALUES (:cid, :tname, :tres)'
);
foreach ($testNames as $i => $testName) {
    $testName   = trim($testName);
    $testResult = trim($testResults[$i] ?? '');
    if ($testName === '') {
        continue;
    }
    $stmtTest->execute([':cid' => $componentId, ':tname' => $testName, ':tres' => $testResult]);
}

header('Location: ../adm.php?success=created');
exit;
