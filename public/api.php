<?php
// public/api.php - simple AJAX API
session_start();
require_once __DIR__ . '/../src/db.php';
require_once __DIR__ . '/../src/send_message.php';
$pdo = pdo();
$act = $_GET['act'] ?? '';
header('Content-Type: application/json');
if ($act === 'contacts_list'){
    $s = $pdo->query('SELECT id, phone, name, opt_in FROM contacts ORDER BY name LIMIT 1000');
    echo json_encode($s->fetchAll(PDO::FETCH_ASSOC));
    exit;
}
if ($act === 'templates_list'){
    $s = $pdo->query('SELECT id, name, language, approved FROM templates WHERE approved=1');
    echo json_encode($s->fetchAll(PDO::FETCH_ASSOC));
    exit;
}
if ($act === 'messages_for'){
    $phone = $_GET['phone'] ?? '';
    $s = $pdo->prepare('SELECT * FROM messages WHERE phone=? ORDER BY created_at ASC LIMIT 1000');
    $s->execute([$phone]);
    echo json_encode($s->fetchAll(PDO::FETCH_ASSOC));
    exit;
}
if ($act === 'enqueue_campaign'){
    // expects POST: name, template_id, contacts[]
    $data = $_POST; if (empty($data['name'])) { echo json_encode(['error'=>'missing_name']); exit; }
    $template_id = (int)$data['template_id'];
    $contacts = $_POST['contacts'] ?? [];
    // create campaign
    $u = $_SESSION['user_id'];
    $stmt = $pdo->prepare('INSERT INTO campaigns (name, user_id, template_id, status) VALUES (?, ?, ?, "running")');
    $stmt->execute([$data['name'], $u, $template_id]);
    $campaign_id = $pdo->lastInsertId();
    $q = $pdo->prepare('INSERT INTO campaign_recipients (campaign_id, contact_id) VALUES (?, ?)');
    $enqueue = $pdo->prepare('INSERT INTO message_queue (to_phone, template_id, campaign_id) VALUES (?, ?, ?)');
    foreach ($contacts as $cid){
        $cid = (int)$cid;
        $s = $pdo->prepare('SELECT phone FROM contacts WHERE id=? LIMIT 1'); $s->execute([$cid]); $c = $s->fetch(PDO::FETCH_ASSOC);
        if (!$c) continue;
        $q->execute([$campaign_id, $cid]);
        $enqueue->execute([$c['phone'], $template_id, $campaign_id]);
    }
    echo json_encode(['ok'=>1, 'campaign_id'=>$campaign_id]);
    exit;
}
if ($act === 'send_now'){
    // quick send (for testing) - will enqueue a simple template named 'test'
    $to = $_POST['to'] ?? '';
    $template = $_POST['template'] ?? '';
    if (!$to || !$template) { echo json_encode(['error'=>'missing']); exit; }
    $st = $pdo->prepare('INSERT INTO message_queue (to_phone, template_id) VALUES (?, ?)');
    // If template is name, map to id
    $s = $pdo->prepare('SELECT id FROM templates WHERE name=? LIMIT 1'); $s->execute([$template]); $tid = $s->fetchColumn();
    if (!$tid) { echo json_encode(['error'=>'template_not_found']); exit; }
    $st->execute([$to, $tid]);
    echo json_encode(['ok'=>1]);
    exit;
}

http_response_code(404); echo json_encode(['error'=>'unknown']);
