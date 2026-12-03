<?php

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

header('Content-Type: application/json; charset=utf-8');

function buildComponentRow(array $row, PDO $pdo): array
{
    $specs = getSpecs($pdo, (int) $row['id']);
    $tests = getTests($pdo, (int) $row['id']);

    return [
        'id'            => (int) $row['id'],
        'name'          => $row['name'],
        'brand'         => $row['brand'],
        'model'         => $row['model'],
        'category'      => $row['category'],
        'category_name' => $row['category_name'],
        'price'         => (float) $row['price'],
        'description'   => $row['description'] ?? '',
        'specs'         => $specs,
        'tests'         => $tests,
    ];
}

$baseSql = 'SELECT c.id, c.name, c.brand, c.model, c.price, c.description,
                   cat.name AS category,
                   CASE cat.name
                       WHEN \'GPU\'         THEN \'Placas de Vídeo\'
                       WHEN \'CPU\'         THEN \'Processadores\'
                       WHEN \'RAM\'         THEN \'Memórias RAM\'
                       WHEN \'PSU\'         THEN \'Fontes de Alimentação\'
                       WHEN \'Motherboard\' THEN \'Placas-Mãe\'
                       ELSE cat.name
                   END AS category_name
            FROM components c
            INNER JOIN categories cat ON cat.id = c.category_id';

if (isset($_GET['id'])) {
    $id   = (int) $_GET['id'];
    $stmt = $pdo->prepare($baseSql . ' WHERE c.id = :id');
    $stmt->execute([':id' => $id]);
    $row  = $stmt->fetch();

    if (!$row) {
        http_response_code(404);
        echo json_encode(['error' => 'Component not found']);
        exit;
    }

    echo json_encode(buildComponentRow($row, $pdo));
    exit;
}

if (isset($_GET['search'])) {
    $term = '%' . $_GET['search'] . '%';
    $stmt = $pdo->prepare($baseSql . ' WHERE c.name LIKE :s OR c.brand LIKE :s OR c.model LIKE :s ORDER BY c.name LIMIT 7');
    $stmt->execute([':s' => $term]);
    $rows = $stmt->fetchAll();

    $result = [];
    foreach ($rows as $row) {
        $result[] = buildComponentRow($row, $pdo);
    }
    echo json_encode($result);
    exit;
}

if (isset($_GET['category'])) {
    $stmt = $pdo->prepare($baseSql . ' WHERE cat.name = :cat ORDER BY c.name');
    $stmt->execute([':cat' => $_GET['category']]);
    $rows = $stmt->fetchAll();

    $result = [];
    foreach ($rows as $row) {
        $result[] = buildComponentRow($row, $pdo);
    }
    echo json_encode($result);
    exit;
}

$stmt = $pdo->query($baseSql . ' ORDER BY cat.name, c.name');
$rows = $stmt->fetchAll();

$result = [];
foreach ($rows as $row) {
    $result[] = buildComponentRow($row, $pdo);
}
echo json_encode($result);
