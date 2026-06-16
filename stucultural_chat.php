<?php
// Database connection
$servername = "localhost";
$username = "root";
$password = "navin";
$dbname = "clubs";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set student as the current user
$current_user = "Student";

// Insert message into chat table
if (isset($_POST['submit_chat'])) {
    $message = mysqli_real_escape_string($conn, $_POST['message']);
    $sender_type = "Student"; // Since this is the student chat page

    $sql = "INSERT INTO cultural_chat (sender_type, chat) VALUES ('$sender_type', '$message')";

    if ($conn->query($sql) === TRUE) {
        header("Location: " . $_SERVER['PHP_SELF']); // Refresh page after submitting
        exit;
    } else {
        echo "Error: " . $conn->error;
    }
}

// Fetch chat messages
$sql = "SELECT * FROM cultural_chat ORDER BY id ASC";  
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cultural Club - Chat</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        body {
            background-color: #ffe6e6;
        }
        .chat-container {
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        .message {
            padding: 10px 15px;
            border-radius: 20px;
            margin-bottom: 10px;
            max-width: 80%;
        }
        .message.student-message {
            background-color: #ff4d4d;
            color: white;
            margin-left: auto;
            border-top-left-radius: 0;
        }
        .message.teacher-message {
            background-color: #e9ecef;
            color: black;
            margin-right: auto;
            border-top-right-radius: 0;
        }
        .sender-label {
            font-weight: bold;
            margin-bottom: 5px;
        }
        .input-group {
            display: flex;
            align-items: center;
        }
        .input-group input {
            border-radius: 50px;
            padding: 12px 20px;
            width: 90%;
            border: 1px solid #ccc;
            outline: none;
        }
        .input-group button {
            border-radius: 50%;
            background-color: #ff4d4d;
            color: white;
            border: none;
            padding: 10px;
            margin-left: 10px;
            cursor: pointer;
        }
        .input-group button:hover {
            background-color: #cc0000;
        }
    </style>
</head>
<body>
    <div class="container mt-5">
        <h2 class="text-center mb-4">Cultural Club - Chat</h2>

        <div class="chat-container">
            <!-- Display messages -->
            <div class="chat-box">
                <?php while ($row = $result->fetch_assoc()): ?>
                    <div class="message <?php echo ($row['sender_type'] == 'Student') ? 'student-message' : 'teacher-message'; ?>">
                        <div class="sender-label"><?php echo $row['sender_type']; ?></div>
                        <?php echo $row['chat']; ?>
                    </div>
                <?php endwhile; ?>
            </div>

            <!-- Chat input -->
            <form method="POST">
                <div class="input-group">
                    <input type="text" name="message" class="form-control" placeholder="Type your message" required>
                    <button type="submit" name="submit_chat">
                        <i class="fas fa-arrow-right"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Auto-scroll to show the latest messages
        var chatBox = document.querySelector('.chat-box');
        chatBox.scrollTop = chatBox.scrollHeight;
    </script>
</body>
</html>
