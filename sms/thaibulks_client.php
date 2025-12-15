<?php
function thaibulks_send(string $apiUrl, string $apiKey, string $apiSecret, string $sender, string $msisdn, string $message): array {
  $payload = [
    "apiKey" => $apiKey,
    "apiSecret" => $apiSecret,
    "sender" => $sender,
    "msisdn" => $msisdn,
    "message" => $message
  ];

  $ch = curl_init($apiUrl);
  curl_setopt_array($ch, [
    CURLOPT_POST => true,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
    CURLOPT_POSTFIELDS => json_encode($payload, JSON_UNESCAPED_UNICODE),
    CURLOPT_TIMEOUT => 20,
  ]);

  $resp = curl_exec($ch);
  $err  = curl_error($ch);
  $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
  curl_close($ch);

  if ($err) return ["ok"=>false, "http"=>$code, "error"=>$err, "raw"=>$resp];
  return ["ok"=>($code>=200 && $code<300), "http"=>$code, "raw"=>$resp];
}
