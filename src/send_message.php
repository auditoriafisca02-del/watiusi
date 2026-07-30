<?php
// src/send_message.php
require_once __DIR__ . '/config.php';
$config = require __DIR__ . '/config.php';
$WB_ACCESS_TOKEN = $config['wb']['access_token'];
$PHONE_NUMBER_ID = $config['wb']['phone_number_id'];

function sendTemplateMessageDirect($to, $template_name, $language='es_GT', $components = []){
    global $WB_ACCESS_TOKEN, $PHONE_NUMBER_ID;
    $url = "https://graph.facebook.com/v17.0/{$PHONE_NUMBER_ID}/messages";
    $payload = [
        'messaging_product' => 'whatsapp',
        'to' => $to,
        'type' => 'template',
        'template' => [
            'name' => $template_name,
            'language' => ['code' => $language]
        ]
    ];
    if (!empty($components)) $payload['template']['components'] = $components;

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "Authorization: Bearer {$WB_ACCESS_TOKEN}",
        'Content-Type: application/json'
    ]);
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $resp = curl_exec($ch);
    $err = curl_error($ch);
    curl_close($ch);
    if ($err) return ['success'=>false,'error'=>$err];
    $json = json_decode($resp, true);
    if (!$json) return ['success'=>false,'error'=>'invalid_response','raw'=>$resp];
    return ['success'=>true,'response'=>$json];
}
