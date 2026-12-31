<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helpers.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirectTo('categories.php');
}
try {
    $query = $pdo->prepare('DELETE FROM categories WHERE id = ?');
    $query->execute([(int) filter_input(INPUT_POST, 'id')]);
    redirectTo('categories.php');
} catch (PDOException $e) {
    error_log($e->getMessage());
    redirectTo('categories.php?status=in_use');
}