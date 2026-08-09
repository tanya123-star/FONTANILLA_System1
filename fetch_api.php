<?php
header('Content-Type: application/json; charset=utf-8');

$url = 'http://nginx:81/api.php';

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5);
curl_setopt($ch, CURLOPT_TIMEOUT, 10);

$response = curl_exec($ch);

if (curl_errno($ch)) {
    echo json_encode([
        'error' => 'Could not reach the Doctor Directory microservice',
        'message' => curl_error($ch),
    ]);
} else {
    echo $response;
}

curl_close($ch);
