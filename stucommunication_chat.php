<?php
$servername = "localhost";
$username = "root";
$password = "navin";
$database = "clubs";

// Create connection
$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch chat messages from the database
$sql = "SELECT * FROM communication_chat ORDER BY id ASC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Communication Club Chat</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f7d6e0;
            text-align: center;
            margin: 0;
            padding: 0;
        }
        .container {
            width: 60%;
            margin: 20px auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0px 0px 10px rgba(0,0,0,0.2);
        }
        h2 {
            background: #ff4d6d;
            color: white;
            padding: 15px;
            border-radius: 10px 10px 0 0;
            margin: -20px -20px 20px -20px;
        }
        .chat-box {
            max-height: 400px;
            overflow-y: auto;
            padding: 10px;
            text-align: left;
        }
        .message {
            padding: 10px;
            margin: 8px;
            border-radius: 10px;
            max-width: 75%;
            display: inline-block;
            clear: both;
        }
        .teacher {
            background-color: #d1e7fd;
            float: left;
        }
        .student {
            background-color: #b0f2b6;
            float: right;
            text-align: right;
        }
        .input-box {
            display: flex;
            margin-top: 10px;
        }
        input {
            width: 80%;
            padding: 10px;
            border-radius: 5px;
            border: 1px solid #ccc;
            outline: none;
        }
        button {
            width: 20%;
            background-color: #ff4d6d;
            color: white;
            border: none;
            padding: 10px;
            border-radius: 5px;
            cursor: pointer;
        }
        button:hover {
            background-color: #d93654;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Communication Club Chat</h2>

    <div class="chat-box">
        <?php while ($row = $result->fetch_assoc()) {
            $sender = htmlspecialchars($row['sender_type']);
            $message = htmlspecialchars($row['chat']);
            if ($sender == "Teacher") {
                echo "<div class='message teacher'><strong>Teacher:</strong> $message</div>";
            } else {
                echo "<div class='message student'><strong>Student:</strong> $message</div>";
            }
        } ?>
    </div>

    <form action="" method="post">
        <div class="input-box">
            <input type="text" name="message" placeholder="Type your message..." required>
            <button type="submit">Send</button>
        </div>
    </form>
</div>

<?php
// Handling form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $chat_message = $_POST["message"];
    $sender_type = "Student"; // Only students send messages

    $stmt = $conn->prepare("INSERT INTO communication_chat (chat, sender_type) VALUES (?, ?)");
    $stmt->bind_param("ss", $chat_message, $sender_type);
    $stmt->execute();
    $stmt->close();

    // Refresh the page to update the chat without redirecting elsewhere
    echo "<meta http-equiv='refresh' content='0'>";
}
$conn->close();
?>

</body>
</html>
