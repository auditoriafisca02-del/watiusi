<?php
// worker/worker.php - run via cron every minute
require_once __DIR__ . '/../src/db.php';
require_once __DIR__ . '/../src/send_message.php';
$pdo = pdo();
// Limit per run
$limit = 20; // adjust to your allowed rate
$items = $pdo->prepare("SELECT * FROM message_queue WHERE status='queued' ORDER BY created_at ASC LIMIT ?");
$items->execute([$limit]);
$rows = $items->fetchAll(PDO::FETCH_ASSOC);
foreach ($rows as $row){
    $pdo->prepare("UPDATE message_queue SET status='processing', attempts=attempts+1, last_attempt_at=NOW() WHERE id=?")->execute([$row['id']]);
    // template_id -> get template name
    $t = $pdo->prepare('SELECT name FROM templates WHERE id=? LIMIT 1'); $t->execute([$row['template_id']]); $tname = $t->fetchColumn();
    if (!$tname){
        $pdo->prepare('UPDATE message_queue SET status="failed", error=? WHERE id=?')->execute(['template_not_found',$row['id']]);
        continue;
    }
    $res = sendTemplateMessageDirect($row['to_phone'], $tname);
    if (empty($res['success'])){
        $pdo->prepare('UPDATE message_queue SET status="failed", error=? WHERE id=?')->execute([json_encode($res), $row['id']]);
    } else {
        $pdo->prepare('UPDATE message_queue SET status="sent" WHERE id=?')->execute([$row['id']]);
        $pdo->prepare('INSERT INTO messages (direction, phone, body, meta, campaign_id) VALUES ("out", ?, ?, ?, ?)')
            ->execute([$row['to_phone'], $tname, json_encode($res['response']), $row['campaign_id']]);
    }
}
