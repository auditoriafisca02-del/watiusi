<?php
// public/webhook.php - webhook endpoint for WhatsApp Cloud API
require_once __DIR__ . '/../src/config.php';
require_once __DIR__ . '/../src/db.php';
$config = require __DIR__ . '/../src/config.php';
$verify_token = $config['wb']['verify_token'] ?? '';
// Verification
if ($_SERVER['REQUEST_METHOD'] === 'GET'){
    if (isset($_GET['hub_mode']) && $_GET['hub_mode'] === 'subscribe'){
        if (isset($_GET['hub_verify_token']) && $_GET['hub_verify_token'] === $verify_token){
            echo $_GET['hub_challenge']; exit;
        } else { http_response_code(403); echo 'Invalid token'; exit; }
    }
}
$body = file_get_contents('php://input');
$data = json_decode($body, true);
if (!$data) { http_response_code(400); echo 'no json'; exit; }
$pdo = pdo();
if (!empty($data['entry'])){
    foreach ($data['entry'] as $entry){
        if (!empty($entry['changes'])){
            foreach ($entry['changes'] as $change){
                $value = $change['value'] ?? null;
                if (!$value) continue;
                if (!empty($value['messages'])){
                    foreach ($value['messages'] as $msg){
                        $from = $msg['from'] ?? '';
                        $text = $msg['text']['body'] ?? json_encode($msg);
                        $stmt = $pdo->prepare('INSERT INTO messages (direction, phone, body, meta) VALUES ("in", ?, ?, ?)');
                        $stmt->execute([$from, $text, json_encode($msg)]);
                    }
                }
            }
        }
    }
}
http_response_code(200); echo 'OK';
