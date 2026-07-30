<?php
// public/upload_contacts.php - handles CSV upload via POST
session_start();
require_once __DIR__ . '/../src/db.php';
if (empty($_SESSION['user_id'])) { http_response_code(403); echo json_encode(['error'=>'auth']); exit; }
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit; }
if (empty($_FILES['csv'])) { echo json_encode(['error'=>'no_file']); exit; }
$csv = $_FILES['csv']['tmp_name'];
$handle = fopen($csv, 'r');
$pdo = pdo();
$added = 0; $skipped = 0;
while (($row = fgetcsv($handle)) !== false) {
    // Expect phone,name,opt_in
    $phone = trim($row[0] ?? '');
    if ($phone === '') { $skipped++; continue; }
    $name = trim($row[1] ?? '');
    $opt = isset($row[2]) ? (int)$row[2] : 0;
    try {
        $s = $pdo->prepare('INSERT INTO contacts (phone, name, opt_in) VALUES (?, ?, ?)');
        $s->execute([$phone, $name, $opt]);
        $added++;
    } catch (PDOException $e){
        $skipped++;
    }
}
fclose($handle);
echo json_encode(['added'=>$added,'skipped'=>$skipped]);
