<?php

$lambdaUrl = getenv("LAMBDA_URL");

$token = getenv("LAMBDA_TOKEN");

$data = [

    "to" => $_POST["to"],

    "subject" => $_POST["subject"],

    "body" => $_POST["message"]

];

$ch = curl_init($lambdaUrl);

curl_setopt($ch, CURLOPT_POST, true);

curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

curl_setopt($ch, CURLOPT_HTTPHEADER, [

    "Content-Type: application/json",

    "x-api-key: $token"

]);

curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));

$response = curl_exec($ch);

$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

if (curl_errno($ch)) {

    echo "Error CURL: " . curl_error($ch);

} else {

    echo "<h2>Resultado</h2>";

    echo "<strong>HTTP CODE:</strong> $httpCode";

    echo "<pre>";

    echo $response;

    echo "</pre>";
}

curl_close($ch);