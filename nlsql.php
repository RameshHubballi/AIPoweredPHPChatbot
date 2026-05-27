<?php

function generateSQL($question) {
    $api_key = "AIzaSyCVPtfQOV7CrCqZ5JWAFt_ZP5R7I41A61g"; // 🔴 Replace with your valid key

    $prompt = "
    Convert this to MySQL query.
    Only return SQL. No explanation.
    Add LIMIT 50 if not present.

    Table: users(id, name, age)

    Question: $question
    ";

    $data = [
        "contents" => [[
            "parts" => [["text" => $prompt]]
        ]]
    ];

    $ch = curl_init();

    curl_setopt($ch, CURLOPT_URL, "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent?key=$api_key");
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ["Content-Type: application/json"]);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));

    $response = curl_exec($ch);

    // 🔴 cURL error handling
    if (curl_errno($ch)) {
        return ['error' => curl_error($ch)];
    }

    curl_close($ch);

    $result = json_decode($response, true);

    // 🔴 API error handling
    if (isset($result['error'])) {
        return [
            'error' => $result['error']['message'] ?? 'Unknown API error'
        ];
    }

    // ✅ Extract SQL
    $sql = $result['candidates'][0]['content']['parts'][0]['text'] ?? '';

    // Clean markdown formatting
    $sql = preg_replace('/```sql|```/', '', $sql);

    return ['sql' => trim($sql)];
}

// Handle form input
$question = $_POST['question'] ?? '';
$sql = '';
$error = '';

if ($question) {
    $response = generateSQL($question);

    if (isset($response['error'])) {
        $error = $response['error'];

        // Optional friendly message
        if (strpos($error, 'API key not valid') !== false) {
            $error = "Invalid API Key. Please check your Gemini API key.";
        }

    } else {
        $sql = $response['sql'];
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>NL to SQL (Gemini)</title>
    <style>
        body {
            font-family: Arial;
            background: #f4f6f8;
            padding: 40px;
        }
        .container {
            max-width: 700px;
            margin: auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
        }
        input {
            width: 75%;
            padding: 10px;
            font-size: 16px;
        }
        button {
            padding: 10px;
            background: #007bff;
            color: white;
            border: none;
            cursor: pointer;
        }
        .box {
            margin-top: 20px;
            padding: 15px;
            background: #f1f1f1;
            border-radius: 5px;
        }
        .error {
            margin-top: 20px;
            padding: 15px;
            background: #ffe6e6;
            color: red;
            border-radius: 5px;
        }
        pre {
            margin: 0;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>🤖 Natural Language → SQL</h2>

    <form method="POST">
        <input type="text" name="question" placeholder="Ask something like: Show users above 25" required>
        <button type="submit">Generate SQL</button>
    </form>

    <?php if ($question): ?>
        <div class="box">
            <strong>🧠 Your Question:</strong><br>
            <?php echo htmlspecialchars($question); ?>
        </div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="error">
            ❌ <?php echo htmlspecialchars($error); ?>
        </div>
    <?php endif; ?>

    <?php if ($sql): ?>
        <div class="box">
            <strong>📝 Generated SQL:</strong>
            <pre><?php echo htmlspecialchars($sql); ?></pre>
        </div>
    <?php endif; ?>
</div>

</body>
</html>