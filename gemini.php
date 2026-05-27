<?php
require_once 'config.php';

function askGemini($messages) {
    $data = [
        "contents" => $messages
    ];

    $ch = curl_init();

    curl_setopt($ch, CURLOPT_URL, "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent?key=" . GEMINI_API_KEY);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ["Content-Type: application/json"]);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));

    $response = curl_exec($ch);

    // cURL error
    if (curl_errno($ch)) {
        return ['error' => curl_error($ch)];
    }

    curl_close($ch);

    $result = json_decode($response, true);

    // API error
    if (isset($result['error'])) {
        return ['error' => $result['error']['message']];
    }

    return [
        'answer' => $result['candidates'][0]['content']['parts'][0]['text'] ?? ''
    ];
}