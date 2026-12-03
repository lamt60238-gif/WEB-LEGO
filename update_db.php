<?php

$pdo = new PDO('mysql:host=127.0.0.1;dbname=shoplego;charset=utf8mb4', 'root', '');
$stmt = $pdo->prepare('SELECT description FROM products WHERE id = ?');
$stmt->execute([12]);
$desc = $stmt->fetchColumn();

$img1 = '<img src="/images/products/assembled_p12_front.jpg" alt="Front View" class="img-fluid">';
$img2 = '<img src="/images/products/assembled_p12_angled.jpg" alt="Angled View" class="img-fluid">';

if (strpos($desc, 'assembled_p12_front.jpg') === false) {
    $desc .= "\n<br>".$img1."\n<br>".$img2;
    $update = $pdo->prepare('UPDATE products SET description = ? WHERE id = ?');
    $update->execute([$desc, 12]);
}
echo "Updated 12\n";
