<?php
// Database connection
$servername = "localhost";
$username = "root";
$password = "navin"; // No password for XAMPP
$dbname = "clubs"; 

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Insert new message when form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["chat_message"])) {
    $chat_message = trim($_POST["chat_message"]);

    if (!empty($chat_message)) {
        $stmt = $conn->prepare("INSERT INTO coding_chat (chat, sender_type) VALUES (?, 'Student')");
        $stmt->bind_param("s", $chat_message);
        $stmt->execute();
        $stmt->close();
    }
}

// Fetch chat messages from the database
$sql = "SELECT chat, sender_type FROM coding_chat ORDER BY id ASC";
$result = $conn->query($sql);
$chats = [];

while ($row = $result->fetch_assoc()) {
    $chats[] = $row;
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Coding Chat</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: Arial, sans-serif;
        }
        .container {
            max-width: 600px;
            margin: 50px auto;
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        .chat-box {
            height: 400px;
            overflow-y: auto;
            border: 1px solid #ddd;
            padding: 10px;
            border-radius: 5px;
            background: #f9f9f9;
        }
        .chat {
            padding: 10px;
            margin: 5px 0;
            border-radius: 5px;
            max-width: 75%;
        }
        .left {
            background-color: #e9ecef;
            text-align: left;
            margin-right: auto;
        }
        .right {
            background-color: #007bff;
            color: white;
            text-align: right;
            margin-left: auto;
        }
        .chat-input {
            display: flex;
            margin-top: 10px;
        }
        .chat-input input {
            flex: 1;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        .chat-input button {
            margin-left: 10px;
            padding: 10px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
    </style>
</head>
<body>

<div class="container">
    <h2 class="text-center">Coding Chat</h2>
    
    <div class="chat-box" id="chatBox">
        <?php foreach ($chats as $chat) { ?>
            <div class="chat <?= $chat['sender_type'] == 'Student' ? 'right' : 'left' ?>">
                <?= htmlspecialchars($chat['chat']) ?>
            </div>
        <?php } ?>
    </div>

    <form method="POST" class="chat-input">
        <input type="text" name="chat_message" placeholder="Type your message..." required>
        <button type="submit">Send</button>
    </form>
</div>

</body>
</html>
