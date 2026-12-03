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

$id = (int) ($_POST['id'] ?? 0);

if ($id <= 0) {
    header('Location: ../adm.php?error=invalid_id');
    exit;
}

$name        = trim($_POST['name']        ?? '');
$brand       = trim($_POST['brand']       ?? '');
$model       = trim($_POST['model']       ?? '');
$price       = $_POST['price']            ?? '';
$description = trim($_POST['description'] ?? '');
$category    = trim($_POST['category']    ?? '');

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
    'UPDATE components
     SET category_id = :category_id, name = :name, brand = :brand,
         model = :model, price = :price, description = :description
     WHERE id = :id'
);
$stmt->execute([
    ':category_id' => $cat['id'],
    ':name'        => $name,
    ':brand'       => $brand,
    ':model'       => $model,
    ':price'       => (float) $price,
    ':description' => $description,
    ':id'          => $id,
]);

$pdo->prepare('DELETE FROM specifications     WHERE component_id = :id')->execute([':id' => $id]);
$pdo->prepare('DELETE FROM performance_tests  WHERE component_id = :id')->execute([':id' => $id]);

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
    $stmtSpec->execute([':cid' => $id, ':sname' => $specName, ':sval' => $specValue]);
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
    $stmtTest->execute([':cid' => $id, ':tname' => $testName, ':tres' => $testResult]);
}

header('Location: ../adm.php?success=updated');
exit;
