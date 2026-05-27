<?php
session_start();
require_once 'gemini.php';
require_once 'prompting_1.php';

// Initialize chat
if (!isset($_SESSION['chat'])) {
    $_SESSION['chat'] = [];
}

// Handle clear chat
if (isset($_POST['clear'])) {
    session_destroy();
    header("Location: index.php");
    exit;
}

// Handle message
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['message'])) {

    $user_input = trim($_POST['message']);

    if ($user_input) {

        // Save user message
        $_SESSION['chat'][] = [
            'type' => 'user',
            'text' => PROMPTING.' '.$user_input
        ];

        // Prepare full conversation for context
        $messages = [];

        foreach ($_SESSION['chat'] as $msg) {
            $messages[] = [
                "parts" => [
                    ["text" => $msg['text']]
                ]
            ];
        }

        $response = askGemini($messages);

        if (isset($response['error'])) {
            $_SESSION['chat'][] = [
                'type' => 'bot',
                'text' => "❌ " . $response['error']
            ];
        } else {
            $_SESSION['chat'][] = [
                'type' => 'bot',
                'text' => $response['answer']
            ];
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>PHP Chatbot</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="chat-container">
    <h2>🤖 Chatbot</h2>

    <!-- Clear Button -->
    <form method="POST">
        <button type="submit" name="clear" class="clear-btn">Clear Chat</button>
    </form>

    <!-- Chat Messages -->
    <?php foreach ($_SESSION['chat'] as $msg): 
        $msg['text'] = str_replace(PROMPTING, '', $msg['text']);
    ?>
        <div class="message <?php echo $msg['type']; ?>">
            <?php echo nl2br(htmlspecialchars($msg['text'])); ?>
        </div>
    <?php endforeach; ?>

    <!-- Input -->
    <form method="POST">
        <input type="text" name="message" placeholder="Ask something..." required>
        <button type="submit">Send</button>
    </form>
</div>

</body>
</html>