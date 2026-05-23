<?php
// Delete a product by ID

include 'db.php';
/* @var $pdo PDO */

$id = $_GET['id'];

$stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
$stmt->execute([$id]);

header("Location: index.php");
exit();
?>