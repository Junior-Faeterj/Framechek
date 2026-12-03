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

$stmt = $pdo->prepare('DELETE FROM components WHERE id = :id');
$stmt->execute([':id' => $id]);

header('Location: ../adm.php?success=deleted');
exit;
