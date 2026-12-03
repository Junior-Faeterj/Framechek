<?php

function getCategories(PDO $pdo): array
{
    $stmt = $pdo->query('SELECT id, name FROM categories ORDER BY name');
    return $stmt->fetchAll();
}

function getComponents(PDO $pdo, ?string $categorySlug = null, ?string $search = null): array
{
    $sql = 'SELECT c.id, c.name, c.brand, c.model, c.price, c.description, c.created_at,
                   cat.name AS category, cat.id AS category_id
            FROM components c
            INNER JOIN categories cat ON cat.id = c.category_id
            WHERE 1=1';
    $params = [];

    if ($categorySlug !== null && $categorySlug !== '') {
        $sql .= ' AND cat.name = :cat';
        $params[':cat'] = $categorySlug;
    }

    if ($search !== null && $search !== '') {
        $sql .= ' AND (c.name LIKE :search OR c.brand LIKE :search OR c.model LIKE :search)';
        $params[':search'] = '%' . $search . '%';
    }

    $sql .= ' ORDER BY c.name';

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

function getComponent(PDO $pdo, int $id): ?array
{
    $stmt = $pdo->prepare(
        'SELECT c.id, c.name, c.brand, c.model, c.price, c.description, c.created_at,
                cat.name AS category, cat.id AS category_id
         FROM components c
         INNER JOIN categories cat ON cat.id = c.category_id
         WHERE c.id = :id'
    );
    $stmt->execute([':id' => $id]);
    $component = $stmt->fetch();

    if (!$component) {
        return null;
    }

    $component['specs'] = getSpecs($pdo, $id);
    $component['tests'] = getTests($pdo, $id);

    return $component;
}

function getSpecs(PDO $pdo, int $componentId): array
{
    $stmt = $pdo->prepare(
        'SELECT spec_name, spec_value FROM specifications WHERE component_id = :id ORDER BY id'
    );
    $stmt->execute([':id' => $componentId]);
    $rows = $stmt->fetchAll();

    $specs = [];
    foreach ($rows as $row) {
        $specs[$row['spec_name']] = $row['spec_value'];
    }
    return $specs;
}

function getTests(PDO $pdo, int $componentId): array
{
    $stmt = $pdo->prepare(
        'SELECT test_name, test_result FROM performance_tests WHERE component_id = :id ORDER BY id'
    );
    $stmt->execute([':id' => $componentId]);
    $rows = $stmt->fetchAll();

    $tests = [];
    foreach ($rows as $row) {
        $tests[] = [$row['test_name'], $row['test_result']];
    }
    return $tests;
}

function formatMoney(float $value): string
{
    return 'R$ ' . number_format($value, 2, ',', '.');
}

function sanitize(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function generateCsrfToken(): string
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    $token = bin2hex(random_bytes(32));
    $_SESSION['csrf_token'] = $token;
    return $token;
}

function validateCsrfToken(string $token): bool
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}


function getCategoryLabel(string $slug): string
{
    $labels = [
        'GPU' => 'Placas de Vídeo',
        'CPU' => 'Processadores',
        'RAM' => 'Memórias RAM',
        'PSU' => 'Fontes de Alimentação',
        'Motherboard' => 'Placas-Mãe',
    ];
    return $labels[$slug] ?? $slug;
}

function extractNumberFromPhp(string $value): ?float
{
    $normalized = str_replace(',', '.', $value);
    if (preg_match('/\d+(?:\.\d+)?/', $normalized, $matches)) {
        return (float) $matches[0];
    }
    return null;
}
